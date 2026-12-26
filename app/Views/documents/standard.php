<?= field_text('pihakpertama', ['label' => $senderLabel, 'readonly' => 'readonly',
    'value' => $record[$sender] ?? $organisation['nama_bagan'] ?? '']) ?>
<?= field_text($recipient, ['label' => $recipientLabel, 'maxlength' => 50, 'required' => true,
    'value' => $record[$recipient] ?? '']) ?>
<?= field_text('perihal', ['label' => 'Perihal', 'maxlength' => 300, 'required' => true,
    'value' => $record['perihal'] ?? '']) ?>
<?php if ($type === 'spk') : ?>
    <?= view('documents/amount') ?>
<?php endif ?>
