function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
}

function showDetailKlien(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailKlien'));
    modal.show();

    document.getElementById('detail_klien_nama_title').innerText = 'Memuat data...';
    document.getElementById('detailKlienContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status"></div>
        </div>
    `;

    fetch(`/pk/klien/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.klien;
        document.getElementById('detail_klien_nama_title').innerText = data.nama_klien;
        document.getElementById('detailKlienContent').innerHTML = `
            <div class="row g-4 text-start">
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Nomor Registrasi</div>
                    <div class="fw-semibold text-dark">${escapeHtml(data.no_register)}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Nama Klien</div>
                    <div class="fw-semibold text-dark">${escapeHtml(data.nama_klien)}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Asal UPT</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.asal_upt || '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Tindak Pidana</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.tindak_pidana || '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Jenis Bimbingan</div>
                    <div class="fw-medium text-dark">
                        <span class="badge ${data.jenis_bimbingan === 'Pembebasan Bersyarat (PB)' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-dark'} px-2 py-1" style="border-radius: 50px;">
                            ${escapeHtml(data.jenis_bimbingan || '-')}
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Jenis Kelamin</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.jenis_kelamin || '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma text-muted small">Nomor Telepon</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.nomor_telepon || '-')}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma text-muted small">Alamat</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.alamat || '-')}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma text-muted small">Keterangan</div>
                    <div class="fw-medium text-dark">${escapeHtml(data.keterangan || '-')}</div>
                </div>
            </div>
        `;

        document.getElementById('detail_klien_btn_edit').onclick = function () {
            modal.hide();
            showEditKlien(data.id_klien);
        };
    });
}

function showEditKlien(id) {
    fetch(`/pk/klien/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.klien;
        document.getElementById('formEditKlien').action = `/pk/klien/${data.id_klien}`;
        document.getElementById('edit_no_register').value = data.no_register || '';
        document.getElementById('edit_nama_klien').value = data.nama_klien || '';
        document.getElementById('edit_asal_upt').value = data.asal_upt || '';
        document.getElementById('edit_tindak_pidana').value = data.tindak_pidana || '';
        document.getElementById('edit_jenis_bimbingan').value = data.jenis_bimbingan || '';
        document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin || '';
        document.getElementById('edit_telepon').value = formatTeleponStrip(data.nomor_telepon || '');
        document.getElementById('edit_alamat').value = data.alamat || '';
        document.getElementById('edit_keterangan').value = data.keterangan || '';

        const modal = new bootstrap.Modal(document.getElementById('modalEditKlien'));
        modal.show();
    });
}

function confirmDeleteKlien(id, namaKlien) {
    document.getElementById('formDeleteKlien').action = `/pk/klien/${id}`;
    const modal = new bootstrap.Modal(document.getElementById('modalDeleteKlien'));
    modal.show();
}

// Auto format nomor telepon setiap 4 digit dengan strip (-) (contoh: 0812-3456-7890)
function formatTeleponStrip(val) {
    if (!val) return '';
    const digits = val.replace(/[^0-9]/g, '').substring(0, 13);
    const parts = [];
    for (let i = 0; i < digits.length; i += 4) {
        parts.push(digits.substring(i, i + 4));
    }
    return parts.join('-');
}

document.addEventListener('DOMContentLoaded', function () {
    const phoneInputs = document.querySelectorAll('input[name="nomor_telepon"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function () {
            this.value = formatTeleponStrip(this.value);
        });
        input.addEventListener('paste', function () {
            setTimeout(() => {
                this.value = formatTeleponStrip(this.value);
            }, 10);
        });
    });
});
