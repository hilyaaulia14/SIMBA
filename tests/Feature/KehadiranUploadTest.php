<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Klien;
use App\Models\JadwalBimbingan;

class KehadiranUploadTest extends TestCase
{
    use DatabaseTransactions;

    protected $pk;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pk = Pegawai::where('nip_usn', '199003202015031002')->first()
            ?? Pegawai::whereHas('role', fn($q) => $q->where('nama_role', 'like', '%PK%')->orWhere('nama_role', 'like', '%Pembimbing%'))->first();
        Storage::fake('public');
    }

    public function test_upload_bukti_kehadiran_png_berhasil()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::first();
        $file = UploadedFile::fake()->image('bukti_kehadiran.png', 640, 480);

        $response = $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'id_jadwal_bimbingan' => $jadwal ? $jadwal->id_jadwal_bimbingan : null,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '10:30',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $file,
            'evaluasi' => 'Upload PNG berhasil',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('pk.kehadiran.index'));
        $this->assertDatabaseHas('kehadiran_klien', [
            'id_klien' => $klien->id_klien,
            'evaluasi' => 'Upload PNG berhasil',
        ]);
    }

    public function test_upload_bukti_kehadiran_pdf_dan_doc_ditolak()
    {
        $klien = Klien::first();
        $pdfFile = UploadedFile::fake()->create('dokumen_hadir.pdf', 100, 'application/pdf');

        $pdfResponse = $this->actingAs($this->pk)->from('/pk/kehadiran')->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '11:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $pdfFile,
            'evaluasi' => 'Upload PDF ditolak',
        ]);

        $pdfResponse->assertSessionHasErrors('foto_kehadiran');
        $this->assertDatabaseMissing('kehadiran_klien', [
            'evaluasi' => 'Upload PDF ditolak',
        ]);

        $docFile = UploadedFile::fake()->create('dokumen_hadir.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $docResponse = $this->actingAs($this->pk)->from('/pk/kehadiran')->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '11:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $docFile,
            'evaluasi' => 'Upload DOC ditolak',
        ]);

        $docResponse->assertSessionHasErrors('foto_kehadiran');
        $this->assertDatabaseMissing('kehadiran_klien', [
            'evaluasi' => 'Upload DOC ditolak',
        ]);
    }

    public function test_upload_bukti_kehadiran_format_tidak_valid_menampilkan_pesan_indonesia()
    {
        $klien = Klien::first();
        $file = UploadedFile::fake()->create('malicious.txt', 10, 'text/plain');

        $response = $this->actingAs($this->pk)->from('/pk/jadwal')->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '11:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $file,
            'evaluasi' => 'Tes format salah',
        ]);

        $response->assertSessionHasErrors('foto_kehadiran');
        $errors = session('errors')->get('foto_kehadiran');
        $this->assertStringNotContainsString('validation.mimes', $errors[0]);
        $this->assertStringContainsString('PNG', $errors[0]);
    }

    public function test_hapus_bukti_kehadiran_juga_menghapus_jadwal_bimbingan_terkait()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 4,
            'tgl_bimbingan' => Carbon::today()->toDateString(),
            'jam_mulai' => '09:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);

        $kehadiran = \App\Models\KehadiranKlien::create([
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '09:05',
            'status_kehadiran' => 'Hadir',
            'evaluasi' => 'Catatan hadir uji hapus',
        ]);

        $response = $this->actingAs($this->pk)->delete('/pk/kehadiran/' . $kehadiran->id_kehadiran);

        $response->assertRedirect(route('pk.kehadiran.index'));
        $this->assertDatabaseMissing('kehadiran_klien', ['id_kehadiran' => $kehadiran->id_kehadiran]);
        $this->assertDatabaseMissing('jadwal_bimbingan', ['id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan]);
    }

    public function test_jam_kedatangan_sesuai_dengan_jam_pembuatan_jadwal()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 4,
            'tgl_bimbingan' => Carbon::today()->toDateString(),
            'jam_mulai' => '14:15:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);

        $response = $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '11:03',
            'status_kehadiran' => 'Hadir',
            'evaluasi' => 'Tes sinkronisasi jam',
        ]);

        $response->assertRedirect(route('pk.kehadiran.index'));
        $kehadiran = \App\Models\KehadiranKlien::where('id_jadwal_bimbingan', $jadwal->id_jadwal_bimbingan)->first();
        $this->assertNotNull($kehadiran);
        $this->assertEquals('14:15', substr($kehadiran->jam_hadir, 0, 5));
    }

    public function test_hapus_bukti_kehadiran_tanpa_id_jadwal_tetap_menghapus_jadwal_hadir_klien()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 2, // Hadir
            'tgl_bimbingan' => '2026-11-20',
            'jam_mulai' => '10:00:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);

        $kehadiran = \App\Models\KehadiranKlien::create([
            'id_jadwal_bimbingan' => null, // Simulasi id_jadwal null
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => '2026-11-19',
            'jam_hadir' => '10:00:00',
            'status_kehadiran' => 'Hadir',
            'evaluasi' => 'Presensi tanpa link id jadwal',
        ]);

        $response = $this->actingAs($this->pk)->delete('/pk/kehadiran/' . $kehadiran->id_kehadiran);

        $response->assertRedirect(route('pk.kehadiran.index'));
        $this->assertDatabaseMissing('kehadiran_klien', ['id_kehadiran' => $kehadiran->id_kehadiran]);
        $this->assertDatabaseMissing('jadwal_bimbingan', ['id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan]);
    }

    public function test_hapus_jadwal_bimbingan_juga_menghapus_kehadiran_terkait()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 2,
            'tgl_bimbingan' => Carbon::today()->toDateString(),
            'jam_mulai' => '10:00:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);

        $kehadiran = \App\Models\KehadiranKlien::create([
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '10:00:00',
            'status_kehadiran' => 'Hadir',
            'evaluasi' => 'Presensi cascade',
        ]);

        $response = $this->actingAs($this->pk)->delete('/pk/jadwal/' . $jadwal->id_jadwal_bimbingan);

        $response->assertRedirect(route('pk.jadwal.index'));
        $this->assertDatabaseMissing('jadwal_bimbingan', ['id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan]);
        $this->assertDatabaseMissing('kehadiran_klien', ['id_kehadiran' => $kehadiran->id_kehadiran]);
    }

    public function test_simpan_bukti_kehadiran_dengan_kamera_realtime_base64_berhasil()
    {
        $klien = Klien::first();
        // 1x1 transparent/red JPEG pixel in base64
        $fakeBase64 = 'data:image/jpeg;base64,' . base64_encode(imagecreate(10, 10) ? "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x01\x00`\x00`\x00\x00\xFF\xDB\x00C\x00\x08\x06\x06\x07\x06\x05\x08\x07\x07\x07\t\t\x08\n\x0c\x14\r\x0c\x0b\x0b\x0c\x19\x12\x13\x0f\x14\x1d\x1a\x1f\x1e\x1d\x1a\x1c\x1c $.\' \",#\x1c\x1c(7),01444\x1f\'9=82<.342\xFF\xC0\x00\x0b\x08\x00\x01\x00\x01\x01\x01\x11\x00\xFF\xC4\x00\x1f\x00\x00\x01\x05\x01\x01\x01\x01\x01\x01\x00\x00\x00\x00\x00\x00\x00\x00\x01\x02\x03\x04\x05\x06\x07\x08\t\n\x0b\xFF\xDA\x00\x08\x01\x01\x00\x00?\x00\xbf\x00\xFF\xD9" : 'fake');

        $response = $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '11:15',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran_base64' => $fakeBase64,
            'evaluasi' => 'Presensi via kamera real-time',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('pk.kehadiran.index'));
        
        $kehadiran = \App\Models\KehadiranKlien::where('evaluasi', 'Presensi via kamera real-time')->first();
        $this->assertNotNull($kehadiran);
        $this->assertNotNull($kehadiran->foto_kehadiran);
        $this->assertTrue(Storage::disk('public')->exists($kehadiran->foto_kehadiran));
    }

    public function test_halaman_kehadiran_memiliki_elemen_kamera_realtime()
    {
        $response = $this->actingAs($this->pk)->get('/pk/kehadiran');
        $response->assertStatus(200);
        $response->assertSee('Kamera Real-Time');
        $response->assertSee('btn_mode_camera_tambah');
        $response->assertSee('camera_video_tambah');
        $response->assertSee('Ambil Foto');
        $response->assertSee('accept="image/*"', false);
        $response->assertDontSee('atau PDF');
        $response->assertDontSee('accept="image/*,.pdf"', false);
    }

    public function test_detail_dan_edit_kehadiran_mengembalikan_json_valid()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 2,
            'tgl_bimbingan' => '2026-11-20',
            'jam_mulai' => '16:26:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);

        $kehadiran = \App\Models\KehadiranKlien::create([
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => '2026-11-20',
            'jam_hadir' => '16:26:00',
            'status_kehadiran' => 'Hadir',
            'evaluasi' => 'Klien hadir tepat waktu.',
        ]);

        $response = $this->actingAs($this->pk)
            ->getJson('/pk/kehadiran/' . $kehadiran->id_kehadiran);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status_kehadiran' => 'Hadir',
                'tgl_hadir_ymd' => '2026-11-20',
            ])
            ->assertJsonPath('kehadiran.id_kehadiran', $kehadiran->id_kehadiran)
            ->assertJsonPath('jadwal.id_jadwal_bimbingan', $jadwal->id_jadwal_bimbingan);
    }

    public function test_catat_kehadiran_di_hari_yang_sama_tidak_membuat_duplikat_dan_mengganti_foto()
    {
        $klien = Klien::first();
        $tgl = '2026-12-25';
        $foto1 = UploadedFile::fake()->image('foto_pertama.jpg', 300, 300);
        $foto2 = UploadedFile::fake()->image('foto_kedua.png', 300, 300);

        $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => $tgl,
            'jam_hadir' => '09:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $foto1,
            'evaluasi' => 'Kunjungan pertama',
        ])->assertRedirect(route('pk.kehadiran.index'));

        $firstRecord = \App\Models\KehadiranKlien::where('id_klien', $klien->id_klien)
            ->whereDate('tgl_hadir', $tgl)
            ->first();
        $this->assertNotNull($firstRecord);
        $firstFotoPath = $firstRecord->foto_kehadiran;
        $this->assertTrue(Storage::disk('public')->exists($firstFotoPath));

        // Catat ulang di hari yang sama dengan foto baru -> harus tetap 1 data, foto terganti
        $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => $tgl,
            'jam_hadir' => '09:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $foto2,
            'evaluasi' => '',
        ])->assertRedirect(route('pk.kehadiran.index'));

        $records = \App\Models\KehadiranKlien::where('id_klien', $klien->id_klien)
            ->whereDate('tgl_hadir', $tgl)
            ->get();

        $this->assertCount(1, $records);
        $this->assertEquals($firstRecord->id_kehadiran, $records->first()->id_kehadiran);
        $this->assertNotEquals($firstFotoPath, $records->first()->foto_kehadiran);
        $this->assertFalse(Storage::disk('public')->exists($firstFotoPath));
        $this->assertTrue(Storage::disk('public')->exists($records->first()->foto_kehadiran));
        $this->assertEquals('Kunjungan pertama', $records->first()->evaluasi);
    }

    public function test_edit_foto_kehadiran_menjaga_data_tetap_satu_dan_mengubah_foto()
    {
        $klien = Klien::first();
        $tgl = '2026-12-26';
        $fotoAwal = UploadedFile::fake()->image('foto_awal.jpg', 300, 300);
        $fotoEdit = UploadedFile::fake()->image('foto_edit.png', 300, 300);

        $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => $tgl,
            'jam_hadir' => '10:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $fotoAwal,
            'evaluasi' => 'Catatan awal',
        ])->assertRedirect(route('pk.kehadiran.index'));

        $record = \App\Models\KehadiranKlien::where('id_klien', $klien->id_klien)
            ->whereDate('tgl_hadir', $tgl)
            ->firstOrFail();
        $oldFotoPath = $record->foto_kehadiran;

        $this->actingAs($this->pk)->put('/pk/kehadiran/' . $record->id_kehadiran, [
            'id_klien' => $klien->id_klien,
            'id_jadwal_bimbingan' => $record->id_jadwal_bimbingan,
            'tgl_hadir' => $tgl,
            'jam_hadir' => '10:00',
            'status_kehadiran' => 'Hadir',
            'foto_kehadiran' => $fotoEdit,
            'evaluasi' => 'Catatan awal',
        ])->assertRedirect(route('pk.kehadiran.index'));

        $recordsAfterEdit = \App\Models\KehadiranKlien::where('id_klien', $klien->id_klien)
            ->whereDate('tgl_hadir', $tgl)
            ->get();

        $this->assertCount(1, $recordsAfterEdit);
        $updated = $recordsAfterEdit->first();
        $this->assertEquals($record->id_kehadiran, $updated->id_kehadiran);
        $this->assertNotEquals($oldFotoPath, $updated->foto_kehadiran);
        $this->assertFalse(Storage::disk('public')->exists($oldFotoPath));
        $this->assertTrue(Storage::disk('public')->exists($updated->foto_kehadiran));
    }

    public function test_hapus_ganda_atau_id_sudah_terhapus_di_modul_pk_tidak_menghasilkan_404()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::create([
            'id_pegawai' => $this->pk->id_pegawai,
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 2,
            'tgl_bimbingan' => '2026-12-27',
            'jam_mulai' => '09:00:00',
            'keterangan' => 'Uji hapus ganda',
        ]);

        $kehadiran = \App\Models\KehadiranKlien::create([
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'id_klien' => $klien->id_klien,
            'tgl_hadir' => '2026-12-27',
            'jam_hadir' => '09:00:00',
            'status_kehadiran' => 'Hadir',
            'catatan' => 'Uji hapus ganda',
        ]);

        // Hapus pertama berhasil
        $this->actingAs($this->pk)
            ->delete('/pk/kehadiran/' . $kehadiran->id_kehadiran)
            ->assertRedirect(route('pk.kehadiran.index'));

        // Hapus kedua (double submit / id sudah tidak ada) tetap redirect, bukan 404
        $this->actingAs($this->pk)
            ->delete('/pk/kehadiran/' . $kehadiran->id_kehadiran)
            ->assertRedirect(route('pk.kehadiran.index'));

        $this->actingAs($this->pk)
            ->delete('/pk/jadwal/' . $jadwal->id_jadwal_bimbingan)
            ->assertRedirect(route('pk.jadwal.index'));

        $this->actingAs($this->pk)
            ->delete('/pk/klien/999999')
            ->assertRedirect(route('pk.klien.index'));

        $this->actingAs($this->pk)
            ->delete('/pk/atur-jadwal/999999')
            ->assertRedirect(route('pk.atur-jadwal.index'));
    }
}
