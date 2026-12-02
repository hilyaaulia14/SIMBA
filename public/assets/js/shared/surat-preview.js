function handleEditFileChange(input, labelId, previewBoxId) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        document.getElementById(labelId).innerText = "File baru dipilih: " + file.name;

        const existingNewPreview = document.getElementById(previewBoxId + '_new');
        if (existingNewPreview) existingNewPreview.remove();

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const newBox = document.createElement('div');
                newBox.id = previewBoxId + '_new';
                newBox.className = 'mt-2 p-2 bg-white rounded border text-center';
                newBox.innerHTML = `
                    <div class="small fw-semibold text-primary mb-1">Pratinjau File Baru Terpilih:</div>
                    <img src="${e.target.result}" alt="Preview Baru" class="rounded shadow-sm" style="max-height: 140px; max-width: 100%; object-fit: contain;">
                `;
                input.closest('.upload-dropzone-figma').before(newBox);
            };
            reader.readAsDataURL(file);
        }
    }
}

function renderDokumenDetailHtml(dokumenUrl, fileName, fileExt, downloadUrl) {
    if (!dokumenUrl) {
        return `
            <div class="col-12 mt-3 pt-3 border-top">
                <div class="form-label-figma mb-2" style="font-weight: 600; color: #102A45; font-size: 0.88rem;">File Arsip Dokumen</div>
                <div class="p-3 text-center rounded-3 text-muted small" style="background-color: #F8FAFC; border: 1px dashed #CBD5E1;">
                    <i class="bi bi-file-earmark-x me-1"></i> Belum ada file arsip dokumen yang diunggah untuk surat ini.
                </div>
            </div>
        `;
    }

    const ext = (fileExt || (fileName ? fileName.split('.').pop() : '')).toLowerCase();
    const isImage = ['jpg', 'jpeg', 'png', 'svg', 'webp', 'gif'].includes(ext);
    const isPdf = ext === 'pdf';
    const isWord = ['doc', 'docx'].includes(ext);

    let iconClass = 'bi-file-earmark-text text-secondary';
    let typeBadge = '<span class="badge" style="background-color: #F1F5F9; color: #475569; font-size: 0.72rem;">Dokumen</span>';

    if (isPdf) {
        iconClass = 'bi-file-earmark-pdf-fill text-danger';
        typeBadge = '<span class="badge" style="background-color: #FEE2E2; color: #DC2626; font-size: 0.72rem;">PDF</span>';
    } else if (isImage) {
        iconClass = 'bi-file-earmark-image-fill text-primary';
        typeBadge = '<span class="badge" style="background-color: #E0F2FE; color: #0284C7; font-size: 0.72rem;">Gambar</span>';
    } else if (isWord) {
        iconClass = 'bi-file-earmark-word-fill text-primary';
        typeBadge = '<span class="badge" style="background-color: #DBEAFE; color: #2563EB; font-size: 0.72rem;">Word</span>';
    }

    let previewBody = '';
    if (isPdf) {
        previewBody = `
            <div class="rounded-3 overflow-hidden border mt-2 shadow-sm simba-pdf-preview-box" style="height: 380px; background-color: #525659;">
                <iframe src="${dokumenUrl}#toolbar=0" width="100%" height="100%" style="border: none;"></iframe>
            </div>
        `;
    } else if (isImage) {
        previewBody = `
            <div class="p-2 text-center rounded-3 border bg-white mt-2">
                <a href="${dokumenUrl}" target="_blank" title="Klik untuk membuka ukuran penuh">
                    <img src="${dokumenUrl}" alt="Arsip Surat" class="img-fluid rounded-2 shadow-sm" style="max-height: 340px; object-fit: contain; cursor: pointer;">
                </a>
            </div>
        `;
    } else {
        previewBody = `
            <div class="p-3 rounded-3 border bg-white mt-2 d-flex align-items-center gap-3">
                <i class="bi bi-file-earmark-arrow-down-fill text-primary fs-3"></i>
                <div class="small text-muted">
                    Pratinjau langsung tidak tersedia untuk format berkas ini di peramban. Silakan buka atau unduh berkas menggunakan tombol di atas.
                </div>
            </div>
        `;
    }

    return `
        <div class="col-12 mt-3 pt-3 border-top">
            <div class="form-label-figma mb-2" style="font-weight: 600; color: #102A45; font-size: 0.88rem;">File Arsip Dokumen</div>
            <div class="p-3 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 simba-doc-header">
                    <div class="d-flex align-items-center gap-2 simba-doc-info">
                        <i class="bi ${iconClass} fs-3 flex-shrink-0"></i>
                        <div style="min-width: 0; flex: 1;">
                            <div class="fw-semibold text-dark text-truncate simba-doc-filename" style="max-width: 320px;" title="${fileName || 'Berkas Dokumen'}">${fileName || 'Berkas Dokumen'}</div>
                            <div>${typeBadge}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 simba-doc-actions">
                        <a href="${dokumenUrl}" target="_blank" class="btn-preview-figma">
                            <i class="bi bi-eye"></i> Preview
                        </a>
                        <a href="${downloadUrl}" class="btn-unduh-figma">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                    </div>
                </div>
                ${previewBody}
            </div>
        </div>
    `;
}

