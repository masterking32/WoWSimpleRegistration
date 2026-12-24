<?php
/**
 * Created by Amin.MasterkinG
 * Website : MasterkinG32.CoM
 * Email : lichwow_masterking@yahoo.com
 * Date: 04/02/2020 - 6:55 PM
 */

require __DIR__ . '/header.php';
require __DIR__ . '/server-info.php';
require __DIR__ . '/how-connect.php';
require __DIR__ . '/rules.php';
?>
<section id="register" class="services">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2><?php elang('register'); ?></h2>
            <p><?php elang('create_new_game_account'); ?></p>
        </div>
        <div class="row">
            <div class="col-lg-6 order-2 order-lg-1">
                <?php $action = 'register'; require app_path . 'views/account-form.php'; ?>
                <?php require app_path . 'views/actions.php'; ?>
            </div>
            <div class="image col-lg-6 order-1 order-lg-2"
                style='background-image: url("<?= h($page->assets) ?>/assets/img/demonhunter.png");background-size: auto 100%;background-position: center;background-repeat: no-repeat;'
                data-aos="fade-left" data-aos-delay="100"></div>
        </div>
    </div>
</section>
<?php if ($page->showOnline || $page->showRankings): ?>
<section id="server-status" class="contact section-bg">
    <div class="container">
        <?php if ($page->showOnline): ?>
            <div class="section-title" data-aos="fade-up">
                <h2><?php elang('server_status'); ?></h2>
                <p><?php elang('online_players'); ?></p>
            </div>
            <div class="text-center">
                <?php require app_path . 'views/online.php'; ?>
            </div>
        <?php endif; ?>
        <?php if ($page->showRankings): ?>
            <div class="section-title" data-aos="fade-up">
                <h2><?php elang('top_players'); ?></h2>
            </div>
            <div class="text-center">
                <?php require app_path . 'views/rankings.php'; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
<?php
require __DIR__ . '/faq.php';
require __DIR__ . '/contact.php';
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
