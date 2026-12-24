<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\DBAL\Exception\InvalidFieldNameException;
use Doctrine\DBAL\Exception\TableNotFoundException;

class status
{
    // Character databases vary across expansions. Keep optional realm failures local.
    private static function rows(int $realmID, string $sql, array $params = [], array $required = []): array|false
    {
        $db = database::$chars[$realmID] ?? null;
        if (!$db) {
            return false;
        }
        try {
            static $schemas;
            $schemas ??= new WeakMap();
            $columns = $schemas[$db] ??= database::columns($db, 'characters');
            if (!$columns || array_diff($required, $columns)) {
                return false;
            }
            $active = "c.name <> ''";
            if (in_array('deletedate', $columns, true)) {
                $active .= ' AND (c.deleteDate IS NULL OR c.deleteDate = 0)';
            }
            $sql = str_replace('{active}', $active, $sql);
            return $db->fetchAllAssociative($sql, $params) ?: false;
        } catch (TableNotFoundException | InvalidFieldNameException) {
            return false;
        } catch (ConnectionException) {
            error_log("Character database unavailable for realm $realmID");
            unset(database::$chars[$realmID]);
            return false;
        }
    }

    public static function get_character_by_guid(int $realmID, int $guid): array|false
    {
        return self::rows($realmID,
            'SELECT name, race, class, gender, level FROM characters c WHERE c.guid = ? AND {active}', [$guid]
        )[0] ?? false;
    }

    public static function online(int $realmID): array|false
    {
        return self::rows($realmID, 'SELECT name, race, class, gender, level FROM characters c
            WHERE online = 1 AND {active} ORDER BY level DESC, guid LIMIT 49');
    }

    public static function onlineCount(int $realmID): int
    {
        $rows = self::rows($realmID, 'SELECT COUNT(*) AS total FROM characters c WHERE online = 1 AND {active}');
        return (int) ($rows[0]['total'] ?? 0);
    }

    public static function get_top_achievements(int $realmID): array|false
    {
        return self::rows($realmID, 'SELECT c.guid, COUNT(*) AS total
            FROM character_achievement a JOIN characters c ON c.guid = a.guid
            WHERE {active} GROUP BY c.guid ORDER BY total DESC, c.guid LIMIT 10');
    }

    public static function get_top_arenateams(int $realmID): array|false
    {
        $cmangos = get_config('server_core') == 5;
        $rating = $cmangos ? 's.rating' : 't.rating';
        $stats = $cmangos ? 'JOIN arena_team_stats s ON s.arenaTeamId = t.arenaTeamId' : '';
        return self::rows($realmID, "SELECT t.arenaTeamId AS arenaTeamId, t.name, t.captainGuid AS captainGuid,
                $rating AS rating, c.name AS captainName
            FROM arena_team t $stats LEFT JOIN characters c ON c.guid = t.captainGuid AND {active}
            ORDER BY $rating DESC, t.arenaTeamId LIMIT 10");
    }

    private static function top(int $realmID, string $fields, string $order, array $required = []): array|false
    {
        return self::rows($realmID, "SELECT name, race, class, gender, level, $fields
            FROM characters c WHERE {active} ORDER BY $order, guid LIMIT 10", [], $required);
    }

    public static function get_top_killers(int $realmID): array|false
    {
        return self::top($realmID, 'totalKills AS totalKills', 'totalKills DESC', ['totalkills']);
    }

    public static function get_top_arenapoints(int $realmID): array|false
    {
        return self::top($realmID, 'arenaPoints AS arenaPoints', 'arenaPoints DESC', ['arenapoints']);
    }

    public static function get_top_honorpoints(int $realmID): array|false
    {
        if (get_config('expansion') >= 6) {
            return self::top($realmID, 'honorLevel AS honorLevel, honor', 'honorLevel DESC, honor DESC', ['honorlevel', 'honor'])
                ?: self::top($realmID, '0 AS honorLevel, totalHonorPoints AS honor', 'totalHonorPoints DESC', ['totalhonorpoints']);
        }
        return self::top($realmID, 'totalHonorPoints AS totalHonorPoints', 'totalHonorPoints DESC', ['totalhonorpoints']);
    }

    public static function get_top_playtime(int $realmID): array|false
    {
        return self::top($realmID, 'totaltime', 'totaltime DESC');
    }

    public static function get_top_gold(int $realmID): array|false
    {
        return self::top($realmID, 'totaltime, money', 'money DESC');
    }
}
