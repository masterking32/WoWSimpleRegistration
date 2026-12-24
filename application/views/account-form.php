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
$form = $page->forms[$action];
$register = $action === 'register';
$custom = $register && $page->theme === 'battleforazeroth';
$button = $register ? (str_ends_with($page->theme, 'advance') ? 'btn-success' : 'btn-danger') : 'btn-primary';
?>
<form class="wsr-form<?= $custom ? ' form-class' : '' ?>" id="wsr-<?= h($action) ?>"
      action="<?= h($page->baseUrl) ?>/index.php" method="post" aria-label="<?= h(lang($form['label'])) ?>">
    <?= csrf_field() ?>
    <?php if ($action === $page->feedbackForm && $page->error !== ''): ?>
        <p class="alert alert-danger" role="alert" tabindex="-1"><?= h($page->error) ?></p>
    <?php elseif ($register && $page->success !== ''): ?>
        <p class="alert alert-success" role="status" tabindex="-1"><?= h($page->success) ?></p>
    <?php endif; ?>
    <?php if ($action === 'etfa'): ?>
        <p>
            <?php elang('two_factor_authentication_tip1'); ?>
            <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2" target="_blank" rel="noopener noreferrer">Google Play</a>
            · <a href="https://apps.apple.com/app/google-authenticator/id388497605" target="_blank" rel="noopener noreferrer">App Store</a>
        </p>
    <?php endif; ?>
    <?php foreach ($form['fields'] as $field):
        $name = $action === 'vote' ? 'account' : $field;
        $id = 'wsr-' . $action . '-' . $name;
        $label = $field === 'repassword' ? 'retype_password' : $field;
        $password = in_array($field, ['old_password', 'password', 'repassword'], true);
        $type = $password ? 'password' : ($field === 'email' ? 'email' : 'text');
        $autocomplete = match ($field) {
            'old_password' => 'current-password',
            'password', 'repassword' => 'new-password',
            default => $field,
        };
        ?>
        <div class="wsr-field">
            <label for="<?= h($id) ?>"><?php elang($label); ?></label>
            <input id="<?= h($id) ?>" class="form-control" type="<?= $type ?>" name="<?= h($name) ?>"
                   dir="ltr" autocomplete="<?= h($autocomplete) ?>" required
                   <?php if (!$password): ?>
                       value="<?= h($action === $page->feedbackForm ? ($page->values[$name] ?? '') : '') ?>" autocapitalize="none" spellcheck="false"
                   <?php endif; ?>
                   <?php if ($field === 'username'): ?>
                       pattern="<?= h(user::USERNAME_PATTERN) ?>" minlength="2" maxlength="16"
                   <?php elseif ($autocomplete === 'new-password'): ?>
                       minlength="<?= user::MIN_PASSWORD_LENGTH ?>" maxlength="<?= user::passwordByteLimit() ?>"
                       aria-describedby="wsr-<?= h($action) ?>-limits"
                   <?php endif; ?>>
            <?php if ($field === 'password'): ?>
                <small id="wsr-<?= h($action) ?>-limits"><?= h(sprintf(lang('passwords_length'), user::passwordByteLimit())) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php if ($action === 'vote'): ?>
        <div class="wsr-actions">
            <?php foreach ($page->sites as $index => $site): ?>
                <button class="wsr-vote" type="submit" name="siteid" value="<?= $index + 1 ?>">
                    <img src="<?= h($site['image']) ?>" alt="<?= h(lang('vote') . ' · ' . parse_url($site['site_url'], PHP_URL_HOST)) ?>">
                </button>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <?= GetCaptchaHTML(!$custom, 'wsr-' . $action . '-captcha') ?>
        <input type="hidden" name="submit" value="<?= h($action) ?>">
        <div class="wsr-actions">
            <button type="submit" class="<?= $custom ? 'site-btn' : 'btn ' . $button ?>">
                <?php elang($action === 'etfa' ? 'two_factor_authentication_enable' : $form['label']); ?>
            </button>
        </div>
    <?php endif; ?>
</form>
