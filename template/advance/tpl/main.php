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
    'color' => '#132540',
    'logo' => 'assets/img/logo-1.png',
    'css' => 'assets/css/style.css',
    'first' => '2-6.jpg',
];
require app_path . 'views/portal.php';
