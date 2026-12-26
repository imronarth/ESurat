<?php $amount = $record['tot_sp3'] ?? $record['nominal'] ?? null; ?>
<div class="form-group <?= $validation->hasError('jumlah') ? 'has-error' : '' ?>">
    <?= field_label('jumlah', 'Nominal', true) ?>
    <div class="col-sm-10">
        <div class="input-group">
            <span class="input-group-addon">
                <?= form_dropdown('currency_jumlah', ['IDR' => 'IDR', 'USD' => 'USD'], old('currency_jumlah', $record['currency'] ?? 'IDR')) ?>
            </span>
            <input class="form-control" id="jumlah" name="jumlah" inputmode="numeric"
                   value="<?= old('jumlah', isset($amount) ? number_format($amount, 0, ',', '.') : '') ?>">
        </div>
        <?= field_error('jumlah') ?>
        <?= field_error('currency_jumlah') ?>
    </div>
</div>
