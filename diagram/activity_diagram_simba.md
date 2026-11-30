# Spesifikasi & Activity Diagram Rapi (100% Hitam Putih & Sinkron ERD Terbaru) - Sistem Informasi SIMBA
**Balai Pemasyarakatan (Bapas) Kelas I Banjarmasin**

> [!NOTE]
> Seluruh Activity Diagram di bawah ini telah disinkronkan 100% dengan **Entity Relationship Diagram (ERD) Terbaru (`erd_baru` / `erd_paling_baru`)** dan skema basis data MySQL fisik aplikasi SIMBA.
> - **Format Visual UML Standar**: Menggunakan gaya **Hitam Putih Murni (Black & White)** sesuai kaidah baku akademik UML (*umlFrame*, *initial node solid black*, *activity rounded rectangle*, *decision rhombus*, dan *final state bullseye*).
> - **Pemisahan Swimlane Tegas**: Dua jalur kolom jelas antara peran aktor (*Pengguna / Admin / PK*) dan *Sistem SIMBA*.
> - **Bebas Tabrakan Garis (*Zero Line Collision*)**: Seluruh alur (*orthogonal routing*) tertata presisi dengan koridor vertikal terpisah dan jalur loopback (*perbaikan data / validasi gagal*) memutar di tepi luar kanvas (*outer margin lane*).
> - **Kesesuaian Atribut ERD**: Seluruh atribut data pada formulir, validasi, dan penyimpanan database mencerminkan 10 entitas fisik SIMBA.

