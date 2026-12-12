<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Role;
use App\Models\Surat;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\Klien;
use App\Models\StatusBimbingan;
use App\Models\JadwalBimbingan;
use App\Models\KehadiranKlien;

class SimbaSystemTest extends TestCase
{
    use DatabaseTransactions;

    protected $admin;
    protected $pk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Pegawai::where('nip_usn', '198501152010121001')->first();
        $this->pk = Pegawai::where('nip_usn', '199003202015031002')->first();
        Storage::fake('public');
    }

    /** Test 1: Halaman Login & Otentikasi */
    public function test_login_page_renders_successfully()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SIMBA');
        $response->assertSee('figma_login_logos.svg');
        $response->assertSee('role_admin_card.svg');
        $response->assertSee('role_pk_card.svg');
        $response->assertSee('Ingat saya');
        $response->assertSee('togglePasswordVisibility');
        $response->assertDontSee('<path');
    }

    public function test_admin_can_login_with_remember_me()
    {
        $response = $this->post('/login', [
            'nip_usn' => '198501152010121001',
            'password' => 'admin123',
            'role_target' => 'admin',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_can_login_and_redirects_to_admin_dashboard()
    {
        $response = $this->post('/login', [
            'nip_usn' => '198501152010121001',
            'password' => 'admin123',
            'role_target' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_pk_can_login_and_redirects_to_pk_dashboard()
    {
        $response = $this->post('/login', [
            'nip_usn' => '199003202015031002',
            'password' => 'pk123',
            'role_target' => 'pk',
        ]);

        $response->assertRedirect(route('pk.dashboard'));
        $this->assertAuthenticatedAs($this->pk);
    }

    public function test_login_with_invalid_credentials_shows_notification()
    {
        $response = $this->from('/login')->post('/login', [
            'nip_usn' => '198501152010121001',
            'password' => 'wrong_password_123',
            'role_target' => 'admin',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $this->assertGuest();

        $follow = $this->followRedirects($response);
        $follow->assertSee('Username atau kata sandi yang Anda masukkan salah');
    }

    /** Test 2: Role Isolation & Akses Terproteksi */
    public function test_pk_cannot_access_admin_panel()
    {
        $response = $this->actingAs($this->pk)->get('/admin/dashboard');
        $response->assertRedirect(route('pk.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_admin_cannot_access_pk_panel()
    {
        $response = $this->actingAs($this->admin)->get('/pk/dashboard');
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');
    }

    /** Test 3: Dashboard Admin & Metric Persuratan */
    public function test_admin_dashboard_metrics()
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Surat Masuk');
        $response->assertSee('Total Surat Keluar');
        $response->assertSee('Berkas Terarsip Digital');
    }

    /** Test 4: CRUD Surat Masuk & Upload */
    public function test_admin_crud_surat_masuk()
    {
        $file = UploadedFile::fake()->create('surat_dinas.pdf', 500, 'application/pdf');

        // Store
        $response = $this->actingAs($this->admin)->post('/admin/surat-masuk', [
            'id_surat' => 1,
            'no_surat' => 'TEST-SM-999',
            'asal_surat' => 'Kementerian Hukum dan HAM Kalsel',
            'tgl_masuk' => '2026-11-01',
            'tujuan' => 'Kasubag TU - Urusan Kepegawaian',
            'perihal' => 'Pengujian Otomatis Surat Masuk SIMBA',
            'upload_dokumen' => $file,
        ]);

        $response->assertRedirect(route('admin.surat-masuk.index'));
        $this->assertDatabaseHas('surat_masuk', [
            'no_surat' => 'TEST-SM-999',
            'tujuan' => 'Kasubag TU - Urusan Kepegawaian',
        ]);

        $sm = SuratMasuk::where('no_surat', 'TEST-SM-999')->first();
        $this->assertNotNull($sm);
        $this->assertNotNull($sm->upload_dokumen);

        // Test show endpoint returns document preview metadata
        $showJson = $this->actingAs($this->admin)->getJson('/admin/surat-masuk/' . $sm->id_surat_masuk);
        $showJson->assertStatus(200);
        $showJson->assertJsonStructure([
            'success',
            'data',
            'dokumen_url',
            'file_name',
            'file_ext',
            'download_url',
        ]);
        $this->assertEquals('pdf', $showJson->json('file_ext'));
        $this->assertNotNull($showJson->json('dokumen_url'));

        // Test download route
        $downloadResponse = $this->actingAs($this->admin)->get('/admin/surat-masuk/' . $sm->id_surat_masuk . '/download');
        $downloadResponse->assertStatus(200);

        // Test filter by date
        $filterDateResponse = $this->actingAs($this->admin)->get('/admin/surat-masuk?tgl_masuk=2026-11-01');
        $filterDateResponse->assertStatus(200);
        $filterDateResponse->assertSee('TEST-SM-999');

        $filterWrongDateResponse = $this->actingAs($this->admin)->get('/admin/surat-masuk?tgl_masuk=2025-01-01');
        $filterWrongDateResponse->assertStatus(200);
        $filterWrongDateResponse->assertDontSee('TEST-SM-999');

        // Update
        $updateResponse = $this->actingAs($this->admin)->put('/admin/surat-masuk/' . $sm->id_surat_masuk, [
            'id_surat' => 1,
            'no_surat' => 'TEST-SM-999-REVISED',
            'asal_surat' => 'Kemenkumham Kalsel',
            'tgl_masuk' => '2026-11-01',
            'perihal' => 'Perihal Terupdate',
        ]);
        $updateResponse->assertRedirect(route('admin.surat-masuk.index'));
        $this->assertDatabaseHas('surat_masuk', ['no_surat' => 'TEST-SM-999-REVISED']);

        // Delete
        $deleteResponse = $this->actingAs($this->admin)->delete('/admin/surat-masuk/' . $sm->id_surat_masuk);
        $deleteResponse->assertRedirect(route('admin.surat-masuk.index'));
        $this->assertDatabaseMissing('surat_masuk', ['id_surat_masuk' => $sm->id_surat_masuk]);
    }

    /** Test 5: CRUD Surat Keluar */
    public function test_admin_crud_surat_keluar()
    {
        $file = UploadedFile::fake()->image('nota_dinas.jpg', 600, 600);

        $response = $this->actingAs($this->admin)->post('/admin/surat-keluar', [
            'id_surat' => 2,
            'no_surat' => 'TEST-SK-888',
            'tujuan_surat' => 'Kasi Bimbingan Klien Dewasa - Sub Seksi Bimkemas',
            'tgl_keluar' => '2026-11-02',
            'perihal' => 'Penyampaian Laporan Litmas Terpadu',
            'upload_dokumen' => $file,
        ]);

        $response->assertRedirect(route('admin.surat-keluar.index'));
        $this->assertDatabaseHas('surat_keluar', [
            'no_surat' => 'TEST-SK-888',
            'tujuan_surat' => 'Kasi Bimbingan Klien Dewasa - Sub Seksi Bimkemas',
        ]);

        $sk = SuratKeluar::where('no_surat', 'TEST-SK-888')->first();
        $this->assertNotNull($sk);
        $this->assertNotNull($sk->upload_dokumen);

        // Test show endpoint returns document preview metadata
        $showJson = $this->actingAs($this->admin)->getJson('/admin/surat-keluar/' . $sk->id_surat_keluar);
        $showJson->assertStatus(200);
        $showJson->assertJsonStructure([
            'success',
            'data',
            'dokumen_url',
            'file_name',
            'file_ext',
            'download_url',
        ]);
        $this->assertEquals('jpg', $showJson->json('file_ext'));
        $this->assertNotNull($showJson->json('dokumen_url'));

        // Test download route
        $downloadResponse = $this->actingAs($this->admin)->get('/admin/surat-keluar/' . $sk->id_surat_keluar . '/download');
        $downloadResponse->assertStatus(200);

        // Test filter by date
        $filterDateResponse = $this->actingAs($this->admin)->get('/admin/surat-keluar?tgl_keluar=2026-11-02');
        $filterDateResponse->assertStatus(200);
        $filterDateResponse->assertSee('TEST-SK-888');

        $filterWrongDateResponse = $this->actingAs($this->admin)->get('/admin/surat-keluar?tgl_keluar=2025-01-01');
        $filterWrongDateResponse->assertStatus(200);
        $filterWrongDateResponse->assertDontSee('TEST-SK-888');

        // Delete
        $deleteResponse = $this->actingAs($this->admin)->delete('/admin/surat-keluar/' . $sk->id_surat_keluar);
        $deleteResponse->assertRedirect(route('admin.surat-keluar.index'));
        $this->assertDatabaseMissing('surat_keluar', ['id_surat_keluar' => $sk->id_surat_keluar]);
    }

    /** Test 6: Dashboard PK & 3 Metric Cards */
    public function test_pk_dashboard_metrics_and_view()
    {
        $response = $this->actingAs($this->pk)->get('/pk/dashboard');
        $response->assertStatus(200);
        // Acceptance Criteria: 3 Metric Cards: Jadwal Hari Ini, Jadwal Minggu Ini, Total Klien
        $response->assertSee('Jadwal Hari Ini');
        $response->assertSee('Jadwal Minggu Ini');
        $response->assertSee('Total Klien');
    }

    /** Test 7: Modul Data Klien */
    public function test_pk_crud_klien_with_jenis_bimbingan()
    {
        $response = $this->actingAs($this->pk)->get('/pk/klien');
        $response->assertStatus(200);
        $response->assertSee('Jenis Bimbingan');
        $response->assertSee('Asal UPT');
        $response->assertSee('Nomor Telepon');

        // Create client
        $createResponse = $this->actingAs($this->pk)->post('/pk/klien', [
            'no_register' => 'TEST/REG/2026/999',
            'nama_klien' => 'Klien Percobaan Unit Test',
            'asal_upt' => 'Lapas Kelas IIA Banjarmasin',
            'nomor_telepon' => '081234567890',
            'tindak_pidana' => 'Perjudian (Pasal 303 KUHP)',
            'jenis_bimbingan' => 'Pembebasan Bersyarat (PB)',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Percobaan No. 123',
            'keterangan' => 'Keterangan percobaan',
        ]);

        $createResponse->assertRedirect(route('pk.klien.index'));
        $this->assertDatabaseHas('klien', [
            'no_register' => 'TEST/REG/2026/999',
            'asal_upt' => 'Lapas Kelas IIA Banjarmasin',
            'nomor_telepon' => '0812-3456-7890',
            'jenis_bimbingan' => 'Pembebasan Bersyarat (PB)'
        ]);

        $klien = Klien::where('no_register', 'TEST/REG/2026/999')->first();

        // Test search by nomor registrasi
        $searchRegResponse = $this->actingAs($this->pk)->get('/pk/klien?search=TEST/REG/2026/999');
        $searchRegResponse->assertStatus(200);
        $searchRegResponse->assertSee('Klien Percobaan Unit Test');

        // Test search by nama klien
        $searchNamaResponse = $this->actingAs($this->pk)->get('/pk/klien?search=Klien Percobaan');
        $searchNamaResponse->assertStatus(200);
        $searchNamaResponse->assertSee('TEST/REG/2026/999');

        // Test search by tindak pidana
        $searchPidanaResponse = $this->actingAs($this->pk)->get('/pk/klien?search=Perjudian');
        $searchPidanaResponse->assertStatus(200);
        $searchPidanaResponse->assertSee('TEST/REG/2026/999');

        // Update
        $updateResponse = $this->actingAs($this->pk)->put('/pk/klien/' . $klien->id_klien, [
            'no_register' => 'TEST/REG/2026/999',
            'nama_klien' => 'Klien Percobaan Updated',
            'asal_upt' => 'Lapas Narkotika Karang Intan',
            'tindak_pidana' => 'Perjudian (Pasal 303 KUHP)',
            'jenis_bimbingan' => 'Cuti Bersyarat (CB)',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Percobaan Baru No. 456',
            'keterangan' => 'Keterangan diupdate',
        ]);
        $updateResponse->assertRedirect(route('pk.klien.index'));
        $this->assertDatabaseHas('klien', [
            'nama_klien' => 'Klien Percobaan Updated',
            'asal_upt' => 'Lapas Narkotika Karang Intan',
            'jenis_bimbingan' => 'Cuti Bersyarat (CB)'
        ]);

        // Delete
        $deleteResponse = $this->actingAs($this->pk)->delete('/pk/klien/' . $klien->id_klien);
        $deleteResponse->assertRedirect(route('pk.klien.index'));
        $this->assertDatabaseMissing('klien', ['id_klien' => $klien->id_klien]);
    }

    /** Test 8: Modul Buat Jadwal PK (Tanggal, Jam Mulai, Nomor Telepon) */
    public function test_pk_atur_jadwal_functionality()
    {
        $klien = Klien::first();
        $tgl = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($this->pk)->post('/pk/atur-jadwal', [
            'id_klien' => $klien->id_klien,
            'tgl_bimbingan' => $tgl,
            'jam_mulai' => '11:00',
        ]);

        $response->assertRedirect(route('pk.atur-jadwal.index'));
        $this->assertDatabaseHas('jadwal_bimbingan', [
            'id_klien' => $klien->id_klien,
            'tgl_bimbingan' => $tgl,
            'jam_mulai' => '11:00:00',
            'nomor_telepon' => $klien->nomor_telepon,
        ]);
    }

    /** Test 9: Modul Jadwal Bimbingan */
    public function test_pk_crud_jadwal_bimbingan()
    {
        $klien = Klien::first();

        $response = $this->actingAs($this->pk)->post('/pk/jadwal', [
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 4, // Terjadwal
            'tgl_bimbingan' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '10:00',
            'nomor_telepon' => '081299001122',
        ]);

        $response->assertRedirect(route('pk.jadwal.index'));
        $this->assertDatabaseHas('jadwal_bimbingan', [
            'id_klien' => $klien->id_klien,
            'nomor_telepon' => '0812-9900-1122',
            'id_status_bimbingan' => 4,
        ]);

        $jadwal = JadwalBimbingan::where('nomor_telepon', '0812-9900-1122')->first();

        // Test Edit Status Bimbingan directly through update
        $updateResponse = $this->actingAs($this->pk)->put("/pk/jadwal/{$jadwal->id_jadwal_bimbingan}", [
            'id_klien' => $klien->id_klien,
            'id_status_bimbingan' => 2, // Ubah status jadi Hadir
            'tgl_bimbingan' => Carbon::tomorrow()->toDateString(),
            'jam_mulai' => '10:00',
            'nomor_telepon' => '081288776655',
        ]);
        $updateResponse->assertRedirect(route('pk.jadwal.index'));
        $this->assertDatabaseHas('jadwal_bimbingan', [
            'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
            'id_status_bimbingan' => 2,
            'nomor_telepon' => '0812-8877-6655',
        ]);

        // Test Show Detail returns JSON with foto_url
        $detailResponse = $this->actingAs($this->pk)->getJson("/pk/jadwal/{$jadwal->id_jadwal_bimbingan}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertJsonStructure([
            'success',
            'jadwal',
            'formatted_date',
            'klien',
            'status',
            'pegawai',
            'kehadiran',
            'foto_url',
        ]);
    }

    /** Test 10: Pencatatan Bukti Kehadiran Klien */
    public function test_pk_record_kehadiran_klien()
    {
        $klien = Klien::first();
        $jadwal = JadwalBimbingan::where('id_klien', $klien->id_klien)->first();
        $file = UploadedFile::fake()->image('bukti_wajib_lapor.jpg', 640, 480);

        $response = $this->actingAs($this->pk)->post('/pk/kehadiran', [
            'id_klien' => $klien->id_klien,
            'id_jadwal_bimbingan' => $jadwal ? $jadwal->id_jadwal_bimbingan : null,
            'tgl_hadir' => Carbon::today()->toDateString(),
            'jam_hadir' => '09:00',
            'foto_kehadiran' => $file,
            'evaluasi' => 'Klien hadir secara tertib dan menunjukkan perkembangan yang memuaskan.',
        ]);

        $response->assertRedirect(route('pk.kehadiran.index'));
        $this->assertDatabaseHas('kehadiran_klien', [
            'id_klien' => $klien->id_klien,
            'evaluasi' => 'Klien hadir secara tertib dan menunjukkan perkembangan yang memuaskan.',
        ]);

        // Verify linked schedule marked as Terlaksana (id = 2)
        if ($jadwal) {
            $this->assertDatabaseHas('jadwal_bimbingan', [
                'id_jadwal_bimbingan' => $jadwal->id_jadwal_bimbingan,
                'id_status_bimbingan' => 2,
            ]);
        }
    }

    /** Test 11: Admin Update Profile (Tanpa Ubah Password) */
    public function test_admin_profile_update()
    {
        $response = $this->actingAs($this->admin)->put('/admin/profile', [
            'nama_pegawai' => 'Rina Wulandari, S.H.',
            'nip_usn' => $this->admin->nip_usn,
            'jabatan' => 'PK Madya / Bagian Umum',
            'alamat' => 'Jl. Hasan Basri No. 12 Banjarmasin',
        ]);

        $response->assertRedirect(route('admin.profile.index'));
        $this->assertDatabaseHas('pegawai', [
            'id_pegawai' => $this->admin->id_pegawai,
            'nama_pegawai' => 'Rina Wulandari, S.H.',
            'alamat' => 'Jl. Hasan Basri No. 12 Banjarmasin',
        ]);
    }

    /** Test 12: PK Update Profile (Tanpa Password & Tanpa Kontak) */
    public function test_pk_profile_update()
    {
        $response = $this->actingAs($this->pk)->put('/pk/profile', [
            'nama_pegawai' => 'Hilyatul Aulia, S.Tr.Pas.',
            'nip_usn' => $this->pk->nip_usn,
            'jabatan' => 'Pembimbing Kemasyarakatan Pertama',
            'alamat' => 'Kota Banjarmasin',
        ]);

        $response->assertRedirect(route('pk.profile.index'));
        $this->assertDatabaseHas('pegawai', [
            'id_pegawai' => $this->pk->id_pegawai,
            'nama_pegawai' => 'Hilyatul Aulia, S.Tr.Pas.',
            'alamat' => 'Kota Banjarmasin',
        ]);
    }

    /** Test 13: Kehadiran pagination, topbar radius, and menu item */
    public function test_kehadiran_page_pagination_and_topbar()
    {
        $response = $this->actingAs($this->pk)->get('/pk/kehadiran?page=1');
        $response->assertStatus(200);
        $response->assertSee('assets/css/layouts/app.css', false);
        $this->assertStringContainsString(
            'border-bottom-left-radius: 24px',
            file_get_contents(public_path('assets/css/layouts/app.css'))
        );
        $response->assertSee('class="pagination"', false);
        $response->assertDontSee('pagination.previous');
        $response->assertSee('Bukti Kehadiran');
        $response->assertSee('Status Kehadiran');
    }
}
