<?php

namespace App\Http\Controllers\PK;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalBimbingan;
use App\Models\Klien;

class AturJadwalController extends Controller
{
    public function index()
    {
        $allKlien = Klien::orderBy('nama_klien')->get();

        return view('pk.atur-jadwal.index', compact('allKlien'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_klien' => 'required',
            'tgl_bimbingan' => 'required|date',
            'jam_mulai' => 'required',
            'nomor_telepon' => 'nullable|string|max:30',
        ], [
            'id_klien.required' => 'Klien wajib dipilih atau diketik.',
            'tgl_bimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            'jam_mulai.required' => 'Waktu bimbingan wajib ditentukan.',
        ]);

        $klienInput = trim($request->input('id_klien'));
        $klien = null;

        // 1. Cek jika input berupa ID numerik
        if (is_numeric($klienInput)) {
            $klien = Klien::find($klienInput);
        }

        // 2. Cek jika input teks mengandung nomor registrasi dalam kurung
        if (!$klien && preg_match('/\((.*?)\)/', $klienInput, $matches)) {
            $noReg = trim($matches[1]);
            $klien = Klien::where('no_register', $noReg)->first();
        }

        // 3. Cari berdasarkan nama_klien atau no_register dari data klien yang ada
        if (!$klien) {
            $klien = Klien::where('no_register', $klienInput)
                ->orWhere('nama_klien', $klienInput)
                ->orWhere('nama_klien', 'like', "%{$klienInput}%")
                ->orWhere('no_register', 'like', "%{$klienInput}%")
                ->first();
        }

        // 4. Jika klien tidak ditemukan di dalam Data Klien, tolak dan beri tahu pengguna
        if (!$klien) {
            return back()->withInput()->with('error', 'Klien "' . e($klienInput) . '" tidak ditemukan dalam Data Klien. Silakan pilih klien yang sudah terdaftar.');
        }

        $nomorTelepon = $validated['nomor_telepon'] ?? null;
        if (!empty($nomorTelepon)) {
            $cleanDigits = preg_replace('/[^0-9]/', '', $nomorTelepon);
            if (!empty($cleanDigits)) {
                $nomorTelepon = implode('-', str_split($cleanDigits, 4));
            }
        } else {
            $nomorTelepon = $klien->nomor_telepon;
        }

        JadwalBimbingan::create([
            'id_pegawai' => Auth::id() ?? 2,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 4, // Terjadwal
            'tgl_bimbingan' => $validated['tgl_bimbingan'],
            'jam_mulai' => $validated['jam_mulai'],
            'nomor_telepon' => $nomorTelepon,
        ]);

        return redirect()->route('pk.atur-jadwal.index')->with('success', 'Jadwal sesi bimbingan klien berhasil dibuat.');
    }
<<<<<<< HEAD

    public function update(Request $request, $id)
    {
        $aturJadwal = AturJadwal::findOrFail($id);

        $validated = $request->validate([
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam_mulai' => 'required',
        ], [
            'hari.required' => 'Hari bimbingan wajib dipilih.',
            'jam_mulai.required' => 'Jam mulai bimbingan wajib ditentukan.',
        ]);

        $aturJadwal->update($validated);

        if ($aturJadwal->id_klien) {
            Klien::where('id_klien', $aturJadwal->id_klien)->update([
                'jam_mulai' => $validated['jam_mulai'],
            ]);
        }

        return redirect()->route('pk.atur-jadwal.index')->with('success', 'Pengaturan jadwal bimbingan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $aturJadwal = AturJadwal::find($id);
        if (!$aturJadwal) {
            return redirect()->route('pk.atur-jadwal.index')->with('success', 'Pengaturan jadwal bimbingan klien berhasil dihapus.');
        }
        $aturJadwal->delete();

        return redirect()->route('pk.atur-jadwal.index')->with('success', 'Pengaturan jadwal bimbingan klien berhasil dihapus.');
    }
=======
>>>>>>> 58e300c03bea86ff1863b4152a0f4521c958f3bf
}
