@extends('layouts.app')

@section('title', 'Buat Jadwal Bimbingan - SIMBA')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pk/atur-jadwal.css') }}">
@endsection

@section('content')
<div class="container-fluid px-0">

    <!-- Page Header Row -->
    <div class="page-header-row mb-4">
        <div>
            <h2 class="page-title-main">Buat Jadwal Bimbingan</h2>
            <p class="page-subtitle-main">Jadwalkan sesi bimbingan baru untuk klien binaan Anda.</p>
        </div>
    </div>

    <!-- Form Card (Sesuai Buat Jadwal Figma) -->
    <div class="table-card-figma p-3 p-sm-4 p-md-5 mb-4 mb-md-5" style="border-radius: 16px; overflow: visible !important;">
        <form action="{{ route('pk.atur-jadwal.store') }}" method="POST">
            @csrf
            <div class="row g-3 g-md-4">
                <div class="col-12 col-md-6 position-relative" style="z-index: 20;">
                    <label class="form-label-figma">Pilih Klien <span class="text-danger">*</span></label>
                    <div class="position-relative" id="comboboxKlienWrapper">
                        <div class="input-group">
                            <input type="text" 
                                   id="klien_input_search" 
                                   class="form-control form-control-figma" 
                                   placeholder="Pilih dari daftar atau ketik nama klien..." 
                                   autocomplete="off" 
                                   required
                                   style="padding-right: 3.5rem; border-radius: 8px !important;">
                            <div class="position-absolute end-0 top-50 translate-middle-y d-flex align-items-center pe-3" style="z-index: 5;">
                                <button type="button" id="btnClearKlien" class="btn btn-sm text-muted p-0 me-2" style="display: none; line-height: 1;" title="Hapus pilihan">
                                    <i class="bi bi-x-circle-fill" style="font-size: 0.95rem;"></i>
                                </button>
                                <button type="button" id="btnToggleKlienDropdown" class="btn btn-sm text-muted p-0" style="line-height: 1;" tabindex="-1" title="Buka daftar pilihan">
                                    <i class="bi bi-chevron-down" id="klienChevronIcon" style="transition: transform 0.2s ease; font-size: 0.95rem;"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden input yang dikirim ke backend -->
                        <input type="hidden" name="id_klien" id="buat_id_klien" value="{{ old('id_klien', request('id_klien')) }}">

                        <!-- Dropdown Menu Pilihan Klien -->
                        <div id="klienDropdownMenu" 
                             class="border bg-white" 
                             style="display: none; position: absolute; top: calc(100% + 6px); left: 0; width: 100%; max-height: 280px; overflow-y: auto; z-index: 30; border-radius: 10px; border-color: #CBD5E1 !important; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08);">
                            
                            <div class="p-2 px-3 border-bottom bg-light text-muted" style="font-size: 0.76rem; font-weight: 500;">
                                <i class="bi bi-person-check me-1"></i> Pilih klien yang terdaftar di Data Klien
                            </div>

                            <div id="klienOptionsList">
                                @foreach($allKlien as $k)
                                    <div class="klien-option-item px-3 py-2 border-bottom" 
                                         data-id="{{ $k->id_klien }}" 
                                         data-nama="{{ $k->nama_klien }}" 
                                         data-noreg="{{ $k->no_register }}"
                                         data-jam="{{ $k->jam_mulai ? substr($k->jam_mulai, 0, 5) : '09:00' }}"
                                         style="cursor: pointer; transition: background 0.15s ease;">
                                        <div class="fw-semibold text-dark item-nama" style="font-size: 0.88rem;">{{ $k->nama_klien }}</div>
                                        <div class="text-muted small item-noreg" style="font-size: 0.76rem;">{{ $k->no_register }}</div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div id="klienNoItemsFound" class="p-3 text-muted text-center" style="display: none; font-size: 0.82rem;">
                                <i class="bi bi-exclamation-circle me-1"></i> Tidak ada klien yang cocok dalam Data Klien.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label-figma">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_bimbingan" class="form-control form-control-figma" value="{{ old('tgl_bimbingan') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label-figma">Waktu <span class="text-danger">*</span></label>
                    <input type="time" name="jam_mulai" id="buat_jam_mulai" class="form-control form-control-figma" value="{{ old('jam_mulai', '09:00') }}" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label-figma">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control form-control-figma" placeholder="Catatan bimbingan opsional" value="{{ old('keterangan') }}">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4 pt-3 simba-modal-footer-actions">
                <a href="{{ route('pk.jadwal.index') }}" class="btn btn-figma-cancel" style="min-width: 140px; height: 42px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;">Batal</a>
                <button type="submit" class="btn btn-figma-save" style="min-width: 140px; height: 42px; display: inline-flex; align-items: center; justify-content: center;">Simpan</button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/pk/atur-jadwal.js') }}"></script>
@endsection
