# Spesifikasi Class Diagram Sistem Informasi SIMBA
**Balai Pemasyarakatan (Bapas) Kelas I Banjarmasin**

> [!NOTE]
> Class Diagram ini dirancang berdasarkan **Entity Relationship Diagram (ERD) Terbaru (`erd_baru` / `erd_paling_baru`)** yang telah disinkronkan 100% dengan skema fisik basis data MySQL pada aplikasi SIMBA.
> - **Format 3 Kompartemen Baku UML (*UML Class Box*)**:
>   1. **Nama Kelas (*Class Name*)**: Baris judul kelas (*Title*) berhuruf tebal (*bold*).
>   2. **Daftar Atribut (*Attributes*)**: Notasi visibilitas publik `+`, nama field/kolom sesuai ERD terbaru, dan tipe data (`+ nama_atribut: tipe_data`).
>   3. **Daftar Operasi / Metode (*Methods / Operations*)**: Notasi visibilitas publik `+`, nama fungsi, dan parameter (`+ insert_data()`, `+ update_data()`, `+ delete_data()`, dll.).
> - **Pewarisan / Generalisasi (*Inheritance*)**: Kelas induk (*Superclass*) `Surat` diturunkan menjadi kelas turunan (*Subclass*) `Surat_masuk` dan `Surat_keluar` menggunakan panah segitiga kosong (*hollow triangle* `--|>`).
> - **Relasi Asosiasi & Multiplicity**: Dilengkapi kardinalitas relasi presisi (`1`, `1..*`, `0..1`).

