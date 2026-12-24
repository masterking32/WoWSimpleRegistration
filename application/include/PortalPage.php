<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

final readonly class PortalPage
{
    public const VERSION = '3.0.0';
    public const GENERATOR = 'MasterkinG32.CoM';

    private const LANGUAGES = [
        'english' => 'en', 'persian' => 'fa', 'italian' => 'it', 'chinese-simplified' => 'zh-Hans',
        'chinese-traditional' => 'zh-Hant', 'swedish' => 'sv', 'french' => 'fr', 'german' => 'de',
        'spanish' => 'es', 'korean' => 'ko', 'russian' => 'ru', 'portugues' => 'pt',
    ];

    public string $theme;
    public string $assets;
    public string $baseUrl;
    public string $locale;
    public string $lang;
    public string $direction;
    public array $languages;
    public bool $showOnline;
    public bool $showRankings;
    public array $realms;
    public array $sites;
    public array $forms;
    public string $error;
    public string $success;
    public string $feedbackForm;
    public array $values;

    public static function languageTag(string $locale): string
    {
        return self::LANGUAGES[$locale] ?? 'und';
    }

    public function __construct()
    {
        global $error_error, $success_msg;
        $this->theme = get_config('template');
        $this->baseUrl = rtrim(get_config('baseurl'), '/');
        $this->assets = $this->baseUrl . '/template/' . $this->theme;
        $this->locale = get_config('language');
        $this->lang = self::languageTag($this->locale);
        $this->direction = $this->lang === 'fa' ? 'rtl' : 'ltr';
        $this->languages = get_config('supported_langs') ?: [];
        $this->showOnline = !get_config('disable_online_players');
        $this->showRankings = !get_config('disable_top_players');
        $this->realms = $this->loadRealms();
        $this->sites = vote::sites();
        $this->forms = $this->accountForms();
        $this->error = $error_error ?? '';
        $this->success = $success_msg ?? '';

        // Only repopulate public fields of the rejected form, never secrets or CAPTCHA answers.
        $action = 'register';
        $values = [];
        if ($this->error !== '' && Security::validPost($_POST)) {
            $requested = $_POST['submit'] ?? (isset($_POST['siteid']) ? 'vote' : '');
            if (isset($this->forms[$requested])) {
                $action = $requested;
                $fields = $action === 'vote' ? ['account'] : array_intersect($this->forms[$action]['fields'], ['email', 'username']);
                $values = array_intersect_key($_POST, array_flip($fields));
            }
        }
        $this->feedbackForm = $action;
        $this->values = $values;
    }

    private function accountForms(): array
    {
        $bnet = get_config('battlenet_support');
        $identity = $bnet ? 'email' : 'username';
        $credentials = $bnet ? ['email'] : ['email', 'username'];
        $forms = [
            'register' => [
                'label' => 'register',
                'fields' => [...$credentials, 'password', 'repassword'],
            ],
        ];
        if (!get_config('disable_changepassword')) {
            $forms['changepass'] = [
                'id' => 'changepassword-modal', 'label' => 'change_password',
                'fields' => [$identity, 'old_password', 'password', 'repassword'],
            ];
        }
        $forms['restorepassword'] = [
            'id' => 'restorepassword-modal', 'label' => 'restore_password', 'fields' => [$identity],
        ];
        if (get_config('2fa_support')) {
            $forms['etfa'] = [
                'id' => 'e2fa-modal', 'label' => 'two_factor_authentication', 'fields' => $credentials,
            ];
        }
        if ($this->sites) {
            $forms['vote'] = ['id' => 'vote-modal', 'label' => 'vote_for_us', 'fields' => [$identity]];
        }
        return $forms;
    }

    private function loadRealms(): array
    {
        $realms = [];
        if (!$this->showOnline && !$this->showRankings) {
            return $realms;
        }
        foreach (get_config('realmlists') as $realm) {
            $id = (int) $realm['realmid'];
            $realms[$id] = [
                'name' => $realm['realmname'],
                'count' => $this->showOnline ? user::get_online_players_count($id) : 0,
                'players' => $this->showOnline ? user::get_online_players($id) ?: [] : [],
                'boards' => $this->showRankings ? $this->leaderboards($id) : [],
            ];
        }
        return $realms;
    }

    private function leaderboards(int $id): array
    {
        $player = ['rank', 'name', 'race', 'class', 'level'];
        $boards = [];
        $add = static function (string $label, array $columns, array|false $rows) use (&$boards, $id) {
            $boards[] = [
                'id' => "realm-$id-$label", 'label' => $label, 'columns' => $columns, 'rows' => $rows ?: [],
            ];
        };
        $add('play_time', [...$player, 'play_time'], status::get_top_playtime($id));
        if (in_array($this->theme, ['advance', 'legion-advance'], true)) {
            $add('gold', ['rank', 'name', 'level', 'play_time', 'gold'], status::get_top_gold($id));
        }
        $add('killers', [...$player, 'kills'], status::get_top_killers($id));
        $honor = get_config('expansion') >= 6 ? ['honor_level', 'honor_points'] : ['honor_points'];
        $add('honor_points', [...$player, ...$honor], status::get_top_honorpoints($id));
        $add('arena_points', [...$player, 'arena_points'], status::get_top_arenapoints($id));
        $add('arena_teams', ['rank', 'name', 'rating', 'captain_name'], status::get_top_arenateams($id));
        return $boards;
    }

    /** Local artwork is independent of the game core and its supported expansions. */
    public function wallpapers(?int $defaultSet = null): array
    {
        $folder = 'template/wallpapers/';
        $collection = get_config('wallpaper');
        if ($collection === false || $collection === '') {
            $collection = $defaultSet ?? get_config('expansion');
        }
        $files = [];
        foreach (glob(base_path . $folder . '*-*.*') ?: [] as $path) {
            $name = basename($path);
            if (preg_match('/\A([0-9]+)-[0-9]+\.(?:jpg|webp|png)\z/', $name, $match) && is_file($path)) {
                $url = $this->baseUrl . '/' . $folder . $name;
                if ($collection === $name) {
                    return [$url];
                }
                $files[$match[1]][] = $url;
            }
        }
        $images = $files[$collection] ?? $files[2] ?? reset($files);
        return $images ?: [];
    }

    public function dialogs(): Generator
    {
        foreach ($this->forms as $action => $form) {
            if ($action !== 'register') {
                yield $action => $form;
            }
        }
        if ($this->languages) {
            yield 'language' => ['id' => 'lang-modal', 'label' => 'change_lang_head'];
        }
        foreach ($this->realms as $realm) {
            foreach ($realm['boards'] as $board) {
                yield $board['id'] => $board + ['realm' => $realm['name']];
            }
        }
    }
}
