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
    'color' => '#0d1523',
    'logo' => 'img/logo.png',
    'css' => 'css/bfa-style.css',
    'collection' => 7,
    'covers' => ['img/01.jpg', 'img/02.jpg'],
];
require app_path . 'views/portal.php';
