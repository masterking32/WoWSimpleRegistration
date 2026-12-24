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

$portalIcon = static fn(string $name): string =>
    '<svg class="icon" aria-hidden="true"><use href="#portal-' . h($name) . '"></use></svg>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" aria-hidden="true" class="icons">
    <symbol id="portal-play" viewBox="0 0 24 24"><path d="M6 4v16l13-8Z"/></symbol>
    <symbol id="portal-pause" viewBox="0 0 24 24"><path d="M8 5v14m8-14v14" stroke-width="3"/></symbol>
    <symbol id="portal-user" viewBox="0 0 24 24"><path d="M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 7 0 0 1 16 0"/></symbol>
    <symbol id="portal-pulse" viewBox="0 0 24 24"><path d="M2 12h5l3-9 4.5 18 2.8-9H22"/></symbol>
    <symbol id="portal-trophy" viewBox="0 0 24 24"><path d="M6 3h12v6a6 6 0 1 1-12 0V3ZM6 5H2v3a5 5 0 0 0 5 5M18 5h4v3a5 5 0 0 1-5 5M12 15v5M7 21h10"/></symbol>
    <symbol id="portal-book" viewBox="0 0 24 24"><path d="M12 6q-5-3-10-1v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14"/></symbol>
    <symbol id="portal-scroll" viewBox="0 0 24 24"><path d="M6 3h13a3 3 0 0 1 3 3v2h-4M18 5v13a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-1h10v1a3 3 0 0 0 3 3M5 17V6a3 3 0 0 1 3-3M8 8h7M8 12h5"/></symbol>
    <symbol id="portal-mail" viewBox="0 0 24 24"><path d="M2 5h20v14H2zM3 6l9 7 9-7"/></symbol>
    <symbol id="portal-chat" viewBox="0 0 24 24"><path d="M21 11a9 8 0 0 1-9 8 10 10 0 0 1-4-1l-5 3 1-6a9 8 0 1 1 17-4ZM8 10h8m-8 4h5"/></symbol>
    <symbol id="portal-globe" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM2 12h20M12 2c-6 6-6 14 0 20 6-6 6-14 0-20Z"/></symbol>
    <symbol id="portal-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="portal-left" viewBox="0 0 24 24"><path d="m15 5-7 7 7 7"/></symbol>
    <symbol id="portal-right" viewBox="0 0 24 24"><path d="m9 5 7 7-7 7"/></symbol>
    <symbol id="portal-copy" viewBox="0 0 24 24"><path d="M9 9h12v12H9zM5 15H3V3h12v2"/></symbol>
    <symbol id="portal-check" viewBox="0 0 24 24"><path d="m4 12 5 5L20 6"/></symbol>
    <symbol id="portal-layers" viewBox="0 0 24 24"><path d="m2 7 10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/></symbol>
    <symbol id="portal-menu" viewBox="0 0 24 24"><path d="M3 5h18M3 12h18M3 19h18"/></symbol>
    <symbol id="portal-lock" viewBox="0 0 24 24"><path d="M5 10h14v11H5zM8 10V7a4 4 0 1 1 8 0v3M12 15v2"/></symbol>
    <symbol id="portal-eye" viewBox="0 0 24 24"><path d="M2 12Q12-3 22 12 12 27 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></symbol>
    <symbol id="portal-blind" viewBox="0 0 24 24"><path d="m3 3 18 18M10 5c5-1 9 2 12 7l-3 4M6 6l-4 6q6 10 15 6M9 9a4 4 0 0 0 6 6"/></symbol>
    <symbol id="portal-shield" viewBox="0 0 24 24"><path d="m12 2 8 3v6q0 7-8 11-8-4-8-11V5zM8 12l3 3 5-6"/></symbol>
    <symbol id="portal-key" viewBox="0 0 24 24"><path d="M21 8a5 5 0 1 1-10 0 5 5 0 0 1 10 0ZM12 12 3 21m2-2 2 2m1-5 2 2"/></symbol>
    <symbol id="portal-vote" viewBox="0 0 24 24"><path d="m12 2 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></symbol>
    <symbol id="portal-restore" viewBox="0 0 24 24"><path d="M3 4v6h6M3 10a9 9 0 1 1 1 7m8-10v5l3 2"/></symbol>
    <symbol id="portal-download" viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/></symbol>
    <symbol id="portal-arrow" viewBox="0 0 24 24"><path d="M3 12h18m-6-6 6 6-6 6"/></symbol>
</svg>