File diagram Draw.io multi-sheet (12 Sheet Tabs) siap pakai dan edit tersedia di:
- [`diagram/activity_diagram_simba.drawio`](file:///c:/laragon/www/SIMBA/diagram/activity_diagram_simba.drawio)

---

## 1. Pemetaan 12 Activity Diagram dengan 10 Entitas ERD Terbaru

| No | Nama Activity Diagram | Peran / Aktor | Entitas ERD Terkait | Atribut Kunci yang Terlibat |
|---|---|---|---|---|
| 1 | `1. Login Sistem` | Multi-Role (Admin & PK) | `pegawai`, `role` | `nip_usn`, `password`, `id_role`, `nama_role` |
| 2 | `2. Tambah Surat Masuk` | Admin / Bagian Umum | `surat`, `surat_masuk` | `no_surat`, `asal_surat`, `tgl_masuk`, `tgl_diterima`, `tujuan`, `perihal`, `lampiran`, `keterangan`, `upload_dokumen`, `id_surat` |
| 3 | `3. Detail & Unduh Surat Masuk` | Admin / Bagian Umum | `surat_masuk` | `id_surat_masuk`, `upload_dokumen` (berkas PDF digital) |
| 4 | `4. Hapus Surat Masuk` | Admin / Bagian Umum | `surat_masuk` | `id_surat_masuk`, file fisik `upload_dokumen` pada direktori storage |
| 5 | `5. Tambah Surat Keluar` | Admin / Bagian Umum | `surat`, `surat_keluar` | `no_surat`, `tujuan_surat`, `tgl_keluar`, `perihal`, `lampiran`, `keterangan`, `upload_dokumen`, `id_surat` |
| 6 | `6. Detail & Unduh Surat Keluar` | Admin / Bagian Umum | `surat_keluar` | `id_surat_keluar`, `upload_dokumen` (berkas PDF dinas) |
| 7 | `7. Hapus Surat Keluar` | Admin / Bagian Umum | `surat_keluar` | `id_surat_keluar`, file fisik `upload_dokumen` pada storage |
| 8 | `8. Pendaftaran Klien (PK)` | Pembimbing Kemasyarakatan | `klien` | `no_register`, `nama_klien`, `asal_upt`, `telepon`, `jenis_kelamin`, `tgl_lahir`, `jam_mulai`, `tindak_pidana`, `jenis_bimbingan`, `alamat`, `keterangan` |
| 9 | `9. Hapus Data Klien (PK)` | Pembimbing Kemasyarakatan | `klien`, `atur_jadwal`, `jadwal_bimbingan`, `kehadiran_klien` | `id_klien` beserta pembersihan relasi cascade di database |
| 10 | `10. Atur Jadwal (PK)` | Pembimbing Kemasyarakatan | `atur_jadwal`, `klien` | `id_atur_jadwal`, `id_klien`, `hari` (Senin-Jumat), `jam_mulai` |
| 11 | `11. Penjadwalan Bimbingan (PK)`| Pembimbing Kemasyarakatan | `jadwal_bimbingan`, `klien`, `pegawai`, `status_bimbingan` | `id_jadwal_bimbingan`, `id_pegawai`, `id_klien`, `id_status_bimbingan` (Terjadwal), `tgl_bimbingan`, `jam_mulai`, `keterangan` |
| 12 | `12. Presensi Kehadiran Klien (PK)` | Pembimbing Kemasyarakatan | `kehadiran_klien`, `jadwal_bimbingan`, `klien` | `id_kehadiran`, `id_jadwal_bimbingan`, `id_klien`, `tgl_hadir`, `jam_hadir`, `foto_kehadiran`, `status_kehadiran` (Hadir), `catatan`, update status bimbingan |

---

## 2. Rincian Alur & Notasi UML Setiap Proses Bisnis

### 1. Activity Diagram: Login Sistem (Multi-Role)
Menggambarkan alur masuk pengguna (Admin / Bagian Umum dan Pembimbing Kemasyarakatan) dengan autentikasi `nip_usn` dan `password` terenkripsi serta percabangan antarmuka dashboard sesuai hak akses `role`:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PENGGUNA ["Pengguna (Admin / PK)"]
        S1(( )):::startEnd
        L1["Mulai"]
        S1 --- L1
        L1 --> A1["Akses Halaman Login SIMBA"]:::bw
        A2["Tampilkan Form Login (NIP & Password)"]:::bw -.-> A3["Masukkan NIP (Username) & Password"]:::bw
        A3 --> A4["Klik Tombol Masuk"]:::bw
    end

    subgraph SISTEM ["Sistem SIMBA"]
        A1 --> A2
        A4 --> A5["Validasi Kredensial NIP & Password"]:::bw
        A5 --> D1{"Valid?"}:::bw
        D1 -- "Tidak" --> A_ERR["Tampilkan Peringatan: NIP/Password Salah"]:::bw
        A_ERR -.-> A3
        D1 -- "Ya" --> D2{"Cek Role"}:::bw
        D2 -- "Admin" --> A_ADM["Arahkan ke Dashboard Admin (Persuratan)"]:::bw
        D2 -- "PK" --> A_PK["Arahkan ke Dashboard PK (3 Metrik Bimbingan)"]:::bw
        
        A_ADM --> E1((( ))):::startEnd
        L_END1["Selesai"]
        E1 --- L_END1

        A_PK --> E2((( ))):::startEnd
        L_END2["Selesai"]
        E2 --- L_END2
    end
```

---

### 2. Activity Diagram: Tambah Surat Masuk (Admin / Bagian Umum)
Alur penginputan data surat dinas masuk (`no_surat`, `asal_surat`, `tgl_masuk`, `tgl_diterima`, `tujuan`, `perihal`, `lampiran`, `keterangan`) dan pengunggahan berkas digital scan PDF (`upload_dokumen`) dengan validasi format:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN ["Admin / Bagian Umum"]
        S2(( )):::startEnd
        L2["Mulai"]
        S2 --- L2
        L2 --> B1["Akses Menu Surat Masuk"]:::bw
        B2["Tampilkan Tabel Surat & Tombol Tambah"]:::bw -.-> B3["Klik Tombol Tambah Surat"]:::bw
        B4["Tampilkan Modal Formulir Tambah Surat Masuk"]:::bw -.-> B5["Isi Data Surat (No, Asal, Tgl Diterima, Perihal, Lampiran) & Unggah PDF"]:::bw
        B5 --> B6["Klik Tombol Simpan Surat"]:::bw
    end

    subgraph SISTEM2 ["Sistem SIMBA"]
        B1 --> B2
        B3 --> B4
        B6 --> B7["Validasi Isian Formulir & Ekstensi/Ukuran File PDF"]:::bw
        B7 --> D3{"Valid?"}:::bw
        D3 -- "Tidak" --> B_ERR["Tampilkan Peringatan Field Wajib / File PDF Belum Valid"]:::bw
        B_ERR -.-> B5
        D3 -- "Ya" --> B8["Simpan Record ke Database & Simpan File PDF ke Storage Server"]:::bw
        B8 --> B9["Tampilkan Notifikasi Berhasil & Refresh Tabel Surat Masuk"]:::bw
        B9 --> E3((( ))):::startEnd
        L_END3["Selesai"]
        E3 --- L_END3
    end
```

---

### 3. Activity Diagram: Lihat Detail & Unduh Surat Masuk (Admin)
Alur pembacaan rincian arsip surat kedinasan, pratinjau dokumen PDF langsung di peramban, dan streaming pengunduhan berkas:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN2 ["Admin / Bagian Umum"]
        S3(( )):::startEnd
        L3["Mulai"]
        S3 --- L3
        L3 --> C1["Buka Menu Surat Masuk & Pilih Baris Data Surat"]:::bw
        C1 --> C2["Klik Tombol Aksi Detail"]:::bw
        C4["Tampilkan Modal Detail Surat Masuk & Pratinjau (Preview) PDF"]:::bw -.-> C5["Review Informasi Surat & Periksa Kelengkapan Berkas"]:::bw
        C5 --> D_UNDUH{"Unduh Berkas?"}:::bw
        D_UNDUH -- "Ya" --> C6["Klik Tombol Unduh Berkas PDF"]:::bw
        D_UNDUH -- "Tidak" --> C_CLOSE["Klik Tombol Tutup Modal"]:::bw
    end

    subgraph SISTEM3 ["Sistem SIMBA"]
        C2 --> C3["Ambil Detail Surat dari Database & Siapkan Berkas PDF dari Storage"]:::bw
        C3 --> C4
        C6 --> C7["Stream Download File Scan PDF ke Komputer Pengguna"]:::bw
        C7 --> C8["File PDF Berhasil Diunduh"]:::bw
        C8 --> E4((( ))):::startEnd
        L_END4["Selesai (Diunduh)"]
        E4 --- L_END4

        C_CLOSE --> C9["Tutup Modal Pratinjau Dokumen"]:::bw
        C9 --> E4_2((( ))):::startEnd
        L_END4_2["Selesai"]
        E4_2 --- L_END4_2
    end
```

---

### 4. Activity Diagram: Hapus Surat Masuk (Admin / Bagian Umum)
Alur penghapusan arsip surat masuk dengan proteksi dialog konfirmasi serta pembersihan berkas fisik scan PDF di folder storage:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN_DEL_SM ["Admin / Bagian Umum"]
        S4_SM(( )):::startEnd
        L4_SM["Mulai"]
        S4_SM --- L4_SM
        L4_SM --> SM_D1["Akses Halaman Daftar Surat Masuk"]:::bw
        SM_D2["Tampilkan Tabel Data Surat Masuk beserta Tombol Aksi Hapus"]:::bw -.-> SM_D3["Klik Tombol Hapus pada Baris Surat Terpilih"]:::bw
        SM_D4["Tampilkan Modal Dialog Konfirmasi: Yakin Hapus Surat Masuk & Berkas?"]:::bw -.-> D_CONF_SM{"Konfirmasi Hapus?"}:::bw
        D_CONF_SM -- "Batal" --> SM_CAN["Klik Tombol Batal"]:::bw
        D_CONF_SM -- "Ya, Hapus" --> SM_DEL["Klik Tombol Ya, Hapus"]:::bw
    end

    subgraph SISTEM_DEL_SM ["Sistem SIMBA"]
        SM_D1 --> SM_D2
        SM_D3 --> SM_D4
        SM_CAN --> SM_C1["Tutup Modal Konfirmasi & Pertahankan Data Surat di Tabel"]:::bw
        SM_C1 --> E_CAN_SM((( ))):::startEnd
        L_CAN_SM["Selesai (Dibatalkan)"]
        E_CAN_SM --- L_CAN_SM

        SM_DEL --> SM_F1["Hapus File Scan PDF Terkait dari Direktori Storage Server"]:::bw
        SM_F1 --> SM_DB1["Hapus Record Surat Masuk dari Database SIMBA"]:::bw
        SM_DB1 --> SM_NOT1["Tampilkan Notifikasi Berhasil & Refresh Tabel Surat Masuk"]:::bw
        SM_NOT1 --> E_OK_SM((( ))):::startEnd
        L_OK_SM["Selesai"]
        E_OK_SM --- L_OK_SM
    end
```

---

### 5. Activity Diagram: Tambah Surat Keluar (Admin / Bagian Umum)
Alur pencatatan surat dinas yang ditujukan ke instansi luar (`no_surat`, `tujuan_surat`, `tgl_keluar`, `perihal`, `lampiran`, `keterangan`) dan penyimpanan arsip digital PDF:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN_ADD_SK ["Admin / Bagian Umum"]
        S5_SK(( )):::startEnd
        L5_SK["Mulai"]
        S5_SK --- L5_SK
        L5_SK --> SK1["Akses Menu Surat Keluar"]:::bw
        SK2["Tampilkan Tabel Surat Keluar & Tombol Tambah Surat Keluar"]:::bw -.-> SK3["Klik Tombol Tambah Surat Keluar"]:::bw
        SK4["Tampilkan Modal Formulir Tambah Surat Keluar"]:::bw -.-> SK5["Isi Data Surat Keluar (No, Tujuan, Tgl, Perihal, Lampiran) & Unggah PDF"]:::bw
        SK5 --> SK6["Klik Tombol Simpan Surat Keluar"]:::bw
    end

    subgraph SISTEM_ADD_SK ["Sistem SIMBA"]
        SK1 --> SK2
        SK3 --> SK4
        SK6 --> SK7["Validasi Isian Formulir & Ekstensi/Ukuran File PDF"]:::bw
        SK7 --> D_SK1{"Valid?"}:::bw
        D_SK1 -- "Tidak" --> SK_ERR["Tampilkan Peringatan Field Wajib / File PDF Belum Valid"]:::bw
        SK_ERR -.-> SK5
        D_SK1 -- "Ya" --> SK8["Simpan Record ke Database & Simpan File PDF ke Direktori Storage"]:::bw
        SK8 --> SK9["Tampilkan Notifikasi Berhasil & Perbarui Data Tabel Surat Keluar"]:::bw
        SK9 --> E_SK_ADD((( ))):::startEnd
        L_SK_ADD["Selesai"]
        E_SK_ADD --- L_SK_ADD
    end
```

---

### 6. Activity Diagram: Lihat Detail & Unduh Surat Keluar (Admin)
Alur verifikasi isi surat dinas keluar, pratinjau dokumen PDF, dan pengunduhan salinan arsip:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN_DET_SK ["Admin / Bagian Umum"]
        S6_SK(( )):::startEnd
        L6_SK["Mulai"]
        S6_SK --- L6_SK
        L6_SK --> SKD1["Buka Menu Surat Keluar & Pilih Baris Data Surat"]:::bw
        SKD1 --> SKD2["Klik Tombol Aksi Detail"]:::bw
        SKD4["Tampilkan Modal Detail Surat Keluar & Pratinjau (Preview) PDF"]:::bw -.-> SKD5["Review Informasi Surat Keluar & Periksa Kelengkapan Berkas"]:::bw
        SKD5 --> D_UNDUH_SK{"Unduh Berkas?"}:::bw
        D_UNDUH_SK -- "Ya" --> SKD6["Klik Tombol Unduh Berkas PDF"]:::bw
        D_UNDUH_SK -- "Tidak" --> SKD_CLOSE["Klik Tombol Tutup Modal"]:::bw
    end

    subgraph SISTEM_DET_SK ["Sistem SIMBA"]
        SKD2 --> SKD3["Ambil Detail Surat Keluar dari DB & Siapkan Berkas PDF dari Storage"]:::bw
        SKD3 --> SKD4
        SKD6 --> SKD7["Stream Download File Scan PDF ke Komputer Pengguna"]:::bw
        SKD7 --> SKD8["File PDF Surat Keluar Berhasil Diunduh"]:::bw
        SKD8 --> E_SK_DL((( ))):::startEnd
        L_SK_DL["Selesai (Diunduh)"]
        E_SK_DL --- L_SK_DL

        SKD_CLOSE --> SKD9["Tutup Modal Pratinjau Dokumen"]:::bw
        SKD9 --> E_SK_CLS((( ))):::startEnd
        L_SK_CLS["Selesai"]
        E_SK_CLS --- L_SK_CLS
    end
```

---

### 7. Activity Diagram: Hapus Surat Keluar (Admin / Bagian Umum)
Alur penghapusan surat keluar dan penghapusan berkas fisik PDF terkait dari folder server:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph ADMIN_DEL_SK ["Admin / Bagian Umum"]
        S7_SK(( )):::startEnd
        L7_SK["Mulai"]
        S7_SK --- L7_SK
        L7_SK --> SK_DEL1["Akses Halaman Daftar Surat Keluar"]:::bw
        SK_DEL2["Tampilkan Tabel Data Surat Keluar beserta Tombol Aksi Hapus"]:::bw -.-> SK_DEL3["Klik Tombol Hapus pada Baris Surat Keluar Terpilih"]:::bw
        SK_DEL4["Tampilkan Modal Dialog Konfirmasi: Yakin Hapus Surat Keluar & Berkas?"]:::bw -.-> D_CONF_SK{"Konfirmasi Hapus?"}:::bw
        D_CONF_SK -- "Batal" --> SK_CAN["Klik Tombol Batal"]:::bw
        D_CONF_SK -- "Ya, Hapus" --> SK_OK["Klik Tombol Ya, Hapus"]:::bw
    end

    subgraph SISTEM_DEL_SK ["Sistem SIMBA"]
        SK_DEL1 --> SK_DEL2
        SK_DEL3 --> SK_DEL4
        SK_CAN --> SK_C1["Tutup Modal Konfirmasi & Pertahankan Data Surat di Tabel"]:::bw
        SK_C1 --> E_CAN_SK((( ))):::startEnd
        L_CAN_SK["Selesai (Dibatalkan)"]
        E_CAN_SK --- L_CAN_SK

        SK_OK --> SK_F1["Hapus File Scan PDF Surat Keluar dari Direktori Storage Server"]:::bw
        SK_F1 --> SK_DB1["Hapus Record Surat Keluar dari Database SIMBA"]:::bw
        SK_DB1 --> SK_NOT1["Tampilkan Notifikasi Berhasil & Refresh Tabel Surat Keluar"]:::bw
        SK_NOT1 --> E_OK_SK((( ))):::startEnd
        L_OK_SK["Selesai"]
        E_OK_SK --- L_OK_SK
    end
```

---

### 8. Activity Diagram: Pendaftaran Klien Pemasyarakatan Baru (PK)
Alur pendaftaran data master klien bapas dengan atribut lengkap sesuai ERD (`no_register`, `nama_klien`, `asal_upt`, `telepon`, `jenis_kelamin`, `tgl_lahir`, `jam_mulai`, `tindak_pidana`, `jenis_bimbingan`, `alamat`, `keterangan`) dan penambahan otomatis metrik **Total Klien (+1)**:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PK_ADD ["Pembimbing Kemasyarakatan (PK)"]
        S8_K(( )):::startEnd
        L8_K["Mulai"]
        S8_K --- L8_K
        L8_K --> K1["Akses Menu Data Klien"]:::bw
        K2["Tampilkan Tabel Data Klien & Tombol Tambah Klien"]:::bw -.-> K3["Klik Tombol Tambah Klien"]:::bw
        K4["Tampilkan Formulir Pendaftaran Klien Baru"]:::bw -.-> K5["Isi Data Klien Lengkap Sesuai ERD (Nama, No Reg, UPT, Telepon, Jenis Bimbingan, dsb)"]:::bw
        K5 --> K6["Klik Tombol Simpan Klien"]:::bw
    end

    subgraph SISTEM_K_ADD ["Sistem SIMBA"]
        K1 --> K2
        K3 --> K4
        K6 --> K7["Validasi Format Field & Keunikan No. Register"]:::bw
        K7 --> D_K1{"Valid?"}:::bw
        D_K1 -- "Tidak" --> K_ERR["Tampilkan Peringatan: Field Belum Lengkap / No. Register Terdaftar!"]:::bw
        K_ERR -.-> K5
        D_K1 -- "Ya" --> K8["Simpan Record Data Klien ke Database SIMBA"]:::bw
        K8 --> K9["Perbarui Hitungan Metrik Dashboard PK (Total Klien + 1)"]:::bw
        K9 --> K10["Tampilkan Notifikasi Berhasil & Tampilkan Klien Baru di Tabel"]:::bw
        K10 --> E_K_ADD((( ))):::startEnd
        L_K_ADD["Selesai"]
        E_K_ADD --- L_K_ADD
    end
```

---

### 9. Activity Diagram: Hapus Data Klien Pemasyarakatan (PK)
Alur penghapusan master klien dengan konfirmasi dialog, pembersihan otomatis rekaman riwayat terkait di database (`atur_jadwal`, `jadwal_bimbingan`, `kehadiran_klien`), dan pembaruan penurunan metrik **Total Klien (-1)**:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PK_DEL ["Pembimbing Kemasyarakatan (PK)"]
        S9_KD(( )):::startEnd
        L9_KD["Mulai"]
        S9_KD --- L9_KD
        L9_KD --> KD1["Akses Halaman Daftar Klien"]:::bw
        KD2["Tampilkan Tabel Data Klien beserta Tombol Aksi Hapus"]:::bw -.-> KD3["Klik Tombol Hapus pada Baris Data Klien Terpilih"]:::bw
        KD4["Tampilkan Modal Dialog Konfirmasi: Yakin Hapus Data Klien & Riwayatnya?"]:::bw -.-> D_CONF_KD{"Konfirmasi Hapus?"}:::bw
        D_CONF_KD -- "Batal" --> KD_CAN["Klik Tombol Batal"]:::bw
        D_CONF_KD -- "Ya, Hapus" --> KD_OK["Klik Tombol Ya, Hapus Klien"]:::bw
    end

    subgraph SISTEM_K_DEL ["Sistem SIMBA"]
        KD1 --> KD2
        KD3 --> KD4
        KD_CAN --> KD_C1["Tutup Modal Konfirmasi & Pertahankan Data Klien di Tabel"]:::bw
        KD_C1 --> E_CAN_KD((( ))):::startEnd
        L_CAN_KD["Selesai (Dibatalkan)"]
        E_CAN_KD --- L_CAN_KD

        KD_OK --> KD_DB1["Hapus Data Klien Beserta Seluruh Riwayat Bimbingan Terkait dari Database"]:::bw
        KD_DB1 --> KD_DASH["Perbarui Hitungan Metrik Dashboard PK (Total Klien - 1)"]:::bw
        KD_DASH --> KD_NOT1["Tampilkan Notifikasi Berhasil & Refresh Tabel Data Klien"]:::bw
        KD_NOT1 --> E_OK_KD((( ))):::startEnd
        L_OK_KD["Selesai"]
        E_OK_KD --- L_OK_KD
    end
```

---

### 10. Activity Diagram: Pengaturan Jadwal Ketersediaan Klien / Atur Jadwal (PK)
Alur penentuan preferensi hari bimbingan mingguan (`hari`: Senin-Jumat) dan jam layanan (`jam_mulai`) untuk klien terdaftar (`id_klien`) sesuai entitas `atur_jadwal`:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PK_SCH ["Pembimbing Kemasyarakatan (PK)"]
        S10_J(( )):::startEnd
        L10_J["Mulai"]
        S10_J --- L10_J
        L10_J --> J1["Akses Menu Atur Jadwal"]:::bw
        J2["Tampilkan Formulir Atur Jadwal (Pilihan Klien, Hari, & Jam Mulai)"]:::bw -.-> J3["Pilih Klien Terdaftar, Tentukan Hari (Senin-Jumat), & Jam Mulai"]:::bw
        J3 --> J4["Klik Tombol Simpan Jadwal"]:::bw
    end

    subgraph SISTEM_SCH ["Sistem SIMBA"]
        J1 --> J2
        J4 --> J5["Validasi Pemilihan Klien, Format Hari, & Jam Mulai"]:::bw
        J5 --> D_J1{"Valid?"}:::bw
        D_J1 -- "Tidak" --> J_ERR["Tampilkan Peringatan: Klien Wajib Dipilih, Hari/Jam Tidak Valid!"]:::bw
        J_ERR -.-> J3
        D_J1 -- "Ya" --> J6["Simpan / Perbarui Record Atur Jadwal Klien ke Database SIMBA"]:::bw
        J6 --> J7["Tampilkan Notifikasi Berhasil & Tampilkan Jadwal Aktif PK"]:::bw
        J7 --> E_SCH((( ))):::startEnd
        L_SCH["Selesai"]
        E_SCH --- L_SCH
    end
```

---

### 11. Activity Diagram: Penjadwalan Pertemuan Bimbingan Klien (PK)
Alur pembuatan agenda jadwal bimbingan tatap muka klien (`jadwal_bimbingan`: `tgl_bimbingan`, `jam_mulai`, `keterangan`, `status_bimbingan`) dan pembaruan otomatis metrik **Jadwal Hari Ini** & **Jadwal Minggu Ini**:

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PK_MEET ["Pembimbing Kemasyarakatan (PK)"]
        S11_M(( )):::startEnd
        L11_M["Mulai"]
        S11_M --- L11_M
        L11_M --> M1["Akses Menu Jadwal Bimbingan"]:::bw
        M2["Tampilkan Tabel Jadwal Bimbingan & Tombol Buat Jadwal"]:::bw -.-> M3["Klik Tombol Buat Jadwal"]:::bw
        M4["Tampilkan Modal Buat Jadwal (Pilihan Klien, Tgl, Jam, & Keterangan)"]:::bw -.-> M5["Pilih Klien, Tentukan Tanggal Bimbingan, Jam Mulai, & Keterangan Agenda"]:::bw
        M5 --> M6["Klik Tombol Simpan Pertemuan"]:::bw
    end

    subgraph SISTEM_MEET ["Sistem SIMBA"]
        M1 --> M2
        M3 --> M4
        M6 --> M7["Validasi Tanggal & Ketersediaan Jadwal PK"]:::bw
        M7 --> D_M1{"Jadwal Tersedia?"}:::bw
        D_M1 -- "Bentrok" --> M_ERR["Tampilkan Peringatan: Jadwal Bentrok pada Waktu Tersebut!"]:::bw
        M_ERR -.-> M5
        D_M1 -- "Tersedia" --> M8["Simpan Record Jadwal ke Database (Status: Terjadwal, Relasi PK & Klien)"]:::bw
        M8 --> M9["Perbarui Metrik Dashboard PK (Jadwal Hari Ini & Minggu Ini)"]:::bw
        M9 --> M10["Tampilkan Notifikasi Berhasil & Refresh Tabel Jadwal"]:::bw
        M10 --> E_MEET((( ))):::startEnd
        L_MEET["Selesai"]
        E_MEET --- L_MEET
    end
```

---

### 12. Activity Diagram: Pencatatan Bukti Kehadiran Klien / Wajib Lapor (PK)
Alur verifikasi wajib lapor fisik klien, pencatatan presensi (`tgl_hadir`, `jam_hadir`, `status_kehadiran`: Hadir, `catatan` evaluasi), pengunggahan foto fisik (`foto_kehadiran`), hingga otomasi pembaruan status jadwal bimbingan menjadi "Selesai":

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff;

    subgraph PK_ATT ["Pembimbing Kemasyarakatan (PK)"]
        S12_P(( )):::startEnd
        L12_P["Mulai"]
        S12_P --- L12_P
        L12_P --> P1["Klien Hadir Wajib Lapor; PK Akses Menu Presensi Kehadiran"]:::bw
        P2["Tampilkan Jadwal Klien Hari Ini & Tombol Input Presensi"]:::bw -.-> P3["Pilih Klien yang Hadir & Klik Tombol Input Presensi"]:::bw
        P4["Tampilkan Modal Form Presensi (Waktu Hadir, Catatan, & Upload Foto)"]:::bw -.-> P5["Input Tgl/Jam Hadir, Status, Catatan Evaluasi & Unggah Foto Bukti Fisik"]:::bw
        P5 --> P6["Klik Tombol Simpan Presensi"]:::bw
    end

    subgraph SISTEM_ATT ["Sistem SIMBA"]
        P1 --> P2
        P3 --> P4
        P6 --> P7["Validasi Data Kehadiran, Catatan, & Format File Foto Bukti"]:::bw
        P7 --> D_P1{"Valid?"}:::bw
        D_P1 -- "Tidak" --> P_ERR["Tampilkan Peringatan: Catatan & Foto Bukti Wajib Dilengkapi!"]:::bw
        P_ERR -.-> P5
        D_P1 -- "Ya" --> P8["Simpan File Foto ke Storage Server & Simpan Record Presensi ke Database"]:::bw
        P8 --> P9["Otomatis Perbarui Status Jadwal Terkait menjadi Selesai di Database"]:::bw
        P9 --> P10["Tampilkan Notifikasi Berhasil & Refresh Tabel Presensi Kehadiran"]:::bw
        P10 --> E_ATT((( ))):::startEnd
        L_ATT["Selesai"]
        E_ATT --- L_ATT
    end
```

---

## 3. Standar Visual UML & Garis Orthogonal

1. **Format Hitam Putih Murni (*Black & White*)**:
   - **Initial Node**: Lingkaran hitam pekat solid diameter 30px (`fillColor=#000000;strokeColor=#000000;strokeWidth=2`).
   - **Action State**: Persegi bersudut bulat (*rounded rectangle*) dengan latar putih bersih (`fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.5;arcSize=20`).
   - **Decision Node**: Belah ketupat (*rhombus*) dengan garis tepi hitam tegas (`fillColor=#ffffff;strokeColor=#000000;strokeWidth=1.5`).
   - **Final Node**: Simbol lingkaran ganda / bullseye solid (`shape=endState;fillColor=#000000;strokeColor=#000000;strokeWidth=1.5`).
   - **Label Kondisi**: Ditulis dalam tanda kurung siku `[Ya]`, `[Tidak]`, `[Admin]`, `[PK]`, `[Batal]`, `[Tersedia]`, `[Bentrok]`.

2. **Tata Letak Bebas Tabrakan (*Zero Line Collision*)**:
   - Seluruh konektor panah dialirkan menggunakan *orthogonal routing* dengan titik belok (*waypoints*) yang terdefinisi pada ruang bebas di tepi luar kanvas (*outer margin lane*).
   - Garis loopback untuk kesalahan input formulir dialirkan melalui sisi kiri kanvas ($X=90\text{ px}$), tidak melintasi kotak proses pengguna.
   - Garis bypass keputusan alternatif dialirkan melalui koridor kanan kanvas ($X=795\text{ px}$ - $815\text{ px}$).