Berkas diagram siap pakai dan diedit tersedia di:
- **Draw.io XML**: [`diagram/class_diagram_simba.drawio`](file:///c:/laragon/www/SIMBA/diagram/class_diagram_simba.drawio)
- **Vektor SVG**: [`diagram/class_diagram_simba.svg`](file:///c:/laragon/www/SIMBA/diagram/class_diagram_simba.svg)
- **Gambar PNG (1565 × 1060 px)**: [`diagram/class_diagram_simba.png`](file:///c:/laragon/www/SIMBA/diagram/class_diagram_simba.png)

---

## 1. Struktur Lembar Kerja (*Sheet Tabs*) pada Draw.io

| No | Tab Sheet Draw.io | Format Tampilan | Deskripsi Diagram |
|---|---|---|---|
| 1 | **`1. Class Diagram (Hitam Putih)`** | Format Standar Laporan Akademik | Versi monokrom / hitam putih murni (*Black & White*) tanpa warna untuk kebutuhan cetak skripsi, jurnal, atau laporan kedinasan. |
| 2 | **`2. Class Diagram (Teal Header)`** | Berwarna Sesuai Presentasi (*Teal Header*) | Memiliki aksen warna lembut pada baris header (`#E5FFFF` & garis `#00AAAA`) untuk kebutuhan presentasi dan media digital. |

---

## 2. Visualisasi Mermaid Class Diagram (Sinkron ERD Terbaru)

```mermaid
classDiagram
    direction TB

    class Role {
        +int id_role
        +varchar nama_role
        +insert_data()
        +update_data()
        +delete_data()
    }

    class Pegawai {
        +int id_pegawai
        +varchar nip_usn
        +varchar nama_pegawai
        +varchar password
        +varchar jabatan
        +varchar email
        +text alamat
        +varchar foto
        +int id_role
        +login()
        +logout()
        +insert_data()
        +update_data()
        +delete_data()
    }

    class Surat {
        +int id_surat
        +varchar nama_surat
        +insert_data()
        +update_data()
        +delete_data()
    }

    class Surat_masuk {
        +int id_surat_masuk
        +int id_surat
        +varchar no_surat
        +varchar asal_surat
        +date tgl_masuk
        +date tgl_diterima
        +varchar tujuan
        +text perihal
        +varchar lampiran
        +text keterangan
        +varchar upload_dokumen
        +insert_data()
        +update_data()
        +delete_data()
        +download_file()
    }

    class Surat_keluar {
        +int id_surat_keluar
        +int id_surat
        +varchar no_surat
        +varchar tujuan_surat
        +date tgl_keluar
        +text perihal
        +varchar lampiran
        +text keterangan
        +varchar upload_dokumen
        +insert_data()
        +update_data()
        +delete_data()
        +download_file()
    }

    class Atur_jadwal {
        +int id_atur_jadwal
        +int id_klien
        +varchar hari
        +time jam_mulai
        +insert_data()
        +update_data()
        +delete_data()
    }

    class Klien {
        +int id_klien
        +varchar no_register
        +varchar nama_klien
        +varchar asal_upt
        +varchar telepon
        +varchar jenis_kelamin
        +date tgl_lahir
        +time jam_mulai
        +varchar tindak_pidana
        +varchar jenis_bimbingan
        +text alamat
        +text keterangan
        +insert_data()
        +update_data()
        +delete_data()
        +view_detail()
    }

    class Jadwal_bimbingan {
        +int id_jadwal_bimbingan
        +int id_pegawai
        +int id_klien
        +int id_status_bimbingan
        +date tgl_bimbingan
        +time jam_mulai
        +text keterangan
        +insert_data()
        +update_data()
        +delete_data()
        +update_status()
    }

    class Status_bimbingan {
        +int id_status_bimbingan
        +varchar nama_status
        +insert_data()
        +update_data()
        +delete_data()
    }

    class Kehadiran_klien {
        +int id_kehadiran
        +int id_jadwal_bimbingan
        +int id_klien
        +date tgl_hadir
        +time jam_hadir
        +varchar foto_kehadiran
        +varchar status_kehadiran
        +text catatan
        +insert_data()
        +update_data()
        +upload_foto()
        +verifikasi_presensi()
    }

    %% Hubungan Generalisasi / Pewarisan (Inheritance)
    Surat_masuk --|> Surat : mengarsipkan
    Surat_keluar --|> Surat : menerbitkan

    %% Hubungan Asosiasi & Kardinalitas (Multiplicity)
    Role "1" -- "1..*" Pegawai : mempunyai
    Pegawai "1" -- "1..*" Surat : mengelola
    Pegawai "1" -- "1..*" Jadwal_bimbingan : menjadwalkan
    Atur_jadwal "1..*" -- "1" Klien : menerima
    Klien "1" -- "1..*" Jadwal_bimbingan : memiliki
    Jadwal_bimbingan "1" -- "0..1" Kehadiran_klien : memverifikasi
    Jadwal_bimbingan "1..*" -- "1" Status_bimbingan : menandai
```

---

## 3. Kamus Data & Spesifikasi 10 Kelas Berdasarkan ERD Terbaru

### 3.1 `Role`
- **Fungsi**: Menyimpan master kategori wewenang dan hak akses pengguna (*Admin / Bagian Umum* dan *Pembimbing Kemasyarakatan*).
- **Atribut**:
  - `+ id_role: int` (Primary Key)
  - `+ nama_role: varchar` (Label hak akses)
- **Metode**:
  - `+ insert_data()`: Menambahkan hak akses baru.
  - `+ update_data()`: Mengubah informasi nama role.
  - `+ delete_data()`: Menghapus data role.

### 3.2 `Pegawai`
- **Fungsi**: Entitas akun petugas dan pegawai kantor Bapas yang mengoperasikan sistem SIMBA.
- **Atribut**:
  - `+ id_pegawai: int` (Primary Key)
  - `+ nip_usn: varchar` (Nomor Induk Pegawai sekaligus username unik untuk login)
  - `+ nama_pegawai: varchar` (Nama lengkap pegawai beserta gelar)
  - `+ password: varchar` (Kata sandi akun terenkripsi hash Bcrypt)
  - `+ jabatan: varchar` (Jabatan kedinasan pegawai)
  - `+ email: varchar` (Alamat surel dinas pegawai)
  - `+ alamat: text` (Alamat domisili tempat tinggal)
  - `+ foto: varchar` (Jalur/nama berkas foto profil)
  - `+ id_role: int` (Foreign Key merujuk ke tabel `Role`)
- **Metode**:
  - `+ login()`: Autentikasi kredensial NIP & password serta inisialisasi sesi.
  - `+ logout()`: Menutup sesi aktif pegawai.
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`.

### 3.3 `Surat` (*Superclass* / Kelas Induk)
- **Fungsi**: Kelas generalisasi dari seluruh naskah dinas kedinasan kantor Bapas.
- **Atribut**:
  - `+ id_surat: int` (Primary Key)
  - `+ nama_surat: varchar` (Nama kategori surat, misal: "Surat Masuk", "Surat Keluar")
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`.

### 3.4 `Surat_masuk` (*Subclass* dari `Surat`)
- **Fungsi**: Mengelola pencatatan register dan digitalisasi arsip surat dinas yang diterima dari instansi eksternal/UPT.
- **Atribut**:
  - `+ id_surat_masuk: int` (Primary Key)
  - `+ id_surat: int` (Foreign Key mengacu ke kelas induk `Surat`)
  - `+ no_surat: varchar` (Nomor surat resmi pengirim)
  - `+ asal_surat: varchar` (Instansi/kantor pengirim surat)
  - `+ tgl_masuk: date` (Tanggal surat diagendakan masuk ke sistem)
  - `+ tgl_diterima: date` (Tanggal fisik surat diterima)
  - `+ tujuan: varchar` (Pejabat / bagian tujuan disposisi surat)
  - `+ perihal: text` (Pokok perihal isi surat dinas)
  - `+ lampiran: varchar` (Keterangan berkas lampiran pendukung)
  - `+ keterangan: text` (Catatan atau instruksi disposisi)
  - `+ upload_dokumen: varchar` (Nama/path file scan PDF pada direktori storage server)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`.
  - `+ download_file()`: Mengunduh salinan berkas scan dokumen PDF.

### 3.5 `Surat_keluar` (*Subclass* dari `Surat`)
- **Fungsi**: Mengelola register dan pengarsipan surat dinas yang diterbitkan Bapas ke instansi luar.
- **Atribut**:
  - `+ id_surat_keluar: int` (Primary Key)
  - `+ id_surat: int` (Foreign Key mengacu ke kelas induk `Surat`)
  - `+ no_surat: varchar` (Nomor resmi surat keluar dinas)
  - `+ tujuan_surat: varchar` (Instansi tujuan pengiriman surat)
  - `+ tgl_keluar: date` (Tanggal penerbitan surat dinas keluar)
  - `+ perihal: text` (Pokok perihal surat)
  - `+ lampiran: varchar` (Keterangan lampiran berkas dinas)
  - `+ keterangan: text` (Catatan tambahan pengiriman surat)
  - `+ upload_dokumen: varchar` (Nama berkas digital PDF pada direktori storage server)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`, `+ download_file()`.

### 3.6 `Atur_jadwal`
- **Fungsi**: Menyimpan preferensi ketersediaan hari bimbingan mingguan bagi klien.
- **Atribut**:
  - `+ id_atur_jadwal: int` (Primary Key)
  - `+ id_klien: int` (Foreign Key merujuk ke entitas `Klien`)
  - `+ hari: varchar` (Hari terjadwal layanan, misal: "Senin", "Rabu")
  - `+ jam_mulai: time` (Waktu mulai sesi bimbingan)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`.

### 3.7 `Klien`
- **Fungsi**: Menyimpan data master klien pemasyarakatan yang menjalani masa pembimbingan di Bapas.
- **Atribut**:
  - `+ id_klien: int` (Primary Key)
  - `+ no_register: varchar` (Nomor registrasi pembimbingan resmi)
  - `+ nama_klien: varchar` (Nama lengkap klien pemasyarakatan)
  - `+ asal_upt: varchar` (Lapas atau Rutan pengirim)
  - `+ telepon: varchar` (Nomor kontak telepon/WhatsApp aktif klien atau penjamin)
  - `+ jenis_kelamin: varchar` (Laki-laki / Perempuan)
  - `+ tgl_lahir: date` (Tanggal lahir klien)
  - `+ jam_mulai: time` (Waktu standar mulai bimbingan)
  - `+ tindak_pidana: varchar` (Kasus perkara hukum/kejahatan)
  - `+ jenis_bimbingan: varchar` (Program integrasi pemasyarakatan: PB, CB, CMB, Asimilasi)
  - `+ alamat: text` (Alamat lengkap tempat tinggal domisili)
  - `+ keterangan: text` (Catatan khusus latar belakang klien)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`, `+ view_detail()`.

### 3.8 `Jadwal_bimbingan`
- **Fungsi**: Menyimpan agenda tatap muka bimbingan antara Pembimbing Kemasyarakatan (PK) dan klien.
- **Atribut**:
  - `+ id_jadwal_bimbingan: int` (Primary Key)
  - `+ id_pegawai: int` (Foreign Key petugas PK pembimbing)
  - `+ id_klien: int` (Foreign Key klien yang dijadwalkan)
  - `+ id_status_bimbingan: int` (Foreign Key status bimbingan)
  - `+ tgl_bimbingan: date` (Tanggal pertemuan bimbingan)
  - `+ jam_mulai: time` (Waktu mulai pertemuan tatap muka)
  - `+ keterangan: text` (Catatan agenda atau topik materi pembinaan)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`, `+ update_status()`.

### 3.9 `Status_bimbingan`
- **Fungsi**: Master data status tahapan bimbingan (misal: "Terjadwal", "Selesai", "Batal").
- **Atribut**:
  - `+ id_status_bimbingan: int` (Primary Key)
  - `+ nama_status: varchar` (Label status pelaksanaan bimbingan)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ delete_data()`.

### 3.10 `Kehadiran_klien`
- **Fungsi**: Menyimpan rekaman absensi wajib lapor fisik klien dan hasil evaluasi pembimbingan.
- **Atribut**:
  - `+ id_kehadiran: int` (Primary Key)
  - `+ id_jadwal_bimbingan: int` (Foreign Key jadwal terkait)
  - `+ id_klien: int` (Foreign Key klien yang hadir)
  - `+ tgl_hadir: date` (Tanggal kehadiran fisik di kantor Bapas)
  - `+ jam_hadir: time` (Waktu kedatangan klien)
  - `+ foto_kehadiran: varchar` (Nama file foto bukti fisik pada storage)
  - `+ status_kehadiran: varchar` (Status presensi: Hadir, Izin, Alpa)
  - `+ catatan: text` (Catatan evaluasi keaktifan dan perilaku klien dari PK)
- **Metode**:
  - `+ insert_data()`, `+ update_data()`, `+ upload_foto()`, `+ verifikasi_presensi()`.

---

## 4. Hubungan Relasi dan Kardinalitas Antar-Kelas

| No | Kelas Asal | Jenis Hubungan | Kelas Tujuan | Kardinalitas | Penjelasan Relasi Bisnis |
|---|---|---|---|---|---|
| 1 | `Role` | Asosiasi | `Pegawai` | `1` : `1..*` | Satu hak akses peran (*role*) dapat dimiliki oleh banyak pegawai. |
| 2 | `Pegawai` | Asosiasi | `Surat` | `1` : `1..*` | Satu pegawai (petugas arsip/tata usaha) mengelola banyak klasifikasi surat dinas. |
| 3 | `Surat_masuk` | Generalisasi / Pewarisan | `Surat` | `--\|>` | `Surat_masuk` mewarisi struktur dari kelas induk `Surat`. |
| 4 | `Surat_keluar` | Generalisasi / Pewarisan | `Surat` | `--\|>` | `Surat_keluar` mewarisi struktur dari kelas induk `Surat`. |
| 5 | `Pegawai` | Asosiasi | `Jadwal_bimbingan` | `1` : `1..*` | Satu petugas PK dapat menjadwalkan banyak sesi pertemuan bimbingan klien. |
| 6 | `Atur_jadwal` | Asosiasi | `Klien` | `1..*` : `1` | Satu klien pemasyarakatan memiliki pengaturan preferensi jadwal hari & jam bimbingan. |
| 7 | `Klien` | Asosiasi | `Jadwal_bimbingan` | `1` : `1..*` | Satu klien memiliki riwayat banyak jadwal bimbingan tatap muka selama masa integrasi. |
| 8 | `Jadwal_bimbingan` | Asosiasi | `Kehadiran_klien` | `1` : `0..1` | Satu jadwal pertemuan diverifikasi pemenuhannya melalui rekaman bukti kehadiran klien. |
| 9 | `Jadwal_bimbingan` | Asosiasi | `Status_bimbingan` | `1..*` : `1` | Satu status bimbingan menandai status pada banyak sesi jadwal pertemuan. |
