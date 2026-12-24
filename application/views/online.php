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
    <p class="wsr-realm">
        <strong><?= h($realm['name']) ?></strong>
        <small><?php elang('online_players_msg1'); ?> <?= $realm['count'] ?></small>
    </p>
    <?php
    $title = $realm['name'] . ' · ' . lang('online_players');
    $columns = ['name', 'race', 'class', 'level'];
    $rows = $realm['players'];
    require __DIR__ . '/table.php';
    ?>
    <hr>
<?php endforeach; ?>
