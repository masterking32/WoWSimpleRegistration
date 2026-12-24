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
?>
<form class="wsr-form" method="post" id="wsr-language" action="<?= h($page->baseUrl) ?>/index.php">
    <?= csrf_field() ?>
    <div class="wsr-field">
        <label for="langchange"><?php elang('change_lang_form_head'); ?></label>
        <select class="form-control" id="langchange" name="langchange" required>
            <?php foreach ($page->languages as $code => $name): ?>
                <option value="<?= h($code) ?>"<?= $code === $page->locale ? ' selected' : '' ?>><?= h($name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <input type="hidden" name="langchangever" value="langchanger">
    <button type="submit" class="btn btn-primary"><?php elang('change_lang_sub'); ?></button>
</form>
