function previewFoto(url, nama, tgl) {
    document.getElementById('previewFotoImg').src = url;
    document.getElementById('previewFotoTitle').innerText = `Foto Presensi: ${nama} (${tgl})`;
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewFoto'));
    modal.show();
}

function showDetailKehadiran(id) {
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailKehadiran'));
    document.getElementById('detail_kehadiran_subtitle').innerText = 'Rincian bukti kehadiran klien.';
    document.getElementById('detailKehadiranContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status"></div>
        </div>
    `;
    modal.show();

    fetch(`/pk/kehadiran/${id}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
        if (!res.ok) {
            throw new Error(`HTTP ${res.status}`);
        }
        return res.json();
    })
    .then(res => {
        const kh = res.kehadiran;
        const klien = res.klien;
        const fotoUrl = res.foto_url || (kh.foto_kehadiran ? '/storage/' + kh.foto_kehadiran : null);
        const statusNama = res.status_kehadiran || kh.status_kehadiran || (res.jadwal && res.jadwal.status_bimbingan ? res.jadwal.status_bimbingan.nama_status : 'Hadir');

        let statusClass = 'status-pill-hadir';
        const sLower = statusNama.toLowerCase();
        if (sLower.includes('tidak') || sLower.includes('absen')) statusClass = 'status-pill-tidak-hadir';
        else if (sLower.includes('ulang')) statusClass = 'status-pill-dijadwalkan-ulang';
        else if (sLower.includes('terjadwal')) statusClass = 'status-pill-terjadwal';

        let fotoSection = '';
        if (fotoUrl) {
            const isPdf = fotoUrl.toLowerCase().endsWith('.pdf');
            fotoSection = isPdf
                ? `<div class="p-3 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                        <a href="${fotoUrl}" target="_blank" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px;">
                            <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                            <span>Buka Dokumen PDF</span>
                        </a>
                   </div>`
                : `<div class="p-3 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                        <a href="${fotoUrl}" target="_blank" title="Klik untuk membuka ukuran penuh">
                            <img src="${fotoUrl}" class="rounded-3 shadow-sm" style="max-height: 180px; max-width: 100%; object-fit: contain; cursor: pointer; border: 2px solid #CBD5E1;">
                        </a>
                   </div>`;
        } else {
            fotoSection = `<div class="p-3 text-center rounded-3 text-muted small" style="background-color: #F8FAFC; border: 1px dashed #CBD5E1;">
                    <i class="bi bi-camera me-1"></i> Tidak ada unggahan bukti dokumentasi.
               </div>`;
        }

        document.getElementById('detail_kehadiran_subtitle').innerText = (klien ? klien.nama_klien : 'Klien') + ' - ' + (res.formatted_tgl || '-');
        document.getElementById('detailKehadiranContent').innerHTML = `
            <div class="row g-4 text-start">
                <div class="col-md-6">
                    <div class="form-label-figma">Nama Klien</div>
                    <div class="fw-medium text-dark">${klien ? klien.nama_klien : '-'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">No. Register</div>
                    <div class="fw-medium text-dark">${klien ? klien.no_register : '-'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Tanggal Hadir</div>
                    <div class="fw-medium text-dark">${res.tgl_hadir_ymd || (kh.tgl_hadir ? kh.tgl_hadir.substring(0, 10) : '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Jam</div>
                    <div class="fw-medium text-dark">${kh.jam_hadir ? kh.jam_hadir.substring(0, 5) : '-'} WITA</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Status Kehadiran</div>
                    <div>
                        <span class="${statusClass}">● ${statusNama}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Evaluasi Perkembangan</div>
                    <div class="fw-medium text-dark">${kh.evaluasi || '-'}</div>
                </div>
                <div class="col-12 mt-3 pt-3 border-top">
                    <div class="form-label-figma mb-2" style="font-weight: 600; color: #102A45; font-size: 0.88rem;">Foto Bukti Kehadiran</div>
                    ${fotoSection}
                </div>
            </div>
        `;
    })
    .catch(() => {
        document.getElementById('detailKehadiranContent').innerHTML = `<div class="alert alert-danger">Gagal memuat detail kehadiran.</div>`;
    });
}

function showEditKehadiran(id) {
    fetch(`/pk/kehadiran/${id}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
        if (!res.ok) {
            throw new Error(`HTTP ${res.status}`);
        }
        return res.json();
    })
    .then(res => {
        const kh = res.kehadiran;
        document.getElementById('formEditKehadiran').action = `/pk/kehadiran/${kh.id_kehadiran}`;
        document.getElementById('edit_kehadiran_id_klien').value = kh.id_klien;
        document.getElementById('edit_kehadiran_id_jadwal').value = kh.id_jadwal_bimbingan || '';
        document.getElementById('edit_kehadiran_tgl_hadir').value = res.tgl_hadir_ymd || (kh.tgl_hadir ? kh.tgl_hadir.substring(0, 10) : '');
        document.getElementById('edit_kehadiran_jam_hadir').value = kh.jam_hadir ? kh.jam_hadir.substring(0, 5) : '';

        const statusSelect = document.getElementById('edit_kehadiran_status');
        const resolvedStatus = res.status_kehadiran || kh.status_kehadiran || (res.jadwal && res.jadwal.status_bimbingan ? res.jadwal.status_bimbingan.nama_status : 'Hadir');
        const hasOption = Array.from(statusSelect.options).some(opt => opt.value === resolvedStatus);
        statusSelect.value = hasOption ? resolvedStatus : 'Hadir';

        document.getElementById('edit_kehadiran_evaluasi').value = kh.evaluasi || '';

        const editFileInput = document.getElementById('edit_upload_presensi_file');
        if (editFileInput) {
            editFileInput.value = '';
        }
        const editBase64Input = document.getElementById('foto_kehadiran_base64_edit');
        if (editBase64Input) {
            editBase64Input.value = '';
        }
        document.getElementById('edit_presensi_filename').innerText = 'Klik untuk mengganti foto dokumentasi (Opsional)';
        if (typeof setKehadiranMediaMode === 'function') {
            setKehadiranMediaMode('edit', 'upload');
        }

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditKehadiran'));
        modal.show();
    })
    .catch(() => {
        alert('Gagal memuat data kehadiran untuk diedit.');
    });
}

function confirmDeleteKehadiran(id, namaKlien, tgl) {
    document.getElementById('formDeleteKehadiran').action = `/pk/kehadiran/${id}`;
    document.getElementById('deleteKehadiranKlien').innerText = namaKlien;

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDeleteKehadiran'));
    modal.show();
}

// Stop camera streams when modals close
document.addEventListener('DOMContentLoaded', function () {
    ['modalTambahKehadiran', 'modalEditKehadiran'].forEach(modalId => {
        const el = document.getElementById(modalId);
        if (el) {
            el.addEventListener('hidden.bs.modal', function () {
                const ctx = (modalId === 'modalTambahKehadiran') ? 'tambah' : 'edit';
                stopRealtimeCamera(ctx);
            });
        }
    });
});
