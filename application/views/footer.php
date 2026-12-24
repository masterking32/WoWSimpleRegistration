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
<footer>
    <div class="page-width">
        <span dir="ltr">Developed by <a href="https://masterking32.com">MasterkinG32.CoM</a></span>
        <span dir="ltr">Load <?= h((new SebastianBergmann\Timer\ResourceUsageFormatter)->resourceUsageSinceStartOfRequest()) ?></span>
    </div>
</footer>
</body>
</html>
