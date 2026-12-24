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

function checkLightTheme(): void
{
    global $config;
    $original = $config;
    $config['template'] = 'light';
    $config['disable_online_players'] = $config['disable_top_players'] = true;
    $config['captcha_type'] = 4;
    $config['wallpaper'] = '';
    $page = new PortalPage();
    $prefix = $page->baseUrl . '/template/wallpapers/';
    for ($expansion = 0; $expansion <= 11; $expansion++) {
        $config['expansion'] = (string) $expansion;
        $images = $page->wallpapers();
        check(count($images) >= 2, "Wallpaper choices for expansion $expansion");
        foreach ($images as $image) {
            check(str_starts_with($image, $prefix . $expansion . '-'), 'Local expansion artwork');
            $size = getimagesize(base_path . 'template/wallpapers/' . basename($image));
            check($size && $size[0] >= 1800 && $size[1] >= 900, "Wallpaper dimensions for $image");
            $extension = str_ends_with($image, '.jpg') ? 'jpeg' : pathinfo($image, PATHINFO_EXTENSION);
            check(image_type_to_extension($size[2], false) === $extension, 'Wallpaper format');
        }
    }

    $config['expansion'] = '2';
    $config['wallpaper'] = '11';
    check($page->wallpapers() === $images, 'Artwork can differ from game expansion');
    $config['wallpaper'] = '11-2.jpg';
    check($page->wallpapers() === [$prefix . '11-2.jpg'], 'Pinned artwork');
    $config['wallpaper'] = 'https://example.org/11-2.jpg';
    check(str_starts_with($page->wallpapers()[0], $prefix . '2-'), 'Unknown artwork falls back locally');
    unset($config['wallpaper']);
    $config['server_rules'] = ['Use <safe> names'];
    $config['contact_email'] = 'support@example.org';
    $config['discord_url'] = 'https://example.org/chat';
    $config['realmlist'] = 'realm.example.org';
    $config['patch_location'] = 'javascript:void(0)';
    ob_start();
    require base_path . 'template/light/tpl/main.php';
    $html = ob_get_clean();
    $doc = Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
    check($doc->querySelector('dialog#restorepassword-modal') !== null, 'Native account dialog');
    check($doc->querySelector('#nav-rules li')?->textContent === $config['server_rules'][0], 'Rules use plain text');
    check($doc->querySelectorAll('#nav-contact a')->length === 2, 'Configured contact links');
    check($doc->querySelector('#nav-howtoconnect [data-copy]')?->getAttribute('data-copy') === 'set realmlist realm.example.org', 'Realmlist command');
    check(!str_contains($html, 'javascript:void') && !str_contains($html, 'jquery-'), 'Light uses safe links and native controls');
    foreach ($doc->querySelectorAll('[role="tab"]') as $tab) {
        $panel = $doc->getElementById($tab->getAttribute('aria-controls'));
        check($panel?->getAttribute('aria-labelledby') === $tab->getAttribute('id'), 'Linked tab and panel');
    }
    $config = $original;
}

checkLightTheme();
