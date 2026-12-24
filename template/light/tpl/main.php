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
    'color' => '#f5f8fc',
    'logo' => 'images/wow-logo.png',
];
require app_path . 'views/portal.php';
