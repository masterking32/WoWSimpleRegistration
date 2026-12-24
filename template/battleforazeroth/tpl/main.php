<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 11/26/2018 - 8:36 PM
 */
require __DIR__ . '/header.php'; ?>




<div class="about-section">
    <div class="overlay"></div>
    <div class="alliance"></div>
    <div class="horde"></div>

    <?php require __DIR__ . '/server-info.php'; ?>

    <div class="about-contant">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-stroke">
                    <div class="text-center title-bg1"><h2><span><?php elang('how_to_connect'); ?></span></h2></div>
                    <?php require __DIR__ . '/howtoconnect.php'; ?>
                </div>
                <div class="col-md-6 text-stroke">
                    <div class="text-center title-bg1"><h2><span style="background-color: #2f0000;"><?php elang('server_rules'); ?></span></h2></div>
                    <?php require __DIR__ . '/rules.php'; ?>
                </div>
            </div>

            <div class="intro-video">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <img src="<?= h($page->assets) ?>/img/video.png" alt="">
                        <a href="https://www.youtube.com/watch?v=AyE7t0B2q2Y" class="video-popup">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="testimonial-section">
    <div class="container">
        <div class="row">
            <div class="services-card-section spad">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="sv-card">
                                <div class="card-text" style="padding-left: 15px;padding-top: 40px; padding-bottom: 10px;">
                                    <h2 style="text-align: center;"><?php elang('create_account');?></h2>
                                    <?php $action = 'register'; require app_path . 'views/account-form.php'; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <div class="sv-card">
                                <div class="card-img">
                                        <img src="<?= h($page->assets) ?>/img/card-3.jpg" alt="">
                                    </div>
                                <div class="card-text" style="margin-top: -7px;">
                                    <?php require app_path . 'views/actions.php'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- island card section end-->
        </div>
    </div>
</div>

<?php if ($page->showRankings): ?>
<div class="promotion-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2><?php elang('top_players'); ?></h2>
                <?php require app_path . 'views/rankings.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php if ($page->showOnline): ?>
<div class="media-section spad">
    <div class="overlay"></div>
    <div class="container">
        <div class="section-title">
            <h2><?php elang('online_players'); ?>:</h2>
        </div>
        <div class="row">
            <div class="col-lg-12 text-center">
                <?php require app_path . 'views/online.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
