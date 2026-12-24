<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class database
{
    public static $auth;
    public static $chars = [];

    public static function authConnection(): Connection
    {
        return DriverManager::getConnection([
            'dbname' => get_config('db_auth_dbname'),
            'user' => get_config('db_auth_user'),
            'password' => get_config('db_auth_pass'),
            'host' => get_config('db_auth_host'),
            'port' => get_config('db_auth_port'),
            'driver' => 'pdo_mysql',
            'charset' => 'utf8mb4',
        ]);
    }

    /** Column names in both permanent and connection-local test tables. */
    public static function columns(Connection $db, string $table): array
    {
        $table = $db->quoteIdentifier($table);
        if ($db->getDatabasePlatform() instanceof \Doctrine\DBAL\Platforms\SQLitePlatform) {
            $columns = array_column($db->fetchAllAssociative("PRAGMA table_info($table)"), 'name');
        } else {
            $columns = $db->fetchFirstColumn("SHOW COLUMNS FROM $table");
        }
        return array_map('strtolower', $columns);
    }

    public static function db_connect(): void
    {
        self::$auth = self::authConnection();
        self::$chars = [];
        if (get_config('disable_top_players') && get_config('disable_online_players')) {
            return;
        }
        $realms = get_config('realmlists');
        if (!is_array($realms)) {
            throw new RuntimeException('Invalid realmlists configuration');
        }
        foreach ($realms as $realm) {
            $id = filter_var($realm['realmid'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$id || isset(self::$chars[$id]) || empty($realm['db_host']) || empty($realm['db_port'])
                || empty($realm['db_user']) || !isset($realm['db_pass']) || empty($realm['db_name'])) {
                throw new RuntimeException('Invalid or duplicate realm configuration');
            }
            self::$chars[$id] = DriverManager::getConnection([
                'dbname' => $realm['db_name'],
                'user' => $realm['db_user'],
                'password' => $realm['db_pass'],
                'host' => $realm['db_host'],
                'port' => $realm['db_port'],
                'driver' => 'pdo_mysql',
                'charset' => 'utf8mb4',
            ]);
        }
    }
}
