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
<ol class="steps">
    <?php foreach ($rules as $rule): ?>
        <li><?= h($rule) ?></li>
    <?php endforeach; ?>
</ol>
