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

$wallpapers = $page->wallpapers();
$rules = array_filter((array) get_config('server_rules'), 'is_string');
$contactEmail = filter_var(get_config('contact_email'), FILTER_VALIDATE_EMAIL);
$discord = web_url((string) get_config('discord_url'));
$version = get_config('game_version');
$address = get_config('realmlist');
$tabs = ['register' => ['register', 'user']];
if ($page->showOnline) {
    $tabs['serverstatus'] = ['server_status', 'pulse'];
}
if ($page->showRankings) {
    $tabs['topplayers'] = ['top_players', 'trophy'];
}
$tabs['howtoconnect'] = ['how_to_connect', 'book'];
if ($rules) {
    $tabs['rules'] = ['server_rules', 'scroll'];
}
if ($contactEmail || $discord) {
    $tabs['contact'] = ['contact', 'mail'];
}

require __DIR__ . '/header.php';
?>
<main class="scene" id="portal">
    <?php if ($wallpapers): ?>
        <img class="landscape" src="<?= h($wallpapers[0]) ?>" alt="" fetchpriority="high"
             data-images="<?= h(json_encode($wallpapers, JSON_THROW_ON_ERROR)) ?>">
    <?php endif; ?>
    <div class="page-width stage">
        <div class="panels">
            <?php foreach ($tabs as $tab => [$label]): ?>
                <section id="nav-<?= $tab ?>" role="tabpanel" aria-labelledby="nav-<?= $tab ?>-tab"
                         tabindex="0" class="panel">
                    <h1><?php elang($tab === 'register' ? 'create_account' : $label); ?></h1>
                    <div class="flourish" aria-hidden="true"><span></span></div>
                    <?php
                    switch ($tab) {
                        case 'register':
                            $action = 'register';
                            require app_path . 'views/account-form.php';
                            require app_path . 'views/actions.php';
                            break;
                        case 'serverstatus':
                            require app_path . 'views/online.php';
                            break;
                        case 'topplayers':
                            require app_path . 'views/rankings.php';
                            break;
                        case 'howtoconnect':
                            require __DIR__ . '/howtoconnect.php';
                            break;
                        case 'rules':
                            require __DIR__ . '/rules.php';
                            break;
                        case 'contact':
                            require __DIR__ . '/contactus.php';
                            break;
                    }
                    ?>
                </section>
            <?php endforeach; ?>
        </div>
        <aside class="realm" aria-label="<?= h(lang('server_information')) ?>">
            <?php if ($version || $page->showOnline): ?>
                <div class="realm-meta">
                    <?php if ($page->showOnline): ?>
                        <a href="#nav-serverstatus" data-panel="serverstatus">
                            <span class="signal" aria-hidden="true"></span>
                            <?php elang('online_players'); ?>
                            <bdi><?= array_sum(array_column($page->realms, 'count')) ?></bdi>
                        </a>
                    <?php endif; ?>
                    <?php if ($version): ?>
                        <span><?= $lightIcon('layers') ?> <bdi dir="ltr"><?= h($version) ?></bdi></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($address): ?>
                <div class="realm-address">
                    <bdi dir="ltr"><?= h($address) ?></bdi>
                    <button type="button" class="copy" aria-label="<?= h(lang('copy') . ' · ' . lang('realmlist')) ?>"
                            data-copy="<?= h($address) ?>" hidden><?= $lightIcon('copy') ?></button>
                </div>
            <?php endif; ?>
            <?php if (count($wallpapers) > 1): ?>
                <div class="art-controls" hidden>
                    <button type="button" data-step="-1" aria-label="<?= h(lang('previous_wallpaper')) ?>"><?= $lightIcon('left') ?></button>
                    <span class="art-count" aria-live="polite" dir="ltr"></span>
                    <button type="button" data-step="1" aria-label="<?= h(lang('next_wallpaper')) ?>"><?= $lightIcon('right') ?></button>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?php
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
