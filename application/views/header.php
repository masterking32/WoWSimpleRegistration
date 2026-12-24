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
<!DOCTYPE html>
<html lang="<?= h($page->lang) ?>" dir="<?= h($page->direction) ?>">
<head>
    <meta charset="utf-8">
    <meta name="generator" content="<?= h(PortalPage::GENERATOR) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= h($skin['color']) ?>">
    <title><?= h(get_config('page_title')) ?></title>
    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css?v=<?= PortalPage::VERSION ?>">
    <?php if ($page->theme !== 'light'): ?>
        <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/expansion.css?v=<?= PortalPage::VERSION ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/<?= h($skin['css'] ?? 'css/style.css') ?>?v=<?= PortalPage::VERSION ?>">
    <?php foreach (['custom_css', 'tpl_' . $page->theme . '_custom_css'] as $style): ?>
        <?php if (lang($style) !== ''): ?><style><?= lang($style) ?></style><?php endif; ?>
    <?php endforeach; ?>
    <?= getCaptchaJS() ?>
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js?v=<?= PortalPage::VERSION ?>"></script>
</head>
<body class="wsr-<?= h($page->theme) ?>" data-show="<?= h(lang('show_password')) ?>" data-hide="<?= h(lang('hide_password')) ?>"
      data-copied="<?= h(lang('copied')) ?>" data-copy-error="<?= h(lang('copy_error')) ?>">
<?php require __DIR__ . '/icons.php'; ?>
<header class="masthead">
    <div class="page-width masthead-inner">
        <a class="brand" href="<?= h($page->baseUrl) ?>/index.php">
            <img src="<?= h($imageBase) ?>/<?= h($skin['logo']) ?>" alt="<?= h(get_config('page_title')) ?>">
        </a>
        <nav id="nav-tab" role="tablist" aria-label="<?= h(lang('menu')) ?>">
            <?php foreach ($tabs as $tab => [$label, $symbol]): ?>
                <a id="nav-<?= $tab ?>-tab" role="tab" href="#nav-<?= $tab ?>" aria-controls="nav-<?= $tab ?>"
                   aria-selected="<?= $tab === 'register' ? 'true' : 'false' ?>">
                    <?= $portalIcon($symbol) ?> <?php elang($label); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if ($page->languages): ?>
            <button type="button" id="nav-language" data-toggle="modal" data-target="#lang-modal"
                    aria-haspopup="dialog" aria-controls="lang-modal">
                <?= $portalIcon('globe') ?>
                <span><?= h($page->languages[$page->locale] ?? lang('language_btn')) ?></span>
                <?= $portalIcon('down') ?>
            </button>
        <?php endif; ?>
        <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="nav-tab"
                aria-label="<?= h(lang('menu')) ?>"><?= $portalIcon('menu') ?></button>
    </div>
</header>
