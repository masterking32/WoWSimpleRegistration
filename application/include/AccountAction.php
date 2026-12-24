<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use PragmaRX\Google2FA\Google2FA;

final class AccountAction
{
    private static function binding(array $account, string $purpose): ?string
    {
        $linked = get_config('battlenet_support') ? user::linkedAccount($account) : [];
        if ($linked === false || !filter_var($account['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            return null;
        }
        if ($purpose === 'reset') {
            if (get_config('soap_for_register') && ($linked || !get_config('soap_cp_command'))) {
                return null;
            }
        } elseif ($purpose === 'enroll' && get_config('2fa_support')) {
            $fields = ['totp_secret', 'token_key', 'authenticator', 'totp_key'];
            if (get_config('server_core') == 5) {
                $fields[] = 'token';
            }
            foreach ($fields as $field) {
                if (!empty($account[$field]) || !empty($linked[$field])) {
                    return null;
                }
            }
        } else {
            return null;
        }

        // A change of credentials, email, linked account or backend invalidates pending links.
        $parts = [$account['username'], $account['email'], $linked['id'] ?? null, $linked['srp_version'] ?? null, (bool) get_config('soap_for_register')];
        foreach (['sha_pass_hash', get_core_config('salt_field'), get_core_config('verifier_field')] as $field) {
            $parts[] = $account[$field] ?? null;
            $parts[] = $linked[$field] ?? null;
        }
        return hash('sha256', serialize($parts));
    }

    public static function issue(array $account, string $purpose): ?string
    {
        $binding = self::binding($account, $purpose);
        if ($binding === null) {
            return null;
        }
        $token = bin2hex(random_bytes(32));
        $row = [
            'digest' => hash('sha256', $token),
            'account_id' => $account['id'],
            'purpose' => $purpose,
            'binding' => $binding,
            'expires_at' => time() + Security::TTL,
        ];
        database::$auth->transactional(function ($db) use ($row) {
            $db->delete('wsr_tokens', ['account_id' => $row['account_id'], 'purpose' => $row['purpose']]);
            $db->insert('wsr_tokens', $row);
        });
        return $token;
    }

    public static function request(string $purpose): void
    {
        if (!captcha_validation()) {
            return;
        }
        $bnet = (bool) get_config('battlenet_support');
        $account = user::findAccount($_POST[$bnet ? 'email' : 'username'] ?? '', $bnet);
        success_msg(lang('request_received'));
        if (!$account || ($purpose === 'enroll' && strcasecmp($_POST['email'] ?? '', $account['email'] ?? '') !== 0)) {
            return;
        }

        $token = self::issue($account, $purpose);
        if ($token === null) {
            return;
        }
        $url = rtrim(get_config('baseurl'), '/') . '/index.php?action=' . $purpose . '&token=' . $token;
        $subject = lang($purpose === 'reset' ? 'restore_account_password' : 'two_factor_authentication_enable');
        $message = '<p>' . h(lang('link_instructions')) . '</p><p><a href="' . h($url) . '">' . h($subject) . '</a></p>';
        if (!send_phpmailer($account['email'], $subject, $message)) {
            database::$auth->delete('wsr_tokens', ['digest' => hash('sha256', $token)]);
        }
    }

    // GET only establishes a short-lived session. Link previews cannot change an account.
    public static function open(string $purpose, string $token): bool
    {
        if (!in_array($purpose, ['reset', 'enroll'], true) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return false;
        }
        $digest = hash('sha256', $token);
        try {
            $expires = database::$auth->fetchOne(
                'SELECT expires_at FROM wsr_tokens WHERE digest = ? AND purpose = ? AND expires_at > ?',
                [$digest, $purpose, time()]
            );
        } catch (TableNotFoundException) {
            return false;
        }
        if (!$expires) {
            return false;
        }
        Security::rotate();
        $_SESSION['action'] = [
            'purpose' => $purpose, 'digest' => $digest, 'expires' => (int) $expires, 'nonce' => bin2hex(random_bytes(16)),
        ];
        return true;
    }

    private static function account(array $flow, bool $lock = false): array|false
    {
        $db = database::$auth;
        $bnet = get_config('battlenet_support');
        $sql = 'SELECT a.*, t.binding AS action_binding' . ($bnet ? ', b.email AS linked_email' : '')
            . ' FROM wsr_tokens t JOIN account a ON a.id = t.account_id'
            . ($bnet ? ' JOIN battlenet_accounts b ON b.id = a.battlenet_account' : '')
            . ' WHERE t.digest = ? AND t.purpose = ? AND t.expires_at > ?';
        if ($lock && $db->getDatabasePlatform() instanceof AbstractMySQLPlatform) {
            $sql .= ' FOR UPDATE';
        }
        $account = $db->fetchAssociative($sql, [$flow['digest'], $flow['purpose'], time()]);
        if ($account && $bnet) {
            $account['email'] = $account['linked_email'];
        }
        $binding = $account ? self::binding($account, $flow['purpose']) : null;
        return $binding !== null && hash_equals($account['action_binding'], $binding) ? $account : false;
    }

    public static function page(string $purpose): string
    {
        $flow = $_SESSION['action'] ?? null;
        if (!$flow || $flow['purpose'] !== $purpose || $flow['expires'] <= time() || !($account = self::account($flow))) {
            unset($_SESSION['action']);
            return 'invalid';
        }
        $stage = $purpose === 'reset' ? 'reset' : (isset($flow['secret']) ? 'verify' : 'authenticate');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return $stage;
        }
        if (!Security::validPost($_POST) || !hash_equals($flow['nonce'], $_POST['flow'] ?? '') || ($_POST['stage'] ?? '') !== $stage) {
            http_response_code(403);
            return 'invalid';
        }
        if (!Security::allow('confirm:ip', getIP(), 20) || !Security::allow('confirm:token', $flow['digest'], 8)) {
            http_response_code(429);
            return 'invalid';
        }
        if ($stage === 'authenticate') {
            if (!user::passwordMatches($account, $_POST['old_password'] ?? '')) {
                error_msg(lang('old_password_not_valid'));
                return $stage;
            }
            [$secret, $png] = create_2fa_enrollment($account['username']);
            $_SESSION['action']['secret'] = $secret;
            $_SESSION['action']['image'] = base64_encode($png);
            return 'verify';
        }
        if ($stage === 'verify') {
            $code = $_POST['otp'] ?? '';
            if (!preg_match('/\A[0-9]{6}\z/', $code) || !(new Google2FA())->verifyKey($flow['secret'], $code, 1)) {
                error_msg(lang('error_try_again'));
                return $stage;
            }
        } elseif (!user::validPassword($_POST['password'] ?? '', $_POST['repassword'] ?? '')) {
            return $stage;
        }

        // Claim and update in one transaction. Only the winner may call an external service.
        $local = $purpose === 'reset' && !get_config('soap_for_register');
        $claimed = database::$auth->transactional(function ($db) use ($flow, $local) {
            $current = self::account($flow, true);
            if (!$current || $db->executeStatement(
                'DELETE FROM wsr_tokens WHERE digest = ? AND purpose = ? AND expires_at > ?',
                [$flow['digest'], $flow['purpose'], time()]
            ) !== 1) {
                return false;
            }
            if ($local) {
                user::writePassword($current, $_POST['password']);
            } elseif ($flow['purpose'] === 'reset') {
                $db->delete('wsr_tokens', ['account_id' => $current['id']]);
            }
            return true;
        });
        Security::rotate();
        if (!$claimed) {
            return 'invalid';
        }
        if (!$local) {
            $args = ['{USERNAME}' => $account['username']];
            if ($purpose === 'enroll') {
                $ok = soap_command('soap_2e_command', $args + ['{SECRET}' => $flow['secret']]);
            } else {
                $ok = soap_command('soap_cp_command', $args + ['{PASSWORD}' => $_POST['password']]);
            }
            if (!$ok) {
                return 'invalid';
            }
        }
        return 'done';
    }
}
