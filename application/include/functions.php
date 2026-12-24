<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;
use PragmaRX\Google2FA\Google2FA;

$error_error = "";
$success_msg = "";

function getIP(): string
{
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!filter_var($remote, FILTER_VALIDATE_IP)) {
        return '0.0.0.0';
    }
    // Only accept the address appended by an explicitly trusted proxy.
    if (in_array($remote, (array) get_config('trusted_proxies'), true)) {
        $chain = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '');
        $address = trim(end($chain));
        if (filter_var($address, FILTER_VALIDATE_IP)) {
            return inet_ntop(inet_pton($address));
        }
    }
    return inet_ntop(inet_pton($remote));
}

function get_config($name)
{
    global $config;
    if (!empty($name)) {
        if (isset($config[$name])) {
            return $config[$name];
        }
    }
    return false;
}

function get_core_config($name)
{
    global $core_config;
    if (!empty($name)) {
        if (isset($core_config[$name])) {
            return $core_config[$name];
        }
    }
    return false;
}

function error_msg($input = false)
{
    global $error_error;
    if (!empty($error_error)) {
        echo '<p class="alert alert-danger">' . h($error_error) . '</p>';
    } elseif (!empty($input)) {
        $error_error = $input;
    }
}

function success_msg($input = false)
{
    global $success_msg;
    if (!empty($success_msg)) {
        echo '<p class="alert alert-success">' . h($success_msg) . '</p>';
    } elseif (!empty($input)) {
        $success_msg = $input;
    }
}

function GetRaceID($race)
{
    switch ($race) {
        case "HUMAN":
            return 1;
        case "ORC":
            return 2;
        case "DWARF":
            return 3;
        case "NIGHTELF":
            return 4;
        case "SCOURGE":
            return 5;
        case "TAUREN":
            return 6;
        case "GNOME":
            return 7;
        case "TROLL":
            return 8;
        case "BLOODELF":
            return 10;
        case "DRAENEI":
            return 11;
        default:
            exit("error");
    }
}

function GetClassID($class)
{
    switch ($class) {
        case "WARRIOR":
            return 1;
        case "PALADIN":
            return 2;
        case "HUNTER":
            return 3;
        case "ROGUE":
            return 4;
        case "PRIEST":
            return 5;
        case "DEATHKNIGHT":
            return 6;
        case "SHAMAN":
            return 7;
        case "MAGE":
            return 8;
        case "WARLOCK":
            return 9;
        case "DRUID":
            return 11;
        default:
            exit("<br>YOUR CHARACTER CLASS IS NOT BLIZZLIKE FOR 3.3.5a<br>");
    }
}

function get_human_time_from_sec($seconds)
{
    $interval = new DateInterval("PT{$seconds}S");
    $now = new DateTimeImmutable('now', new DateTimeZone('utc'));
    return $now->diff($now->add($interval))->format('%a:%h:%i');
}

function create_2fa_enrollment(string $account): array
{
    $authenticator = new Google2FA();
    // Keep the 16-character Base32 format expected by existing SOAP commands.
    $secret = $authenticator->generateSecretKey(16);
    $uri = $authenticator->getQRCodeUrl(get_config('page_title'), $account, $secret);
    $png = (new Writer(new GDLibRenderer(256)))->writeString($uri);

    return [$secret, $png];
}

function local_service(string $host): bool
{
    return in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true);
}

function send_phpmailer(string $email, string $subject, string $message): bool
{
    $host = (string) get_config('smtp_host');
    $secure = strtolower((string) get_config('smtp_secure'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || (!local_service($host) && !in_array($secure, ['ssl', 'tls'], true))) {
        return false;
    }
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Timeout = 10;
        $mail->Host = $host;
        $mail->SMTPAuth = (bool) get_config('smtp_auth');
        $mail->Username = get_config('smtp_user');
        $mail->Password = get_config('smtp_pass');
        $mail->SMTPSecure = $secure;
        $mail->Port = (int) get_config('smtp_port');
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(get_config('smtp_mail'));
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        return $mail->send();
    } catch (MailException) {
        error_log('Account notification delivery failed.');
        return false;
    }
}

