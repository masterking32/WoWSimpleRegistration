<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

// Run through compatibility.php with its isolated database and strict error handler.
if (PHP_SAPI !== 'cli' || !defined('app_path')) {
    http_response_code(404);
    exit;
}

function confirmAction(string $stage, array $fields): string
{
    global $error_error;
    $error_error = '';
    $_SERVER['REQUEST_METHOD'] = 'POST';
    csrf_field();
    $_POST = $fields + ['csrf' => $_SESSION['csrf'], 'flow' => $_SESSION['action']['nonce'], 'stage' => $stage];
    return AccountAction::page($_SESSION['action']['purpose']);
}

function testRecovery(array $account): void
{
    $token = AccountAction::issue($account, 'reset');
    check(!AccountAction::open('enroll', $token), 'Token purpose');
    check(AccountAction::open('reset', $token), 'Open reset link');
    $_SERVER['REQUEST_METHOD'] = 'GET';
    check(AccountAction::page('reset') === 'reset', 'GET shows confirmation');
    check(user::passwordMatches(user::get_user_by_username($account['username']), 'Second123'), 'GET preserves password');
    $fields = ['password' => 'Chosen123', 'repassword' => 'Chosen123'];
    check(confirmAction('reset', ['csrf' => ''] + $fields) === 'invalid', 'Require reset CSRF');
    check(confirmAction('reset', ['flow' => 'wrong'] + $fields) === 'invalid', 'Bind form to flow');
    check(confirmAction('reset', ['repassword' => 'different'] + $fields) === 'reset', 'Password confirmation');
    $session = $_SESSION;
    check(confirmAction('reset', $fields) === 'done', 'Complete reset');
    check(!isset($_SESSION['action']) && !isset($_SESSION['csrf']), 'Clear flow and rotate CSRF');
    $updated = user::get_user_by_username($account['username']);
    check(user::passwordMatches($updated, 'Chosen123') && !user::passwordMatches($updated, 'Second123'), 'Only new password works');
    check(!AccountAction::open('reset', $token), 'Reject reused link');
    $_SESSION = $session;
    check(AccountAction::page('reset') === 'invalid', 'Reject stale confirmation session');
}

ob_start();
$config['captcha_type'] = 4;
$config['baseurl'] = 'https://example.org/signup';
foreach ([2, 3] as $type) {
    check(captcha_response_valid($type, '{"success":true,"hostname":"example.org"}'), 'Valid CAPTCHA response');
    check(!captcha_response_valid($type, '{"success":true,"hostname":"other.example.org"}')
        && !captcha_response_valid($type, '{"success":"true","hostname":"example.org"}')
        && !captcha_response_valid($type, 'invalid'), 'Reject unverified CAPTCHA');
}
check(captcha_response_valid(1, '{"success":true}') && !captcha_response_valid(1, '{"success":false}'), 'hCaptcha response');
check(Security::cookieOptions() === ['path' => '/signup/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax'], 'Cookie scope');
$_SERVER['HTTP_X_FORWARDED_FOR'] = '192.0.2.1, 192.0.2.2';
check(getIP() === '127.0.0.1', 'Ignore forwarded IP by default');
$config['trusted_proxies'] = ['127.0.0.1'];
check(getIP() === '192.0.2.2', 'Use address supplied by trusted proxy');
$config['trusted_proxies'] = [];
check(web_url('https://example.org/') !== '' && web_url('file:///tmp') === '', 'URL schemes');
check(!user::validPassword('short', 'short') && !user::validPassword(str_repeat('a', 129), str_repeat('a', 129)), 'Password length');
check(!vote::do_vote('srp', '1x'), 'Reject invalid site identifier');
check(!Security::validPost([]), 'Require CSRF on forms');
csrf_field();
$csrf = ['csrf' => $_SESSION['csrf']];
check(Security::validPost($csrf) && !Security::validPost($csrf + ['username' => []])
    && !Security::validPost($csrf + ['username' => "name\n"]), 'Require scalar form inputs');
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = ['submit' => 'register', 'email' => 'new@example.org', 'username' => 'newuser',
    'password' => 'Sample123', 'repassword' => 'Sample123'];
$config['battlenet_support'] = false;
user::post_handler();
check(http_response_code() === 403 && !user::get_user_by_username('newuser'), 'Reject missing CSRF before mutation');
$_POST += $csrf;
user::post_handler();
check((bool) user::get_user_by_username('newuser'), 'Accept valid registration form');
check(Security::allow('test', 'User', 1) && !Security::allow('test', 'USER', 1), 'Case-insensitive rate limit');

$config['smtp_host'] = $config['soap_host'] = 'example.invalid';
$config['smtp_secure'] = '';
$config['soap_scheme'] = 'http';
check(!send_phpmailer('test@example.org', 'Test', 'Test'), 'Require encrypted remote SMTP');
check(!soap_command('soap_2e_command', ['{USERNAME}' => 'USER', '{SECRET}' => 'TEST']), 'Require encrypted remote SOAP');
$_POST = ['username' => 'newuser'];
$success_msg = '';
AccountAction::request('reset');
check($success_msg === lang('request_received') && !$db->fetchOne('SELECT COUNT(*) FROM wsr_tokens'), 'Failed delivery revokes link');
$_POST['username'] = 'unknown';
$success_msg = '';
AccountAction::request('reset');
check($success_msg === lang('request_received'), 'Uniform recovery feedback');

