(() => {
    const form = document.getElementById('scope');
    const division = form.elements.namedItem('division');
    const kind = form.elements.namedItem('type');
    const submit = form.querySelector('button[type="submit"]');
    const divisionName = document.getElementById('division-name');
    const typeName = document.getElementById('type-name');
    const output = document.getElementById('counts');
    const deleting = form.dataset.section === 'clear';
    const counts = deleting ? JSON.parse(document.getElementById('backup-counts').textContent) : null;
    const format = new Intl.NumberFormat('id-ID');
    let previousDivision = division.value;

    function total(prefix, key) {
        if (division.value === 'all') return counts[key];
        const group = counts[prefix + division.value];
        return kind.value === 'all' ? Object.values(group).reduce((a, b) => a + b, 0) : group[kind.value];
    }

    function refresh() {
        const all = division.value === 'all';
        divisionName.textContent = division.value ? division.selectedOptions[0].text : 'Belum dipilih';
        if (!kind) {
            const files = Number(form.dataset.types) * (all ? Number(form.dataset.divisions) : 1);
            document.getElementById('archive-format').textContent = files + ' file Excel dalam ZIP';
            submit.disabled = false;
            return;
        }

        // Keep the select enabled so that the POST always includes the type.
        for (const option of kind.options) option.disabled = all && option.value !== 'all';
        if (all) kind.value = 'all';
        else if (deleting && previousDivision !== division.value) kind.value = '';
        else if (previousDivision === 'all') kind.value = 'ba';
        previousDivision = division.value;
        kind.disabled = !division.value;
        typeName.textContent = kind.value ? kind.selectedOptions[0].text : 'Belum dipilih';
        submit.disabled = !division.value || !kind.value;
        if (!deleting) return;

        if (submit.disabled) {
            output.textContent = 'Pilih divisi dan jenis surat untuk melihat jumlah data.';
            return;
        }
        const rows = total('smp_', 'tot_surat');
        const files = total('upl_', 'surat_up');
        const empty = rows === 0 && files === 0;
        output.textContent = empty ? 'Tidak ada data untuk dihapus.'
            : format.format(rows) + ' surat dan ' + format.format(files) + ' file';
        submit.disabled = empty;
    }

    if (deleting) {
        form.addEventListener('submit', event => {
            event.preventDefault();
            if (submit.disabled) return;
            const selectedDivision = division.value;
            const selectedType = kind.value;
            const message = typeName.textContent + ' · ' + divisionName.textContent;
            const title = 'Hapus ' + output.textContent + '?';
            if (!window.Swal) {
                if (window.confirm(title + '\n' + message + '\nPenghapusan bersifat permanen.')) form.submit();
                return;
            }
            Swal.fire({
                titleText: title,
                text: message + '. Data tidak dapat dipulihkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus permanen',
                confirmButtonColor: '#b42318',
                cancelButtonText: 'Batal',
                focusCancel: true,
                reverseButtons: true
            }).then(result => {
                if (result.isConfirmed && selectedDivision === division.value && selectedType === kind.value) {
                    form.submit();
                }
            });
        });
    }
    form.addEventListener('change', refresh);
    refresh();
})();
