<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/


if (PHP_SAPI !== 'cli' || !defined('app_path')) {
    http_response_code(404);
    exit;
}

function checkGenerator(Dom\HTMLDocument $doc): void
{
    $tags = $doc->querySelectorAll('head meta[name="generator"]');
    check(count($tags) === 1 && $tags[0]->getAttribute('content') === 'MasterkinG32.CoM', 'Generator metadata');
}

function checkPortal(string $html, PortalPage $page, bool $bnet): void
{
    $doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
    checkGenerator($doc);
    foreach ($doc->querySelectorAll('head link[rel="stylesheet"], head script[defer][src]') as $asset) {
        $url = $asset->getAttribute('href') ?? $asset->getAttribute('src');
        if (str_starts_with($url, $page->baseUrl . '/template/')) {
            check(str_ends_with($url, '?v=' . PortalPage::VERSION), 'Versioned theme assets');
        }
    }
    $theme = $page->theme;
    $dir = $page->locale === 'persian' ? 'rtl' : 'ltr';
    check($doc->documentElement->getAttribute('dir') === $dir && $page->lang !== 'und'
        && $doc->documentElement->getAttribute('lang') === $page->lang, "$theme document language");
    check($doc->querySelector('#langchange option[selected]')?->getAttribute('value') === $page->locale, "$theme current language");
    $playerIcons = $doc->querySelectorAll('.wsr-table img');
    check(count($playerIcons) > 0, "$theme player icons");
    foreach ($playerIcons as $image) {
        $url = $image->getAttribute('src');
        check(str_starts_with($url, $page->baseUrl . '/template/'), "$theme local player icon");
        check(is_file(base_path . substr($url, strlen($page->baseUrl) + 1)), "$theme missing player icon $url");
    }
    $ids = [];
    foreach ($doc->querySelectorAll('[id]') as $node) {
        $id = $node->getAttribute('id');
        check(!isset($ids[$id]), "$theme duplicate ID $id");
        $ids[$id] = true;
    }
    foreach ($doc->querySelectorAll('.wsr-field input, .wsr-field select') as $input) {
        $id = $input->getAttribute('id');
        $label = $doc->querySelector("label[for=\"$id\"]");
        check($input->hasAttribute('required') && $label && trim($label->textContent) !== '', "$theme label for $id");
    }
    foreach ($doc->querySelectorAll('.wsr-modal') as $modal) {
        $id = $modal->getAttribute('id');
        check(isset($ids[$modal->getAttribute('aria-labelledby')]), "$theme title for $id");
        check($doc->querySelector("[data-target=\"#$id\"]") !== null, "$theme button for $id");
    }
    foreach (['register', 'changepass', 'restorepassword', 'etfa'] as $action) {
        $form = $doc->getElementById("wsr-$action");
        check($form?->querySelector('[name="submit"]')?->getAttribute('value') === $action, "$theme submit $action");
        check(($form->querySelector('[name="username"]') === null) === $bnet, "$theme identity for $action");
        check(($form->querySelector('[name="email"]') !== null) === ($bnet || in_array($action, ['register', 'etfa'], true)), "$theme email for $action");
    }
    $passwords = $doc->querySelectorAll('input[autocomplete="new-password"]');
    check(count($passwords) === 4, "$theme password fields");
    foreach ($passwords as $input) {
        check($input->getAttribute('minlength') === '8' && $input->getAttribute('maxlength') === ($bnet ? '128' : '16'), "$theme password limits");
        check(isset($ids[$input->getAttribute('aria-describedby')]), "$theme password hint");
    }
    check($doc->querySelector('#wsr-vote [name="account"]')?->getAttribute('type') === ($bnet ? 'email' : 'text'), "$theme vote identity");
    check($doc->querySelector('#wsr-vote [name="siteid"]')?->getAttribute('value') === '1', "$theme vote submit");
    check(isset($ids['realm-1-gold']) === in_array($theme, ['advance', 'legion-advance'], true), "$theme gold rankings");
}

