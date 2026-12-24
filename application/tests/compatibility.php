<?php

use Doctrine\DBAL\DriverManager;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

error_reporting(E_ALL);
set_error_handler(static function (int $level, string $message, string $file, int $line) {
    if (error_reporting() & $level) {
        throw new ErrorException($message, 0, $level, $file, $line);
    }
    return false;
});

function check(bool $result, string $description): void
{
    if (!$result) {
        throw new RuntimeException($description);
    }
}

define('app_path', dirname(__DIR__) . '/');
define('base_path', dirname(__DIR__, 2) . '/');
require app_path . 'vendor/autoload.php';
require app_path . 'config/config.php.sample';
require app_path . 'include/functions.php';
require app_path . 'include/security.php';
require app_path . 'include/AccountAction.php';
require app_path . 'include/database.php';
require app_path . 'include/user.php';
require app_path . 'include/status.php';
require app_path . 'include/vote.php';
require app_path . 'include/Schema.php';
require app_path . 'include/PortalPage.php';
require app_path . 'language/english.php';

$config['debug_mode'] = false;
$config['captcha_type'] = 4;
$_SESSION = [];
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

// Only temporary tables are used. Never load a server's config.php.
$port = getenv('TEST_MYSQL_PORT');
$db = DriverManager::getConnection($port ? [
    'driver' => 'pdo_mysql',
    'host' => '127.0.0.1',
    'port' => (int) $port,
    'dbname' => 'registration_test',
    'user' => 'registration_test',
    'password' => getenv('TEST_MYSQL_PASSWORD'),
] : ['driver' => 'pdo_sqlite', 'memory' => true]);
database::$auth = $db;
database::$chars = [1 => $db];
foreach (['security.sql', 'votes.sql'] as $file) {
    foreach (explode(';', trim(file_get_contents(app_path . $file), "; \r\n")) as $ddl) {
        $db->executeStatement(str_replace('CREATE TABLE IF NOT EXISTS', 'CREATE TEMPORARY TABLE', $ddl));
    }
}
Security::prepare();

$id = $port ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY';
$db->executeStatement("CREATE TEMPORARY TABLE account (
    id $id, username VARCHAR(32) UNIQUE, email VARCHAR(255), expansion INT,
    sha_pass_hash VARCHAR(64), salt BLOB, verifier BLOB, s BLOB, v BLOB, sessionkey BLOB,
    battlenet_account INT, battlenet_index INT, restore_key VARCHAR(255), votePoints INT DEFAULT 0, totp_secret BLOB, token TEXT
)");
$db->executeStatement("CREATE TEMPORARY TABLE battlenet_accounts (
    id $id, email VARCHAR(255) UNIQUE, srp_version INT, salt BLOB, verifier BLOB,
    sha_pass_hash VARCHAR(64), s BLOB, v BLOB, sessionkey BLOB
)");

// Account handlers write their feedback directly to the response.
ob_start();
$coreCases = [
    'legacy' => [0, false], 'srp' => [0, true], 'azerothcore' => [1, true],
    'ashamane' => [2, true], 'skyfire' => [3, false], 'oregon' => [4, false], 'cmangos' => [5, true],
];
foreach ($coreCases as $name => [$core, $srp]) {
    $config['server_core'] = $core;
    $config['srp6_support'] = $srp;
    require app_path . 'include/core_handler.php';
    $_POST = [
        'submit' => 'register', 'username' => $name, 'email' => "$name@example.org",
        'password' => 'First123', 'repassword' => 'First123',
    ];
    check(user::normal_register(), "Register $name");
    check(!user::normal_register(), "Reject duplicate $name");
    $_POST['submit'] = 'changepass';
    $_POST['old_password'] = 'First123';
    $_POST['password'] = $_POST['repassword'] = 'Second123';
    check(user::normal_changepass(), "Change password for $name");
    check(!user::normal_changepass(), "Reject previous password for $name");
    $row = user::get_user_by_username($name);
    if ($srp) {
        check(verifySRP6($name, 'Second123', $row[$core_config['salt_field']], $row[$core_config['verifier_field']]), "Verify $name");
    } else {
        check($row['sessionkey'] === '' && $row['v'] === '' && $row['s'] === '', 'Reset legacy session fields');
    }
}

