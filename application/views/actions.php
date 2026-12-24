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
<div class="wsr-actions">
    <?php foreach ($page->forms as $key => $item):
        if ($key === 'register') {
            continue;
        }
        ?>
        <button type="button" class="btn"
                data-toggle="modal" data-target="#<?= h($item['id']) ?>" aria-haspopup="dialog">
            <?php elang($item['label']); ?>
        </button>
    <?php endforeach; ?>
</div>
