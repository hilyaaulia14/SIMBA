<?php

namespace App\Http\Controllers\PK;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\JadwalBimbingan;
use App\Models\Klien;
use App\Models\StatusBimbingan;
use App\Models\Pegawai;

class JadwalBimbinganController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalBimbingan::with(['klien', 'statusBimbingan', 'pegawai', 'kehadiran'])->latest('tgl_bimbingan');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $cleanPhone = preg_replace('/[^0-9]/', '', $search);
            $query->where(function($q) use ($search, $cleanPhone) {
                // Cari data klien terkait
                $q->whereHas('klien', function($kq) use ($search, $cleanPhone) {
                    $kq->where('nama_klien', 'like', "%{$search}%")
                      ->orWhere('no_register', 'like', "%{$search}%")
                      ->orWhere('asal_upt', 'like', "%{$search}%")
                      ->orWhere('nomor_telepon', 'like', "%{$search}%")
                      ->orWhere('tindak_pidana', 'like', "%{$search}%")
                      ->orWhere('jenis_bimbingan', 'like', "%{$search}%")
                      ->orWhere('jenis_kelamin', 'like', "%{$search}%");

                    if (!empty($cleanPhone) && strlen($cleanPhone) >= 4) {
                        $kq->orWhereRaw("REPLACE(REPLACE(REPLACE(COALESCE(nomor_telepon, ''), '-', ''), ' ', ''), '.', '') LIKE ?", ["%{$cleanPhone}%"]);
                    }

                    if (strcasecmp($search, 'PB') === 0 || stripos('Pembebasan Bersyarat', $search) !== false) {
                        $kq->orWhere('jenis_bimbingan', 'like', '%PB%');
                    }
                    if (strcasecmp($search, 'CB') === 0 || stripos('Cuti Bersyarat', $search) !== false) {
                        $kq->orWhere('jenis_bimbingan', 'like', '%CB%');
                    }
                    if (in_array(strtolower($search), ['pria', 'laki', 'laki-laki'])) {
                        $kq->orWhere('jenis_kelamin', 'Laki-laki');
                    } elseif (in_array(strtolower($search), ['wanita', 'perempuan'])) {
                        $kq->orWhere('jenis_kelamin', 'Perempuan');
                    }
                })
                // Cari status bimbingan (Hadir, Terjadwal, Dijadwalkan Ulang, dsb)
                ->orWhereHas('statusBimbingan', function($sq) use ($search) {
                    $sq->where('nama_status', 'like', "%{$search}%");
                })
                // Cari nama pembimbing
                ->orWhereHas('pegawai', function($pq) use ($search) {
                    $pq->where('nama_pegawai', 'like', "%{$search}%");
                })
                // Cari jam mulai dan nomor telepon jadwal
                ->orWhere('jam_mulai', 'like', "%{$search}%")
                ->orWhere('nomor_telepon', 'like', "%{$search}%");

                if (!empty($cleanPhone) && strlen($cleanPhone) >= 4) {
                    $q->orWhereRaw("REPLACE(REPLACE(REPLACE(COALESCE(nomor_telepon, ''), '-', ''), ' ', ''), '.', '') LIKE ?", ["%{$cleanPhone}%"]);
                }

                // Pencarian tanggal pada kolom tanggal bimbingan
                $this->applyDateSearch($q, 'tgl_bimbingan', $search);
            });
        }

        if ($request->filled('id_status_bimbingan')) {
            $query->where('id_status_bimbingan', $request->id_status_bimbingan);
        }

        $tglFilter = $this->normalizeDateFilter($request->input('tgl_bimbingan') ?: $request->input('tanggal'));
        if (!empty($tglFilter)) {
            $query->whereDate('tgl_bimbingan', $tglFilter);
        }

        $jadwalList = $query->paginate(10)->withQueryString();
        $allKlien = Klien::orderBy('nama_klien')->get();
        $allStatus = StatusBimbingan::all();
        $allPK = Pegawai::where('id_role', 2)->get();

        return view('pk.jadwal.index', compact('jadwalList', 'allKlien', 'allStatus', 'allPK'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_klien' => 'required|exists:klien,id_klien',
            'id_status_bimbingan' => 'required|exists:status_bimbingan,id_status_bimbingan',
            'tgl_bimbingan' => 'required|date',
            'jam_mulai' => 'required',
            'nomor_telepon' => 'nullable|string|max:30',
            'id_pegawai' => 'nullable|exists:pegawai,id_pegawai',
        ], [
            'id_klien.required' => 'Klien wajib dipilih.',
            'id_status_bimbingan.required' => 'Status bimbingan wajib ditentukan.',
            'tgl_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            'jam_mulai.required' => 'Jam mulai bimbingan wajib diisi.',
        ]);

        // Default to logged in PK if not explicitly specified
        if (empty($validated['id_pegawai'])) {
            $validated['id_pegawai'] = Auth::id();
        }

        if (!empty($validated['nomor_telepon'])) {
            $cleanDigits = preg_replace('/[^0-9]/', '', $validated['nomor_telepon']);
            if (!empty($cleanDigits)) {
                $validated['nomor_telepon'] = implode('-', str_split($cleanDigits, 4));
            }
        } else {
            $validated['nomor_telepon'] = Klien::where('id_klien', $validated['id_klien'])->value('nomor_telepon');
        }

        JadwalBimbingan::create($validated);

        return redirect()->route('pk.jadwal.index')->with('success', 'Jadwal sesi bimbingan klien berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = JadwalBimbingan::with(['klien', 'statusBimbingan', 'pegawai', 'kehadiran'])->findOrFail($id);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'jadwal' => $jadwal,
                'formatted_date' => $jadwal->tgl_bimbingan->translatedFormat('l, d F Y'),
                'tgl_bimbingan_ymd' => $jadwal->tgl_bimbingan->format('Y-m-d'),
                'tgl_hadir_ymd' => ($jadwal->kehadiran && $jadwal->kehadiran->tgl_hadir) ? $jadwal->kehadiran->tgl_hadir->format('Y-m-d') : null,
                'klien' => $jadwal->klien,
                'status' => $jadwal->statusBimbingan,
                'pegawai' => $jadwal->pegawai,
                'kehadiran' => $jadwal->kehadiran,
                'foto_url' => $jadwal->kehadiran ? $jadwal->kehadiran->foto_url : null,
            ]);
        }

        return view('pk.jadwal.show', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalBimbingan::findOrFail($id);

        $validated = $request->validate([
            'id_klien' => 'required|exists:klien,id_klien',
            'id_status_bimbingan' => 'required|exists:status_bimbingan,id_status_bimbingan',
            'tgl_bimbingan' => 'required|date',
            'jam_mulai' => 'required',
            'nomor_telepon' => 'nullable|string|max:30',
            'id_pegawai' => 'nullable|exists:pegawai,id_pegawai',
        ]);

        if (empty($validated['id_pegawai'])) {
            $validated['id_pegawai'] = $jadwal->id_pegawai ?? Auth::id();
        }

        if (!empty($validated['nomor_telepon'])) {
            $cleanDigits = preg_replace('/[^0-9]/', '', $validated['nomor_telepon']);
            if (!empty($cleanDigits)) {
                $validated['nomor_telepon'] = implode('-', str_split($cleanDigits, 4));
            }
        } elseif ($validated['nomor_telepon'] === null) {
            $validated['nomor_telepon'] = $jadwal->nomor_telepon ?? Klien::where('id_klien', $validated['id_klien'])->value('nomor_telepon');
        }

        $jadwal->update($validated);

        return redirect()->route('pk.jadwal.index')->with('success', 'Perubahan jadwal bimbingan berhasil disimpan.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalBimbingan::find($id);
        if (!$jadwal) {
            return redirect()->route('pk.jadwal.index')->with('success', 'Jadwal bimbingan berhasil dihapus.');
        }

        // Hapus juga catatan kehadiran dan berkas foto terkait jika ada
        $kehadiran = \App\Models\KehadiranKlien::where('id_jadwal_bimbingan', $id)->first();
        if ($kehadiran) {
            if ($kehadiran->foto_kehadiran && \Illuminate\Support\Facades\Storage::disk('public')->exists($kehadiran->foto_kehadiran)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($kehadiran->foto_kehadiran);
            }
            $kehadiran->delete();
        }

        $jadwal->delete();

        return redirect()->route('pk.jadwal.index')->with('success', 'Jadwal bimbingan berhasil dihapus.');
    }
}
