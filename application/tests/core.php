<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use Doctrine\DBAL\DriverManager;

if (PHP_SAPI !== 'cli' || !defined('app_path')) {
    http_response_code(404);
    exit;
}

ob_start();
$config['expansion'] = 2;
$db->executeStatement('UPDATE characters SET money = 0, totalKills = 0, arenaPoints = 0, totaltime = 0, totalHonorPoints = 0');
foreach (['get_top_gold', 'get_top_killers', 'get_top_arenapoints', 'get_top_playtime', 'get_top_honorpoints'] as $method) {
    check(status::$method(1)[0]['name'] === 'Hero', "Keep zero scores in $method");
}
check(!status::get_top_playtime(999) && user::get_online_players_count(999) === 0, 'Unknown realm');
$teams = status::get_top_arenateams(1);
check($teams[0]['captainName'] === 'Hero' && $teams[1]['captainName'] === null, 'Optional captain join');
if (!$port) {
    check(!status::get_top_achievements(1), 'Missing optional achievement table');
}
$db->executeStatement('CREATE TEMPORARY TABLE character_achievement (guid INT)');
$db->executeStatement('INSERT INTO character_achievement VALUES (1), (1), (2)');
check((int) status::get_top_achievements(1)[0]['total'] === 2, 'Achievement counts');
$db->executeStatement('CREATE TEMPORARY TABLE arena_team_stats (arenateamid INT, rating INT)');
$db->executeStatement('INSERT INTO arena_team_stats VALUES (1, 900), (2, 1000)');
$config['server_core'] = 5;
check(status::get_top_arenateams(1)[0]['name'] === 'Orphans', 'CMaNGOS ratings in separate table');
$config['server_core'] = 0;

for ($guid = 55; $guid > 1; --$guid) {
    $db->insert('characters', ['guid' => $guid, 'name' => 'Player' . $guid, 'level' => 80, 'totaltime' => 0, 'online' => 1]);
}
check(count(user::get_online_players(1)) === 49 && user::get_online_players_count(1) === 55, 'Display cap and total');
$top = status::get_top_playtime(1);
check(count($top) === 10 && $top[0]['name'] === 'Hero' && $top[9]['name'] === 'Player10', 'Stable top ten on ties');
if (!$port) {
    $config['expansion'] = 7;
    check(status::get_top_honorpoints(2)[0]['honorLevel'] === 20, 'Modern honor');
    check(!status::get_top_arenapoints(2) && !status::get_top_arenateams(2), 'Realm without arenas');
    check(user::get_online_players_count(2) === 1 && !status::get_character_by_guid(2, 2), 'Soft deletion');
    $config['expansion'] = 2;
}

$config['battlenet_support'] = true;
$_POST = ['submit' => 'changepass', 'email' => 'account1@example.org', 'old_password' => 'Chosen123',
    'password' => 'Updated123', 'repassword' => 'Updated123'];
check(user::bnet_changepass(), 'Change an existing v1 password on a v2 server');
$upgraded = user::findAccount($_POST['email'], true);
check((int) user::linkedAccount($upgraded)['srp_version'] === 2 && user::passwordMatches($upgraded, 'Updated123'), 'Write configured version');
$config['srp6_version'] = 1;
check(!user::linkedAccount($upgraded), 'Do not downgrade a v2 account');
$config['srp6_version'] = 2;
$email = 'account2@example.org';
$game = user::findAccount($email, true);
$db->update('account', ['email' => 'STALE@EXAMPLE.ORG'], ['id' => $game['id']]);
$db->update('account', ['email' => strtoupper($email)], ['username' => 'LEGACY']);
$linked = user::findAccount($email, true);
check($linked['id'] === $game['id'] && $linked['email'] === strtoupper($email), 'Choose by Battle.net relation, not game email');
check(!user::findAccount('stale@example.org', true), 'Stale game email cannot identify an owner');
$token = AccountAction::issue($linked, 'reset');
check(AccountAction::open('reset', $token), 'Recovery uses linked email');
$_SERVER['REQUEST_METHOD'] = 'GET';
check(AccountAction::page('reset') === 'reset', 'Linked recovery confirmation');
$db->update('battlenet_accounts', ['email' => 'NEW@EXAMPLE.ORG'], ['id' => $game['battlenet_account']]);
check(AccountAction::page('reset') === 'invalid', 'Changing linked email invalidates pending tokens');
$db->update('battlenet_accounts', ['email' => strtoupper($email)], ['id' => $game['battlenet_account']]);

$topg = ['image' => 'https://example.org/a.png', 'provider' => 'topg', 'site_url' => 'https://topg.org/wow-private-servers/in-123#vote'];
$arena = ['image' => 'https://example.org/b.png', 'provider' => 'top100arena',
    'site_url' => 'https://www.top100arena.com/listing/42/vote', 'callback_key' => bin2hex(random_bytes(24))];