function soap_command(string $setting, array $values): bool
{
    $template = get_config($setting);
    if (!$template || strpbrk($template, "\r\n") !== false) {
        return false;
    }
    $required = match ($setting) {
        'soap_ca_command', 'soap_cp_command' => '{PASSWORD}',
        'soap_2e_command' => '{SECRET}',
        'soap_asa_command' => '{EXPANSION}',
        default => null,
    };
    if (!$required || !isset($values['{USERNAME}'], $values[$required])
        || !str_contains($template, '{USERNAME}') || !str_contains($template, $required)) {
        return false;
    }
    foreach ($values as $value) {
        if (!preg_match('/\A[^\s\x00-\x1f\x7f"\'\\\\;|]+\z/u', (string) $value)) {
            return false;
        }
    }
    $host = (string) get_config('soap_host');
    $scheme = get_config('soap_scheme') ?: (local_service($host) ? 'http' : 'https');
    if (!in_array($scheme, ['http', 'https'], true) || ($scheme === 'http' && !local_service($host))) {
        return false;
    }
    if (!filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) && !filter_var($host, FILTER_VALIDATE_IP)) {
        return false;
    }
    if (str_contains($host, ':')) {
        $host = '[' . $host . ']';
    }
    try {
        $conn = new SoapClient(null, [
            'location' => $scheme . '://' . $host . ':' . (int) get_config('soap_port') . '/',
            'uri' => get_config('soap_uri'),
            'style' => in_array(get_config('soap_style'), [SOAP_DOCUMENT, 'SOAP_DOCUMENT'], true) ? SOAP_DOCUMENT : SOAP_RPC,
            'login' => get_config('soap_username'),
            'password' => get_config('soap_password'),
            'connection_timeout' => 5,
            'stream_context' => stream_context_create(['http' => ['timeout' => 10, 'max_redirects' => 0]]),
        ]);
        return $conn->executeCommand(new SoapParam(strtr($template, $values), 'command')) !== false;
    } catch (SoapFault) {
        error_log('Account service request failed.');
        return false;
    }
}

