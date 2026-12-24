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

$imageBase = $skin['imageBase'] ?? $page->assets;
$imageRoot = base_path . substr($imageBase, strlen($page->baseUrl) + 1);
$playerIcons = [];
$wallpapers = $page->wallpapers($skin['collection'] ?? null);
$video = null;
if (in_array(get_config('wallpaper'), ['', false], true)) {
    // A configured set or pinned file always takes precedence over theme artwork.
    foreach (array_reverse($skin['covers'] ?? []) as $cover) {
        array_unshift($wallpapers, $page->assets . '/' . $cover);
    }
    if (isset($skin['first'])) {
        $first = array_search($skin['first'], array_map('basename', $wallpapers), true);
        if ($first !== false) {
            array_unshift($wallpapers, array_splice($wallpapers, $first, 1)[0]);
        }
    }
    if (isset($skin['video'])) {
        $video = $page->assets . '/' . $skin['video'];
    }
}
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
    <?php if ($video): ?>
        <video class="backdrop" muted loop playsinline preload="none" hidden aria-hidden="true"
               data-src="<?= h($video) ?>"></video>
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
            <?php if (isset($skin['wordmark'])): ?>
                <div class="wordmark" dir="ltr" aria-hidden="true"><?= h($skin['wordmark']) ?></div>
            <?php endif; ?>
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
                        <span><?= $portalIcon('layers') ?> <bdi dir="ltr"><?= h($version) ?></bdi></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($address): ?>
                <div class="realm-address">
                    <bdi dir="ltr"><?= h($address) ?></bdi>
                    <button type="button" class="copy" aria-label="<?= h(lang('copy') . ' · ' . lang('realmlist')) ?>"
                            data-copy="<?= h($address) ?>" hidden><?= $portalIcon('copy') ?></button>
                </div>
            <?php endif; ?>
            <?php if (count($wallpapers) > 1 || $video): ?>
                <div class="art-controls" hidden>
                    <?php if ($video): ?>
                        <button type="button" class="motion" aria-pressed="false"
                                aria-label="<?= h(lang('animated_background')) ?>">
                            <?= $portalIcon('play') ?><?= $portalIcon('pause') ?>
                        </button>
                    <?php endif; ?>
                    <?php if (count($wallpapers) > 1): ?>
                        <button type="button" data-step="-1" aria-label="<?= h(lang('previous_wallpaper')) ?>"><?= $portalIcon('left') ?></button>
                        <span class="art-count" aria-live="polite" dir="ltr"></span>
                        <button type="button" data-step="1" aria-label="<?= h(lang('next_wallpaper')) ?>"><?= $portalIcon('right') ?></button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?php
require app_path . 'views/dialogs.php';
require __DIR__ . '/footer.php';
