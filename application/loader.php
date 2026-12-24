<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 * @Description : It's not masterking32 framework !
 **/

define('base_path', dirname(__DIR__) . '/');
define('app_path', __DIR__ . '/');

require app_path . 'vendor/autoload.php';
require_once app_path . 'config/config.php';
require_once app_path . 'include/core_handler.php';
require_once app_path . 'include/functions.php';

require_once app_path . 'include/security.php';
require_once app_path . 'include/AccountAction.php';

$config['baseurl'] = rtrim(get_config('baseurl'), '/');
Security::start();
if (!preg_match('/\A[a-z0-9_-]+\z/i', get_config('template'))) {
    throw new RuntimeException('Invalid template');
}

/* Configuration check */
if (!get_config('disable_changepassword') && get_config('soap_for_register')) {
    $config['disable_changepassword'] = true;
}

error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once app_path . 'include/database.php';
require_once app_path . 'include/user.php';
require_once app_path . 'include/vote.php';
require_once app_path . 'include/status.php';
require_once app_path . 'include/PortalPage.php';

$languageName = strtolower(get_config('language'));
$languageFile = app_path . 'language/' . $languageName . '.php';
$language = [];

if (!preg_match('/^([a-z-]+)$/i', $languageName) || !file_exists($languageFile)) {
    exit('Language is not valid!');
}

$selected = $_COOKIE['website_lang'] ?? '';
if (is_string($selected) && preg_match('/\A[a-z-]+\z/', $selected)
    && !empty($config['supported_langs'][$selected]) && is_file(app_path . 'language/' . $selected . '.php')) {
    $languageFile = app_path . 'language/' . $selected . '.php';
}
$config['language'] = pathinfo($languageFile, PATHINFO_FILENAME);
require_once $languageFile;

if (!empty(get_config('script_version'))) {
    /* @TODO Add online version check! */
    if (version_compare(get_config('script_version'), '2.0.2', '<')) {
        exit('Use last version of config.php file.');
    }
} else {
    exit('Use last version of config.php file.');
}

if ((get_config('soap_for_register') || get_config('2fa_support')) && !extension_loaded('soap')) {
    http_response_code(500);
    exit('Please enable SOAP in your php.ini');
}

database::db_connect();