function captcha_validation(): bool
{
    $type = filter_var(get_config('captcha_type'), FILTER_VALIDATE_INT);
    if ($type === 0) {
        $expected = $_SESSION['captcha'] ?? '';
        unset($_SESSION['captcha']);
        $answer = $_POST['captcha'] ?? '';
        if ($expected !== '' && is_string($answer) && hash_equals(strtolower($expected), strtolower($answer))) {
            return true;
        }
        error_msg(lang($answer === '' ? 'captcha_required' : 'captcha_not_valid'));
        return false;
    }
    if ($type > 3) {
        return true;
    }

    $providers = [
        1 => ['h-captcha-response', 'https://api.hcaptcha.com/siteverify', 'hcaptcha_not_valid'],
        2 => ['g-recaptcha-response', 'https://www.google.com/recaptcha/api/siteverify', 'recaptcha_not_valid'],
        3 => ['cf-turnstile-response', 'https://challenges.cloudflare.com/turnstile/v0/siteverify', 'turnstile_not_valid'],
    ];
    if (!isset($providers[$type]) || !get_config('captcha_secret') || !get_config('captcha_key')) {
        error_msg(lang('captcha_required'));
        return false;
    }
    [$field, $url, $error] = $providers[$type];
    $answer = $_POST[$field] ?? '';
    if (!is_string($answer) || $answer === '') {
        error_msg(lang('captcha_required'));
        return false;
    }
    $params = ['secret' => get_config('captcha_secret'), 'response' => $answer, 'remoteip' => getIP()];
    if ($type === 1) {
        $params['sitekey'] = get_config('captcha_key');
    }
    $client = curl_init($url);
    curl_setopt_array($client, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($params),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $response = curl_exec($client);
    if (is_string($response) && curl_getinfo($client, CURLINFO_RESPONSE_CODE) === 200 && captcha_response_valid($type, $response)) {
        return true;
    }
    error_msg(lang($error));
    return false;
}

function captcha_response_valid(int $type, string $response): bool
{
    $data = json_decode($response, true);
    if (($data['success'] ?? false) !== true) {
        return false;
    }
    // hCaptcha checks the requested sitekey. Its hostname is informational.
    return $type === 1 || (in_array($type, [2, 3], true) && is_string($data['hostname'] ?? null)
        && strcasecmp(parse_url(get_config('baseurl'), PHP_URL_HOST), $data['hostname']) === 0);
}

function getCaptchaJS()
{
    if (!empty(get_config('captcha_type'))) {
        if (get_config('captcha_type') == 1) {
            return '<script src="https://hcaptcha.com/1/api.js?hl=' . rawurlencode(get_config('captcha_language')) . '" async defer></script><style>.h-captcha { display: inline-block;}</style>';
        } else if (get_config('captcha_type') == 2) {
            return '<script src="https://www.google.com/recaptcha/api.js?hl=' . rawurlencode(get_config('captcha_language')) . '" async defer></script><style>.g-recaptcha { display: inline-block;}</style>';
        } else if (get_config('captcha_type') == 3) {
            return '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><style>.cf-turnstile { display: inline-block;}</style>';
        }
    }

    return '';
}

function GetCaptchaHTML($bootstrap = true)
{
    if (!empty(get_config('captcha_type'))) {
        if (get_config('captcha_type') == 1) {
            return '<div class="row text-center"><div class="col-md-12 text-center"><div class="h-captcha" data-sitekey="' . h(get_config('captcha_key')) . '" style=\'margin:10px auto\'></div></div></div>';
        } else if (get_config('captcha_type') == 2) {
            return '<div class="row text-center"><div class="col-md-12 text-center"><div class="g-recaptcha" data-sitekey="' . h(get_config('captcha_key')) . '" style=\'margin:10px auto\'></div></div></div>';
        } else if (get_config('captcha_type') == 3) {
            return '<div class="row text-center"><div class="col-md-12 text-center"><div class="cf-turnstile" data-sitekey="' . h(get_config('captcha_key')) . '" style=\'margin:10px auto\'></div></div></div>';
        } else {
            return '';
        }
    }

    if(empty($bootstrap))
    {
        return '<div class="input-group"><input type="text" placeholder="' . h(lang('captcha')) . '" name="captcha"></div><p style="text-align: center;margin-top: 10px;"><img src="' . user::$captcha->inline() . '" style="border-radius: 5px;"/></p>';
    }

    return '<div class="input-group"><span class="input-group">' . h(lang('captcha')) . '</span><input type="text" class="form-control" placeholder="' . h(lang('captcha')) . '" name="captcha"></div><p style="text-align: center;margin-top: 10px;"><img src="' . user::$captcha->inline() . '" style="border-radius: 5px;"/></p>';
}

// Its from TrinityCore/account-creator
function calculateSRP6Verifier($username, $password, $salt)
{
    // algorithm constants
    $g = gmp_init(7);
    $N = gmp_init('894B645E89E1535BBDAD5B8B290650530801B18EBFBF5E8FAB3C82872A3E9BB7', 16);

    // calculate first hash
    $h1 = sha1(strtoupper($username . ':' . $password), TRUE);

    // calculate second hash
    if(get_config('server_core') == 5)
    {
        $h2 = sha1(strrev($salt) . $h1, TRUE);  // From haukw
    } else {
        $h2 = sha1($salt . $h1, TRUE);
    }

    // convert to integer (little-endian)
    $h2 = gmp_import($h2, 1, GMP_LSW_FIRST);

    // g^h2 mod N
    $verifier = gmp_powm($g, $h2, $N);

    // convert back to a byte array (little-endian)
    $verifier = gmp_export($verifier, 1, GMP_LSW_FIRST);

    // pad to 32 bytes, remember that zeros go on the end in little-endian!
    $verifier = str_pad($verifier, 32, chr(0), STR_PAD_RIGHT);

    // done!
    if(get_config('server_core') == 5)
    {
        return strrev($verifier);  // From haukw
    } else {
        return $verifier;
    }
}

function calculateSRP6VerifierBnetV1($email, $password, $salt)
{
    // algorithm constants
    $g = gmp_init(2);
    $N = gmp_init('86A7F6DEEB306CE519770FE37D556F29944132554DED0BD68205E27F3231FEF5A10108238A3150C59CAF7B0B6478691C13A6ACF5E1B5ADAFD4A943D4A21A142B800E8A55F8BFBAC700EB77A7235EE5A609E350EA9FC19F10D921C2FA832E4461B7125D38D254A0BE873DFC27858ACB3F8B9F258461E4373BC3A6C2A9634324AB', 16);

    // calculate x
    $username = strtoupper(hash('sha256', strtoupper($email)));
    $srpPassword = hash('sha256', $username . ':' . strtoupper($password), true);
    $x = gmp_import(hash('sha256', $salt . $srpPassword, true), 1, GMP_LSW_FIRST);

    // g^h2 mod N
    $verifier = gmp_powm($g, $x, $N);

    // convert back to a byte array (little-endian)
    $verifier = gmp_export($verifier, 1, GMP_LSW_FIRST);

    // The v1 verifier is 128 bytes, stored little-endian.
    $verifier = str_pad($verifier, 128, chr(0), STR_PAD_RIGHT);

    // done!
    return $verifier;
}

function calculateSRP6VerifierBnetV2($email, $password, $salt)
{
    // algorithm constants
    $g = gmp_init(2);
    $N = gmp_init('AC6BDB41324A9A9BF166DE5E1389582FAF72B6651987EE07FC3192943DB56050A37329CBB4A099ED8193E0757767A13DD52312AB4B03310DCD7F48A9DA04FD50E8083969EDB767B0CF6095179A163AB3661A05FBD5FAAAE82918A9962F0B93B855F97993EC975EEAA80D740ADBF4FF747359D041D5C33EA71D281E446B14773BCA97B43A23FB801676BD207A436C6481F1D2B9078717461A5B9D32E688F87748544523B524B0D57D5EA77A2775D2ECFA032CFBDBF52FB3786160279004E57AE6AF874E7303CE53299CCC041C7BC308D82A5698F3A8D0C38271AE35F8E9DBFBB694B5C803D89F7AE435DE236D525F54759B65E372FCD68EF20FA7111F9E4AFF73', 16);

    $srpPassword = strtoupper(hash('sha256', strtoupper($email), false)) . ":" . $password;

    // calculate x
    $xBytes = hash_pbkdf2("sha512", $srpPassword, $salt, 15000, 64, true);
    $x = gmp_import($xBytes, 1, GMP_MSW_FIRST);
    if (ord($xBytes[0]) & 0x80)
    {
        $fix = gmp_init('100000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000', 16);
        $x = gmp_sub($x, $fix);
    }
    $x = gmp_mod($x, gmp_sub($N, 1));

    // g^h2 mod N
    $verifier = gmp_powm($g, $x, $N);

    // convert back to a byte array (little-endian)
    $verifier = gmp_export($verifier, 1, GMP_LSW_FIRST);

    // pad to 256 bytes, remember that zeros go on the end in little-endian!
    $verifier = str_pad($verifier, 256, chr(0), STR_PAD_RIGHT);

    // done!
    return $verifier;
}

// Returns SRP6 parameters to register this username/password combination with
function getRegistrationData($username, $password)
{
    // generate a random salt
    $salt = random_bytes(32);

    // calculate verifier using this salt
    $verifier = calculateSRP6Verifier($username, $password, $salt);

    // done - this is what you put in the account table!
    if(get_config('server_core') == 5)
    {
        $salt = strtoupper(bin2hex($salt));             // From haukw
        $verifier = strtoupper(bin2hex($verifier));     // From haukw
    }
    
    return array($salt, $verifier);
}

function getRegistrationDataBnetV1($email, $password)
{
    // generate a random salt
    $salt = random_bytes(32);

    // calculate verifier using this salt
    $verifier = calculateSRP6VerifierBnetV1($email, $password, $salt);

    // done - this is what you put in the battlenet_accounts table!
    return array($salt, $verifier);
}

function getRegistrationDataBnetV2($email, $password)
{
    // generate a random salt
    $salt = random_bytes(32);

    // calculate verifier using this salt
    $verifier = calculateSRP6VerifierBnetV2($email, $password, $salt);

    // done - this is what you put in the battlenet_accounts table!
    return array($salt, $verifier);
}

//From TrinityCore/AOWOW
function verifySRP6($user, $pass, $salt, $verifier)
{
    if (get_config('server_core') == 5) {
        if (strlen($salt) !== 64 || !ctype_xdigit($salt)) {
            return false;
        }
        $expected = calculateSRP6Verifier($user, $pass, hex2bin($salt));
        return hash_equals(strtoupper(bin2hex($expected)), strtoupper($verifier));
    }

    return hash_equals(calculateSRP6Verifier($user, $pass, $salt), $verifier);
}

function verifySRP6BnetV1($email, $pass, $salt, $verifier)
{
    return ($verifier === calculateSRP6VerifierBnetV1($email, $pass, $salt));
}

function verifySRP6BnetV2($email, $pass, $salt, $verifier)
{
    return ($verifier === calculateSRP6VerifierBnetV2($email, $pass, $salt));
}

// Get language text
function lang($val)
{
    global $language;
    if (!empty($language[$val])) {
        return $language[$val];
    }
    return "";
}

// Echo language text
function elang($val)
{
    echo h(lang($val));
}
