function showDetailSuratKeluar(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailSuratKeluar'));
    modal.show();

    fetch(`/admin/surat-keluar/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.data;
        document.getElementById('detail_sk_no_title').innerText = data.no_surat;
        const dokumenSection = renderDokumenDetailHtml(res.dokumen_url, res.file_name, res.file_ext, res.download_url);

        document.getElementById('detailSuratKeluarContent').innerHTML = `
            <div class="row g-4 text-start">
                <div class="col-12">
                    <div class="form-label-figma">Jenis Surat *</div>
                    <div class="fw-medium text-dark">${data.surat ? data.surat.nama_surat : 'Surat Dinas'}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma">Tanggal Surat *</div>
                    <div class="fw-medium text-dark">${data.tgl_keluar ? data.tgl_keluar.substring(0, 10) : '-'}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma">Nomor Surat *</div>
                    <div class="fw-medium text-dark">${data.no_surat}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma">Perihal *</div>
                    <div class="fw-medium text-dark">${data.perihal}</div>
                </div>
                <div class="col-12">
                    <div class="form-label-figma">Tujuan *</div>
                    <div class="fw-medium text-dark">${(data.tujuan_surat || '-').replace(/Bimbingan Konseling/g, 'Bimbingan Klien')}</div>
                </div>
                ${dokumenSection}
            </div>
        `;

        document.getElementById('detail_sk_btn_delete').onclick = function () {
            modal.hide();
            confirmDeleteSuratKeluar(data.id_surat_keluar, data.no_surat);
        };

        document.getElementById('detail_sk_btn_edit').onclick = function () {
            modal.hide();
            showEditSuratKeluar(data.id_surat_keluar);
        };
    });
}

function showEditSuratKeluar(id) {
    fetch(`/admin/surat-keluar/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.data;
        document.getElementById('formEditSuratKeluar').action = `/admin/surat-keluar/${data.id_surat_keluar}`;
        document.getElementById('edit_sk_id_surat').value = data.id_surat;
        document.getElementById('edit_sk_tgl_keluar').value = data.tgl_keluar ? data.tgl_keluar.substring(0, 10) : '';
        document.getElementById('edit_sk_no_surat').value = data.no_surat;
        document.getElementById('edit_sk_perihal').value = data.perihal;
        document.getElementById('edit_sk_tujuan').value = (data.tujuan_surat || '').replace(/Bimbingan Konseling/g, 'Bimbingan Klien');

        renderEditFilePreview('edit_sk_file_preview_box', 'sk_edit_filename', res.dokumen_url, res.file_name, res.file_ext, res.download_url);

        const modal = new bootstrap.Modal(document.getElementById('modalEditSuratKeluar'));
        modal.show();
    });
}

function confirmDeleteSuratKeluar(id, noSurat) {
    document.getElementById('formDeleteSuratKeluar').action = `/admin/surat-keluar/${id}`;
    const modal = new bootstrap.Modal(document.getElementById('modalDeleteSuratKeluar'));
    modal.show();
}
