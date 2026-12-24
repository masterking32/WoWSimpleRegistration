<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 11/26/2018 - 8:36 PM
 */
require __DIR__ . '/header.php'; ?>
<div class="row">
    <div class="main-box">
        <img src="<?= h($page->assets) ?>/images/wow-logo.png" alt="<?= h(get_config('page_title')) ?>">
        <div class="col-xs-12" style="margin-top: 20px;">
            <nav>
                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-register-tab" data-toggle="tab" href="#nav-register"
                       role="tab" aria-controls="nav-register" aria-selected="true"><?php elang('register'); ?></a>
                    <?php if ($page->showOnline) { ?>
                        <a class="nav-item nav-link" id="nav-serverstatus-tab" data-toggle="tab"
                           href="#nav-serverstatus" role="tab" aria-controls="nav-serverstatus" aria-selected="false"><?php elang('server_status'); ?></a>
                    <?php }
                    if ($page->showRankings) { ?>
                        <a class="nav-item nav-link" id="nav-topplayers-tab" data-toggle="tab" href="#nav-topplayers"
                           role="tab" aria-controls="nav-topplayers" aria-selected="false"><?php elang('top_players'); ?></a>
                    <?php } ?>
                    <a class="nav-item nav-link" id="nav-howtoconnect-tab" data-toggle="tab"
                       href="#nav-howtoconnect" role="tab" aria-controls="nav-howtoconnect" aria-selected="false"><?php elang('how_to_connect'); ?></a>
                    <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact"
                       role="tab" aria-controls="nav-contact" aria-selected="false"><?php elang('contact'); ?></a>
                    <?php if($page->languages) { ?>
                    <a class="nav-item nav-link" id="nav-language" href="#lang-modal" data-toggle="modal" data-target="#lang-modal"
                       role="button" aria-controls="lang-modal"><?php elang('change_lang_head'); ?></a>
                    <?php } ?>
                </div>
            </nav>
            <div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-register" role="tabpanel"
                     aria-labelledby="nav-register-tab">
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
                <?php if ($page->showOnline): ?>
                    <div class="tab-pane fade" id="nav-serverstatus" role="tabpanel" aria-labelledby="nav-serverstatus-tab">
                        <?php require app_path . 'views/online.php'; ?>
                    </div>
                <?php endif; ?>
                <?php if ($page->showRankings): ?>
                    <div class="tab-pane fade" id="nav-topplayers" role="tabpanel" aria-labelledby="nav-topplayers-tab">
                        <?php require app_path . 'views/rankings.php'; ?>
                    </div>
                <?php endif; ?>
                <div class="tab-pane fade" id="nav-howtoconnect" role="tabpanel"
                     aria-labelledby="nav-howtoconnect-tab">
                    <?php require __DIR__ . '/howtoconnect.php'; ?>
                </div>
                <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                    <?php require __DIR__ . '/contactus.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