function checkConfirmationViews(PortalPage $page): void
{
    $session = $_SESSION;
    $_SESSION['action'] = ['nonce' => 'example', 'image' => 'encoded-image'];
    foreach (['reset' => ['reset', 'invalid', 'done'], 'enroll' => ['authenticate', 'verify', 'invalid', 'done']] as $purpose => $stages) {
        foreach ($stages as $stage) {
            ob_start();
            require app_path . 'include/confirmation.php';
            $doc = Dom\HTMLDocument::createFromString(ob_get_clean(), LIBXML_NOERROR, 'UTF-8');
            checkGenerator($doc);
            $root = $doc->documentElement;
            check($root->getAttribute('lang') === $page->lang && $root->getAttribute('dir') === $page->direction,
                "$purpose $stage language and direction");
            $form = $doc->querySelector('form');
            if ($stage === 'invalid' || $stage === 'done') {
                check(!$form && !$doc->querySelector('img'), "$purpose $stage hides form and QR");
                continue;
            }
            check($form?->getAttribute('action') === "?action=$purpose"
                && $form->querySelector('[name=csrf]')?->getAttribute('value') === $_SESSION['csrf']
                && $form->querySelector('[name=stage]')?->getAttribute('value') === $stage
                && $form->querySelector('[name=flow]')?->getAttribute('value') === 'example', "$stage form binding");
            check((bool) $form->querySelector('img') === ($stage === 'verify'), "$stage QR visibility");
            if ($stage === 'reset') {
                $inputs = $form->querySelectorAll('input[autocomplete="new-password"][aria-describedby="password-limits"]');
                check(count($inputs) === 2 && $doc->getElementById('password-limits')?->textContent
                    === sprintf(lang('passwords_length'), user::passwordByteLimit()), 'Reset password hint');
                foreach ($inputs as $input) {
                    check((int) $input->getAttribute('minlength') === user::MIN_PASSWORD_LENGTH
                        && (int) $input->getAttribute('maxlength') === user::passwordByteLimit(), 'Reset password limits');
                }
            }
        }
    }
    $_SESSION = $session;
}

function checkOptionalViews(array $templates): void
{
    global $config, $error_error;
    $original = $config;
    $config['disable_top_players'] = $config['disable_online_players'] = $config['disable_changepassword'] = true;
    $config['vote_system'] = $config['2fa_support'] = $config['realmlists'] = false;
    $config['captcha_type'] = 4;
    $error_error = 'Test <invalid>';
    $_POST = [
        'submit' => 'register', 'csrf' => $_SESSION['csrf'], 'email' => 'mail"<test>@example.org',
        'password' => 'private-password', 'captcha' => 'private-answer',
    ];
    foreach ($templates as $path) {
        $config['template'] = basename(dirname($path, 2));
        foreach ([true, false] as $enabled) {
            $config['supported_langs'] = $enabled ? $original['supported_langs'] : false;
            $page = new PortalPage();
            ob_start();
            require $path;
            $html = ob_get_clean();
            check($page->realms === [] && substr_count($html, '<form ') === ($enabled ? 3 : 2), "$path optional forms");
            foreach (['changepassword-modal', 'vote-modal', 'e2fa-modal', 'wsr-realm', 'realm-1-'] as $hidden) {
                check(!str_contains($html, $hidden), "$path should hide $hidden");
            }
            check(str_contains($html, 'id="wsr-language"') === $enabled, "$path language form independent of vote");
            check(str_contains($html, 'data-target="#lang-modal"') === $enabled, "$path language button");
            check(substr_count($html, h($_POST['email'])) === 1 && str_contains($html, h($error_error)), "$path escaped feedback");
            check(!str_contains($html, 'private-'), "$path does not echo password or CAPTCHA");
        }
    }
    $identity = $config['battlenet_support'] ? 'email' : 'username';
    $_POST['submit'] = 'restorepassword';
    $_POST['username'] = 'Example';
    $page = new PortalPage();
    check($page->feedbackForm === 'restorepassword' && $page->values === [$identity => $_POST[$identity]], 'Only retry the rejected form');
    $_POST['csrf'] = 'wrong';
    check((new PortalPage())->values === [], 'Ignore fields on invalid CSRF');
    $_POST = [];
    $config = $original;
    $error_error = '';
}
