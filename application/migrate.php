<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('app_path', __DIR__ . '/');
ini_set('zend.exception_ignore_args', '1');
try {
    require app_path . 'vendor/autoload.php';
    require app_path . 'config/config.php';
    require app_path . 'include/functions.php';
    require app_path . 'include/security.php';
    require app_path . 'include/database.php';
    require app_path . 'include/vote.php';
    require app_path . 'include/Schema.php';

    database::$auth = database::authConnection();
    Schema::migrate();
    echo "Registration schema ready.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Migration failed (' . get_class($e) . "). Check the auth database, configuration and privileges.\n");
    exit(1);
}