function renderEditFilePreview(previewContainerId, labelId, dokumenUrl, fileName, fileExt, downloadUrl) {
    const previewBox = document.getElementById(previewContainerId);
    const existingNewPreview = document.getElementById(previewContainerId + '_new');
    if (existingNewPreview) existingNewPreview.remove();

    if (dokumenUrl) {
        const ext = (fileExt || (fileName ? fileName.split('.').pop() : '')).toLowerCase();
        const isImage = ['jpg', 'jpeg', 'png', 'svg', 'webp', 'gif'].includes(ext);
        const isPdf = ext === 'pdf';

        let iconClass = 'bi-file-earmark-text text-secondary';
        if (isPdf) iconClass = 'bi-file-earmark-pdf-fill text-danger';
        else if (isImage) iconClass = 'bi-file-earmark-image-fill text-primary';
        else if (['doc', 'docx'].includes(ext)) iconClass = 'bi-file-earmark-word-fill text-primary';

        let compactPreview = '';
        if (isImage) {
            compactPreview = `
                <div class="mt-2 text-center bg-white p-2 rounded border">
                    <a href="${dokumenUrl}" target="_blank" title="Klik untuk membuka foto/gambar">
                        <img src="${dokumenUrl}" alt="Pratinjau" class="rounded shadow-sm" style="max-height: 140px; max-width: 100%; object-fit: contain; cursor: pointer;">
                    </a>
                </div>
            `;
        } else if (isPdf) {
            compactPreview = `
                <div class="mt-2 rounded overflow-hidden border shadow-sm" style="height: 180px; background-color: #525659;">
                    <iframe src="${dokumenUrl}#toolbar=0" width="100%" height="100%" style="border: none;"></iframe>
                </div>
            `;
        }

        previewBox.innerHTML = `
            <div class="p-3 rounded-3 border" style="background-color: #F8FAFC; border-color: #CBD5E1 !important;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 simba-doc-header">
                    <div class="d-flex align-items-center gap-2 simba-doc-info">
                        <i class="bi ${iconClass} fs-3 flex-shrink-0"></i>
                        <div style="min-width: 0; flex: 1;">
                            <div class="fw-semibold text-dark text-truncate simba-doc-filename" style="max-width: 260px;" title="${fileName}">${fileName}</div>
                            <span class="badge" style="background-color: #DCFCE7; color: #16A34A; font-size: 0.72rem; font-weight: 500;">
                                <i class="bi bi-check-circle me-1"></i> File Tersimpan
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 simba-doc-actions">
                        <a href="${dokumenUrl}" target="_blank" class="btn-preview-figma">
                            <i class="bi bi-eye"></i> Preview
                        </a>
                        <a href="${downloadUrl}" class="btn-unduh-figma">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                    </div>
                </div>
                ${compactPreview}
                <div class="text-muted mt-2" style="font-size: 0.75rem;">
                    <i class="bi bi-info-circle me-1"></i> Gunakan area di bawah jika ingin mengganti file arsip ini dengan file baru.
                </div>
            </div>
        `;
        document.getElementById(labelId).innerText = "Ganti file dengan berkas baru (Opsional)";
    } else {
        previewBox.innerHTML = `
            <div class="p-2 mb-1 text-muted small" style="background-color: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 8px;">
                <i class="bi bi-info-circle me-1"></i> Belum ada file arsip yang diunggah untuk surat ini.
            </div>
        `;
        document.getElementById(labelId).innerText = "Unggah file PDF/Word";
    }
}
