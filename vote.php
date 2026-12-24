<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
define('app_path', __DIR__ . '/application/');
require app_path . 'include/security.php';
Security::sendPlatformHeaders();
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    exit;
}

try {
    require app_path . 'vendor/autoload.php';
    require app_path . 'config/config.php';
    require app_path . 'include/functions.php';
    require app_path . 'include/database.php';
    require app_path . 'include/vote.php';

    database::$auth = database::authConnection();
    http_response_code(vote::confirm($_GET, getIP()) ? 204 : 403);
} catch (Throwable $e) {
    error_log('Vote callback failed: ' . get_class($e));
    http_response_code(503);
}
