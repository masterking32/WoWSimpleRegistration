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
    'color' => '#280c17',
    'logo' => 'images/wow-logo.png',
    'collection' => 1,
    'covers' => ['images/slide1.jpg'],
    'video' => 'video.mp4',
];
require app_path . 'views/portal.php';
