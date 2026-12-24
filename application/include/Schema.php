<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;

final class Schema
{
    /** Run only from the installer, never in the request that starts a vote. */
    public static function migrate(): void
    {
        $db = database::$auth;
        $columns = database::columns($db, 'account');
        if (array_diff(['id', 'username', 'email'], $columns)) {
            throw new RuntimeException('Check the auth database and account table');
        }
        $listings = vote::sites();
        if (get_config('vote_system') && count($listings) !== count((array) get_config('vote_sites'))) {
            throw new InvalidArgumentException('Check vote_sites and callback keys');
        }
        self::install('security.sql');
        $sites = array_filter($listings, static fn ($site) => $site['key'] !== null);
        if (!$sites) {
            return;
        }

        self::install('votes.sql');
        if (!in_array('votepoints', $columns, true)) {
            $db->executeStatement('ALTER TABLE account ADD COLUMN votePoints BIGINT NOT NULL DEFAULT 0');
        }
        self::importCooldowns($sites);
    }

    private static function install(string $file): void
    {
        $sql = file_get_contents(app_path . $file);
        if (!$sql) {
            throw new RuntimeException('Cannot load migration');
        }
        foreach (explode(';', trim($sql, "; \r\n")) as $ddl) {
            database::$auth->executeStatement($ddl);
        }
    }

    // Legacy clicks were credited immediately. Carry over only the remaining wait, never the point.
    private static function importCooldowns(array $sites): void
    {
        $db = database::$auth;
        try {
            $columns = database::columns($db, 'votes');
        } catch (TableNotFoundException) {
            return;
        }
        if (array_diff(['vote_site', 'accountid', 'ip', 'votedate'], $columns)) {
            return;
        }
        $stamp = $db->getDatabasePlatform() instanceof AbstractMySQLPlatform
            ? 'UNIX_TIMESTAMP(votedate)' : 'unixepoch(votedate)';
        $since = time() - 43200;
        $rows = $db->fetchAllAssociative("SELECT vote_site, accountid, ip, $stamp AS voted
            FROM votes WHERE $stamp > ? ORDER BY votedate DESC", [$since], [\Doctrine\DBAL\ParameterType::INTEGER]);
        foreach ($rows as $row) {
            $site = $sites[$row['vote_site']] ?? null;
            if (!$site || !filter_var($row['ip'], FILTER_VALIDATE_IP) || $row['accountid'] <= 0) {
                continue;
            }
            try {
                $db->insert('wsr_vote_rewards', [
                    'site_key' => $site['key'],
                    'account_id' => $row['accountid'],
                    'voter_hash' => vote::voterHash($row['ip']),
                    'expires_at' => (int) $row['voted'] + 43200,
                ]);
            } catch (UniqueConstraintViolationException) {
                // Already migrated or covered by a more recent reward.
            }
        }
    }
}
