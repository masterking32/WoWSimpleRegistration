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
<ol class="steps">
    <?php foreach ($rules as $rule): ?>
        <li><?= h($rule) ?></li>
    <?php endforeach; ?>
</ol>
