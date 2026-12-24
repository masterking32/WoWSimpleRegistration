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
$stacked = $page->theme === 'battleforazeroth';
?>
<div class="wsr-actions<?= $stacked ? ' wsr-stacked' : '' ?>">
    <?php foreach ($page->forms as $key => $item):
        if ($key === 'register') {
            continue;
        }
        $style = match ($key) {
            'changepass' => 'btn-primary',
            'restorepassword' => 'btn-info',
            'etfa' => 'btn-secondary btn-default',
            'vote' => 'btn-danger',
        };
        ?>
        <button type="button" class="<?= $stacked ? 'site-btn-login' : 'btn ' . $style ?>"
                data-toggle="modal" data-target="#<?= h($item['id']) ?>" aria-haspopup="dialog">
            <?php elang($item['label']); ?>
        </button>
    <?php endforeach; ?>
    <?php if ($stacked && $page->languages): ?>
        <button type="button" class="site-btn-login" data-toggle="modal" data-target="#lang-modal" aria-haspopup="dialog">
            <?php elang('change_lang_head'); ?>
        </button>
    <?php endif; ?>
</div>
