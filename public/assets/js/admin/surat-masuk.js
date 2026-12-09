function showDetailSurat(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailSuratMasuk'));
    modal.show();

    fetch(`/admin/surat-masuk/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.data;
        document.getElementById('detail_no_surat_title').innerText = data.no_surat;
        const dokumenSection = renderDokumenDetailHtml(res.dokumen_url, res.file_name, res.file_ext, res.download_url);

        document.getElementById('detailSuratContent').innerHTML = `
            <div class="row g-4 text-start">
                <div class="col-12">
                    <div class="form-label-figma">Asal Surat *</div>
                    <div class="fw-medium text-dark">${data.asal_surat}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Tanggal Masuk Surat *</div>
                    <div class="fw-medium text-dark">${data.tgl_masuk ? data.tgl_masuk.substring(0, 10) : '-'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Tanggal Surat Diterima *</div>
                    <div class="fw-medium text-dark">${data.tgl_surat_diterima ? data.tgl_surat_diterima.substring(0, 10) : (data.tgl_masuk ? data.tgl_masuk.substring(0, 10) : '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Nomor Surat *</div>
                    <div class="fw-medium text-dark">${data.no_surat}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Tujuan *</div>
                    <div class="fw-medium text-dark">${(data.tujuan || '-').replace(/Bimbingan Konseling/g, 'Bimbingan Klien')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Perihal *</div>
                    <div class="fw-medium text-dark">${data.perihal}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Lampiran</div>
                    <div class="fw-medium text-dark">${data.lampiran || '-'}</div>
                </div>
                ${data.keterangan ? `
                <div class="col-12">
                    <div class="form-label-figma">Keterangan</div>
                    <div class="fw-medium text-dark">${data.keterangan}</div>
                </div>` : ''}
                ${dokumenSection}
            </div>
        `;

        document.getElementById('detail_btn_delete').onclick = function () {
            modal.hide();
            confirmDeleteSurat(data.id_surat_masuk, data.no_surat);
        };

        document.getElementById('detail_btn_edit').onclick = function () {
            modal.hide();
            showEditSurat(data.id_surat_masuk);
        };
    });
}

function showEditSurat(id) {
    fetch(`/admin/surat-masuk/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.data;
        document.getElementById('formEditSuratMasuk').action = `/admin/surat-masuk/${data.id_surat_masuk}`;
        document.getElementById('edit_asal_surat').value = data.asal_surat;
        document.getElementById('edit_tgl_masuk').value = data.tgl_masuk ? data.tgl_masuk.substring(0, 10) : '';
        document.getElementById('edit_tgl_diterima').value = data.tgl_surat_diterima ? data.tgl_surat_diterima.substring(0, 10) : (data.tgl_masuk ? data.tgl_masuk.substring(0, 10) : '');
        document.getElementById('edit_no_surat').value = data.no_surat;
        document.getElementById('edit_tujuan').value = (data.tujuan || '').replace(/Bimbingan Konseling/g, 'Bimbingan Klien');
        document.getElementById('edit_perihal').value = data.perihal;
        document.getElementById('edit_lampiran').value = data.lampiran || '';
        document.getElementById('edit_keterangan').value = data.keterangan || '';

        renderEditFilePreview('edit_sm_file_preview_box', 'sm_edit_filename', res.dokumen_url, res.file_name, res.file_ext, res.download_url);

        const modal = new bootstrap.Modal(document.getElementById('modalEditSuratMasuk'));
        modal.show();
    });
}

function confirmDeleteSurat(id, noSurat) {
    document.getElementById('formDeleteSuratMasuk').action = `/admin/surat-masuk/${id}`;
    const modal = new bootstrap.Modal(document.getElementById('modalDeleteSuratMasuk'));
    modal.show();
}
