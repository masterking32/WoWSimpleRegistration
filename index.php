<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

if (PHP_VERSION_ID < 80401) {
    http_response_code(500);
    exit('PHP 8.4.1 or later is required.');
}

ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
ob_start();
try {
    require_once __DIR__ . '/application/loader.php';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        header('Allow: GET, HEAD, POST');
        http_response_code(405);
        exit;
    }

    if (isset($_GET['action'])) {
        $purpose = $_GET['action'];
        if (!in_array($purpose, ['reset', 'enroll'], true)) {
            http_response_code(404);
            exit;
        }
        header("Content-Security-Policy: default-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'; style-src 'unsafe-inline'; img-src data:");
        if ($method === 'HEAD') {
            return;
        }
        if (isset($_GET['token'])) {
            $valid = $method === 'GET' && is_string($_GET['token']) && AccountAction::open($purpose, $_GET['token']);
            if ($valid) {
                header('Location: ./index.php?action=' . $purpose, true, 303);
                exit;
            }
            $stage = 'invalid';
        } else {
            $stage = AccountAction::page($purpose);
        }
        require app_path . 'include/confirmation.php';
    } elseif ($method !== 'HEAD') {
        // A metadata request must not replace the challenge in an open form.
        user::post_handler();
        $page = new PortalPage();
        require base_path . 'template/' . $page->theme . '/tpl/main.php';
    }
} catch (Throwable $error) {
    ob_clean();
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    $message = get_class($error) . ' in ' . basename($error->getFile()) . ':' . $error->getLine();
    error_log($message);
    echo !empty($config['debug_mode']) ? $message : 'Unable to process this request. Please try again later.';
}
