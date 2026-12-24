<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 11/26/2018 - 8:36 PM
 */

if (!defined('app_path')) {
    http_response_code(404);
    exit;
}
?>
<div class="contacts">
    <?php if ($contactEmail): ?>
        <a href="mailto:<?= h($contactEmail) ?>"><?= $lightIcon('mail') ?> <bdi><?= h($contactEmail) ?></bdi></a>
    <?php endif; ?>
    <?php if ($discord): ?>
        <a href="<?= h($discord) ?>" rel="noopener noreferrer" target="_blank"><?= $lightIcon('chat') ?> Discord</a>
    <?php endif; ?>
</div>
