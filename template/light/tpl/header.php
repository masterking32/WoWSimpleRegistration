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
          href="<?= h($page->assets) ?>/css/style.css">
    <script src="<?= h($page->assets) ?>/js/jquery-3.3.1.min.js"></script>
    <script src="<?= h($page->assets) ?>/js/bootstrap.min.js"></script>
    <script src="<?= h($page->assets) ?>/js/popper.min.js"></script>
    <?php echo getCaptchaJS(); ?>

    <?php echo(!empty(lang('custom_css')) ? '<style>' . lang('custom_css') . '</style>' : ''); ?>
    <?php echo(!empty(lang('tpl_light_custom_css')) ? '<style>' . lang('tpl_light_custom_css') . '</style>' : ''); ?>
    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css">
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js"></script>
</head>
<body class="wsr-<?= h($page->theme) ?>">
<div class="container">
