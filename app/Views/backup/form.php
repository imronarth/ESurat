<?php
use Config\Documents;

$delete = $section === 'clear';
$excel = $section === 'excel';
$button = $delete ? 'Hapus Data' : ($excel ? 'Download Excel' : 'Download ZIP');
?>
<section class="content">
    <div class="box <?= $delete ? 'box-danger' : 'box-primary' ?>">
        <div class="box-header with-border"><h3 class="box-title"><?= esc($title) ?></h3></div>
        <?php if ($notice = session('pesan') ?? session('dokumen')) : ?>
            <div class="alert alert-info"><?= esc($notice) ?></div>
        <?php endif ?>
        <?= field_open($section . ($delete ? '/delete' : '/download'), ['id' => 'scope']) ?>
        <div class="box-body">
            <?= field_select('division', Documents::DIVISIONS + ['all' => $excel ? 'Semua Manager' : 'Semua divisi'], 'smit', ['label' => 'Divisi']) ?>
            <?php if (!$excel) : ?>
                <?= field_select('type', array_map(static fn ($item) => $item[0], Documents::TYPES) + ['all' => 'Semua jenis'], 'ba', ['label' => 'Jenis']) ?>
            <?php endif ?>
            <?php if ($delete) : ?>
                <p class="col-sm-offset-2" id="counts" aria-live="polite"></p>
            <?php endif ?>
        </div>
        <div class="box-footer">
            <button type="submit" <?= $delete ? 'disabled' : '' ?> class="btn <?= $delete ? 'btn-danger' : 'btn-primary' ?> col-sm-offset-2"><?= esc($button) ?></button>
        </div>
        </form>
    </div>
</section>
<?php if (!$excel) : ?>
<script>
(() => {
    const form = document.getElementById('scope');
    const division = form.elements.division, kind = form.elements.type;
    const counts = <?= json_encode($counts) ?>;
    const output = document.getElementById('counts');
    function refresh() {
        const all = division.value === 'all';
        if (all) kind.value = 'all';
        for (const option of kind.options) option.disabled = all && option.value !== 'all';
        if (!output) return;
        function total(prefix, key) {
            if (all) return counts[key];
            const group = counts[prefix + division.value];
            return kind.value === 'all' ? Object.values(group).reduce((a,b) => a+b, 0) : group[kind.value];
        }
        output.textContent = total('smp_', 'tot_surat') + ' surat, ' + total('upl_', 'surat_up') + ' file';
    }
    form.addEventListener('change', refresh);
    refresh();
    if (output) form.querySelector('button').disabled = false;
    if (output) form.addEventListener('submit', event => {
        event.preventDefault();
        const text = kind.selectedOptions[0].text + ' • ' + division.selectedOptions[0].text + ' • ' + output.textContent;
        Swal.fire({title: 'Hapus data?', text, icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Hapus', cancelButtonText: 'Batal', focusCancel: true
        }).then(result => { if (result.isConfirmed) form.submit(); });
    });
})();
</script>
<?php endif ?>
