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
$native = $page->theme === 'light';
$container = $native ? 'dialog' : 'div';
?>
<?php foreach ($page->dialogs() as $action => $dialog):
    $id = $dialog['id'];
    $table = isset($dialog['columns']);
    $title = ($table ? $dialog['realm'] . ' · ' : '') . lang($dialog['label']);
    ?>
    <<?= $container ?> class="modal wsr-modal" id="<?= h($id) ?>" aria-labelledby="<?= h($id) ?>-title"
        <?= $native ? '' : 'role="dialog" aria-modal="true" tabindex="-1" aria-hidden="true"' ?>>
        <div class="modal-dialog<?= $table ? ' modal-lg' : '' ?>" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="<?= h($id) ?>-title"><?= h($title) ?></h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= h(lang('close')) ?>">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php
                    if ($table) {
                        $columns = $dialog['columns'];
                        $rows = $dialog['rows'];
                        require __DIR__ . '/table.php';
                    } elseif ($action === 'language') {
                        require __DIR__ . '/language.php';
                    } else {
                        require __DIR__ . '/account-form.php';
                    }
                    ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><?php elang('close'); ?></button>
                </div>
            </div>
        </div>
    </<?= $container ?>>
<?php endforeach; ?>
