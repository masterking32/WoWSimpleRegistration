<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 */

if (!defined('app_path')) {
    http_response_code(404);
    exit;
}

header("Content-Security-Policy: default-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'; style-src 'unsafe-inline'; img-src data:");
$title = lang($purpose === 'reset' ? 'restore_account_password' : 'two_factor_authentication_enable');
?>
<!doctype html>
<html dir="<?= lang('lang') === 'persian' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?></title>
    <style>
        body { margin: 0; font: 1rem/1.6 system-ui, sans-serif; background: #101725; color: #eef4fa; }
        main { max-width: 25rem; margin: 8vh auto; padding: 1.5rem; }
        h1 { font-size: 1.5rem; }
        input,button { width: 100%; padding: .8rem; box-sizing: border-box; margin: .25rem 0 1rem; border: 0; border-radius: .35rem; font: inherit; }
        button { background: #ffc465; color: #191d28; font-weight: bold; cursor: pointer; }
        img { display: block; max-width: 100%; margin: 1rem auto; }
        a { color: #a8d7ff; }
        .alert { color: #ffb6af; }
    </style>
</head>
<body>
<main>
    <h1><?= h($title) ?></h1>
    <?php if ($stage === 'invalid'): ?>
        <p role="alert"><?= h(lang('invalid_link')) ?></p>
    <?php elseif ($stage === 'done'): ?>
        <p role="status"><?= h(lang($purpose === 'reset' ? 'password_changed' : 'factor_enabled')) ?></p>
    <?php else: ?>
        <?php error_msg(); ?>
        <form method="post" action="?action=<?= h($purpose) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="flow" value="<?= h($_SESSION['action']['nonce']) ?>">
            <input type="hidden" name="stage" value="<?= h($stage) ?>">
            <?php if ($stage === 'reset'): ?>
                <label><?= h(lang('password')) ?><input name="password" type="password" autocomplete="new-password" required></label>
                <label><?= h(lang('retype_password')) ?><input name="repassword" type="password" autocomplete="new-password" required></label>
            <?php elseif ($stage === 'authenticate'): ?>
                <label><?= h(lang('password')) ?><input name="old_password" type="password" autocomplete="current-password" required></label>
            <?php else: ?>
                <img alt="<?= h($title) ?>" src="data:image/png;base64,<?= h($_SESSION['action']['image']) ?>">
                <label><?= h(lang('otp_instructions')) ?><input name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required></label>
            <?php endif; ?>
            <button type="submit"><?= h($title) ?></button>
        </form>
    <?php endif; ?>
    <a href="./index.php"><?= h(lang('home')) ?></a>
</main>
</body>
</html>
