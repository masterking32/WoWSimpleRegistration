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
    'color' => '#f6efdb',
    'imageBase' => $page->baseUrl . '/template/light',
    'logo' => 'images/wow-logo.png',
    'wordmark' => 'Pandaria',
    'collection' => 4,
    'first' => '4-3.jpg',
];
require app_path . 'views/portal.php';
