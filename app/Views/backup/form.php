<?php
use Config\Documents;

$delete = $section === 'clear';
$excel = $section === 'excel';
$divisions = Documents::DIVISIONS + ['all' => 'Semua divisi'];
$types = array_map(static fn ($item) => $item[0], Documents::TYPES) + ['all' => 'Semua jenis'];
if ($delete) {
    $divisions = ['' => 'Pilih divisi'] + $divisions;
    $types = ['' => 'Pilih jenis surat'] + $types;
}
[$icon, $heading, $description, $button] = [
    'dokumen' => ['file-archive-o', 'Arsip dokumen', 'Unduh file yang telah diunggah dalam satu arsip ZIP.', 'Unduh ZIP'],
    'excel' => ['file-excel-o', 'Arsip data surat', 'Unduh satu file Excel per jenis surat untuk setiap divisi dalam satu arsip ZIP.', 'Unduh arsip Excel'],
    'clear' => ['trash-o', 'Hapus surat dan file', 'Pilih data yang akan dihapus, lalu periksa jumlah surat dan file.', 'Hapus data'],
][$section];
?>
<div class="backup-page backup-<?= esc($section) ?>">
    <?php if ($notice = session('pesan') ?? session('dokumen')) : ?>
        <div class="alert alert-info" role="status"><?= esc($notice) ?></div>
    <?php endif ?>
    <?= field_open($section . ($delete ? '/delete' : '/download'), [
        'id' => 'scope', 'class' => 'backup-panel', 'data-section' => $section,
        'data-types' => count(Documents::TYPES), 'data-divisions' => count(Documents::DIVISIONS),
    ]) ?>
        <header class="backup-heading">
            <i class="fa fa-<?= esc($icon) ?>" aria-hidden="true"></i>
            <div>
                <h2><?= esc($heading) ?></h2>
                <p><?= esc($description) ?></p>
            </div>
        </header>
        <div class="backup-body">
            <div class="backup-fields">
                <label for="division">Divisi</label>
                <?= form_dropdown('division', $divisions, $delete ? '' : 'smit', [
                    'id' => 'division', 'class' => 'form-control', 'required' => 'required',
                ]) ?>
                <?php if (!$excel) : ?>
                    <label for="type">Jenis surat</label>
                    <?= form_dropdown('type', $types, $delete ? '' : 'ba', [
                        'id' => 'type', 'class' => 'form-control', 'required' => 'required', 'aria-describedby' => 'type-hint',
                    ]) ?>
                    <p id="type-hint">Jika memilih semua divisi, semua jenis surat akan disertakan.</p>
                <?php else : ?>
                    <p>Semua jenis surat disertakan. Untuk mengunduh lampiran, gunakan <a href="<?= site_url('dokumen') ?>">Backup Dokumen (ZIP)</a>.</p>
                <?php endif ?>
                <?php if ($delete) : ?>
                    <div class="backup-warning">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <div><strong>Penghapusan bersifat permanen.</strong>
                            <p>Simpan <a href="<?= site_url('excel') ?>">data surat</a> dan <a href="<?= site_url('dokumen') ?>">dokumen</a> sebelum melanjutkan.</p>
                        </div>
                    </div>
                <?php endif ?>
            </div>
            <div class="backup-summary" aria-live="polite" aria-atomic="true">
                <h3><?= $delete ? 'Data yang akan dihapus' : 'Ringkasan unduhan' ?></h3>
                <dl>
                    <dt>Divisi</dt>
                    <dd id="division-name"><?= $delete ? 'Belum dipilih' : esc($divisions['smit']) ?></dd>
                    <dt>Jenis surat</dt>
                    <dd id="type-name"><?= $delete ? 'Belum dipilih' : esc($types[$excel ? 'all' : 'ba']) ?></dd>
                </dl>
                <?php if ($delete) : ?>
                    <p id="counts">Pilih divisi dan jenis surat untuk melihat jumlah data.</p>
                <?php else : ?>
                    <p><i class="fa fa-file-archive-o" aria-hidden="true"></i>
                        <span id="archive-format"><?= $excel ? count(Documents::TYPES) . ' file Excel dalam ZIP' : 'Dokumen dalam ZIP' ?></span>
                    </p>
                <?php endif ?>
            </div>
        </div>
        <footer class="backup-footer">
            <button type="submit" disabled class="btn <?= $delete ? 'btn-danger' : 'btn-primary' ?>">
                <i class="fa fa-<?= $delete ? 'trash-o' : 'download' ?>" aria-hidden="true"></i> <?= esc($button) ?>
            </button>
        </footer>
        <noscript><p class="alert alert-warning">Aktifkan JavaScript untuk melanjutkan.</p></noscript>
    </form>
</div>
<?php if ($delete) : ?>
    <script type="application/json" id="backup-counts"><?= json_encode($counts, JSON_HEX_TAG) ?></script>
<?php endif ?>
<script defer src="<?= base_url('template/js/backup.js') ?>"></script>
