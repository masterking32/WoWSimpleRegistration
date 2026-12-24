<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2024, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 * @Description : It's not masterking32 framework !
 **/

use voku\helper\AntiXSS;

header('X-Powered-Framework: MasterkinG-Framework');
header('X-Powered-CMS: MasterkinG-CMS');

ob_start();
session_start();

define('base_path', str_replace('application/loader.php', '', str_replace("\\", '/', __FILE__)));
define('app_path', str_replace('application/loader.php', '', str_replace("\\", '/', __FILE__)) . 'application/');

require app_path . 'vendor/autoload.php';
require_once app_path . 'config/config.php';
require_once app_path . 'include/core_handler.php';
require_once app_path . 'include/functions.php';

/* Configuration check */
if (!get_config('disable_changepassword') && get_config('soap_for_register')) {
    $config['disable_changepassword'] = true;
}

error_reporting(E_ALL);
ini_set('display_errors', get_config('debug_mode') ? '1' : '0');

require_once app_path . 'include/database.php';
require_once app_path . 'include/user.php';
require_once app_path . 'include/vote.php';
require_once app_path . 'include/status.php';

$languageName = strtolower(get_config('language'));
$languageFile = app_path . 'language/' . $languageName . '.php';
$language = [];

if (!preg_match('/^([a-z-]+)$/i', $languageName) || !file_exists($languageFile)) {
    exit('Language is not valid!');
}

if (!empty($_COOKIE['website_lang']) && !empty($config['supported_langs'][$_COOKIE['website_lang']]) && file_exists(app_path . 'language/' . strtolower($_COOKIE['website_lang']) . '.php')) {
    require_once app_path . 'language/' . strtolower($_COOKIE['website_lang']) . '.php';
} else {
    require_once $languageFile;
}

$antiXss = new AntiXSS();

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
