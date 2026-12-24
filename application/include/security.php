<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function web_url(string $url): string
{
    if (
        !filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower(parse_url($url, PHP_URL_SCHEME)), ['https', 'http'], true)
        || parse_url($url, PHP_URL_USER) !== null || str_contains($url, '\\')
    ) {
        return '';
    }
    return $url;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

final class Security
{
    public const TTL = 900;

    public static function sendPlatformHeaders(): void
    {
        header_remove('X-Powered-By');
        header('X-Powered-Framework: MasterkinG-Framework');
        header('X-Powered-CMS: MasterkinG-CMS');
    }

    public static function cookieOptions(): array
    {
        $base = parse_url(get_config('baseurl'));
        return [
            'path' => rtrim($base['path'] ?? '', '/') . '/',
            'secure' => strtolower($base['scheme'] ?? '') === 'https' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ];
    }

    public static function start(): void
    {
        $base = get_config('baseurl');
        if (!is_string($base) || !web_url($base) || strpbrk($base, '?#;') !== false) {
            throw new RuntimeException('Invalid base URL');
        }
        // if (strtolower(parse_url($base, PHP_URL_SCHEME)) !== 'https' && !local_service(trim(parse_url($base, PHP_URL_HOST), '[]'))) {
        //     throw new RuntimeException('HTTPS required outside localhost');
        // }
        session_name('WSRSESSID');
        session_set_cookie_params(self::cookieOptions());
        session_start(['use_only_cookies' => 1, 'use_strict_mode' => 1, 'use_trans_sid' => 0]);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new RuntimeException('Session unavailable');
        }
        self::sendPlatformHeaders();
        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        $scripts = match ((int) get_config('captcha_type')) {
            1 => ' https://hcaptcha.com https://*.hcaptcha.com',
            2 => ' https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/',
            3 => ' https://challenges.cloudflare.com',
            default => '',
        };
        $destinations = '';
        if (get_config('vote_system')) {
            foreach ((array) get_config('vote_sites') as $site) {
                $url = web_url($site['site_url'] ?? '');
                if (preg_match('~\Ahttps?://[a-z0-9.-]+(?::\d+)?(?=/|$|\?)~i', $url, $origin)) {
                    $destinations .= ' ' . $origin[0];
                }
            }
        }
        header("Content-Security-Policy: base-uri 'none'; frame-ancestors 'none'; object-src 'none'; "
            . "form-action 'self'$destinations; script-src 'self'$scripts");
        if (isset($_SESSION['action']) && $_SESSION['action']['expires'] <= time()) {
            unset($_SESSION['action']);
        }
    }

    public static function rotate(): void
    {
        unset($_SESSION['csrf'], $_SESSION['captcha'], $_SESSION['action']);
        if (session_status() === PHP_SESSION_ACTIVE && !session_regenerate_id(true)) {
            throw new RuntimeException('Session renewal failed');
        }
    }

    public static function validPost(array $post): bool
    {
        if (empty($_SESSION['csrf']) || !is_string($post['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $post['csrf'])) {
            return false;
        }
        foreach ($post as $value) {
            if (!is_string($value) || strlen($value) > 8192 || preg_match('/[\x00-\x1f\x7f]/', $value)) {
                return false;
            }
        }
        return count($post) <= 16;
    }

    // Existing installations can also import security.sql using a separate migration account.
    public static function prepare(): void
    {
        $db = database::$auth;
        try {
            $db->executeQuery('SELECT 1 FROM wsr_limits, wsr_tokens WHERE 1 = 0')->free();
        } catch (TableNotFoundException) {
            foreach (explode(';', trim(file_get_contents(app_path . 'security.sql'), "; \r\n")) as $ddl) {
                $db->executeStatement($ddl);
            }
        }
        if (random_int(1, 100) === 1) {
            $db->executeStatement('DELETE FROM wsr_limits WHERE expires_at <= ?', [time()]);
            $db->executeStatement('DELETE FROM wsr_tokens WHERE expires_at <= ?', [time()]);
        }
    }

    // The primary key serializes concurrent first requests. Never store raw IPs or identifiers.
    public static function allow(string $scope, string $subject, int $limit, int $seconds = self::TTL): bool
    {
        $db = database::$auth;
        $window = intdiv(time(), $seconds);
        $bucket = hash('sha256', $scope . ':' . $window . ':' . strtoupper($subject));
        $sql = 'UPDATE wsr_limits SET hits = hits + 1 WHERE bucket = ? AND hits < ?';
        if ($db->executeStatement($sql, [$bucket, $limit]) === 1) {
            return true;
        }
        try {
            $db->insert('wsr_limits', ['bucket' => $bucket, 'hits' => 1, 'expires_at' => ($window + 1) * $seconds]);
            return true;
        } catch (UniqueConstraintViolationException) {
            return $db->executeStatement($sql, [$bucket, $limit]) === 1;
        }
    }

    public static function accept(string $action): bool
    {
        if (!self::validPost($_POST)) {
            http_response_code(403);
            return false;
        }
        self::prepare();
        $identity = match ($action) {
            'vote' => $_POST['account'] ?? '',
            'register' => $_POST['email'] ?? '',
            'changepass', 'etfa', 'restorepassword' => $_POST[get_config('battlenet_support') ? 'email' : 'username'] ?? '',
            default => '',
        };
        $max = match ($action) {
            'register', 'etfa', 'restorepassword' => 5,
            'changepass' => 10,
            default => 30,
        };
        if (
            !self::allow('ip:' . $action, getIP(), $max)
            || ($identity !== '' && !self::allow('user:' . $action, $identity, $max))
        ) {
            http_response_code(429);
            header('Retry-After: ' . (self::TTL - time() % self::TTL));
            return false;
        }
        return true;
    }
}
