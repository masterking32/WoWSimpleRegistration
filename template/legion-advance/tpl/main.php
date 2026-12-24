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
    'color' => '#061e20',
    'logo' => 'assets/img/logo.png',
    'css' => 'assets/css/style.css',
    'collection' => 6,
    'first' => '6-2.jpg',
    'video' => 'assets/img/wow-bg/video.mp4',
];
require app_path . 'views/portal.php';
