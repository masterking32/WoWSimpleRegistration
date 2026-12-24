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
<div class="contacts">
    <?php if ($contactEmail): ?>
        <a href="mailto:<?= h($contactEmail) ?>"><?= $portalIcon('mail') ?> <bdi><?= h($contactEmail) ?></bdi></a>
    <?php endif; ?>
    <?php if ($discord): ?>
        <a href="<?= h($discord) ?>" rel="noopener noreferrer" target="_blank"><?= $portalIcon('chat') ?> Discord</a>
    <?php endif; ?>
</div>
