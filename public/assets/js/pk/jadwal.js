function showDetailJadwal(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailJadwal'));
    modal.show();

    fetch(`/pk/jadwal/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.jadwal;
        const fotoUrl = res.foto_url || (data.kehadiran ? (data.kehadiran.foto_url || (data.kehadiran.foto_kehadiran ? '/storage/' + data.kehadiran.foto_kehadiran : null)) : null);
        document.getElementById('detail_jadwal_klien_title').innerText = data.klien ? data.klien.nama_klien : '-';

        let fotoBuktiHtml = '';
        if (fotoUrl) {
            const isPdf = fotoUrl.toLowerCase().endsWith('.pdf');
            const mediaPreview = isPdf
                ? `<a href="${fotoUrl}" target="_blank" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2 px-3 py-2" style="border-radius: 8px;">
                        <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                        <span>Buka Dokumen PDF</span>
                   </a>`
                : `<a href="${fotoUrl}" target="_blank" title="Klik untuk membuka ukuran penuh">
                        <img src="${fotoUrl}" alt="Bukti Kehadiran" class="rounded-3 shadow-sm img-fluid" style="max-height: 140px; max-width: 220px; object-fit: contain; cursor: pointer; border: 2px solid #CBD5E1;">
                   </a>`;

            fotoBuktiHtml = `
                <div class="col-12 mt-3 pt-3 border-top">
                    <div class="form-label-figma mb-2" style="font-weight: 600; color: #102A45; font-size: 0.88rem;">Bukti Dokumentasi Kehadiran</div>
                    <div class="p-3 rounded-3" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                            ${mediaPreview}
                            <div class="small" style="color: #475569;">
                                <div class="mb-1"><strong class="text-dark">Waktu Kehadiran:</strong> ${data.kehadiran && data.kehadiran.jam_hadir ? data.kehadiran.jam_hadir.substring(0, 5) : '-'} WITA</div>
                                <div class="mb-1"><strong class="text-dark">Tanggal Kehadiran:</strong> ${res.tgl_hadir_ymd || (data.kehadiran && data.kehadiran.tgl_hadir ? data.kehadiran.tgl_hadir.substring(0, 10) : '-')}</div>
                                ${data.kehadiran && data.kehadiran.catatan ? `<div class="mt-1"><strong class="text-dark">Keterangan:</strong> ${data.kehadiran.catatan}</div>` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            fotoBuktiHtml = `
                <div class="col-12 mt-3 pt-3 border-top">
                    <div class="form-label-figma mb-2" style="font-weight: 600; color: #102A45; font-size: 0.88rem;">Foto Bukti Kehadiran</div>
                    <div class="p-3 text-center rounded-3 text-muted small" style="background-color: #F8FAFC; border: 1px dashed #CBD5E1;">
                        <i class="bi bi-camera me-1"></i> Belum ada foto bukti kehadiran untuk sesi bimbingan ini.
                    </div>
                </div>
            `;
        }

        const detailContent = document.getElementById('detailJadwalContent');
        const hubungiIconUrl = (detailContent && detailContent.dataset.hubungiIcon)
            ? detailContent.dataset.hubungiIcon
            : '/assets/images/hubungi_klien.svg';

        detailContent.innerHTML = `
            <div class="row g-4 text-start">
                <div class="col-md-6">
                    <div class="form-label-figma">Nama Klien</div>
                    <div class="fw-medium text-dark">${data.klien ? data.klien.nama_klien : '-'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Nomor Telepon Klien</div>
                    <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                        <span class="fw-medium text-dark">${data.klien && data.klien.telepon ? data.klien.telepon : '-'}</span>
                        <button type="button" class="btn-hubungi-klien py-1 px-2" style="height: 28px; font-size: 0.76rem;" onclick="hubungiKlien('${(data.klien ? data.klien.nama_klien : '-').replace(/'/g, "\\'")}', '${(data.klien && data.klien.telepon ? data.klien.telepon : '').replace(/'/g, "\\'")}', '${(res.formatted_date || '').replace(/'/g, "\\'")}', '${data.jam_mulai ? data.jam_mulai.substring(0, 5) : ''}', '${(data.pegawai ? data.pegawai.nama_pegawai : '').replace(/'/g, "\\'")}', '${(data.keterangan || '').replace(/'/g, "\\'")}')">
                            <img src="${hubungiIconUrl}" alt="Hubungi">
                            <span>Hubungi</span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Nama Pembimbing</div>
                    <div class="fw-medium text-dark">${data.pegawai ? data.pegawai.nama_pegawai : 'Andi Pratama, S.Sos.'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Tanggal</div>
                    <div class="fw-medium text-dark">${res.tgl_bimbingan_ymd || (data.tgl_bimbingan ? data.tgl_bimbingan.substring(0, 10) : '-')}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Waktu</div>
                    <div class="fw-medium text-dark">${data.jam_mulai ? data.jam_mulai.substring(0, 5) : '-'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Keterangan</div>
                    <div class="fw-medium text-dark">${data.keterangan || 'Bimbingan rutin berjalan lancar.'}</div>
                </div>
                <div class="col-md-6">
                    <div class="form-label-figma">Status</div>
                    <div class="fw-medium text-dark">${data.status_bimbingan ? data.status_bimbingan.nama_status : 'Terjadwal'}</div>
                </div>
                ${fotoBuktiHtml}
            </div>
        `;

        document.getElementById('detail_jadwal_btn_delete').onclick = function () {
            modal.hide();
            confirmDeleteJadwal(data.id_jadwal_bimbingan);
        };

        document.getElementById('detail_jadwal_btn_edit').onclick = function () {
            modal.hide();
            showEditJadwal(data.id_jadwal_bimbingan);
        };

        const btnDetailWA = document.getElementById('detail_jadwal_btn_wa');
        if (btnDetailWA) {
            btnDetailWA.onclick = function () {
                hubungiKlien(
                    data.klien ? data.klien.nama_klien : '-',
                    data.klien && data.klien.telepon ? data.klien.telepon : '',
                    res.formatted_date || (res.tgl_bimbingan_ymd || ''),
                    data.jam_mulai ? data.jam_mulai.substring(0, 5) : '',
                    data.pegawai ? data.pegawai.nama_pegawai : 'Pembimbing Kemasyarakatan',
                    data.keterangan || ''
                );
            };
        }
    });
}

