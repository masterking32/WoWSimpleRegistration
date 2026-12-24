<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

if (!defined('app_path')) {
    http_response_code(404);
    exit;
}

$skin = [
    'color' => '#0b0a20',
    'imageBase' => $page->baseUrl . '/template/light',
    'logo' => 'images/wow-logo.png',
    'wordmark' => 'Midnight',
    'collection' => 11,
];
require app_path . 'views/portal.php';
