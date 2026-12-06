<?php

use App\Models\KehadiranKlien;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateGroups = DB::table('kehadiran_klien')
            ->select('id_klien', DB::raw('DATE(tgl_hadir) as tgl_date'), DB::raw('COUNT(*) as total'))
            ->groupBy('id_klien', DB::raw('DATE(tgl_hadir)'))
            ->having('total', '>', 1)
            ->get();

        foreach ($duplicateGroups as $group) {
            $records = KehadiranKlien::where('id_klien', $group->id_klien)
                ->whereDate('tgl_hadir', $group->tgl_date)
                ->orderByDesc('updated_at')
                ->orderByDesc('id_kehadiran')
                ->get();

            if ($records->count() <= 1) {
                continue;
            }

            $kept = $records->first();

            // Pastikan data yang dipertahankan tetap memiliki foto, catatan, dan id_jadwal jika salah satu duplikat memilikinya
            if (empty($kept->foto_kehadiran)) {
                $withFoto = $records->first(fn ($item) => !empty($item->foto_kehadiran));
                if ($withFoto) {
                    $kept->foto_kehadiran = $withFoto->foto_kehadiran;
                }
            }
            if (empty($kept->catatan)) {
                $withCatatan = $records->first(fn ($item) => !empty($item->catatan));
                if ($withCatatan) {
                    $kept->catatan = $withCatatan->catatan;
                }
            }
            if (empty($kept->id_jadwal_bimbingan)) {
                $withJadwal = $records->first(fn ($item) => !empty($item->id_jadwal_bimbingan));
                if ($withJadwal) {
                    $kept->id_jadwal_bimbingan = $withJadwal->id_jadwal_bimbingan;
                }
            }
            $kept->save();

            foreach ($records->slice(1) as $duplicate) {
                if (
                    !empty($duplicate->foto_kehadiran) &&
                    $duplicate->foto_kehadiran !== $kept->foto_kehadiran &&
                    Storage::disk('public')->exists($duplicate->foto_kehadiran)
                ) {
                    Storage::disk('public')->delete($duplicate->foto_kehadiran);
                }

                $duplicate->delete();
            }
        }
    }

    public function down(): void
    {
        // Data duplikat yang sudah digabungkan tidak dikembalikan
    }
};