function showEditJadwal(id) {
    fetch(`/pk/jadwal/${id}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(res => {
        const data = res.jadwal;
        document.getElementById('formEditJadwal').action = `/pk/jadwal/${data.id_jadwal_bimbingan}`;
        document.getElementById('edit_jadwal_id_klien').value = data.id_klien;
        document.getElementById('edit_jadwal_tgl').value = res.tgl_bimbingan_ymd || (data.tgl_bimbingan ? data.tgl_bimbingan.substring(0, 10) : '');
        document.getElementById('edit_jadwal_jam').value = data.jam_mulai ? data.jam_mulai.substring(0, 5) : '09:00';
        document.getElementById('edit_jadwal_id_status').value = data.id_status_bimbingan || 4;
        document.getElementById('edit_jadwal_keterangan').value = data.keterangan || '';

        const modal = new bootstrap.Modal(document.getElementById('modalEditJadwal'));
        modal.show();
    });
}

function openCatatanKehadiran(id, idKlien, namaKlien, tgl, jam, tglYmd) {
    document.getElementById('kehadiran_id_jadwal').value = id;
    document.getElementById('kehadiran_id_klien').value = idKlien;
    document.getElementById('kehadiran_jam_hadir').value = jam;
    if (tglYmd) {
        document.getElementById('kehadiran_tgl_hadir').value = tglYmd;
    }
    document.getElementById('kehadiran_subtitle').innerText = `${namaKlien} - ${tgl}, ${jam}`;

    const fileInput = document.getElementById('upload_presensi_file');
    if (fileInput) {
        fileInput.value = '';
    }
    document.getElementById('presensi_filename').innerText = 'Klik untuk mengunggah foto bukti (JPG, JPEG, PNG, atau WEBP)';
    setKehadiranMediaMode('jadwal', 'upload');

    const modal = new bootstrap.Modal(document.getElementById('modalCatatanKehadiran'));
    modal.show();
}

function confirmDeleteJadwal(id) {
    document.getElementById('formDeleteJadwal').action = `/pk/jadwal/${id}`;
    const modal = new bootstrap.Modal(document.getElementById('modalDeleteJadwal'));
    modal.show();
}

// Stop camera streams when modal closes
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('modalCatatanKehadiran');
    if (el) {
        el.addEventListener('hidden.bs.modal', function () {
            stopRealtimeCamera('jadwal');
        });
    }
});

// ==========================================
// Hubungi Klien Langsung via WhatsApp
// ==========================================
function hubungiKlien(namaKlien, telepon, tgl, jam, namaPK, keterangan) {
    if (!telepon || telepon === '-' || telepon.trim() === '') {
        alert('Nomor telepon klien belum tersedia.');
        return;
    }

    // Format nomor ke format internasional WhatsApp (62)
    let noHp = telepon.replace(/[^0-9]/g, '');
    if (noHp.startsWith('0')) {
        noHp = '62' + noHp.substring(1);
    } else if (noHp.startsWith('8')) {
        noHp = '62' + noHp;
    }

    // Susun template pesan pengingat jadwal bimbingan
    const pesan = `Halo Bpk/Ibu/Sdr ${namaKlien},

Mengingatkan kembali bahwa Anda memiliki agenda bimbingan/wajib lapor di Balai Pemasyarakatan (Bapas) Kelas I Banjarmasin dengan rincian:
- Tanggal     : ${tgl}
- Pukul       : ${jam} WITA
- Pembimbing  : ${namaPK || 'Pembimbing Kemasyarakatan'}
- Keterangan  : ${keterangan || 'Bimbingan rutin wajib lapor'}

Mohon hadir tepat waktu dan membawa kelengkapan administrasi yang diperlukan.
Terima kasih.`;

    // Langsung buka WhatsApp di tab baru
    window.open(`https://wa.me/${noHp}?text=${encodeURIComponent(pesan)}`, '_blank');
}
