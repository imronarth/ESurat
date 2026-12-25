<?php

namespace Config;

final class Documents
{
    public const DIVISIONS = [
        'smit' => 'Senior Manager IT',
        'itprgs' => 'Manager IT PRGS',
        'itbusol' => 'Manager IT Business Solutions',
    ];

    public const IDS = ['smit' => 1, 'itprgs' => 2, 'itbusol' => 3];

    public const TYPES = [
        'ba' => ['Berita Acara', 'berita_acara', 'PihakPertama'],
        'nr' => ['Notulen Rapat', 'notulen_rapat', 'Menyetujui'],
        'sp' => ['Surat Proses Permintaan Pembayaran', 'sp3', 'dari'],
        'spk' => ['Surat Perintah Kerja', 'spk', 'id_menyetujui'],
        'wo' => ['Work Order', 'work_order', 'PihakPertama'],
        'pc' => ['Project Charter', 'project_charter', 'PihakPertama'],
        'pks' => ['Perjanjian Kerjasama', 'pks', 'PihakPertama'],
        'fpsti' => ['Permintaan Sarana TI', 'fpsti', 'PihakPertama'],
    ];

    // Only types with a verified shared workflow are routed to Documents.
    public const WORKFLOWS = [
        'fpsti' => [8, 'TemplateFPSTI.xlsx'],
        'pks' => [7, 'TemplatePerjanjianKerjasama.xlsx'],
        'pc' => [6, 'TemplateProjectCharter.xlsx'],
        'wo' => [5, 'TemplateWorkOrder.xlsx'],
        'ba' => [1, 'TemplateBeritaAcara.xlsx'],
        'spk' => [4, 'TemplateSPK.xlsx'],
        'nr' => [2, 'TemplateNotulenRapat.xlsx'],
    ];

    public $prefixes = [];

    public function __construct()
    {
        foreach (self::TYPES as $type => $definition) {
            foreach (self::IDS as $division => $id) {
                $this->prefixes[$type . '_' . $division] = compact('type', 'division');
            }
        }
    }

    public static function validScope($division, $type): bool
    {
        return is_string($division) && is_string($type)
            && (($division === 'all' && $type === 'all')
                || (isset(self::IDS[$division]) && ($type === 'all' || isset(self::TYPES[$type]))));
    }

    public static function folder(string $division, string $type): string
    {
        if (!self::validScope($division, $type)) {
            throw new \InvalidArgumentException('Unknown document scope');
        }
        if ($division === 'all') {
            return '';
        }
        return $division . ($type === 'all' ? '' : '/' . ($type === 'sp' ? 'sp3' : $type));
    }
}