$account = user::get_user_by_username('newuser');
$config['2fa_support'] = false;
check(AccountAction::issue($account, 'enroll') === null, 'Respect disabled enrollment');
$config['2fa_support'] = true;
$previous = AccountAction::issue($account, 'reset');
$token = AccountAction::issue($account, 'reset');
check(!AccountAction::open('reset', $previous), 'Supersede previous reset');
check($db->fetchOne('SELECT digest FROM wsr_tokens') === hash('sha256', $token), 'Store only the token digest');
$db->executeStatement('UPDATE wsr_tokens SET expires_at = 0');
check(!AccountAction::open('reset', $token), 'Reject expired link');
$token = AccountAction::issue($account, 'reset');
$_POST = ['submit' => 'changepass', 'username' => 'newuser', 'old_password' => 'Sample123',
    'password' => 'Next1234', 'repassword' => 'Next1234'];
check(user::normal_changepass() && !AccountAction::open('reset', $token), 'Password change revokes pending link');

$client = $_SERVER['REMOTE_ADDR'];
foreach ($coreCases as $name => [$core, $srp]) {
    // Use independent test clients so core coverage does not consume one IP's quota.
    $_SERVER['REMOTE_ADDR'] = '192.0.2.' . (100 + $core);
    $config['server_core'] = $core;
    $config['srp6_support'] = $srp;
    require app_path . 'include/core_handler.php';
    testRecovery(user::get_user_by_username($name));
    if ($core === 5) {
        $cmangos = user::get_user_by_username($name);
        $pending = AccountAction::issue($cmangos, 'enroll');
        check($pending && AccountAction::open('enroll', $pending), 'CMaNGOS enrollment');
        $db->update('account', ['token' => 'enabled'], ['id' => $cmangos['id']]);
        check(AccountAction::page('enroll') === 'invalid'
            && AccountAction::issue(user::get_user_by_username($name), 'enroll') === null, 'Preserve CMaNGOS authenticator');
    }
}
$_SERVER['REMOTE_ADDR'] = $client;

$config['server_core'] = 0;
require app_path . 'include/core_handler.php';
$config['battlenet_support'] = true;
foreach ([-1, 0, 1, 2] as $version) {
    $config['srp6_support'] = $version >= 0;
    $config['srp6_version'] = max($version, 0);
    $linked = user::get_user_by_email("account$version@example.org");
    testRecovery($linked);
    $linked['battlenet_account'] = 0;
    check(AccountAction::issue($linked, 'reset') === null, 'Reject reset without account link');
    check(!user::passwordMatches($linked, 'Chosen123'), 'Require valid Battle.net link');
}

$config['battlenet_support'] = false;
$account = user::get_user_by_username('srp');
$token = AccountAction::issue($account, 'reset');
check(AccountAction::open('reset', $token), 'Open before email change');
$db->update('account', ['email' => 'OTHER@EXAMPLE.ORG'], ['id' => $account['id']]);
check(AccountAction::page('reset') === 'invalid', 'Invalidate confirmation after email change');
$db->update('account', ['email' => $account['email']], ['id' => $account['id']]);
$token = AccountAction::issue($account, 'enroll');
check(AccountAction::open('enroll', $token), 'Open enrollment');
check(confirmAction('verify', ['otp' => '123456']) === 'invalid', 'Prevent skipping password check');
check(confirmAction('authenticate', ['old_password' => 'wrong']) === 'authenticate' && !isset($_SESSION['action']['secret']), 'Require password before QR');
check(confirmAction('authenticate', ['old_password' => 'Chosen123']) === 'verify', 'Show QR after authentication');
$image = base64_decode($_SESSION['action']['image'], true);
check(is_string($image) && str_starts_with($image, "\x89PNG"), 'Embedded PNG');
check(confirmAction('verify', ['otp' => 'invalid']) === 'verify', 'Require valid authenticator code');
$otp = (new PragmaRX\Google2FA\Google2FA())->getCurrentOtp($_SESSION['action']['secret']);
check(confirmAction('verify', ['otp' => $otp]) === 'invalid' && !AccountAction::open('enroll', $token), 'Fail closed on unavailable SOAP');
$token = AccountAction::issue($account, 'enroll');
check(AccountAction::open('enroll', $token), 'Open second enrollment');
$db->update('account', ['totp_secret' => 'already enabled'], ['id' => $account['id']]);
check(AccountAction::page('enroll') === 'invalid', 'Never replace active 2FA');

if (!$port) {
    database::$auth = Doctrine\DBAL\DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    Security::prepare();
    Security::prepare();
    check(Security::allow('schema', 'test', 1), 'Idempotent schema bootstrap');
    database::$auth = $db;
}
ob_end_clean();
