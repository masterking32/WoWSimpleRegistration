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
<!DOCTYPE html>
<html lang="<?= h($page->lang) ?>" dir="<?= h($page->direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8fc">
    <title><?= h(get_config('page_title')) ?></title>
    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css">
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/style.css">
    <?php foreach (['custom_css', 'tpl_light_custom_css'] as $style): ?>
        <?php if (lang($style) !== ''): ?><style><?= lang($style) ?></style><?php endif; ?>
    <?php endforeach; ?>
    <?= getCaptchaJS() ?>
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js"></script>
    <script defer src="<?= h($page->assets) ?>/js/light.js"></script>
</head>
<body class="wsr-light" data-show="<?= h(lang('show_password')) ?>" data-hide="<?= h(lang('hide_password')) ?>"
      data-copied="<?= h(lang('copied')) ?>" data-copy-error="<?= h(lang('copy_error')) ?>">
<?php require __DIR__ . '/icons.php'; ?>
<header class="masthead">
    <div class="page-width masthead-inner">
        <a class="brand" href="<?= h($page->baseUrl) ?>/index.php">
            <img src="<?= h($page->assets) ?>/images/wow-logo.png" alt="<?= h(get_config('page_title')) ?>">
        </a>
        <nav id="nav-tab" role="tablist" aria-label="<?= h(lang('menu')) ?>">
            <?php foreach ($tabs as $tab => [$label, $symbol]): ?>
                <a id="nav-<?= $tab ?>-tab" role="tab" href="#nav-<?= $tab ?>" aria-controls="nav-<?= $tab ?>"
                   aria-selected="<?= $tab === 'register' ? 'true' : 'false' ?>">
                    <?= $lightIcon($symbol) ?> <?php elang($label); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if ($page->languages): ?>
            <button type="button" id="nav-language" data-toggle="modal" data-target="#lang-modal"
                    aria-haspopup="dialog" aria-controls="lang-modal">
                <?= $lightIcon('globe') ?>
                <span><?= h($page->languages[$page->locale] ?? lang('language_btn')) ?></span>
                <?= $lightIcon('down') ?>
            </button>
        <?php endif; ?>
        <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="nav-tab"
                aria-label="<?= h(lang('menu')) ?>"><?= $lightIcon('menu') ?></button>
    </div>
</header>
