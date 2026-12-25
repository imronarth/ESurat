<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use \App\Filters\LoginFilter;
use \App\Filters\UserFilter;


class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array
     */
    public $aliases = [
        'csrf'     => CSRF::class,
        'toolbar'  => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'isLoggedIn' => LoginFilter::class,
        'UserFilter' => UserFilter::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     *
     * @var array
     */
    public $globals = [
        'before' => [
            // 'honeypot',
            'csrf',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['csrf', 'throttle']
     *
     * @var array
     */
    public $methods = [];

    public $filters = [];

    public function __construct()
    {
        parent::__construct();
        $admin = [];
        foreach (['user', 'kodesurat', 'jenissurat', 'baganorg', 'clear', 'dokumen', 'excel'] as $section) {
            $admin[] = $section;
            $admin[] = "$section/*";
        }
        $login = array_merge(['home', 'home/*', 'profil', 'profil/*'], $admin);
        foreach ((new Documents())->prefixes as $prefix => $doc) {
            $login[] = $prefix;
            $login[] = "$prefix/*";
            $admin[] = "$prefix/viewExcel";
            $admin[] = "$prefix/deldoc/*";
        }
        $this->filters = [
            'isLoggedIn' => [
                'before' => $login,
                'after' => ['/', 'login', 'login/*', 'auth', 'auth/*'],
            ],
            'UserFilter' => ['before' => $admin],
        ];
    }
}
