<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Cookie extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Cookie Prefix
     * --------------------------------------------------------------------------
     *
     * Set a cookie name prefix if you need to avoid collisions.
     */
    public string $prefix = '';

    /**
     * --------------------------------------------------------------------------
     * Cookie Expires
     * --------------------------------------------------------------------------
     *
     * 🌟 SETTING: Sesi login awet sampai 30 Hari (2592000 detik).
     */
    public int $expires = 2592000;

    /**
     * Path cookie mengikuti subfolder dari baseURL (mis. /absensi-wajah/public/).
     * Di hosting root domain, otomatis menjadi '/'.
     */
    public string $path = '/';

    /**
     * --------------------------------------------------------------------------
     * Cookie Domain
     * --------------------------------------------------------------------------
     *
     * Set to .your-domain.com for site-wide cookies
     */
    public string $domain = '';

    /**
     * --------------------------------------------------------------------------
     * Cookie Secure
     * --------------------------------------------------------------------------
     *
     * Otomatis true jika situs diakses via HTTPS.
     */
    public bool $secure = false;

    /**
     * --------------------------------------------------------------------------
     * Cookie HTTPOnly
     * --------------------------------------------------------------------------
     *
     * Cookie will only be accessible via HTTP(S) protocol passed to the browser.
     */
    public bool $httponly = true;

    /**
     * --------------------------------------------------------------------------
     * Cookie SameSite
     * --------------------------------------------------------------------------
     *
     * Configure SameSite restriction.
     * Allowed values: 'Lax', 'Strict', 'None', ''
     */
    public string $samesite = 'Lax';

    /**
     * --------------------------------------------------------------------------
     * Cookie Raw
     * --------------------------------------------------------------------------
     *
     * Flag to allow setting raw cookies.
     */
    public bool $raw = false;

    public function __construct()
    {
        parent::__construct();

        if (is_cli()) {
            return;
        }

        $basePath = parse_url(config(App::class)->baseURL, PHP_URL_PATH) ?? '/';
        $basePath = rtrim($basePath, '/');
        $this->path = ($basePath === '' || $basePath === '/') ? '/' : $basePath . '/';

        $https  = $_SERVER['HTTPS'] ?? null;
        $proto  = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? null;
        $this->secure = ($https !== null && $https !== 'off' && $https !== '')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
            || $proto === 'https';
    }
}