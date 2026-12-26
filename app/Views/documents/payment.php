<?= field_text('ditujukantext', ['label' => 'Ditujukan', 'readonly' => 'readonly',
    'value' => $record['ditujukan_nama'] ?? $payee['nama_bagan'] ?? '']) ?>
<?= field_text('daritext', ['label' => 'Dari', 'readonly' => 'readonly',
    'value' => $record['dari_nama'] ?? $organisation['nama_bagan'] ?? '']) ?>
<?php foreach (['gl_account' => 'GL Account', 'po' => 'PO', 'sa' => 'SA', 'cost_ctr' => 'Cost Center',
    'no_kontrak' => 'No Kontrak', 'inf_byr' => 'Untuk Pembayaran', 'user' => 'Vendor'] as $field => $caption) : ?>
    <?= field_text($field, ['label' => $caption, 'required' => !in_array($field, ['po', 'no_kontrak'], true),
        'value' => $record[$field === 'user' ? 'user_sp3' : $field] ?? '']) ?>
<?php endforeach ?>
<?= view('documents/amount') ?>
<?= field_date('hc_give', ['label' => 'Hardcopy Diserahkan', 'value' => substr($record['hc_give'] ?? '', 0, 10)]) ?>