$config['server_core'] = 0;
require app_path . 'include/core_handler.php';
$config['battlenet_support'] = true;
foreach ([-1, 0, 1, 2] as $version) {
    $config['srp6_support'] = $version >= 0;
    $config['srp6_version'] = max($version, 0);
    $email = "account$version@example.org";
    $_POST = ['submit' => 'register', 'email' => $email, 'password' => 'First123', 'repassword' => 'First123'];
    check(user::bnet_register(), "Register Battle.net $version");
    $_POST['submit'] = 'changepass';
    $_POST['old_password'] = 'First123';
    $_POST['password'] = $_POST['repassword'] = 'Second123';
    check(user::bnet_changepass(), "Change Battle.net $version password");
    check(!user::bnet_changepass(), "Reject previous Battle.net $version password");
    if ($version <= 0) {
        check(user::get_bnetaccount_by_email($email)['sessionkey'] === '', 'Reset legacy Battle.net session');
    }
    $row = user::get_user_by_email($email);
    if ($version >= 0) {
        check(verifySRP6($row['username'], 'Second123', $row['salt'], $row['verifier']), "Linked account $version");
    }
    if ($version > 0) {
        $bnet = user::get_bnetaccount_by_email($email);
        $verify = $version === 1 ? 'verifySRP6BnetV1' : 'verifySRP6BnetV2';
        check($verify($email, 'Second123', $bnet['salt'], $bnet['verifier']), "Verify Battle.net $version");
    }
}

$_POST = [];
$config['captcha_type'] = 0;
user::post_handler();
$image = GetCaptchaHTML();
check(str_contains($image, 'data:image/') && GetCaptchaHTML() === $image, 'Use one image CAPTCHA across forms');
user::post_handler();
check(GetCaptchaHTML() !== $image, 'Refresh the image with the next challenge');
$_POST['captcha'] = $_SESSION['captcha'];
check(captcha_validation() && !captcha_validation(), 'Consume image CAPTCHA once');
foreach ([1 => 'h-captcha', 2 => 'g-recaptcha', 3 => 'cf-turnstile'] as $type => $widget) {
    $config['captcha_type'] = $type;
    check(str_contains(GetCaptchaHTML(), $widget) && getCaptchaJS() !== '', "Render $widget");
    check(!captcha_validation(), "Reject missing $widget response");
}
[$secret, $png] = create_2fa_enrollment('Test Account');
check(preg_match('/^[A-Z2-7]{16}$/', $secret) === 1, 'SOAP-compatible 2FA key');
check(getimagesizefromstring($png)['mime'] === 'image/png', 'Local 2FA QR image');
check(!send_phpmailer('invalid', 'Test', 'Test'), 'Reject invalid recipient before SMTP');
ob_end_clean();

$db->executeStatement("CREATE TEMPORARY TABLE characters (
    guid INT, name VARCHAR(20), race INT, class INT, gender INT, level INT, totaltime INT,
    money INT, totalKills INT, arenaPoints INT, totalHonorPoints INT, online INT
)");
$db->executeStatement("INSERT INTO characters VALUES (1, 'Hero', 1, 1, 1, 80, 900, 170000, 12, 4, 43, 1)");
$db->executeStatement("CREATE TEMPORARY TABLE arena_team (arenaTeamId INT, name VARCHAR(32), captainGuid INT, rating INT)");
$db->executeStatement("INSERT INTO arena_team VALUES (1, 'Rangers', 1, 1850)");
check((int) user::get_online_players_count(1) === 1, 'Online player count');
check(status::get_top_playtime(1)[0]['name'] === 'Hero', 'Playtime leaderboard');
$db->executeStatement("INSERT INTO arena_team VALUES (2, 'Orphans', 99, 0)");