$link = ['image' => 'https://example.org/c.png', 'site_url' => 'https://example.org/vote'];
$config['vote_sites'] = [$topg, $arena, $link];
$_SERVER['REMOTE_ADDR'] = '192.0.2.10';
check(vote::do_vote($email, '3') === $link['site_url'] && !$db->fetchOne('SELECT COUNT(*) FROM wsr_vote_pending'), 'Links only redirect');
$url = vote::do_vote($email, '1');
check(preg_match('~in-123-([a-f0-9]{24})#vote$~', $url, $parts) === 1, 'TopG redirect token');
$query = ['p_resp' => $parts[1], 'ip' => getIP()];
$source = '192.0.2.20';
$resolve = static fn ($host) => $host === 'monitor.topg.org' ? [$source] : false;
$points = static fn () => (int) $db->fetchOne('SELECT votePoints FROM account WHERE id = ?', [$game['id']]);
check($points() === 0 && $db->fetchOne('SELECT digest FROM wsr_vote_pending') === hash('sha256', $parts[1]), 'No credit on click');
check(!vote::confirm($query, '192.0.2.21', $resolve) && !vote::confirm($query, $source, static fn () => false), 'Verify TopG origin');
check(!vote::confirm(['ip' => '192.0.2.30'] + $query, $source, $resolve), 'Check voter IP');
check(!vote::confirm(['id' => $parts[1], 'key' => $arena['callback_key']], $source), 'Require matching provider');
$config['vote_sites'] = [$arena, $topg, $link];
check(vote::confirm($query, $source, $resolve) && $points() === 1, 'Credit same listing after config reorder');
check(!vote::confirm($query, $source, $resolve) && $points() === 1, 'No duplicate credit');
$config['battlenet_support'] = false;
check(!vote::do_vote('srp', '2'), 'Shared IP cooldown');
$_SERVER['REMOTE_ADDR'] = '192.0.2.11';
$config['battlenet_support'] = true;
check(!vote::do_vote($email, '2'), 'Account cooldown on new IP');

$start = static function () use ($email, $arena) {
    $url = vote::do_vote($email, '1');
    check(preg_match('~vote\?incentive=([a-f0-9]{24})$~', $url, $matches) === 1, 'Top100Arena incentive token');
    return ['id' => $matches[1], 'key' => $arena['callback_key']];
};
$expired = $start();
$db->executeStatement('UPDATE wsr_vote_pending SET expires_at = 0');
check(!vote::confirm($expired, $source), 'Expired callback');
$first = $start();
$second = $start();
check(!vote::confirm(['key' => 'wrong'] + $first, $source) && $points() === 1, 'Invalid callback key');
check(!vote::confirm(['id' => []] + $first, $source), 'Reject malformed callback');
$config['vote_system'] = false;
check(!vote::confirm($first, $source) && !vote::do_vote($email, '1'), 'Respect disabled voting');
$config['vote_system'] = true;
check(vote::confirm($first, $source) && !vote::confirm($second, $source) && $points() === 2, 'One credit per site despite concurrent starts');
$db->executeStatement('UPDATE wsr_vote_rewards SET expires_at = 0');
check(vote::confirm($start(), $source) && $points() === 3, 'Cooldown expires');
$config['vote_sites'] = [['site_url' => 'https://example.org/vote'] + $topg, ['callback_key' => ''] + $arena];
check(!vote::sites(), 'Reject bad provider URLs and missing callback keys');

if (!$port) {
    $config['vote_sites'] = [$topg];
    $old = database::$auth = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $old->executeStatement('CREATE TABLE account (id INTEGER PRIMARY KEY, username TEXT, email TEXT)');
    $old->executeStatement("INSERT INTO account VALUES (1, 'FIRST', 'FIRST@EXAMPLE.ORG')");
    Schema::migrate();
    $old->update('account', ['votePoints' => 12], ['id' => 1]);
    $old->executeStatement('CREATE TABLE votes (vote_site INTEGER, accountid INTEGER, ip TEXT, votedate TEXT)');
    $old->executeStatement("INSERT INTO votes VALUES (0, 1, '192.0.2.101', CURRENT_TIMESTAMP), (0, 2, '192.0.2.102', '2000-01-01')");
    Schema::migrate();
    Schema::migrate();
    check((int) $old->fetchOne('SELECT votePoints FROM account') === 12, 'Migration preserves balances');
    check((int) $old->fetchOne('SELECT COUNT(*) FROM wsr_vote_rewards') === 1, 'Migrate active legacy cooldown once');
    check((int) $old->fetchOne('SELECT COUNT(*) FROM votes') === 2, 'Preserve legacy votes');
    $config['battlenet_support'] = false;
    $config['vote_sites'] = [$arena];
    $url = vote::do_vote('FIRST', '1');
    $callback = ['id' => substr($url, -24), 'key' => $arena['callback_key']];
    $old->executeStatement("CREATE TRIGGER pause_rewards BEFORE UPDATE OF votePoints ON account
        BEGIN SELECT RAISE(ABORT, 'temporarily unavailable'); END");
    try {
        vote::confirm($callback, $source);
        check(false, 'Expected simulated failure when writing balance');
    } catch (Doctrine\DBAL\Exception\DriverException) {
        check((int) $old->fetchOne('SELECT votePoints FROM account') === 12, 'Failed update preserves balance');
    }
    $old->executeStatement('DROP TRIGGER pause_rewards');
    check(vote::confirm($callback, $source) && (int) $old->fetchOne('SELECT votePoints FROM account') === 13,
        'Rollback restores pending token and releases cooldown');
    database::$auth = $db;
}
ob_end_clean();
