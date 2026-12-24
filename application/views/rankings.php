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
<?php foreach ($page->realms as $realm): ?>
    <p class="wsr-realm"><strong><?= h($realm['name']) ?></strong></p>
    <div class="wsr-actions" role="group" aria-label="<?= h($realm['name']) ?>">
        <?php foreach ($realm['boards'] as $board): ?>
            <button type="button" class="btn btn-info" data-toggle="modal"
                    data-target="#<?= h($board['id']) ?>" aria-haspopup="dialog">
                <?php elang($board['label']); ?>
            </button>
        <?php endforeach; ?>
    </div>
    <hr>
<?php endforeach; ?>
