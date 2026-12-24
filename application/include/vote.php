<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;

final class vote
{
    private const PENDING_SECONDS = 900;

    public static function sites(): array
    {
        if (!get_config('vote_system')) {
            return [];
        }
        $sites = [];
        foreach ((array) get_config('vote_sites') as $index => $site) {
            if (!is_int($index) || $index < 0 || !is_array($site)
                || !is_string($site['site_url'] ?? null) || !is_string($site['image'] ?? null)
                || !web_url($site['site_url']) || !web_url($site['image'])) {
                continue;
            }
            $provider = $site['provider'] ?? '';
            $url = $site['site_url'];
            if ($provider === 'topg') {
                if (!preg_match('~\Ahttps://(?:www\.)?topg\.org/[\w-]+/(?:in|server)-([0-9]+)(?:#vote)?\z~i', $url, $match)) {
                    continue;
                }
            } elseif ($provider === 'top100arena') {
                if (!preg_match('~\Ahttps://(?:www\.)?top100arena\.com/listing/([0-9]+)/vote\z~i', $url, $match)
                    || !is_string($site['callback_key'] ?? null) || strlen($site['callback_key']) < 32) {
                    continue;
                }
            } elseif ($provider !== '') {
                continue;
            }
            // Config order may change. The reward key follows the listing.
            $site['key'] = $provider === '' ? null : hash('sha256', $provider . ':' . $match[1]);
            $site['cooldown'] = $provider === 'top100arena' ? 86400 : 43200;
            unset($site['callback_key']);
            $sites[$index] = $site;
        }
        return $sites;
    }

    public static function post_handler(): void
    {
        $url = self::do_vote($_POST['account'] ?? '', $_POST['siteid'] ?? '');
        if ($url !== false) {
            header('Location: ' . $url, true, 303);
            exit;
        }
    }

    public static function do_vote(string $account, string $siteID): string|false
    {
        $id = filter_var($siteID, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $site = $id ? (self::sites()[$id - 1] ?? null) : null;
        if (!$site) {
            error_msg(lang('vote_site_not_valid'));
            return false;
        }
        $player = user::findAccount($account, (bool) get_config('battlenet_support'));
        if (!$player) {
            error_msg(lang('account_is_not_valid'));
            return false;
        }
        // Unverified listings are links only. A redirect is never a reward.
        if ($site['key'] === null) {
            return $site['site_url'];
        }
        try {
            if (!array_key_exists('votePoints', $player)) {
                throw new LogicException('Missing votePoints column');
            }
            return self::begin($site, $player);
        } catch (TableNotFoundException | LogicException) {
            error_log('Vote tables unavailable. Run php application/migrate.php');
            error_msg(lang('error_try_again'));
            return false;
        }
    }

    public static function voterHash(string $ip): string
    {
        return hash('sha256', inet_pton($ip));
    }

    private static function begin(array $site, array $player): string|false
    {
        $db = database::$auth;
        $now = time();
        $ip = self::voterHash(getIP());
        $db->executeStatement('DELETE FROM wsr_vote_pending WHERE expires_at <= ?', [$now]);
        $db->executeStatement('DELETE FROM wsr_vote_rewards WHERE expires_at <= ?', [$now]);
        if ($db->fetchOne('SELECT 1 FROM wsr_vote_rewards WHERE site_key = ? AND (account_id = ? OR voter_hash = ?) LIMIT 1',
            [$site['key'], $player['id'], $ip])) {
            error_msg(lang('you_already_voted'));
            return false;
        }

        // Top100Arena accepts at most 24 URL-safe characters. No player identifier leaves the site.
        $token = bin2hex(random_bytes(12));
        $db->insert('wsr_vote_pending', [
            'digest' => hash('sha256', $token),
            'site_key' => $site['key'],
            'account_id' => $player['id'],
            'username' => $player['username'],
            'voter_hash' => $ip,
            'expires_at' => $now + self::PENDING_SECONDS,
        ]);
        if ($site['provider'] === 'topg') {
            $url = explode('#', $site['site_url'], 2);
            return $url[0] . '-' . $token . (isset($url[1]) ? '#vote' : '');
        }
        return $site['site_url'] . '?incentive=' . $token;
    }

    public static function confirm(array $query, string $sender, ?callable $resolve = null): bool
    {
        if (!get_config('vote_system') || isset($query['id']) === isset($query['p_resp'])) {
            return false;
        }
        $token = $query['p_resp'] ?? $query['id'] ?? null;
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{24}\z/', $token)) {
            return false;
        }
        $db = database::$auth;
        $digest = hash('sha256', $token);
        $pending = $db->fetchAssociative('SELECT * FROM wsr_vote_pending WHERE digest = ? AND expires_at > ?', [$digest, time()]);
        if (!$pending) {
            return false;
        }
        foreach (self::sites() as $index => $site) {
            if ($site['key'] !== $pending['site_key']) {
                continue;
            }
            if ($site['provider'] === 'topg') {
                $ip = $query['ip'] ?? null;
                $resolve ??= 'gethostbynamel';
                if (!isset($query['p_resp']) || !is_string($ip) || !filter_var($ip, FILTER_VALIDATE_IP)
                    || !hash_equals($pending['voter_hash'], self::voterHash($ip))
                    || !in_array($sender, $resolve('monitor.topg.org') ?: [], true)) {
                    return false;
                }
            } elseif (!isset($query['id']) || !is_string($query['key'] ?? null)
                || !hash_equals(get_config('vote_sites')[$index]['callback_key'], $query['key'])) {
                return false;
            }
            return self::credit($pending, $site['cooldown']);
        }
        return false;
    }

    private static function credit(array $pending, int $cooldown): bool
    {
        try {
            return database::$auth->transactional(function ($db) use ($pending, $cooldown) {
                if ($db->executeStatement('DELETE FROM wsr_vote_pending WHERE digest = ? AND expires_at > ?',
                    [$pending['digest'], time()]) !== 1) {
                    return false;
                }
                $sql = 'SELECT username FROM account WHERE id = ?';
                if ($db->getDatabasePlatform() instanceof AbstractMySQLPlatform) {
                    $sql .= ' FOR UPDATE';
                }
                if ($db->fetchOne($sql, [$pending['account_id']]) !== $pending['username']) {
                    return false;
                }
                // Both account and IP uniqueness are enforced even if callbacks race.
                $db->insert('wsr_vote_rewards', [
                    'site_key' => $pending['site_key'],
                    'account_id' => $pending['account_id'],
                    'voter_hash' => $pending['voter_hash'],
                    'expires_at' => time() + $cooldown,
                ]);
                $updated = $db->executeStatement('UPDATE account SET votePoints = COALESCE(votePoints, 0) + 1 WHERE id = ?',
                    [$pending['account_id']]);
                if ($updated !== 1) {
                    throw new RuntimeException('Vote balance was not updated');
                }
                return true;
            });
        } catch (UniqueConstraintViolationException) {
            return false;
        }
    }
}
