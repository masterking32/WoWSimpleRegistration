# 🌍 Simple Registration Page for TrinityCore/AzerothCore/AshamaneCore/CMangos

Create a versatile website for your game server with this easy-to-use script, featuring compatibility with major server cores.

Supported Cores:

- [AzerothCore](http://azerothcore.org)
- [TrinityCore](http://TrinityCore.org)
- [AshamaneCore](https://github.com/AshamaneProject/AshamaneCore/)
- [CMangos](https://github.com/cmangos/)

### ⭐ If you liked the project, feel free to give it a shining star. ⭐

<a href="https://github.com/masterking32/WoWSimpleRegistration">
   <img title="Star on GitHub" src="https://img.shields.io/github/stars/masterking32/WoWSimpleRegistration.svg?style=social&label=Star">
</a>
<a href="https://github.com/masterking32/WoWSimpleRegistration/fork">
   <img title="Fork on GitHub" src="https://img.shields.io/github/forks/masterking32/WoWSimpleRegistration.svg?style=social&label=Fork">
</a>

## 🖱️ Prerequisites

Use PHP 8.4.1 or later with these extensions:

- [cURL](https://www.php.net/manual/en/book.curl.php), [Fileinfo](https://www.php.net/manual/en/book.fileinfo.php) and [OpenSSL](https://www.php.net/manual/en/book.openssl.php)
- [GMP Extension](https://www.php.net/manual/en/book.gmp.php)
- [GD Extension](https://www.php.net/manual/en/book.image.php)
- [SOAP Extension](https://www.php.net/manual/en/book.soap.php) for SOAP registration or 2FA
- [Mbstring Extension](https://www.php.net/manual/en/book.mbstring.php)
- [PDO Extension](https://www.php.net/manual/en/book.pdo.php)
- [PDO-MySQL Extension](https://www.php.net/manual/en/ref.pdo-mysql.php)

## ⚙️ Installation Guide (Last version - PHP 8)

1. Fulfill the above prerequisites on your server.

2. Obtain the project files:

   - Download and unzip the project, or clone it using Git:

     ```bash
     git clone https://github.com/masterking32/WoWSimpleRegistration
     ```

3. Install [Composer](https://getcomposer.org/download/).

4. Navigate to the project directory and then go to the `application/` directory.

5. Run the following command to install the required dependencies:

   ```bash
   composer install
   ```

6. In `application/config/`, copy `config.php.sample` to `config.php`. Keep your existing `config.php` when upgrading.

7. Edit `config.php` with your server details. Image CAPTCHA requires PHP GD.

8. Use HTTPS for `baseurl` outside localhost. The first form submission creates `wsr_limits` and `wsr_tokens` in the auth database. If `CREATE` is restricted, import `application/security.sql` once.

## 🔧 PHP 7 Version Download

For those requiring PHP 7 support, please use the [last compatible commit for PHP 7](https://github.com/masterking32/WoWSimpleRegistration/tree/32a1e7e6bc31f2ed6ed1d83f64d1ae62aeab9d32). Follow these steps to clone the repository at the specific commit:

```sh
git clone https://github.com/masterking32/WoWSimpleRegistration
cd WoWSimpleRegistration
git checkout 32a1e7e6bc31f2ed6ed1d83f64d1ae62aeab9d32
```

# 🪛 Debugging

Encountering a blank page can be a common issue, typically indicating a hidden error that needs to be diagnosed. To facilitate troubleshooting, enable `debug_mode` in the configuration file.

Here’s how to enable debug mode:

- Open the `config.php` file.
- Locate the `$config['debug_mode']` parameter.
- Set it to `true` to enable debug mode.

⚠️ **Important: Remember to disable debug mode** once you have resolved the issues. Debug mode should be set to `false` before deploying the website in a production environment or going live. This helps to ensure security and performance are not compromised.

## ✅ Features

1. **Registration Page**: Accommodating a wide range of game versions, including Vanilla, TBC, WotLK, MoP, WoD, Legion, BFA, and TWW.
2. **Online Players Status**: Check who's online on the server, with support for multiple realms.
3. **Leaderboards**: Display top players based on Playtime, Kills, Honor Points, Arena Points, and Arena Teams across different realms.
4. **Connection Guide**: Step-by-step ‘How to connect’ page for new players.
5. **Contact** links to your email address and Discord server.
6. **Multiple Themes**: Choose from nine themes, including Midnight and Pandaria.
7. **Password Management**: Facilities to change (as of April 10, 2019) and recover passwords (as of May 31, 2019).
8. **Voting** awards points only for verified [TopG](https://topg.org/voting_check) and [Top100Arena](https://www.top100arena.com/help/incentive-voting) callbacks. Set `vote_sites` as in `config.php.sample`, then run `php application/migrate.php` once with `CREATE` and `ALTER` privileges.
9. **Captcha Integration**: Protect your site with HCaptcha/Recaptcha v2/Cloudflare Turnstile (since July 27, 2020).
10. **Two-Factor Authentication (2FA)**: Add an extra layer of security with 2FA (introduced on July 28, 2020).
11. **Multilingual Support**: Making the site accessible to a global audience with support for various languages (added on September 10, 2020), including:
    - 🇬🇧 English
    - 🇮🇷 Persian
    - 🇮🇹 Italian
    - 🇨🇳 Chinese Simplified
    - 🇹🇼 Chinese Traditional
    - 🇸🇪 Swedish
    - 🇫🇷 French
    - 🇩🇪 German
    - 🇪🇸 Spanish
    - 🇰🇷 Korean
    - 🇷🇺 Russian
    - 🇵🇹 Portuguese

## 🗒️ Changelog

### 3.0.0 (12/24/2026)

- Requires PHP 8.4.1+. Updated dependencies, account recovery, 2FA and vote verification.
- Redesigned all seven themes and added Midnight, Pandaria and local wallpapers.

### 2.0.4 (2/20/2026)

- Added Cloudflare Turnstile captcha support (captcha_type = 3).

### 2.0.3 (11/12/2024)

- Support SRP6 versions 1 and 2 used by Modern WoW servers/clients. (Thanks to [funjoker](https://github.com/funjoker))

### 2.0.2 (2/24/2021)

- Added a language changer feature. (Thanks to [DuelistRag3](https://github.com/DuelistRag3))

### 2.0.1 (2/20/2021)

- Introduced SRP6 support for CMangos.

### 2.0.0 (8/03/2020)

- New Battle for Azeroth template added.

### 1.9.9 (8/03/2020)

- Multi-language support was introduced.

### 1.9.8 (8/03/2020)

- Implemented SRP6 support.

### 1.9.7 (7/28/2020)

- Added Two-Factor Authentication (2FA) support.
- Patched a low-level security vulnerability. **(Important: Please upgrade to this version)**
- Resolved various bugs.
- The `account set addon` command was included as a post-registration step for SOAP registrations.

### 1.9.6 (7/27/2020)

- Added HCaptcha/Recaptcha/Image captcha support.
- Enhanced page load performance.
- Expanded descriptions within the config file for better clarity.
- Updated composer packages.

### 1.9.5 (4/17/2020)

- Enabled Register/Restore Password feature via SOAP, with CMangos support.

### 1.9.4 (4/03/2020)

- Vote system feature added.

### 1.9.3 (4/02/2020)

- Introduced a new template.

### 1.9.2 (3/31/2020)

- Fixed reported issues.

### 1.9.1 (3/12/2020)

- Added PHP version check.

### 1.9 (3/12/2020)

- Allowed multiple accounts to share one email address for non-battle.net servers.
- Changed the user identification method from email to username for password change and restoration features on non-battle.net servers.
- Added the option to enable or disable the display of top players and online players.

## 🖼️ Screenshots

| Light | Midnight | Pandaria |
|:---:|:---:|:---:|
| [![Light](screenshots/1.jpg)](screenshots/1.jpg) | [![Midnight](screenshots/midnight.jpg)](screenshots/midnight.jpg) | [![Pandaria](screenshots/pandaria.jpg)](screenshots/pandaria.jpg) |
| **Advance** | **Battle for Azeroth** | **Icecrown** |
| [![Advance](screenshots/a-lichking-min.jpg)](screenshots/a-lichking-min.jpg) | [![Battle for Azeroth](screenshots/b1.jpg)](screenshots/b1.jpg) | [![Icecrown](screenshots/i1.jpg)](screenshots/i1.jpg) |
| **Kael’thas** | **Legion** | **Legion Advance** |
| [![Kael’thas](screenshots/k1.jpg)](screenshots/k1.jpg) | [![Legion](screenshots/legion.jpg)](screenshots/legion.jpg) | [![Legion Advance](screenshots/legion-advance.jpg)](screenshots/legion-advance.jpg) |

<details>
<summary>Mobile and additional screenshots</summary>

| Light on mobile | Midnight in Persian | Pandaria on mobile |
|:---:|:---:|:---:|
| [![Light on mobile](screenshots/light-mobile.jpg)](screenshots/light-mobile.jpg) | [![Midnight in Persian](screenshots/midnight-mobile.jpg)](screenshots/midnight-mobile.jpg) | [![Pandaria on mobile](screenshots/pandaria-mobile.jpg)](screenshots/pandaria-mobile.jpg) |

- **Light** · [Online players](screenshots/2.jpg) · [Connection guide](screenshots/3.jpg) · [Rules](screenshots/4.jpg) · [Rankings](screenshots/5.jpg)
- **Advance** · [Classic](screenshots/a-vanilla-min.jpg) · [TBC](screenshots/a-tbc-min.jpg) · [Cataclysm](screenshots/a-cata-min.jpg) · [MoP](screenshots/a-mop-min.jpg) · [WoD](screenshots/a-wod-min.jpg) · [Legion](screenshots/a-legion-min.jpg) · [BfA](screenshots/a-bfa-min.jpg)
- **Icecrown** · [Change password](screenshots/i2.jpg) · [Online players](screenshots/i3.jpg) · [Rules](screenshots/i4.jpg) · [Rankings](screenshots/i5.jpg)
- **Kael’thas** · [Password recovery](screenshots/k2.jpg) · [Connection guide](screenshots/k3.jpg) · [Online players](screenshots/k4.jpg) · [Contact](screenshots/k5.jpg) · [Playtime](screenshots/k6.jpg)

</details>

## ⬇️ Credits

### 🧑‍💻 Programming

- **Lead Developer**: [Amin.MasterkinG](https://masterking32.com)

**Contributors:**
- [Phentora](https://github.com/Phentora)
- [imsamdez](https://github.com/imsamdez)
- [rescr1pt](https://github.com/rescr1pt)
- [masoudr](https://github.com/masoudr)
- [jkcgs](https://github.com/jkcgs)
- [funjoker](https://github.com/funjoker)
- [eshamwatajevian](https://github.com/eshamwatajevian)
- [den13501](https://github.com/den13501)
- [PowerpuffIO](https://github.com/PowerpuffIO)

### 🫂 Translations

- **English/Persian**: [Amin.MasterkinG](https://github.com/masterking32)
- **Italian**: [Helias](https://github.com/helias)
- **Chinese Simplified/Traditional**: [Coolzoom](https://github.com/coolzoom), [oiuv](https://github.com/oiuv)
- **Swedish**: [Kitzunu](https://github.com/Kitzunu)
- **French**: [Kalorte](https://github.com/Kalorte)
- **German**: [DuelistRag3](https://github.com/DuelistRag3)
- **Spanish**: [xjose93](https://github.com/xjose93)
- **Korean**: [KOREAFTP](https://github.com/KOREAFTP)
- **Russian**: [Haeniken](https://github.com/Haeniken)
- **Portuguese**: [xnexuiz](https://github.com/xnexuiz)

Heartfelt thanks to all the contributors for their invaluable support and contributions to this project.
