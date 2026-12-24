<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2024, MasterkinG32 (https://masterking32.com)
 * @link    https://masterking32.com
 **/

if (PHP_VERSION_ID < 80401) {
    http_response_code(500);
    exit('PHP 8.4.1 or later is required.');
}

require_once __DIR__ . '/application/loader.php';
user::post_handler();
vote::post_handler();
require_once base_path . 'template/' . get_config('template') . '/tpl/main.php';
