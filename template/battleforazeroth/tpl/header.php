<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 11/26/2018 - 8:36 PM
 */
?>

<!DOCTYPE html>
<html lang="<?= h($page->lang) ?>" dir="<?= h($page->direction) ?>">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="MasterkinG32.CoM"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="description" content="<?php echo h(get_config("page_title")); ?>">
    <meta name="description" content="<?php echo h(get_config("page_title")); ?>">
    <title><?php echo h(get_config("page_title")); ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="img/favicon.ico" rel="shortcut icon"/>

    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/google-fonts.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/flaticon.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/magnific-popup.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/owl.carousel.css"/>
    <link rel="stylesheet" href="<?= h($page->assets) ?>/css/bfa-style.css"/>

    <!--[if lt IE 9]>
    <script src="<?= h($page->assets) ?>/js/html5shiv.min.js"></script>
    <script src="<?= h($page->assets) ?>/js/respond.min.js"></script>
    <![endif]-->

    <?php echo getCaptchaJS(); ?>

    <?php echo(!empty(lang('custom_css')) ? '<style>' . lang('custom_css') . '</style>' : ''); ?>
    <?php echo(!empty(lang('tpl_battleforazeroth_custom_css')) ? '<style>' . lang('tpl_battleforazeroth_custom_css') . '</style>' : ''); ?>

    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css">
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js"></script>
</head>
<body class="wsr-<?= h($page->theme) ?>">
<div id="preloder">
    <div class="loader">
        <img src="<?= h($page->assets) ?>/img/logo.png" alt="">
        <h2>Loading ...</h2>
    </div>
</div>

<div class="hero-section">
    <div class="hero-content">
        <div class="hero-center">
            <img src="<?= h($page->assets) ?>/img/bfa-logo.png" alt="">
        </div>
    </div>
    <div id="hero-slider" class="owl-carousel">
        <div class="item  hero-item" data-bg="<?= h($page->assets) ?>/img/01.jpg"></div>
        <div class="item  hero-item" data-bg="<?= h($page->assets) ?>/img/02.jpg"></div>
    </div>
</div>
