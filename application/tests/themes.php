<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/


if (PHP_SAPI !== 'cli' || !defined('app_path')) {
    http_response_code(404);
    exit;
}

function checkThemeArtwork(array $templates): void
{
    global $config;
    $original = $config;
    $config['disable_online_players'] = $config['disable_top_players'] = true;
    $config['captcha_type'] = 4;
    $prefix = rtrim(get_config('baseurl'), '/') . '/template/wallpapers/';
    unset($config['wallpaper']);
    $config['server_rules'] = ['Use <safe> names'];
    $config['contact_email'] = 'support@example.org';
    $config['discord_url'] = 'https://example.org/chat';
    $config['realmlist'] = 'realm.example.org';
    $config['patch_location'] = 'javascript:void(0)';
    $collections = ['midnight' => 11, 'pandaria' => 4];
    foreach ($templates as $path) {
        $config['template'] = basename(dirname($path, 2));
        $page = new PortalPage();
        $theme = $page->theme;
        ob_start();
        require $path;
        $html = ob_get_clean();
        $doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
        check($doc->querySelector('dialog#restorepassword-modal') !== null, 'Native account dialog');
        check($doc->querySelector('#nav-rules li')?->textContent === $config['server_rules'][0], 'Rules use plain text');
        check($doc->querySelectorAll('#nav-contact a')->length === 2, 'Configured contact links');
        check($doc->querySelector('#nav-howtoconnect [data-copy]')?->getAttribute('data-copy') === 'set realmlist realm.example.org', 'Realmlist command');
        check(!str_contains($html, 'javascript:void') && !str_contains($html, 'jquery-'), "$theme uses safe links and native controls");
        foreach ($doc->querySelectorAll('[role="tab"]') as $tab) {
            $panel = $doc->getElementById($tab->getAttribute('aria-controls'));
            check($panel?->getAttribute('aria-labelledby') === $tab->getAttribute('id'), 'Linked tab and panel');
        }

        $art = $doc->querySelector('.landscape');
        $images = json_decode($art->getAttribute('data-images'), true, flags: JSON_THROW_ON_ERROR);
        check(count($images) > 1 && $art->getAttribute('src') === $images[0], "$theme initial wallpaper");
        if (isset($collections[$theme])) {
            check($doc->querySelector('.wordmark')?->textContent === ucfirst($theme), "$theme wordmark");
            foreach ($images as $url) {
                check(str_starts_with($url, $prefix . $collections[$theme] . '-'), "$theme default collection");
            }
            $config['wallpaper'] = '0';
            ob_start();
            require $path;
            $custom = ob_get_clean();
            check(str_contains($custom, $prefix . '0-1.jpg'), "$theme respects the Classic collection override");
            check(!str_contains($custom, $prefix . $collections[$theme] . '-'), "$theme does not mix in its default collection");
        }

        $assets = $doc->querySelectorAll('link[rel="stylesheet"], script[src], .brand img, video');
        foreach ($assets as $asset) {
            $images[] = $asset->getAttribute('href') ?? $asset->getAttribute('src') ?? $asset->getAttribute('data-src');
        }
        foreach ($images as $url) {
            check(str_starts_with($url, $page->baseUrl . '/template/'), "$theme loads local artwork and UI assets");
            $assetPath = explode('?', substr($url, strlen($page->baseUrl) + 1), 2)[0];
            check(is_file(base_path . $assetPath), "$theme missing asset $url");
        }
        $animated = in_array($theme, ['icecrown', 'kaelthas', 'legion', 'legion-advance'], true);
        check(($doc->querySelector('video[preload="none"]:not([src]):not([autoplay])') !== null) === $animated, "$theme optional video");
        check(($doc->querySelector('.motion[aria-pressed="false"]') !== null) === $animated, "$theme motion toggle");

        $config['wallpaper'] = '11-2.jpg';
        ob_start();
        require $path;
        $pinned = ob_get_clean();
        check(str_contains($pinned, $prefix . '11-2.jpg'), "$theme pinned wallpaper");
        check(!str_contains($pinned, 'art-controls') && !str_contains($pinned, '<video'), "$theme single static image");
        unset($config['wallpaper']);
    }
    $config = $original;
}

checkThemeArtwork($templates);
