# Spesifikasi & Sequence Diagram Lengkap - Sistem Informasi SIMBA
**Balai Pemasyarakatan (Bapas) Kelas I Banjarmasin**

Dokumentasi resmi seluruh 13 *Sequence Diagram* Sistem Informasi Monitoring Bimbingan Klien Pemasyarakatan (**SIMBA**). Seluruh diagram telah disinkronkan 100% dengan **10 Entitas Fisik ERD Terbaru** (`role`, `pegawai`, `surat`, `surat_masuk`, `surat_keluar`, `klien`, `atur_jadwal`, `status_bimbingan`, `jadwal_bimbingan`, `kehadiran_klien`) serta mengikuti standar visual akademik murni (Hitam-Putih / *Black & White*, *frame title notch*, penomoran alur pesan teratur, tanpa garis tumpang tindih).

> [!TIP]
> File diagram sumber siap buka dan edit pada aplikasi **Draw.io / diagrams.net**:
> - [diagram/sequence_diagram_simba.drawio](file:///c:/laragon/www/SIMBA/diagram/sequence_diagram_simba.drawio)
> 
> Galeri visual interaktif (HTML) dan aset resolusi tinggi:
> - [diagram/sequence_diagrams/index.html](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/index.html) (Galeri Web Interaktif)
> - Folder Aset Grafis: [diagram/sequence_diagrams/](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/)

---

## Ringkasan Struktur 13 Sheet Diagram

| No | Nama Diagram & File Aset | Aktor Utama | Objek & Entitas ERD Terkait | Aksi / Operasi Utama |
|---|---|---|---|---|
| **01** | [01_login_sistem.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/01_login_sistem.png) | Pengguna (Admin / PK) | `pegawai`, `role` | Autentikasi NIP, verifikasi bcrypt password, session setup |
| **02** | [02_tambah_surat_masuk.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/02_tambah_surat_masuk.png) | Admin / Bagian Umum | `surat_masuk`, `surat`, Storage `/storage/surat/` | Upload PDF dokumen, insert metadata surat masuk |
| **03** | [03_detail_unduh_surat_masuk.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/03_detail_unduh_surat_masuk.png) | Admin / Bagian Umum | `surat_masuk`, Storage Disk | Query data detail, preview PDF modal, streaming download |
| **04** | [04_tambah_data_klien.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/04_tambah_data_klien.png) | Pembimbing Kemasyarakatan (PK) | `klien` (12 atribut lengkap) | Pengecekan duplikasi no_register, pendaftaran data master klien |
| **05** | [05_penjadwalan_bimbingan.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/05_penjadwalan_bimbingan.png) | Pembimbing Kemasyarakatan (PK) | `jadwal_bimbingan`, `status_bimbingan`, `klien` | Perekaman jadwal tatap muka, auto-recalculate kartu metrik |
| **06** | [06_bukti_kehadiran_klien.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/06_bukti_kehadiran_klien.png) | Pembimbing Kemasyarakatan (PK) | `kehadiran_klien`, `jadwal_bimbingan`, Storage `/storage/presensi/` | Upload foto fisik wajib lapor, evaluasi, update status bimbingan (2=Selesai) |
| **07** | [07_tambah_surat_keluar.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/07_tambah_surat_keluar.png) | Admin / Bagian Umum | `surat_keluar`, `surat`, Storage `/storage/surat_keluar/` | Upload berkas digital PDF, insert metadata surat dinas keluar |
| **08** | [08_detail_unduh_surat_keluar.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/08_detail_unduh_surat_keluar.png) | Admin / Bagian Umum | `surat_keluar`, Storage Disk | Query detail surat keluar, pratinjau browser, streaming file binary |
| **09** | [09_edit_surat_keluar.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/09_edit_surat_keluar.png) | Admin / Bagian Umum | `surat_keluar`, Storage Disk | Pengubahan atribut surat keluar, penggantian PDF opsional (auto-delete lama) |
| **10** | [10_hapus_surat_keluar.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/10_hapus_surat_keluar.png) | Admin / Bagian Umum | `surat_keluar`, Storage Disk | Konfirmasi hapus, penghapusan file fisik di disk, delete record DB |
| **11** | [11_hapus_surat_masuk.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/11_hapus_surat_masuk.png) | Admin / Bagian Umum | `surat_masuk`, Storage Disk | Dialog konfirmasi, pembersihan PDF dari storage disk, delete DB |
| **12** | [12_hapus_data_klien.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/12_hapus_data_klien.png) | Pembimbing Kemasyarakatan (PK) | `klien`, `atur_jadwal`, `jadwal_bimbingan`, `kehadiran_klien` | Cascade clean up riwayat bimbingan & presensi, delete klien, decrement counter |
| **13** | [13_atur_jadwal_klien.png](file:///c:/laragon/www/SIMBA/diagram/sequence_diagrams/13_atur_jadwal_klien.png) | Pembimbing Kemasyarakatan (PK) | `atur_jadwal`, `klien` | Pengaturan preferensi hari dan jam ketersediaan bimbingan rutin klien |

---

## 1. Sequence Diagram: Autentikasi / Login Sistem (Multi-Role)
Menggambarkan alur autentikasi pengguna masuk ke sistem menggunakan `nip_usn` dan verifikasi hash password (bcrypt) pada tabel `pegawai`, pemuatan role dari tabel `role`, hingga inisialisasi sesi login dan *redirection* ke Dashboard masing-masing role.

```mermaid
sequenceDiagram
    autonumber
    actor User as Pengguna (Admin / PK)
    participant View as Halaman Login (View)
    participant Ctrl as AuthController (Sistem)
    participant DB as Database MySQL (Tabel pegawai & role)
    participant Dash as Dashboard View (Admin / PK)

    User->>View: 1. Masukkan NIP (Username) & Password, klik "Masuk"
    activate View
    View->>Ctrl: 2. postLogin(nip_usn, password)
    activate Ctrl
    Ctrl->>DB: 3. SELECT * FROM pegawai WHERE nip_usn = ?
    activate DB
    DB->>DB: 4. Validasi Kredensial & Bcrypt Password Hash
    
    alt Kredensial Tidak Cocok
        DB-->>Ctrl: 5a. [Kredensial Tidak Cocok] Return false
        Ctrl-->>View: 5b. Pesan Error "NIP / Password Salah"
        View-->>User: 5c. Tampilkan Alert Error di Layar Login
    else Valid & Terautentikasi
        DB-->>Ctrl: 6a. [Valid] Return data pegawai & role
        deactivate DB
        Ctrl->>Ctrl: 6b. Set Auth Session (id_pegawai, nama, id_role)
        Ctrl->>Dash: 7. Redirect ke Dashboard sesuai Role
        activate Dash
        Dash-->>Ctrl: 8. Render Data Metrik Dashboard
        deactivate Dash
        Ctrl-->>View: 9. Tampilkan Halaman Dashboard
        deactivate Ctrl
        View-->>User: 10. Dashboard Tampil di Layar Pengguna
        deactivate View
    end
```

---

## 2. Sequence Diagram: Tambah Surat Masuk (Admin / Bagian Umum)
Menggambarkan proses pencatatan naskah dinas masuk Bapas, validasi ekstensi berkas digital PDF (maks 2MB), pengarsipan ke folder `/storage/surat/`, dan perekaman record ke tabel `surat_masuk` sesuai 11 kolom fisik ERD.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant Modal as Modal Form Surat (View)
    participant Ctrl as SuratMasukController (Sistem)
    participant Store as Storage Disk (/storage/surat)
    participant DB as Database MySQL (Tabel surat_masuk)

    Admin->>Modal: 1. Isi Form (No Surat, Asal, Tgl Masuk, Tgl Diterima, Perihal, Lampiran) & Upload PDF
    activate Modal
    Modal->>Ctrl: 2. store(Request $request)
    activate Ctrl
    Ctrl->>Ctrl: 3. Validasi Data & Ekstensi PDF (Max 2MB)
    
    Ctrl->>Store: 4. storeFile(file_pdf, "storage/surat")
    activate Store
    Store-->>Ctrl: 5. Return $filePath (storage/surat/scan_01.pdf)
    deactivate Store

    Ctrl->>DB: 6. INSERT INTO surat_masuk (id_surat, no_surat, asal_surat, tgl_masuk, tgl_diterima, tujuan, perihal, lampiran, keterangan, upload_dokumen)
    activate DB
    DB-->>Ctrl: 7. Return Status: Success
    deactivate DB

    Ctrl-->>Modal: 8. Response: JSON Success / Redirect with Flash Message
    deactivate Ctrl
    Modal-->>Admin: 9. Tutup Modal, Perbarui Tabel, & Tampilkan Toast Sukses
    deactivate Modal
```

---

## 3. Sequence Diagram: Detail & Unduh Berkas Surat Masuk (Admin)
Menggambarkan alur pengambilan rincian arsip surat masuk berdasarkan primary key `id_surat_masuk`, penayangan pratinjau dokumen PDF di browser, serta pengunduhan (*download*) salinan berkas biner dari storage disk.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant View as Tabel Surat (View)
    participant Ctrl as SuratMasukController (Sistem)
    participant DB as Database MySQL (Model Surat)
    participant Store as Storage Disk (File PDF)

    Admin->>View: 1. Klik Tombol "Lihat Detail" pada baris surat
    activate View
    View->>Ctrl: 2. show($id)
    activate Ctrl
    Ctrl->>DB: 3. SELECT * FROM surat_masuk WHERE id_surat_masuk = $id
    activate DB
    DB-->>Ctrl: 4. Return Data Rincian Surat
    deactivate DB
    Ctrl-->>View: 5. Render Modal Detail & Pratinjau PDF di Browser
    View-->>Admin: 6. Tampilkan Modal Detail & Preview PDF ke Admin

    Admin->>View: 7. Klik Tombol "Unduh Berkas PDF"
    View->>Ctrl: 8. download($id)
    Ctrl->>Store: 9. Storage::download($filePath)
    activate Store
    Store-->>Ctrl: 10. Stream File Binary PDF
    deactivate Store
    Ctrl-->>View: 11. Header Content-Disposition: attachment
    deactivate Ctrl
    View-->>Admin: 12. Berkas PDF Terunduh ke Komputer Admin
    deactivate View
```

---

## 4. Sequence Diagram: Tambah Data Master Klien Pemasyarakatan (PK)
Menggambarkan alur pendaftaran klien pemasyarakatan baru oleh PK pendamping, validasi keunikan nomor register klien perkara (`no_register`), dan penyimpanan 12 atribut lengkap klien ke tabel `klien`.

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kemasyarakatan
    participant Modal as Modal Form Klien (View)
    participant Ctrl as KlienController (Sistem)
    participant DB as Database MySQL (Tabel klien)

    PK->>Modal: 1. Isi Form Klien Lengkap Sesuai ERD (Nama, No Reg, UPT, Telepon, Jenis Bimbingan, Perkara, dsb)
    activate Modal
    Modal->>Ctrl: 2. store(KlienRequest $request)
    activate Ctrl
    Ctrl->>Ctrl: 3. Validasi Keunikan No. Register & Kelengkapan Identitas

    Ctrl->>DB: 4. Check duplicate: SELECT id_klien FROM klien WHERE no_register = ?
    activate DB
    DB-->>Ctrl: 5. Return: Unique / Not Found
    deactivate DB

    Ctrl->>DB: 6. INSERT INTO klien (no_register, nama_klien, asal_upt, telepon, jenis_kelamin, tgl_lahir, jam_mulai, tindak_pidana, jenis_bimbingan, alamat, keterangan)
    activate DB
    DB-->>Ctrl: 7. Return $klien (ID Baru Klien)
    deactivate DB

    Ctrl-->>Modal: 8. Response: Redirect with Success Message
    deactivate Ctrl
    Modal-->>PK: 9. Tutup Modal, Perbarui Tabel Klien, & Tampilkan Toast Berhasil
    deactivate Modal
```

---

## 5. Sequence Diagram: Penjadwalan Bimbingan Klien (PK)
Menggambarkan alur penetapan agenda bimbingan tatap muka, penugasan PK (`id_pegawai`), penentuan tanggal & jam pelaksanaan pada tabel `jadwal_bimbingan` dengan status awal (`id_status_bimbingan = 1` / Dijadwalkan), dan otomatisasi perhitungan ulang metrik dashboard.

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kemasyarakatan
    participant Modal as Modal Jadwal (View)
    participant Ctrl as JadwalController (Sistem)
    participant DB as Database MySQL (Tabel jadwal_bimbingan)

    PK->>Modal: 1. Pilih Klien Terdaftar, Tanggal Bimbingan, Jam Mulai, & Keterangan Agenda
    activate Modal
    Modal->>Ctrl: 2. storeJadwal(Request $request)
    activate Ctrl
    Ctrl->>Ctrl: 3. Validasi Tanggal >= Hari Ini & Jam Operasional PK

    Ctrl->>DB: 4. INSERT INTO jadwal_bimbingan (id_pegawai, id_klien, id_status_bimbingan, tgl_bimbingan, jam_mulai, keterangan)
    activate DB
    DB-->>Ctrl: 5. Return Status: Saved
    
    Ctrl->>DB: 6. Hitung Ulang Metrik (Jadwal Hari Ini & Jadwal Minggu Ini)
    DB-->>Ctrl: 7. Return Data Metrik Terbaru
    deactivate DB

    Ctrl-->>Modal: 8. Response: Update View & Refresh Table
    deactivate Ctrl
    Modal-->>PK: 9. Tampilkan Jadwal Baru di Kalender/Tabel & Update Metrik Dashboard
    deactivate Modal
```

---

## 6. Sequence Diagram: Bukti Kehadiran Klien / Presensi Tatap Muka (PK)
Menggambarkan alur wajib lapor tatap muka klien di kantor Bapas: pengunggahan foto fisik kehadiran ke `/storage/presensi/`, pencatatan status presensi & evaluasi ke tabel `kehadiran_klien`, serta otomatisasi pembaruan status pertemuan menjadi **"Selesai"** (`id_status_bimbingan = 2`).

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kemasyarakatan
    participant Modal as Modal Presensi (View)
    participant Ctrl as KehadiranController (Sistem)
    participant Store as Storage Disk (/storage/presensi)
    participant DB as Database MySQL (kehadiran & jadwal)

    PK->>Modal: 1. Input Tgl & Jam Hadir, Status Kehadiran, Catatan Evaluasi & Upload Foto Fisik
    activate Modal
    Modal->>Ctrl: 2. storeKehadiran(Request $request)
    activate Ctrl
    Ctrl->>Ctrl: 3. Validasi Format Foto (JPG/PNG) & Kelengkapan Evaluasi

    Ctrl->>Store: 4. storeFoto(foto_bukti, "storage/presensi")
    activate Store
    Store-->>Ctrl: 5. Return $pathFoto
    deactivate Store

    Ctrl->>DB: 6. INSERT INTO kehadiran_klien (id_jadwal_bimbingan, id_klien, tgl_hadir, jam_hadir, foto_kehadiran, status_kehadiran, catatan)
    activate DB
    
    Ctrl->>DB: 7. UPDATE jadwal_bimbingan SET id_status_bimbingan = 2 WHERE id_jadwal_bimbingan = $id_jadwal
    DB-->>Ctrl: 8. Return Status: Success
    deactivate DB

    Ctrl-->>Modal: 9. Response: Tutup Modal & Refresh Status Pertemuan
    deactivate Ctrl
    Modal-->>PK: 10. Status Jadwal Berubah "Selesai" & Riwayat Kehadiran Klien Diperbarui
    deactivate Modal
```

---

## 7. Sequence Diagram: Tambah Surat Keluar & Upload Dokumen PDF (Admin)
Menggambarkan alur pembuatan surat keluar kedinasan, upload file PDF ke `/storage/surat_keluar/`, dan penyimpanan data ke tabel `surat_keluar` dengan atribut tujuan, perihal, lampiran, dan nomor surat.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant Modal as Modal Form Surat Keluar (View)
    participant Ctrl as SuratKeluarController (Sistem)
    participant Store as Storage Disk (/storage/surat_keluar)
    participant DB as Database MySQL (Tabel surat_keluar)

    Admin->>Modal: 1. Isi Form (No Surat, Tujuan Surat, Tgl Keluar, Perihal, Lampiran) & Upload Dokumen PDF
    activate Modal
    Modal->>Ctrl: 2. store(Request $request)
    activate Ctrl
    Ctrl->>Ctrl: 3. Validasi Kelengkapan Field & Ekstensi PDF (Max 2MB)

    Ctrl->>Store: 4. storeFile(file_pdf, "storage/surat_keluar")
    activate Store
    Store-->>Ctrl: 5. Return $filePath (storage/surat_keluar/sk_01.pdf)
    deactivate Store

    Ctrl->>DB: 6. INSERT INTO surat_keluar (id_surat, no_surat, tujuan_surat, tgl_keluar, perihal, lampiran, keterangan, upload_dokumen)
    activate DB
    DB-->>Ctrl: 7. Return Status: Success (ID Surat Keluar Baru)
    deactivate DB

    Ctrl-->>Modal: 8. Response: JSON Success / Redirect with Flash Message
    deactivate Ctrl
    Modal-->>Admin: 9. Tutup Modal, Perbarui Tabel Surat Keluar, & Tampilkan Toast Sukses
    deactivate Modal
```

---

## 8. Sequence Diagram: Lihat Detail & Unduh Surat Keluar / Read (Admin)
*(Diagram acuan presisi sesuai lampiran pengguna `media_1795663370964_1e1cb4d7.png`)*
Menggambarkan proses peninjauan arsip surat dinas keluar, penayangan pratinjau dokumen PDF langsung di browser, serta proses unduh berkas biner dari storage disk.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant View as Tabel Surat Keluar (View)
    participant Ctrl as SuratKeluarController (Sistem)
    participant DB as Database MySQL (Tabel surat_keluar)
    participant Store as Storage Disk (File PDF Surat Keluar)

    Admin->>View: 1. Klik Tombol "Lihat Detail" pada baris surat keluar
    activate View
    View->>Ctrl: 2. show($id)
    activate Ctrl
    Ctrl->>DB: 3. SELECT * FROM surat_keluar WHERE id_surat_keluar = $id
    activate DB
    DB-->>Ctrl: 4. Return Data Rincian Surat Keluar & Path Dokumen
    deactivate DB
    Ctrl-->>View: 5. Render Modal Detail & Pratinjau (Preview) PDF di Layar
    View-->>Admin: 6. Tampilkan Modal Rincian & Preview Dokumen PDF

    Admin->>View: 7. Klik Tombol "Unduh Berkas PDF"
    View->>Ctrl: 8. download($id)
    Ctrl->>Store: 9. Storage::download($filePath)
    activate Store
    Store-->>Ctrl: 10. Stream File Binary PDF Surat Keluar
    deactivate Store
    Ctrl-->>View: 11. Header Content-Disposition: attachment
    deactivate Ctrl
    View-->>Admin: 12. Berkas PDF Surat Keluar Berhasil Terunduh ke Komputer
    deactivate View
```

---

## 9. Sequence Diagram: Edit / Update Surat Keluar (Admin)
Menggambarkan alur perubahan naskah dinas keluar, penanganan opsional berkas baru (auto-clean file PDF lama dari server storage jika ada file pengganti), serta pembaruan record di tabel `surat_keluar`.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant Modal as Modal Edit Surat Keluar (View)
    participant Ctrl as SuratKeluarController (Sistem)
    participant Store as Storage Disk (/storage/surat_keluar)
    participant DB as Database MySQL (Tabel surat_keluar)

    Admin->>Modal: 1. Klik Tombol "Edit" pada baris surat keluar
    activate Modal
    Modal->>Ctrl: 2. edit($id) & ambil data saat ini
    activate Ctrl
    Ctrl->>DB: 3. SELECT * FROM surat_keluar WHERE id_surat_keluar = $id
    activate DB
    DB-->>Ctrl: 4. Return Data Surat Keluar Eksisting
    deactivate DB
    Ctrl-->>Modal: 5. Tampilkan Modal Edit dengan Form Terisi Data Lama

    Admin->>Modal: 6. Ubah Field & Unggah File PDF Pengganti (Opsional)
    Modal->>Ctrl: 7. update(Request $request, $id)
    
    alt Ada File PDF Pengganti
        Ctrl->>Store: 8. [Alt: Ada File Baru] Hapus PDF Lama & Simpan PDF Baru
        activate Store
        Store-->>Ctrl: 9. Return $newFilePath (atau pertahankan path lama)
        deactivate Store
    end

    Ctrl->>DB: 10. UPDATE surat_keluar SET no_surat=?, tujuan_surat=?, tgl_keluar=?, perihal=?, lampiran=?, keterangan=?, upload_dokumen=? WHERE id_surat_keluar=?
    activate DB
    DB-->>Ctrl: 11. Return Status: Update Success
    deactivate DB

    Ctrl-->>Modal: 12. Response: Success (JSON / Redirect with Flash Message)
    deactivate Ctrl
    Modal-->>Admin: 13. Tutup Modal, Perbarui Baris di Tabel, & Tampilkan Toast Berhasil Update
    deactivate Modal
```

---

## 10. Sequence Diagram: Hapus Surat Keluar / Delete (Admin)
Menggambarkan alur penghapusan naskah dinas keluar secara aman: konfirmasi modal dialog, pembacaan path dokumen dari tabel `surat_keluar`, pembersihan berkas fisik dari storage disk, dan eksekusi penghapusan record di DB.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant View as Tabel & Modal Konfirmasi (View)
    participant Ctrl as SuratKeluarController (Sistem)
    participant DB as Database MySQL (Tabel surat_keluar)
    participant Store as Storage Disk (/storage/surat_keluar)

    Admin->>View: 1. Klik Tombol "Hapus" pada baris surat keluar
    activate View
    View-->>Admin: 2. Tampilkan Modal Dialog Konfirmasi: "Yakin Hapus Surat Keluar Ini?"
    Admin->>View: 3. Klik Tombol "Ya, Hapus"
    View->>Ctrl: 4. destroy($id)
    activate Ctrl

    Ctrl->>DB: 5. SELECT upload_dokumen FROM surat_keluar WHERE id_surat_keluar = $id
    activate DB
    DB-->>Ctrl: 6. Return $filePath berkas scan PDF
    deactivate DB

    Ctrl->>Store: 7. Storage::delete($filePath) - Hapus File Fisik PDF dari Server
    activate Store
    Store-->>Ctrl: 8. Return Status: File Deleted Successfully
    deactivate Store

    Ctrl->>DB: 9. DELETE FROM surat_keluar WHERE id_surat_keluar = $id
    activate DB
    DB-->>Ctrl: 10. Return Status: Record Deleted
    deactivate DB

    Ctrl-->>View: 11. Response: Success (JSON / Redirect with Flash Message)
    deactivate Ctrl
    View-->>Admin: 12. Hapus Baris dari Tabel & Tampilkan Toast "Surat Keluar Berhasil Dihapus"
    deactivate View
```

---

## 11. Sequence Diagram: Hapus Surat Masuk / Delete (Admin)
Menggambarkan alur penghapusan naskah dinas masuk: konfirmasi modal dialog, penghapusan file scan PDF fisik dari folder `/storage/surat/`, dan penghapusan data dari tabel `surat_masuk`.

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Admin / Bagian Umum
    participant View as Tabel & Modal Konfirmasi (View)
    participant Ctrl as SuratMasukController (Sistem)
    participant DB as Database MySQL (Tabel surat_masuk)
    participant Store as Storage Disk (/storage/surat)

    Admin->>View: 1. Klik Tombol "Hapus" pada baris surat masuk
    activate View
    View-->>Admin: 2. Tampilkan Modal Dialog Konfirmasi: "Yakin Hapus Surat Masuk Ini?"
    Admin->>View: 3. Klik Tombol "Ya, Hapus"
    View->>Ctrl: 4. destroy($id)
    activate Ctrl

    Ctrl->>DB: 5. SELECT upload_dokumen FROM surat_masuk WHERE id_surat_masuk = $id
    activate DB
    DB-->>Ctrl: 6. Return $filePath berkas scan PDF
    deactivate DB

    Ctrl->>Store: 7. Storage::delete($filePath) - Hapus File Fisik PDF dari Server
    activate Store
    Store-->>Ctrl: 8. Return Status: File Deleted Successfully
    deactivate Store

    Ctrl->>DB: 9. DELETE FROM surat_masuk WHERE id_surat_masuk = $id
    activate DB
    DB-->>Ctrl: 10. Return Status: Record Deleted
    deactivate DB

    Ctrl-->>View: 11. Response: Success (JSON / Redirect with Flash Message)
    deactivate Ctrl
    View-->>Admin: 12. Hapus Baris dari Tabel & Tampilkan Toast "Surat Masuk Berhasil Dihapus"
    deactivate View
```

---

## 12. Sequence Diagram: Hapus Data Klien Pemasyarakatan (PK)
Menggambarkan alur penghapusan data klien pemasyarakatan: dialog proteksi konfirmasi, pembersihan riwayat berelasi (`atur_jadwal`, `jadwal_bimbingan`, `kehadiran_klien`) sebelum record master klien dihapus di DB, dan otomatisasi pengurangan counter Total Klien pada kartu metrik Dashboard PK.

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kemasyarakatan
    participant View as Tabel & Modal Konfirmasi (View)
    participant Ctrl as KlienController (Sistem)
    participant DB as Database MySQL (Tabel klien & riwayat)
    participant Dash as Dashboard PK (Card Total Klien)

    PK->>View: 1. Klik Tombol "Hapus" pada baris klien terpilih
    activate View
    View-->>PK: 2. Tampilkan Modal Konfirmasi: "Yakin Hapus Klien Beserta Seluruh Riwayat Bimbingannya?"
    PK->>View: 3. Klik Tombol "Ya, Hapus Klien"
    View->>Ctrl: 4. destroy($id)
    activate Ctrl

    Ctrl->>DB: 5. DELETE FROM atur_jadwal, jadwal_bimbingan, kehadiran_klien WHERE id_klien = $id
    activate DB
    DB-->>Ctrl: 6. Return Status: Riwayat Relasi Berhasil Dihapus

    Ctrl->>DB: 7. DELETE FROM klien WHERE id_klien = $id
    DB-->>Ctrl: 8. Return Status: Record Klien Deleted
    deactivate DB

    Ctrl->>Dash: 9. decrementTotalKlien() - Kurangi Hitungan Kartu Metrik Dashboard (-1)
    activate Dash
    Dash-->>Ctrl: 10. Return Metrik Terbaru (Total Klien Updated)
    deactivate Dash

    Ctrl-->>View: 11. Response: Success (JSON / Redirect with Flash Message)
    deactivate Ctrl
    View-->>PK: 12. Hapus Baris dari Tabel & Tampilkan Notifikasi Sukses "Klien Berhasil Dihapus"
    deactivate View
```

---

## 13. Sequence Diagram: Pengaturan Jadwal Klien / Atur Jadwal (PK)
Menggambarkan interaksi PK dalam mengatur preferensi dan ketersediaan bimbingan rutin klien (hari bimbingan seperti Senin-Jumat dan jam mulai) ke entitas `atur_jadwal` yang berelasi 1-to-1 dengan `klien`.

```mermaid
sequenceDiagram
    autonumber
    actor PK as Pembimbing Kemasyarakatan (PK)
    participant View as Form Atur Jadwal (View)
    participant Ctrl as AturJadwalController (Sistem)
    participant DB as Database MySQL (Tabel atur_jadwal & klien)

    PK->>View: 1. Akses Menu Atur Jadwal & Pilih Klien Terdaftar
    activate View
    PK->>View: 2. Pilih Hari Bimbingan (Senin-Jumat) & Jam Mulai
    PK->>View: 3. Klik Tombol "Simpan Jadwal"
    View->>Ctrl: 4. store(Request $request)
    activate Ctrl
    Ctrl->>Ctrl: 5. Validasi Data Klien, Format Hari, & Jam Mulai

    Ctrl->>DB: 6. SELECT id_klien FROM klien WHERE id_klien = $id
    activate DB
    DB-->>Ctrl: 7. Return Klien Valid & Terdaftar

    Ctrl->>DB: 8. INSERT / UPDATE INTO atur_jadwal (id_klien, hari, jam_mulai)
    DB-->>Ctrl: 9. Return Status: Record Atur Jadwal Saved
    deactivate DB

    Ctrl-->>View: 10. Response: Success (Redirect with Flash Message)
    deactivate Ctrl
    View-->>PK: 11. Refresh Tabel Jadwal & Tampilkan Notifikasi Sukses
    deactivate View
```
