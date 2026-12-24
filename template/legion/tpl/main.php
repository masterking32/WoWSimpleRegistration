<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 11/26/2018 - 8:36 PM
 * Update: 04/04/2026
 */
require __DIR__ . '/header.php'; ?>
<div class="row">
    <div class="main-box">
        <div class="col-md-8" style="margin-top: 0px;">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#myCarousel" data-slide-to="1"></li>
                    <li data-target="#myCarousel" data-slide-to="2"></li>
                </ol>
                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <div class="item active">
                        <img src="<?= h($page->assets) ?>/images/slide1.jpg"
                             alt="WoW" style="width:100%;">
                    </div>
                    <div class="item">
                        <img src="<?= h($page->assets) ?>/images/slide2.jpg"
                             alt="WoW" style="width:100%;">
                    </div>
                    <div class="item">
                        <img src="<?= h($page->assets) ?>/images/slide3.jpg"
                             alt="WoW" style="width:100%;">
                    </div>
                </div>
            </div>
            <div class="box1" style="margin-top: 10px;">
                <ul class="nav nav-tabs" style="display: none;">
                    <li><a data-toggle="tab" href="#pills-register" id="register"><?php elang('register'); ?></a></li>
                    <li><a data-toggle="tab" href="#pills-howtoconnect" id="howtoconnect"><?php elang('how_to_connect'); ?></a></li>
                    <?php if ($page->showOnline) { ?>
                        <li><a data-toggle="tab" href="#pills-serverstatus" id="serverstatus"><?php elang('server_status'); ?></a></li>
                    <?php }
                    if ($page->showRankings) { ?>
                        <li><a data-toggle="tab" href="#pills-topplayers" id="topplayers"><?php elang('top_players'); ?></a></li>
                    <?php } ?>
                    <li><a data-toggle="tab" href="#pills-contact" id="contact"><?php elang('contact'); ?></a></li>
                </ul>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade in <?= $page->error || $page->success ? '' : 'active' ?>"
                         id="pills-main">
                        <?php elang('welcome_message'); ?>
                        <hr style="border-color: #00FF00;">
                        <p style="text-align: justify">
                            This is a sample text, This is a sample text, This is a sample text, This is a sample
                            text, This is a sample text, This is a sample text, This is a sample text, This is a
                            sample text, This is a sample text, This is a sample text, This is a sample text, This
                            is a sample text, This is a sample text, This is a sample text, This is a sample text,
                            This is a sample text, This is a sample text, This is a sample text, This is a sample
                            text, This is a sample text, This is a sample text, This is a sample text, This is a
                            sample text, This is a sample text, This is a sample text, This is a sample text, This
                            is a sample text, This is a sample text, This is a sample text, This is a sample text,
                            This is a sample text, This is a sample text, This is a sample text, This is a sample
                            text, This is a sample text, This is a sample text, This is a sample text, This is a
                            sample text, This is a sample text.
                        </p>
                        <p><?php elang('edit_on'); ?> template/<?php echo h(get_config("template")); ?>
                            /tpl/main.php</p>
                    </div>
                    <div class="tab-pane fade in <?= $page->error || $page->success ? 'active' : '' ?>"
                         id="pills-register">
                    <div class="row">
                        <div class="col-md-6">
                            <?php $action = 'register'; require app_path . 'views/account-form.php'; ?>
                        </div>
                        <div class="col-md-6">
                            <div class="content_box1">
                                <?php require __DIR__ . '/rules.php'; ?>
                                <hr>
                                <?php require app_path . 'views/actions.php'; ?>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="tab-pane fade in" id="pills-howtoconnect">
                        <div class="row">
                            <div class="col-md-12">
                                <div style="padding: 10px;text-align: left">
                                    <?php require __DIR__ . '/howtoconnect.php'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if ($page->showOnline): ?>
                    <div class="tab-pane fade in" id="pills-serverstatus">
                        <?php require app_path . 'views/online.php'; ?>
                    </div>
                <?php endif; ?>
                <?php if ($page->showRankings): ?>
                    <div class="tab-pane fade in" id="pills-topplayers">
                        <?php require app_path . 'views/rankings.php'; ?>
                    </div>
                <?php endif; ?>
                    <div class="tab-pane fade in" id="pills-contact">
                        <?php require __DIR__ . '/contactus.php'; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 sidebar">
            <div class="box1">
                <?php elang('server_information'); ?>
                <hr style="border-color: #00FF00;">
                <p><?php elang('realmlist'); ?>: <span style="color: yellow;"><?php echo h(get_config('realmlist')); ?></span></p>
                <?php echo(!empty(get_config("game_version")) ? '<p>' . lang('game_version') . ': <span style="color: yellow;">' . h(get_config("game_version")) . '</span></p>' : ''); ?>
                <?php echo(!empty(get_config("patch_location")) ? '<p>' . lang('server_patch') . ': <a href="' . h(web_url(get_config("patch_location"))) . '" style="color: yellow;">' . lang('download') . '</a></p>' : ''); ?>
            </div>
            <?php if ($page->languages): ?>
                <div class="box1">
                    <?php require app_path . 'views/language.php'; ?>
                </div>
            <?php endif; ?>
            <div class="box1">
                Discord
                <hr style="border-color: #00FF00;">
                <iframe src="https://discordapp.com/widget?id=376650959532589057&theme=dark" width="100%"
                        height="600" allowtransparency="true" frameborder="0" sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"></iframe>
            </div>
        </div>
    </div>
</div>
<?php
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
