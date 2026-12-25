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
            // 'csrf',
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

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     *
     * @var array
     */
    public $filters = [
        'isLoggedIn' => [
            'before' =>
            [
                'home',
                'home/*',
                'ba_smit',
                'ba_smit/*',
                'ba_itprgs',
                'ba_itprgs/*',
                'ba_itbusol',
                'ba_itbusol/*',
                'nr_smit',
                'nr_smit/*',
                'nr_itprgs',
                'nr_itprgs/*',
                'nr_itbusol',
                'nr_itbusol/*',
                'sp_smit',
                'sp_smit/*',
                'sp_itbusol',
                'sp_itbusol/*',
                'sp_itprgs',
                'sp_itprgs/*',
                'spk_smit',
                'spk_smit/*',
                'spk_itprgs',
                'spk_itprgs/*',
                'spk_itbusol',
                'spk_itbusol/*',
                'wo_smit',
                'wo_smit/*',
                'wo_itprgs',
                'wo_itprgs/*',
                'wo_itbusol',
                'wo_itbusol/*',
                'pc_smit',
                'pc_smit/*',
                'pc_itprgs',
                'pc_itprgs/*',
                'pc_itbusol',
                'pc_itbusol/*',
                'pks_smit',
                'pks_smit/*',
                'pks_itprgs',
                'pks_itprgs/*',
                'pks_itbusol',
                'pks_itbusol/*',
                'fpsti_smit',
                'fpsti_smit/*',
                'fpsti_itprgs',
                'fpsti_itprgs/*',
                'fpsti_itbusol',
                'fpsti_itbusol/*',
                'user',
                'user/*',
                'profil',
                'profil/*',
                'kodesurat',
                'kodesurat/*',
                'jenissurat',
                'jenissurat/*',
                'baganorg',
                'baganorg/*',
                'clear',
                'clear/*',
                'dokumen',
                'dokumen/*',
                'excel',
                'excel/*',
            ],
            'after' => [
                '/',
                'login',
                'login/*',
                'auth',
                'auth/*',
            ],
        ],
        'UserFilter' => [
            'before' => [
                'ba_smit/viewExcel',
                'ba_smit/deldoc/*',
                'ba_itprgs/viewExcel',
                'ba_itprgs/deldoc/*',
                'ba_itbusol/viewExcel',
                'ba_itbusol/deldoc/*',
                'nr_smit/viewExcel',
                'nr_smit/deldoc/*',
                'nr_itprgs/viewExcel',
                'nr_itprgs/deldoc/*',
                'nr_itbusol/viewExcel',
                'nr_itbusol/deldoc/*',
                'sp_smit/viewExcel',
                'sp_smit/deldoc/*',
                'sp_itbusol/viewExcel',
                'sp_itbusol/deldoc/*',
                'sp_itprgs/viewExcel',
                'sp_itprgs/deldoc/*',
                'spk_smit/viewExcel',
                'spk_smit/deldoc/*',
                'spk_itbusol/viewExcel',
                'spk_itbusol/deldoc/*',
                'spk_itprgs/viewExcel',
                'spk_itprgs/deldoc/*',
                'wo_smit/viewExcel',
                'wo_smit/deldoc/*',
                'wo_itbusol/viewExcel',
                'wo_itbusol/deldoc/*',
                'wo_itprgs/viewExcel',
                'wo_itprgs/deldoc/*',
                'pc_smit/viewExcel',
                'pc_smit/deldoc/*',
                'pc_itbusol/viewExcel',
                'pc_itbusol/deldoc/*',
                'pc_itprgs/viewExcel',
                'pc_itprgs/deldoc/*',
                'pks_smit/viewExcel',
                'pks_smit/deldoc/*',
                'pks_itbusol/viewExcel',
                'pks_itbusol/deldoc/*',
                'pks_itprgs/viewExcel',
                'pks_itprgs/deldoc/*',
                'fpsti_smit/viewExcel',
                'fpsti_smit/deldoc/*',
                'fpsti_itbusol/viewExcel',
                'fpsti_itbusol/deldoc/*',
                'fpsti_itprgs/viewExcel',
                'fpsti_itprgs/deldoc/*',
                'user',
                'user/*',
                'kodesurat',
                'kodesurat/*',
                'jenissurat',
                'jenissurat/*',
                'baganorg',
                'baganorg/*',
                'clear',
                'clear/*',
                'excel',
                'excel/*',
                'dokumen',
                'dokumen/*',
            ]
        ],
    ];
}
