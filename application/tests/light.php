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
    $config = $original;
}

checkLightTheme();
