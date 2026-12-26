<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use App\Filters\LoginFilter;
use App\Filters\UserFilter;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'        => CSRF::class,
        'toolbar'     => DebugToolbar::class,
        'honeypot'    => Honeypot::class,
        'forcehttps'  => ForceHTTPS::class,
        'pagecache'   => PageCache::class,
        'performance' => PerformanceMetrics::class,
        'isLoggedIn'  => LoginFilter::class,
        'UserFilter'  => UserFilter::class,
    ];

    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf',
        ],
        'after' => [],
    ];

    public array $methods = [];

    public array $filters = [];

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
