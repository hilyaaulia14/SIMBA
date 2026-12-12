@extends('layouts.app')

@section('title', 'Jadwal Bimbingan - SIMBA')

@section('content')
<div class="container-fluid px-0">

    <!-- Page Header Row -->
    <div class="page-header-row mb-4">
        <div>
            <h2 class="page-title-main">Jadwal Bimbingan</h2>
            <p class="page-subtitle-main">Pantau seluruh jadwal bimbingan klien</p>
        </div>
    </div>

    <!-- Standalone Filter Bar (Di Luar Card Tabel Sesuai Figma) -->
    <div class="d-flex align-items-center gap-2 mb-4 flex-wrap simba-filter-toolbar">
        <form action="{{ route('pk.jadwal.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-grow-1 flex-wrap simba-filter-form">
            <div class="simba-filter-search" style="width: 250px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 50px 0 0 50px; border-color: var(--simba-border); padding-left: 1.15rem;">
                        <img src="{{ asset('assets/images/cari.svg') }}" alt="Cari" style="width: 15px; height: 15px; object-fit: contain;">
                    </span>
                    <input type="text" name="search" class="form-control form-control-sm border-start-0 filter-pill-input" placeholder="Telusuri" value="{{ request('search') }}" style="border-radius: 0 50px 50px 0 !important; padding-left: 0.35rem;">
                </div>
            </div>

            <div class="simba-filter-date" style="width: 170px;">
                <input type="date" name="tgl_bimbingan" class="form-control form-control-sm filter-pill-input" value="{{ request('tgl_bimbingan') }}" placeholder="DD/MM/YY" onchange="this.form.submit()">
            </div>

            @if(request()->hasAny(['search', 'tgl_bimbingan', 'tanggal', 'id_status_bimbingan']))
                <a href="{{ route('pk.jadwal.index') }}" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 50px; font-weight: 500;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table Card -->
    <div class="table-card-figma">
        <div class="table-responsive">
            <table class="table-simba">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 14%; text-align: center; padding-left: 1rem !important; padding-right: 1rem !important;">Tanggal</th>
                        <th class="text-center" style="width: 12%; text-align: center;">Jam</th>
                        <th style="width: 22%; padding-left: 1.5rem;">Klien</th>
                        <th class="text-center" style="width: 18%; text-align: center;">Nomor Telepon</th>
                        <th class="text-center" style="width: 18%; text-align: center;">Status</th>
                        <th class="text-center" style="width: 16%; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $jadwal)
                        @php
                            $stName = strtolower($jadwal->statusBimbingan->nama_status ?? '');
                            $statusClass = match(true) {
                                str_contains($stName, 'hadir') && !str_contains($stName, 'tidak') => 'status-pill-hadir',
                                str_contains($stName, 'ulang') => 'status-pill-dijadwalkan-ulang',
                                str_contains($stName, 'tidak') || str_contains($stName, 'absen') => 'status-pill-tidak-hadir',
                                default => 'status-pill-terjadwal'
                            };
                            $displayStatus = match(true) {
                                str_contains($stName, 'hadir') && !str_contains($stName, 'tidak') => 'Hadir',
                                str_contains($stName, 'ulang') => 'Dijadwalkan Ulang',
                                str_contains($stName, 'tidak') || str_contains($stName, 'absen') => 'Tidak Hadir',
                                default => 'Terjadwal'
                            };
                        @endphp
                        <tr>
                            <td class="text-center" style="text-align: center; padding-left: 1rem !important; padding-right: 1rem !important;">{{ $jadwal->tgl_bimbingan->format('d/m/Y') }}</td>
                            <td class="text-center" style="text-align: center;">{{ substr($jadwal->jam_mulai, 0, 5) }}</td>
                            <td style="padding-left: 1.5rem;">{{ $jadwal->klien->nama_klien ?? '-' }}</td>
                            <td class="text-center" style="text-align: center;">
                                @php
                                    $telpJadwal = $jadwal->nomor_telepon ?: ($jadwal->klien->nomor_telepon ?? '');
                                @endphp
                                <button type="button" class="btn-hubungi-klien" title="{{ !empty($telpJadwal) ? 'Hubungi ' . $telpJadwal . ' via WhatsApp' : 'Hubungi via WhatsApp' }}" onclick="hubungiKlien('{{ addslashes($jadwal->klien->nama_klien ?? '-') }}', '{{ addslashes($telpJadwal) }}', '{{ $jadwal->tgl_bimbingan->translatedFormat('l, d F Y') }}', '{{ substr($jadwal->jam_mulai, 0, 5) }}', '{{ addslashes($jadwal->pegawai->nama_pegawai ?? Auth::user()->nama_pegawai ?? 'Pembimbing Kemasyarakatan') }}')">
                                    <img src="{{ asset('assets/images/hubungi_klien.svg') }}" alt="Hubungi">
                                    <span>Hubungi Klien</span>
                                </button>
                            </td>
                            <td class="text-center" style="text-align: center;">
                                <span class="{{ $statusClass }}">
                                    ● {{ $displayStatus }}
                                </span>
                            </td>
                            <td class="text-center" style="text-align: center;">
                                <div class="d-inline-flex gap-1 align-items-center justify-content-center">
                                    <button class="btn-action-square" title="Detail Jadwal" onclick="showDetailJadwal({{ $jadwal->id_jadwal_bimbingan }})">
                                        <img src="{{ asset('assets/images/detail.svg') }}" alt="Detail">
                                    </button>
                                    <button class="btn-action-square" title="Edit Jadwal" onclick="showEditJadwal({{ $jadwal->id_jadwal_bimbingan }})">
                                        <img src="{{ asset('assets/images/edit.svg') }}" alt="Edit">
                                    </button>
                                    <button class="btn-action-square" title="Catatan Kehadiran" onclick="openCatatanKehadiran({{ $jadwal->id_jadwal_bimbingan }}, {{ $jadwal->id_klien }}, '{{ addslashes($jadwal->klien->nama_klien ?? '') }}', '{{ $jadwal->tgl_bimbingan->translatedFormat('d F Y') }}', '{{ substr($jadwal->jam_mulai, 0, 5) }}', '{{ $jadwal->tgl_bimbingan->format('Y-m-d') }}')">
                                        <img src="{{ asset('assets/images/kehadiran.svg') }}" alt="Catatan Kehadiran">
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada data jadwal bimbingan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jadwalList->hasPages() || $jadwalList->total() > 0)
            <div class="p-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2 simba-pagination-footer" style="font-size: 0.84rem; color: #64748B;">
                <span>
                    @if($jadwalList->total() > 0 && $jadwalList->total() <= $jadwalList->perPage())
                        Menampilkan {{ $jadwalList->total() }} dari {{ $jadwalList->total() }} jadwal
                    @else
                        Menampilkan {{ $jadwalList->firstItem() ?? 0 }} sampai {{ $jadwalList->lastItem() ?? 0 }} dari {{ $jadwalList->total() }} jadwal
                    @endif
                </span>
                <div>
                    {{ $jadwalList->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

<!-- Modal Detail Jadwal Bimbingan (Sesuai Detail Jadwal Bimbingan.svg) -->
<div class="modal fade" id="modalDetailJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-figma">
            <div class="modal-header-figma">
                <div>
                    <h4 class="modal-title-figma">Detail Jadwal Bimbingan</h4>
                    <p class="modal-subtitle-figma" id="detail_jadwal_klien_title">-</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailJadwalContent" data-hubungi-icon="{{ asset('assets/images/hubungi_klien.svg') }}">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
            <div class="modal-footer-figma justify-content-between simba-modal-footer-split">
                <div>
                    <button type="button" class="btn btn-outline-danger px-4" id="detail_jadwal_btn_delete" style="border-radius: 8px;">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" class="btn-hubungi-klien" id="detail_jadwal_btn_wa">
                        <img src="{{ asset('assets/images/hubungi_klien.svg') }}" alt="Hubungi">
                        <span>Hubungi Klien</span>
                    </button>
                    <button type="button" class="btn btn-figma-cancel" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-figma-save" id="detail_jadwal_btn_edit">
                        <i class="bi bi-pencil-square me-1"></i> Edit Jadwal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Jadwal Bimbingan (Sesuai Edit Jadwal Bimbingan.svg) -->
<div class="modal fade" id="modalEditJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-figma">
            <form id="formEditJadwal" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header-figma">
                    <div>
                        <h4 class="modal-title-figma">Edit Jadwal Bimbingan</h4>
                        <p class="modal-subtitle-figma">Masukkan jadwal bimbingan.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-figma">Nama Klien <span class="text-danger">*</span></label>
                            <select name="id_klien" id="edit_jadwal_id_klien" class="form-select form-control-figma" required>
                                @foreach($allKlien as $k)
                                    <option value="{{ $k->id_klien }}">{{ $k->nama_klien }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-figma">Tanggal Bimbingan <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_bimbingan" id="edit_jadwal_tgl" class="form-control form-control-figma" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-figma">Waktu <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" id="edit_jadwal_jam" class="form-control form-control-figma" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-figma">Status Bimbingan <span class="text-danger">*</span></label>
                            <select name="id_status_bimbingan" id="edit_jadwal_id_status" class="form-select form-control-figma" required>
                                @foreach($allStatus as $st)
                                    <option value="{{ $st->id_status_bimbingan }}">{{ $st->nama_status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-figma">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" id="edit_jadwal_nomor_telepon" class="form-control form-control-figma" placeholder="Contoh : 0812-3456-7890" maxlength="16">
                        </div>
                    </div>
                </div>
                <div class="modal-footer-figma simba-modal-footer-actions">
                    <button type="button" class="btn btn-figma-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-figma-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Catatan Kehadiran (Sesuai Catatan Kehadiran.svg) -->
<div class="modal fade" id="modalCatatanKehadiran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-figma">
            <form action="{{ route('pk.kehadiran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_jadwal_bimbingan" id="kehadiran_id_jadwal">
                <input type="hidden" name="id_klien" id="kehadiran_id_klien">
                <input type="hidden" name="tgl_hadir" id="kehadiran_tgl_hadir" value="{{ date('Y-m-d') }}">
                <input type="hidden" name="jam_hadir" id="kehadiran_jam_hadir" value="{{ date('H:i') }}">

                <div class="modal-header-figma">
                    <div>
                        <h4 class="modal-title-figma">Catatan Kehadiran</h4>
                        <p class="modal-subtitle-figma" id="kehadiran_subtitle">-</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-figma">Status Kehadiran <span class="text-danger">*</span></label>
                            <select name="status_kehadiran" class="form-select form-control-figma" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Tidak Hadir">Tidak Hadir</option>
                                <option value="Dijadwalkan Ulang">Dijadwalkan Ulang</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between mb-2 simba-camera-header">
                                <label class="form-label-figma mb-0">Bukti Dokumentasi</label>
                                <div class="btn-group btn-group-sm p-1 rounded-pill" style="background-color: #F1F5F9; border: 1px solid #E2E8F0;">
                                    <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-medium" id="btn_mode_upload_jadwal" onclick="setKehadiranMediaMode('jadwal', 'upload')" style="background-color: #102A45; color: #FFFFFF; font-size: 0.78rem;">
                                        <i class="bi bi-file-earmark-arrow-up me-1"></i> Unggah Berkas
                                    </button>
                                    <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-medium" id="btn_mode_camera_jadwal" onclick="setKehadiranMediaMode('jadwal', 'camera')" style="background-color: transparent; color: #64748B; font-size: 0.78rem;">
                                        <i class="bi bi-camera-video me-1"></i> Kamera Real-Time
                                    </button>
                                </div>
                            </div>

                            <!-- Opsi 1: Unggah Berkas -->
                            <div id="container_upload_jadwal">
                                <div class="upload-dropzone-figma" onclick="document.getElementById('upload_presensi_file').click()">
                                    <img src="{{ asset('assets/images/unggah.svg') }}" alt="Unggah" style="width: 44px; height: 44px; object-fit: contain; margin-bottom: 0.5rem;">
                                    <span class="small text-muted d-block" id="presensi_filename">Klik untuk mengunggah foto bukti (JPG, JPEG, PNG, atau WEBP)</span>
                                    <input type="file" name="foto_kehadiran" id="upload_presensi_file" class="d-none" accept="image/*" onchange="updateFilename(this, 'presensi_filename')">
                                </div>
                                <div class="text-center mt-2">
                                    <button type="button" class="btn btn-link btn-sm text-decoration-none p-0" onclick="setKehadiranMediaMode('jadwal', 'camera')" style="color: var(--simba-navy); font-size: 0.82rem; font-weight: 500;">
                                        <i class="bi bi-camera-fill me-1"></i> Atau gunakan Kamera Real-Time langsung
                                    </button>
                                </div>
                            </div>

                            <!-- Opsi 2: Kamera Real-Time -->
                            <div id="container_camera_jadwal" class="d-none">
                                <div class="p-3 rounded-3 text-center" style="background: #0B132B; border: 1.5px solid #1C2541;">
                                    <!-- Live Video View -->
                                    <div id="camera_feed_wrap_jadwal" class="position-relative mx-auto rounded-3 overflow-hidden bg-black simba-camera-stage" style="max-width: 100%; width: 440px; height: 260px; display: flex; align-items: center; justify-content: center;">
                                        <video id="camera_video_jadwal" autoplay playsinline class="w-100 h-100" style="object-fit: cover;"></video>
                                        <div class="position-absolute top-0 start-0 m-2 px-2 py-1 rounded text-white d-flex align-items-center gap-1 shadow-sm" style="background: rgba(220, 38, 38, 0.88); font-size: 0.72rem; font-weight: 600; letter-spacing: 0.5px;">
                                            <span class="spinner-grow spinner-grow-sm" style="width: 8px; height: 8px;" role="status"></span>
                                            <span>LIVE KAMERA</span>
                                        </div>
                                        <div class="position-absolute" style="width: 160px; height: 200px; border: 2px dashed rgba(255,255,255,0.45); border-radius: 24px; pointer-events: none;"></div>
                                    </div>

                                    <!-- Preview Hasil Jepretan -->
                                    <div id="camera_preview_wrap_jadwal" class="d-none position-relative mx-auto rounded-3 overflow-hidden simba-camera-stage" style="max-width: 100%; width: 440px; height: 260px; background: #000;">
                                        <img id="camera_captured_img_jadwal" class="w-100 h-100" style="object-fit: contain;" alt="Hasil Kamera">
                                        <div class="position-absolute top-0 start-0 m-2 px-2 py-1 rounded text-white d-flex align-items-center gap-1 shadow-sm" style="background: rgba(16, 185, 129, 0.95); font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-check-circle-fill"></i> Foto Siap Digunakan
                                        </div>
                                    </div>

                                    <canvas id="camera_canvas_jadwal" class="d-none"></canvas>
                                    <input type="hidden" name="foto_kehadiran_base64" id="foto_kehadiran_base64_jadwal">

                                    <!-- Controls -->
                                    <div class="d-flex justify-content-center align-items-center gap-2 mt-3 flex-wrap simba-camera-controls">
                                        <div id="camera_live_controls_jadwal" class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-light d-inline-flex align-items-center gap-1 px-3 py-2 fw-medium shadow-sm" onclick="switchCameraFacing('jadwal')" style="border-radius: 8px; font-size: 0.82rem;">
                                                <i class="bi bi-arrow-repeat"></i> Ganti Kamera
                                            </button>
                                            <button type="button" class="btn btn-sm text-white d-inline-flex align-items-center gap-2 px-4 py-2 fw-semibold shadow-sm" onclick="captureRealtimeSnapshot('jadwal', 'upload_presensi_file')" style="background-color: #2563EB; border-color: #2563EB; border-radius: 8px; font-size: 0.85rem;">
                                                <i class="bi bi-camera-fill"></i> Ambil Foto
                                            </button>
                                        </div>

                                        <div id="camera_preview_controls_jadwal" class="d-none d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-light d-inline-flex align-items-center gap-1 px-3 py-2 fw-medium" onclick="retakeRealtimeSnapshot('jadwal')" style="border-radius: 8px; font-size: 0.82rem;">
                                                <i class="bi bi-arrow-counterclockwise"></i> Ambil Ulang Foto
                                            </button>
                                            <span class="badge d-inline-flex align-items-center px-3 py-2 text-white" style="background-color: #059669; font-size: 0.8rem; border-radius: 8px;">
                                                <i class="bi bi-check2-circle me-1 fs-6"></i> Foto Disematkan
                                            </span>
                                        </div>
                                    </div>

                                    <div id="camera_error_jadwal" class="alert alert-danger d-none mt-2 mb-0 py-2 small text-start" role="alert"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label-figma">Evaluasi Perkembangan</label>
                            <input type="text" name="evaluasi" class="form-control form-control-figma" placeholder="Evaluasi perkembangan (Opsional)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer-figma simba-modal-footer-actions">
                    <button type="button" class="btn btn-figma-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-figma-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Jadwal -->
<div class="modal fade" id="modalDeleteJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content modal-content-figma text-center p-4">
            <div class="modal-body p-2">
                <div class="delete-dialog-badge">
                    <img src="{{ asset('assets/images/warning.svg') }}" alt="Peringatan">
                </div>
                <h4 class="fw-bold mb-2" style="color: #102A45; font-size: 1.5rem;">Hapus Jadwal?</h4>
                <p class="text-dark small mb-4" style="line-height: 1.5;">
                    Jadwal akan dihapus permanen dari sistem.<br>Tindakan ini tidak dapat dibatalkan.
                </p>
                <form id="formDeleteJadwal" method="POST" data-base-url="{{ url('/pk/jadwal') }}" class="d-flex justify-content-center gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-figma-cancel px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4" style="background-color: #EF4444; border-color: #EF4444; border-radius: 8px; font-weight: 500;">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/shared/file-helpers.js') }}"></script>
<script src="{{ asset('assets/js/shared/camera-kehadiran.js') }}"></script>
<script src="{{ asset('assets/js/pk/jadwal.js') }}"></script>
@endsection
