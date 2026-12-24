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
    <link rel="stylesheet"
          href="<?= h($page->assets) ?>/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="<?= h($page->assets) ?>/css/bootsnav.css">
    <link rel="stylesheet"
          href="<?= h($page->assets) ?>/css/animate.css">
    <link rel="stylesheet"
          href="<?= h($page->assets) ?>/css/style.css">
    <script src="<?= h($page->assets) ?>/js/jquery-3.3.1.min.js"></script>
    <script src="<?= h($page->assets) ?>/js/bootstrap.min.js"></script>
    <script src="<?= h($page->assets) ?>/js/bootsnav.js"></script>
    <script src="<?= h($page->assets) ?>/js/popper.min.js"></script>
    <?php echo getCaptchaJS(); ?>

    <?php echo(!empty(lang('custom_css')) ? '<style>' . lang('custom_css') . '</style>' : ''); ?>
    <?php echo(!empty(lang('tpl_kaelthas_custom_css')) ? '<style>' . lang('tpl_kaelthas_custom_css') . '</style>' : ''); ?>
    <script defer src="<?= h(get_config('baseurl')) ?>/template/navigation.js"></script>
    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css">
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js"></script>
</head>
<body class="wsr-<?= h($page->theme) ?>">
<video autoplay muted loop id="myVideo">
    <source src="<?= h($page->assets) ?>/video.mp4"
            type="video/mp4">
</video>
<div class="content1">
    <div class="container">
        <nav class="navbar navbar-default brand-center bootsnav">
            <div class="container">

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu"
                            aria-label="<?= h(lang('menu')) ?>" aria-controls="navbar-menu" aria-expanded="false">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#brand"><img
                                src="<?= h($page->assets) ?>/images/wow-logo.png"
                                class="logo" alt=""></a>
                </div>
                <!-- End Header Navigation -->
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav" data-in="fadeInDown" data-out="fadeOutUp">
                        <li><a href="./index.php"><?php elang('home'); ?></a></li>
                        <li><a href="#register" data-tab-target="register"><?php elang('register'); ?></a></li>
                        <li><a href="#howtoconnect" data-tab-target="howtoconnect"><?php elang('how_to_connect'); ?></a></li>
                        <?php if ($page->showOnline) { ?>
                            <li><a href="#serverstatus" data-tab-target="serverstatus"><?php elang('server_status'); ?></a></li>
                        <?php }
                        if ($page->showRankings) { ?>
                            <li><a href="#topplayers" data-tab-target="topplayers"><?php elang('top_players'); ?></a></li>
                        <?php } ?>
                        <li><a href="#contact" data-tab-target="contact"><?php elang('contact'); ?></a></li>
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div>
        </nav>
