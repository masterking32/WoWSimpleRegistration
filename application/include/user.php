<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

use Gregwar\Captcha\CaptchaBuilder;

class user
{
    public static $captcha;

    public static function post_handler(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['submit'] ?? (isset($_POST['siteid']) ? 'vote' : (isset($_POST['langchangever']) ? 'language' : ''));
            if (!is_string($action) || !in_array($action, ['register', 'changepass', 'restorepassword', 'etfa', 'vote', 'language'], true)) {
                http_response_code(400);
                error_msg(lang('error_try_again'));
            } elseif (!Security::accept($action)) {
                error_msg(lang('error_try_again'));
            } else {
                match ($action) {
                    'language' => self::lang_cookie_changer($_POST['langchange'] ?? ''),
                    'register' => get_config('battlenet_support') ? self::bnet_register() : self::normal_register(),
                    'changepass' => get_config('battlenet_support') ? self::bnet_changepass() : self::normal_changepass(),
                    'restorepassword' => AccountAction::request('reset'),
                    'etfa' => AccountAction::request('enroll'),
                    'vote' => vote::post_handler(),
                };
            }
        }
        if (get_config('captcha_type') == 0) {
            self::$captcha = new CaptchaBuilder();
            self::$captcha->build();
            $_SESSION['captcha'] = self::$captcha->getPhrase();
        }
    }

    private static function lang_cookie_changer(string $language): void
    {
        if (isset(get_config('supported_langs')[$language]) && preg_match('/\A[a-z-]+\z/', $language)) {
            setcookie('website_lang', $language, Security::cookieOptions());
            header('Location: ' . get_config('baseurl'), true, 303);
            exit;
        }
    }

    public static function validUsername(string $name): bool
    {
        return preg_match('/\A[a-zA-Z0-9_-]{2,16}\z/', $name) === 1;
    }

    public static function validPassword(string $password, string $confirmation): bool
    {
        $max = get_config('battlenet_support') && get_config('srp6_support') && get_config('srp6_version') == 2 ? 128 : 16;
        if ($password !== $confirmation) {
            error_msg(lang('passwords_not_equal'));
            return false;
        }
        if (strlen($password) > $max || !mb_check_encoding($password, 'UTF-8') || mb_strlen($password, 'UTF-8') < 8
            || preg_match('/[\x00-\x1f\x7f]/', $password)) {
            error_msg(sprintf(lang('passwords_length'), $max));
            return false;
        }
        return true;
    }

    public static function bnet_register(): bool
    {
        return self::register(true);
    }

    public static function normal_register(): bool
    {
        return self::register(false);
    }

    private static function register(bool $bnet): bool
    {
        if (($_POST['submit'] ?? '') !== 'register' || !captcha_validation()) {
            return false;
        }
        $email = strtoupper($_POST['email'] ?? '');
        $name = $bnet ? $email : strtoupper($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            error_msg(lang('use_valid_email'));
            return false;
        }
        if (!$bnet && !self::validUsername($name)) {
            error_msg(lang('use_valid_username'));
            return false;
        }
        if (!self::validPassword($password, $_POST['repassword'] ?? '')) {
            return false;
        }
        if ((($bnet || !get_config('multiple_email_use')) && !self::check_email_exists($email))
            || ($bnet && self::get_bnetaccount_by_email($email)) || (!$bnet && !self::check_username_exists($name))) {
            error_msg(lang('username_or_email_exists'));
            return false;
        }

        if (get_config('soap_for_register')) {
            $args = ['{USERNAME}' => $name, '{PASSWORD}' => $password, '{EMAIL}' => $email];
            if (!soap_command('soap_ca_command', $args)) {
                error_msg(lang('error_try_again'));
                return false;
            }
            if (!$bnet) {
                if (get_config('soap_asa_command')) {
                    soap_command('soap_asa_command', ['{USERNAME}' => $name, '{EXPANSION}' => get_config('expansion')]);
                }
                database::$auth->update('account', ['email' => $email], ['username' => $name]);
            }
        } else {
            try {
                database::$auth->transactional(function ($db) use ($name, $password, $email, $bnet) {
                    $account = ['email' => $email, 'expansion' => get_config('expansion')];
                    if ($bnet) {
                        $db->insert('battlenet_accounts', ['email' => $email] + self::bnetCredentials($email, $password));
                        $id = $db->lastInsertId();
                        $name = $id . '#1';
                        $account += ['battlenet_account' => $id, 'battlenet_index' => 1];
                    }
                    $db->insert('account', $account + ['username' => $name] + self::gameCredentials($name, $password));
                });
            } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException) {
                error_msg(lang('username_or_email_exists'));
                return false;
            }
        }
        success_msg(lang('account_created'));
        return true;
    }

    private static function gameCredentials(string $name, string $password): array
    {
        if (!get_config('srp6_support')) {
            return ['sha_pass_hash' => strtoupper(sha1(strtoupper($name . ':' . $password)))];
        }
        [$salt, $verifier] = getRegistrationData(strtoupper($name), substr($password, 0, 16));
        return [get_core_config('salt_field') => $salt, get_core_config('verifier_field') => $verifier];
    }

    private static function bnetCredentials(string $email, string $password): array
    {
        $version = get_config('srp6_support') ? (int) get_config('srp6_version') : 0;
        if ($version === 0) {
            $username = strtoupper(hash('sha256', strtoupper($email)));
            $hash = hash('sha256', $username . ':' . strtoupper($password), true);
            return ['sha_pass_hash' => strtoupper(bin2hex(strrev($hash)))];
        }
        [$salt, $verifier] = match ($version) {
            1 => getRegistrationDataBnetV1($email, $password),
            2 => getRegistrationDataBnetV2($email, $password),
        };
        return ['srp_version' => $version, get_core_config('salt_field') => $salt, get_core_config('verifier_field') => $verifier];
    }

    // Only operate on a linked Battle.net account. Email alone is not a foreign key.
    public static function linkedAccount(array $account): array|false
    {
        if (!get_config('battlenet_support') || empty($account['battlenet_account'])) {
            return false;
        }
        $db = database::$auth;
        $sql = 'SELECT * FROM battlenet_accounts WHERE id = ? AND email = ?';
        if ($db->isTransactionActive() && $db->getDatabasePlatform() instanceof \Doctrine\DBAL\Platforms\AbstractMySQLPlatform) {
            $sql .= ' FOR UPDATE';
        }
        return $db->fetchAssociative($sql, [$account['battlenet_account'], strtoupper($account['email'])]);
    }

    public static function passwordMatches(array $account, string $password): bool
    {
        if ($password === '' || strlen($password) > 128) {
            return false;
        }
        $salt = get_core_config('salt_field');
        $verifier = get_core_config('verifier_field');
        if (get_config('battlenet_support')) {
            $bnet = self::linkedAccount($account);
            if (!$bnet) {
                return false;
            }
            $version = get_config('srp6_support') ? (int) get_config('srp6_version') : 0;
            if ($version === 0) {
                $expected = self::bnetCredentials($account['email'], $password);
                return hash_equals($expected['sha_pass_hash'], strtoupper($bnet['sha_pass_hash'] ?? ''));
            }
            if ((int) ($bnet['srp_version'] ?? 0) !== $version || !isset($bnet[$salt], $bnet[$verifier])) {
                return false;
            }
            return match ($version) {
                1 => verifySRP6BnetV1($account['email'], $password, $bnet[$salt], $bnet[$verifier]),
                2 => verifySRP6BnetV2($account['email'], $password, $bnet[$salt], $bnet[$verifier]),
                default => false,
            };
        }
        if (!get_config('srp6_support')) {
            $expected = self::gameCredentials($account['username'], $password);
            return hash_equals($expected['sha_pass_hash'], strtoupper($account['sha_pass_hash'] ?? ''));
        }
        return isset($account[$salt], $account[$verifier])
            && verifySRP6($account['username'], $password, $account[$salt], $account[$verifier]);
    }

    public static function writePassword(array $account, string $password): void
    {
        $db = database::$auth;
        if (get_config('battlenet_support')) {
            $bnet = self::linkedAccount($account);
            if (!$bnet) {
                throw new RuntimeException('Invalid account link');
            }
            $fields = self::bnetCredentials($account['email'], $password);
            if (isset($fields['sha_pass_hash'])) {
                $fields += array_intersect_key(['sessionkey' => '', 'v' => '', 's' => ''], $bnet);
            }
            $db->update('battlenet_accounts', $fields, ['id' => $bnet['id']]);
        }
        $fields = self::gameCredentials($account['username'], $password);
        if (!get_config('srp6_support')) {
            $fields += ['sessionkey' => '', 'v' => '', 's' => ''];
        }
        $db->update('account', $fields, ['id' => $account['id']]);
        $db->delete('wsr_tokens', ['account_id' => $account['id']]);
    }

    public static function normal_changepass(): bool
    {
        return self::changePassword(false);
    }

    public static function bnet_changepass(): bool
    {
        return self::changePassword(true);
    }

    private static function changePassword(bool $bnet): bool
    {
        if (get_config('disable_changepassword') || ($_POST['submit'] ?? '') !== 'changepass'
            || !captcha_validation() || !self::validPassword($_POST['password'] ?? '', $_POST['repassword'] ?? '')) {
            return false;
        }
        $identifier = strtoupper($_POST[$bnet ? 'email' : 'username'] ?? '');
        $changed = database::$auth->transactional(function ($db) use ($bnet, $identifier) {
            $account = self::findAccount($identifier, $bnet, true);
            if (!$account || !self::passwordMatches($account, $_POST['old_password'] ?? '')) {
                return false;
            }
            self::writePassword($account, $_POST['password']);
            return true;
        });
        if (!$changed) {
            error_msg(lang('old_password_not_valid'));
            return false;
        }
        Security::rotate();
        success_msg(lang('password_changed'));
        return true;
    }

    public static function findAccount(string $identifier, bool $bnet, bool $lock = false): array|false
    {
        if ($bnet ? !filter_var($identifier, FILTER_VALIDATE_EMAIL) : !self::validUsername($identifier)) {
            return false;
        }
        $db = database::$auth;
        $column = $bnet ? 'email' : 'username';
        $sql = "SELECT * FROM account WHERE $column = ? ORDER BY id LIMIT 1";
        if ($lock && $db->getDatabasePlatform() instanceof \Doctrine\DBAL\Platforms\AbstractMySQLPlatform) {
            $sql .= ' FOR UPDATE';
        }
        return $db->fetchAssociative($sql, [strtoupper($identifier)]);
    }

    public static function check_email_exists($email)
    {
        if (!empty($email)) {
            $queryBuilder = database::$auth->createQueryBuilder();
            $queryBuilder->select('id')
                ->from('account')
                ->where('email = :email')
                ->setParameter('email', strtoupper($email));

            $statement = $queryBuilder->executeQuery();
            $datas = $statement->fetchAllAssociative();

            if (empty($datas[0])) {
                return true;
            }
        }
        return false;
    }

    public static function get_user_by_email($email)
    {
        if (!empty($email)) {
            $queryBuilder = database::$auth->createQueryBuilder();
            $queryBuilder->select('*')
                ->from('account')
                ->where('email = :email')
                ->setParameter('email', strtoupper($email));

            $statement = $queryBuilder->executeQuery();
            $datas = $statement->fetchAllAssociative();

            if (!empty($datas[0]['username'])) {
                return $datas[0];
            }
        }
        return false;
    }

    public static function get_bnetaccount_by_email($email)
    {
        if (!empty($email)) {
            $queryBuilder = database::$auth->createQueryBuilder();
            $queryBuilder->select('*')
                ->from('battlenet_accounts')
                ->where('email = :email')
                ->setParameter('email', strtoupper($email));

            $statement = $queryBuilder->executeQuery();
            $datas = $statement->fetchAllAssociative();

            if (!empty($datas[0]['email'])) {
                return $datas[0];
            }
        }
        return false;
    }

    public static function get_user_by_username($username)
    {
        if (!empty($username)) {
            $queryBuilder = database::$auth->createQueryBuilder();
            $queryBuilder->select('*')
                ->from('account')
                ->where('username = :username')
                ->setParameter('username', strtoupper($username));

            $statement = $queryBuilder->executeQuery();
            $datas = $statement->fetchAllAssociative();
            if (!empty($datas[0]['username'])) {
                return $datas[0];
            }
        }
        return false;
    }

    /**
     * @param $username
     * @return bool
     */
    public static function check_username_exists($username)
    {
        if (!empty($username)) {
            $queryBuilder = database::$auth->createQueryBuilder();
            $queryBuilder->select('id')
                ->from('account')
                ->where('username = :username')
                ->setParameter('username', strtoupper($username));

            $statement = $queryBuilder->executeQuery();
            $datas = $statement->fetchAllAssociative();

            if (empty($datas[0])) {
                return true;
            }
        }
        return false;
    }

    public static function get_online_players($realmID)
    {
        $queryBuilder = database::$chars[$realmID]->createQueryBuilder();
        $queryBuilder->select('name, race, class, gender, level')
            ->from('characters')
            ->where('online = :online')
            ->orderBy('level', 'DESC')
            ->setMaxResults(49)
            ->setParameter('online', 1);

        $statement = $queryBuilder->executeQuery();
        $datas = $statement->fetchAllAssociative();

        if (!empty($datas[0]['name'])) {
            return $datas;
        }
        return false;
    }

    public static function get_online_players_count($realmID)
    {
        $queryBuilder = database::$chars[$realmID]->createQueryBuilder();
        $queryBuilder->select('COUNT(*)')
            ->from('characters')
            ->where('online = :online')
            ->setParameter('online', 1);
        $statement = $queryBuilder->executeQuery();
        $datas = $statement->fetchOne();
        if (!empty($datas)) {
            return $datas;
        }
        return 0;
    }
}