// Exercise a second, independent realm without arena tables or point columns.
if (!$port) {
    $second = database::$chars[2] = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $second->executeStatement('CREATE TABLE characters (
        guid INTEGER PRIMARY KEY, name TEXT, race INT, class INT, gender INT, level INT, totaltime INT,
        money INT, totalKills INT, honorLevel INT, honor INT, online INT, deleteDate INT
    )');
    $second->executeStatement("INSERT INTO characters VALUES
        (1, 'SecondRealm', 998, 999, 1, 1, 0, 0, 0, 20, 1, 1, NULL),
        (2, 'DeletedHero', 1, 1, 1, 99, 99, 99999, 30, 99, 10, 1, 123)");
    $config['realmlists'][2] = ['realmid' => 2, 'realmname' => 'Other Realm'];
    $config['expansion'] = 7;
}

$english = array_keys($language);
foreach (array_keys($config['supported_langs']) as $locale) {
    $language = [];
    require app_path . "language/$locale.php";
    check(!array_diff($english, array_keys($language)), "Missing translation keys in $locale");
}
$locale = $argv[1] ?? 'english';
check(isset($config['supported_langs'][$locale]), 'Unknown test locale');
require app_path . "language/$locale.php";
$config['language'] = $locale;
$config['battlenet_support'] = ($argv[2] ?? '') === 'bnet';
$config['captcha_type'] = $config['battlenet_support'] ? 3 : 0;
$config['2fa_support'] = true;
$config['vote_sites'] = [['site_url' => 'https://example.org', 'image' => 'https://example.org/vote.png']];
$_POST = [];
$error_error = $success_msg = '';
user::post_handler();
$config['page_title'] = 'Test <title> "sample"';
require __DIR__ . '/views.php';
$templates = glob(base_path . 'template/*/tpl/main.php');
$bundled = ['light', 'advance', 'battleforazeroth', 'icecrown', 'kaelthas', 'legion', 'legion-advance', 'midnight', 'pandaria'];
$available = array_map(static fn(string $path) => basename(dirname($path, 2)), $templates);
check(!array_diff($bundled, $available), 'Missing bundled themes');
foreach ($templates as $path) {
    $config['template'] = basename(dirname($path, 2));
    $page = new PortalPage();
    ob_start();
    require $path;
    $html = ob_get_clean();
    checkPortal($html, $page, $config['battlenet_support']);
    check(!str_contains($html, $config['page_title']) && str_contains($html, h($config['page_title'])), "$path escapes title");
    check(preg_match_all('~<form\b[^>]*method="post"[^>]*>(.*?)</form>~is', $html, $forms) === 6, "$path form count");
    foreach ($forms[1] as $body) {
        check(substr_count($body, csrf_field()) === 1, "$path missing CSRF field");
    }
    check(substr_count($html, 'id="nav-contact-tab"') <= 1, "$path distinct modal and tab controls");
    check(str_contains($html, 'Orphans') && str_contains($html, 'Rangers'), "$path includes teams without captains");
    if (!$port) {
        check(str_contains($html, 'SecondRealm') && !str_contains($html, 'DeletedHero'), "$path filters deleted characters");
        check(str_contains($html, '<bdi>998</bdi>') && str_contains($html, '<bdi>999</bdi>'), "$path fallback for missing icons");
        check(str_contains($html, lang('no_rankings')), "$path empty leaderboard");
    }
    foreach (['name="email"', 'Hero', 'Load Time:', '</html>', $config['battlenet_support'] ? 'cf-turnstile' : 'data:image/'] as $expected) {
        check(str_contains($html, $expected), "$path missing $expected");
    }
}

checkConfirmationViews($page);
checkOptionalViews($templates);
require __DIR__ . '/light.php';
require __DIR__ . '/themes.php';
require __DIR__ . '/security.php';
require __DIR__ . '/core.php';
echo 'PHP ', PHP_VERSION, ' / ', $port ? 'MySQL' : 'SQLite', ' / ', $locale, ' / ', ($argv[2] ?? 'standard'), ' / ', count($templates), " themes, security and core checks passed\n";
