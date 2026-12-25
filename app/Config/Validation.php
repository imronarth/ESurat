<?php

namespace Config;

use CodeIgniter\Validation\CreditCardRules;
use App\Validation\CustomRules;
use CodeIgniter\Validation\FileRules;
use CodeIgniter\Validation\FormatRules;
use CodeIgniter\Validation\Rules;

class Validation
{
    //--------------------------------------------------------------------
    // Setup
    //--------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var string[]
     */
    public $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        CustomRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    //--------------------------------------------------------------------
    // Rules
    //--------------------------------------------------------------------
    public $pdf = ['label' => 'Dokumen', 'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]'];
    public $excel = ['label' => 'File Excel', 'rules' => 'uploaded[lampiran]|ext_in[lampiran,xls,xlsx]|max_size[lampiran,10240]'];
    public $date = ['label' => 'Tanggal', 'rules' => 'required|valid_date'];
}
