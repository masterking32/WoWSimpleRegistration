<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 04/02/2020 - 6:55 PM
 */
?>
<!DOCTYPE html>
<html lang="<?= h($page->lang) ?>" dir="<?= h($page->direction) ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?php echo h(get_config("page_title")); ?></title>
    <meta content="" name="descriptison">
    <meta content="" name="keywords">
    <link href="<?= h($page->baseUrl) ?>/favicon.ICO" rel="icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/icofont/icofont.min.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/boxicons/css/boxicons.min.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/venobox/venobox.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/owl.carousel/assets/owl.carousel.min.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/vendor/aos/aos.css"
          rel="stylesheet">
    <link href="<?= h($page->assets) ?>/assets/css/style.css"
          rel="stylesheet">
    <?php echo getCaptchaJS(); ?>

    <?php echo(!empty(lang('custom_css')) ? '<style>' . lang('custom_css') . '</style>' : ''); ?>
    <?php echo(!empty(lang('tpl_advance_custom_css')) ? '<style>' . lang('tpl_advance_custom_css') . '</style>' : ''); ?>
    <link rel="stylesheet" href="<?= h($page->baseUrl) ?>/template/portal.css">
    <script defer src="<?= h($page->baseUrl) ?>/template/portal.js"></script>
</head>
<body class="wsr-<?= h($page->theme) ?>">
<?php $wallpapers = $page->wallpapers(); ?>
<section id="hero"<?php if ($wallpapers): ?>
         style="background-image: url('<?= h($wallpapers[array_rand($wallpapers)]) ?>'); background-size: cover;"<?php endif; ?>>
    <div class="hero-container">
        <a href="" class="hero-logo" data-aos="zoom-in"><img style="width: 250px; max-width: 80%;"
                                                             src="<?= h($page->assets) ?>/assets/img/logo-1.png"
                                                             alt=""></a>
        <h1 data-aos="zoom-in"
            class="text-shadow1"><?php echo lang('welcome_to') . ' ' . h(get_config("page_title")); ?></h1>
        <h2 data-aos="fade-up" class="text-shadow1"><?php elang('welcome_message'); ?></h2>
        <a data-aos="fade-up" href="#about" class="btn-get-started scrollto"><?php elang('get_started');  ?></a>
    </div>
</section>
<header id="header" class="d-flex align-items-center">
    <div class="container">
        <div class="logo d-block d-lg-none">
            <a href="index.php"><img
                        src="<?= h($page->assets) ?>/assets/img/logo.png"
                        alt="" class="img-fluid"></a>
        </div>
        <nav class="nav-menu d-none d-lg-block" aria-label="<?= h(lang('menu')) ?>">
            <ul class="nav-inner">
                <li class="active"><a href=""><?php elang('home');  ?></a></li>
                <li><a href="#about"><?php elang('about');  ?></a></li>
                <li><a href="#connect"><?php elang('how_to_connect');  ?></a></li>
                <li class="nav-logo"><a href="index.php"><img
                                src="<?= h($page->assets) ?>/assets/img/logo.png"
                                alt="" class="img-fluid"></a></li>
                <li><a href="#register"><?php elang('register');  ?></a></li>
                <?php if ($page->showOnline || $page->showRankings): ?>
                    <li><a href="#server-status"><?php elang('server_status'); ?></a></li>
                <?php endif; ?>
                <li><a href="#contact"><?php elang('contact');  ?></a></li>
                <?php if($page->languages) { ?>
                    <li><a href="#lang-modal" data-toggle="modal" data-target="#lang-modal" aria-haspopup="dialog"><?php elang('change_lang_head'); ?></a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>
<main id="main">
