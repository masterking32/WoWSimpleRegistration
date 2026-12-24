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

$patch = web_url((string) get_config('patch_location'));
?>
<ol class="steps">
    <li><a href="#nav-register" data-panel="register"><?php elang('create_account'); ?></a></li>
    <?php if ($version || $patch): ?>
        <li>
            <?php if ($version): ?>
                <?php elang('game_version'); ?> <bdi dir="ltr"><?= h($version) ?></bdi>
            <?php endif; ?>
            <?php if ($patch): ?>
                <a href="<?= h($patch) ?>" rel="noopener noreferrer"><?php elang('server_patch'); ?> <?= $portalIcon('download') ?></a>
            <?php endif; ?>
        </li>
    <?php endif; ?>
    <?php if ($address): ?>
        <li><?php elang('create_account_tip3'); ?></li>
        <li>
            <?php elang('change_server_address'); ?> <bdi dir="ltr">realmlist.wtf</bdi>
            <div class="command">
                <code dir="ltr">set realmlist <?= h($address) ?></code>
                <button type="button" class="copy" data-copy="set realmlist <?= h($address) ?>" hidden>
                    <?= $portalIcon('copy') ?> <?php elang('copy'); ?>
                </button>
            </div>
        </li>
    <?php endif; ?>
</ol>
