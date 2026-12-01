# Spesifikasi & Flowchart Sistem SIMBA (Hitam Putih Murni Sesuai Standar ANSI/ISO)
**Balai Pemasyarakatan (Bapas) Kelas I Banjarmasin**

> [!NOTE]
> Flowchart sistem ini dirancang mengikuti kaidah baku simbol bagan alir (ANSI/ISO Flowchart) standar akademik:
> - **Terminator (Oval / Kapsul)**: `Mulai` dan `Selesai`.
> - **Input / Output (Jajar Genjang / Parallelogram)**: Operasi masukan data oleh pengguna atau luaran tampilan dari sistem.
> - **Process (Persegi Panjang)**: Proses pemrosesan data, validasi, komputasi, atau manipulasi basis data.
> - **Decision (Belah Ketupat / Rhombus)**: Titik evaluasi kondisi percabangan logika (*Ya* / *Tidak* / *Pilihan Role/Menu*).
> - **Gaya Tampilan**: **100% Hitam Putih (Black & White)** rapi, simetris, dan bebas tabrakan garis (*zero line collision*).

Berkas diagram siap buka dan langsung dapat diedit di Draw.io tersedia pada:
- [`c:\laragon\www\SIMBA\diagram\flowchart_simba.drawio`](file:///c:/laragon/www/SIMBA/diagram/flowchart_simba.drawio)

---

## Daftar Lembar Kerja (8 Sheet Tabs pada Draw.io)

| No | Tab Name di Draw.io | Deskripsi Alur Program |
|---|---|---|
| 1 | `1. Flowchart Utama Sistem` | Alur menyeluruh (*Macro / Overview*) dari Login multi-role (Admin vs PK), navigasi seluruh menu (termasuk Profil & Hubungi Klien), hingga Logout. |
| 2 | `2. Flowchart Login Sistem` | Logika pemilihan tab role, autentikasi NIP & password (`pegawai` + `role`), validasi kesesuaian tab role, dan pembentukan sesi. |
| 3 | `3. Flowchart Surat Masuk` | Pengelolaan lengkap surat masuk (`surat_masuk`): Tambah & upload berkas, Detail & Pratinjau/Unduh, Edit data/berkas, serta Hapus berkas & data DB. |
| 4 | `4. Flowchart Surat Keluar` | Pengelolaan lengkap surat keluar (`surat_keluar`): Tambah & upload berkas, Detail & Pratinjau/Unduh, Edit data/berkas, serta Hapus berkas & data DB. |
| 5 | `5. Flowchart Data Klien` | Registrasi klien (`klien`) lengkap dengan Jenis Bimbingan (`PB`/`CB`), format telepon strip 4 digit, validasi keunikan `no_register`, Detail/Edit, update metrik Total Klien (+1/-1), dan Hapus Klien. |
| 6 | `6. Flowchart Atur Jadwal (PK)` | Pengaturan ketersediaan hari (Senin–Jumat) & jam mulai pada `atur_jadwal`, validasi klien terdaftar, sinkronisasi `jam_mulai` klien, serta pembuatan sesi otomatis bila tanggal diisi. |
| 7 | `7. Flowchart Penjadwalan Bimbingan` | Pembuatan & pengelolaan `jadwal_bimbingan`, fitur **Hubungi Klien** langsung via WhatsApp (`wa.me`), pembaruan counter metrik dashboard PK, serta Edit/Hapus. |
| 8 | `8. Flowchart Presensi & Bukti Hadir` | Pencatatan wajib lapor (`kehadiran_klien`), upload foto/kamera base64 ke `/storage/kehadiran/`, auto-link / buat otomatis `jadwal_bimbingan`, sinkronisasi status bimbingan, serta Detail/Edit/Hapus. |

---

## 1. Flowchart Sistem Utama (Macro / Overview SIMBA)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    START(["Mulai"]):::term
    IN1[/"Pilih Tab Role (Admin / PK) & Input NIP + Password"/]:::bw
    P1["Validasi Kredensial, Bcrypt Hash & Kecocokan Role (Tabel pegawai)"]:::bw
    D1{"Valid & Role Sesuai?"}:::bw
    ERR1[/"Tampilkan Pesan Error Login"/]:::bw
    PSESS["Regenerasi Session & Simpan Auth User"]:::bw
    D2{"Role?"}:::bw

    %% Cabang Admin
    P_ADM["Dashboard Admin (3 Metrik Persuratan & Arsip Terbaru)"]:::bw
    D_ADM{"Pilih Menu Admin?"}:::bw
    P_SM["Kelola Surat Masuk (Tambah / Detail / Edit / Hapus)"]:::bw
    P_SK["Kelola Surat Keluar (Tambah / Detail / Edit / Hapus)"]:::bw
    P_PADM["Kelola Profil Admin (Ubah Data & Foto)"]:::bw

    %% Cabang PK
    P_PK["Dashboard PK (3 Metrik & Agenda Terdekat)"]:::bw
    D_PK{"Pilih Menu PK?"}:::bw
    P_KLN["Kelola Data Klien (Tambah / Detail / Edit / Hapus)"]:::bw
    P_SCH["Atur Jadwal Rutin (Hari & Jam Mulai)"]:::bw
    P_BIMB["Jadwal Bimbingan & Hubungi Klien (WhatsApp)"]:::bw
    P_PRES["Catatan Kehadiran (Foto / Kamera & Status)"]:::bw
    P_PPK["Kelola Profil PK (Ubah Data & Foto)"]:::bw

    P_OUT["Pilih Menu Logout & Invalidate Session"]:::bw
    FINISH(["Selesai"]):::term

    START --> IN1 --> P1 --> D1
    D1 -- "Tidak" --> ERR1 --> IN1
    D1 -- "Ya" --> PSESS --> D2

    D2 -- "Admin" --> P_ADM --> D_ADM
    D_ADM -- "Surat Masuk" --> P_SM --> P_OUT
    D_ADM -- "Surat Keluar" --> P_SK --> P_OUT
    D_ADM -- "Profil" --> P_PADM --> P_OUT

    D2 -- "PK" --> P_PK --> D_PK
    D_PK -- "Data Klien" --> P_KLN --> P_OUT
    D_PK -- "Atur Jadwal" --> P_SCH --> P_OUT
    D_PK -- "Jadwal" --> P_BIMB --> P_OUT
    D_PK -- "Kehadiran" --> P_PRES --> P_OUT
    D_PK -- "Profil" --> P_PPK --> P_OUT

    P_OUT --> FINISH
```

---

## 2. Flowchart Login Sistem & Hak Akses

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    T2_START(["Mulai"]):::term
    T2_P1["Akses Halaman Login SIMBA (/login)"]:::bw
    T2_IN[/"Pilih Tab Role (Admin / PK) & Masukkan NIP + Password"/]:::bw
    T2_P2["Cocokkan NIP, Bcrypt Hash & Tab Role pada Tabel pegawai & role"]:::bw
    T2_D1{"Kredensial & Role Sesuai?"}:::bw
    T2_ERR[/"Tampilkan Alert Error Login"/]:::bw
    T2_P3["Regenerasi Session & Simpan Data Auth di Server"]:::bw
    T2_D2{"Cek Role?"}:::bw
    T2_OUT_ADM[/"Arahkan ke Dashboard Admin (3 Metrik Persuratan & Arsip)"/]:::bw
    T2_OUT_PK[/"Arahkan ke Dashboard PK (3 Metrik & Agenda Terdekat)"/]:::bw
    T2_END(["Selesai"]):::term

    T2_START --> T2_P1 --> T2_IN --> T2_P2 --> T2_D1
    T2_D1 -- "Tidak" --> T2_ERR --> T2_IN
    T2_D1 -- "Ya" --> T2_P3 --> T2_D2
    T2_D2 -- "Admin" --> T2_OUT_ADM --> T2_END
    T2_D2 -- "PK" --> T2_OUT_PK --> T2_END
```

---

## 3. Flowchart Pengelolaan Surat Masuk (Admin / Bagian Umum)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    SM_START(["Mulai"]):::term
    SM_P1["Akses Menu & Query Tabel surat_masuk (Cari, Filter Tgl & Klasifikasi)"]:::bw
    SM_OUT1[/"Tampilkan Tabel Data & Tombol Aksi (Tambah / Detail / Edit / Hapus)"/]:::bw
    SM_D_OPSI{"Pilih Operasi?"}:::bw

    SM_IN_ADD[/"Input No Surat, Asal, Tgl Masuk, Perihal & Pilih Berkas"/]:::bw
    SM_P_VAL["Validasi Isian Wajib & Berkas (PDF/DOC/Gambar, Maks 10MB)"]:::bw
    SM_D_VAL{"Valid?"}:::bw
    SM_ERR_ADD[/"Tampilkan Error Validasi"/]:::bw
    SM_P_SAVE["Simpan Berkas ke /storage/surat/ & Record ke surat_masuk"]:::bw
    SM_OUT_ADD[/"Tampilkan Notifikasi Sukses & Perbarui Tabel"/]:::bw

    SM_IN_DET[/"Klik Tombol Detail pada Baris"/]:::bw
    SM_P_DET["Query Rincian dari surat_masuk & Siapkan URL Pratinjau"]:::bw
    SM_OUT_DET[/"Tampilkan Modal Rincian & Pratinjau Dokumen"/]:::bw
    SM_D_DL{"Unduh Berkas?"}:::bw
    SM_P_DL["Stream Download Berkas dari Storage ke Perangkat"]:::bw
    SM_OUT_DL[/"Berkas Berhasil Diunduh"/]:::bw

    SM_IN_EDT[/"Klik Edit, Ubah Field & Ganti Berkas (Opsional)"/]:::bw
    SM_P_EDT["Validasi, Hapus Berkas Lama (jika Ganti) & Update surat_masuk"]:::bw
    SM_OUT_EDT[/"Tampilkan Notifikasi Update & Perbarui Tabel"/]:::bw

    SM_IN_DEL[/"Klik Tombol Hapus pada Baris"/]:::bw
    SM_OUT_CONF[/"Tampilkan Modal Konfirmasi Hapus"/]:::bw
    SM_D_DEL{"Konfirmasi Hapus?"}:::bw
    SM_P_CAN["Tutup Modal & Batalkan"]:::bw
    SM_P_EXEC["Hapus Berkas dari Storage & Record dari surat_masuk"]:::bw
    SM_OUT_DEL[/"Notifikasi Sukses Hapus & Perbarui Tabel"/]:::bw

    SM_END(["Selesai"]):::term

    SM_START --> SM_P1 --> SM_OUT1 --> SM_D_OPSI
    SM_D_OPSI -- "Tambah" --> SM_IN_ADD --> SM_P_VAL --> SM_D_VAL
    SM_D_VAL -- "Tidak" --> SM_ERR_ADD --> SM_IN_ADD
    SM_D_VAL -- "Ya" --> SM_P_SAVE --> SM_OUT_ADD --> SM_END

    SM_D_OPSI -- "Detail" --> SM_IN_DET --> SM_P_DET --> SM_OUT_DET --> SM_D_DL
    SM_D_DL -- "Ya" --> SM_P_DL --> SM_OUT_DL --> SM_END
    SM_D_DL -- "Tidak" --> SM_END

    SM_D_OPSI -- "Edit" --> SM_IN_EDT --> SM_P_EDT --> SM_OUT_EDT --> SM_END

    SM_D_OPSI -- "Hapus" --> SM_IN_DEL --> SM_OUT_CONF --> SM_D_DEL
    SM_D_DEL -- "Batal" --> SM_P_CAN --> SM_END
    SM_D_DEL -- "Ya, Hapus" --> SM_P_EXEC --> SM_OUT_DEL --> SM_END
```

---

## 4. Flowchart Pengelolaan Surat Keluar (Admin / Bagian Umum)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    SK_START(["Mulai"]):::term
    SK_P1["Akses Menu & Query Tabel surat_keluar (Cari, Filter Tgl & Klasifikasi)"]:::bw
    SK_OUT1[/"Tampilkan Tabel Data & Tombol Aksi (Tambah / Detail / Edit / Hapus)"/]:::bw
    SK_D_OPSI{"Pilih Operasi?"}:::bw

    SK_IN_ADD[/"Input No Surat, Tujuan, Tgl Keluar, Perihal & Pilih Berkas"/]:::bw
    SK_P_VAL["Validasi Isian Wajib & Berkas (PDF/DOC/Gambar, Maks 10MB)"]:::bw
    SK_D_VAL{"Valid?"}:::bw
    SK_ERR_ADD[/"Tampilkan Error Validasi"/]:::bw
    SK_P_SAVE["Simpan Berkas ke /storage/surat/ & Record ke surat_keluar"]:::bw
    SK_OUT_ADD[/"Tampilkan Notifikasi Sukses & Perbarui Tabel"/]:::bw

    SK_IN_DET[/"Klik Tombol Detail pada Baris"/]:::bw
    SK_P_DET["Query Rincian dari surat_keluar & Siapkan URL Pratinjau"]:::bw
    SK_OUT_DET[/"Tampilkan Modal Rincian & Pratinjau Dokumen"/]:::bw
    SK_D_DL{"Unduh Berkas?"}:::bw
    SK_P_DL["Stream Download Berkas dari Storage ke Perangkat"]:::bw
    SK_OUT_DL[/"Berkas Berhasil Diunduh"/]:::bw

    SK_IN_EDT[/"Klik Edit, Ubah Field & Ganti Berkas (Opsional)"/]:::bw
    SK_P_EDT["Validasi, Hapus Berkas Lama (jika Ganti) & Update surat_keluar"]:::bw
    SK_OUT_EDT[/"Tampilkan Notifikasi Update & Perbarui Tabel"/]:::bw

    SK_IN_DEL[/"Klik Tombol Hapus pada Baris"/]:::bw
    SK_OUT_CONF[/"Tampilkan Modal Konfirmasi Hapus"/]:::bw
    SK_D_DEL{"Konfirmasi Hapus?"}:::bw
    SK_P_CAN["Tutup Modal & Batalkan"]:::bw
    SK_P_EXEC["Hapus Berkas dari Storage & Record dari surat_keluar"]:::bw
    SK_OUT_DEL[/"Notifikasi Sukses Hapus & Perbarui Tabel"/]:::bw

    SK_END(["Selesai"]):::term

    SK_START --> SK_P1 --> SK_OUT1 --> SK_D_OPSI
    SK_D_OPSI -- "Tambah" --> SK_IN_ADD --> SK_P_VAL --> SK_D_VAL
    SK_D_VAL -- "Tidak" --> SK_ERR_ADD --> SK_IN_ADD
    SK_D_VAL -- "Ya" --> SK_P_SAVE --> SK_OUT_ADD --> SK_END

    SK_D_OPSI -- "Detail" --> SK_IN_DET --> SK_P_DET --> SK_OUT_DET --> SK_D_DL
    SK_D_DL -- "Ya" --> SK_P_DL --> SK_OUT_DL --> SK_END
    SK_D_DL -- "Tidak" --> SK_END

    SK_D_OPSI -- "Edit" --> SK_IN_EDT --> SK_P_EDT --> SK_OUT_EDT --> SK_END

    SK_D_OPSI -- "Hapus" --> SK_IN_DEL --> SK_OUT_CONF --> SK_D_DEL
    SK_D_DEL -- "Batal" --> SK_P_CAN --> SK_END
    SK_D_DEL -- "Ya, Hapus" --> SK_P_EXEC --> SK_OUT_DEL --> SK_END
```

---

## 5. Flowchart Pengelolaan Data Klien Pemasyarakatan (PK)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    KLN_START(["Mulai"]):::term
    KLN_P1["Akses Menu Data Klien & Query Tabel klien"]:::bw
    KLN_OUT1[/"Tampilkan Tabel Master Klien & Tombol Aksi (Tambah / Detail / Edit / Hapus)"/]:::bw
    KLN_D_OPSI{"Pilih Operasi?"}:::bw

    KLN_IN_ADD[/"Input No Register, Nama, Asal UPT, Perkara, Jenis Bimbingan (PB/CB), JK, Alamat, Telp"/]:::bw
    KLN_P_VAL["Validasi Input, Format Telp (Strip 4 Digit) & Cek Keunikan No Register"]:::bw
    KLN_D_VAL{"Valid & Unik?"}:::bw
    KLN_ERR_ADD[/"Tampilkan Error: No Register Duplikat"/]:::bw
    KLN_P_SAVE["Simpan Record Klien Baru ke Tabel klien"]:::bw
    KLN_P_INC["Perbarui Metrik Dashboard PK (Total Klien + 1)"]:::bw
    KLN_OUT_ADD[/"Notifikasi Sukses & Perbarui Tabel Klien"/]:::bw

    KLN_IN_EDT[/"Klik Detail (Riwayat) atau Edit Data Klien"/]:::bw
    KLN_P_EDT["Validasi Perubahan & Update Tabel klien"]:::bw
    KLN_OUT_EDT[/"Tampilkan Detail / Notifikasi Update"/]:::bw

    KLN_IN_DEL[/"Klik Tombol Hapus pada Baris Klien"/]:::bw
    KLN_OUT_CONF[/"Tampilkan Modal Konfirmasi Hapus Klien & Riwayatnya"/]:::bw
    KLN_D_DEL{"Konfirmasi Hapus?"}:::bw
    KLN_P_CAN["Tutup Modal & Batalkan"]:::bw
    KLN_P_EXEC["Hapus Record klien Beserta Relasi (Cascade) di DB"]:::bw
    KLN_P_DEC["Perbarui Metrik Dashboard PK (Total Klien - 1)"]:::bw
    KLN_OUT_DEL[/"Notifikasi Hapus & Perbarui Tabel Klien"/]:::bw

    KLN_END(["Selesai"]):::term

    KLN_START --> KLN_P1 --> KLN_OUT1 --> KLN_D_OPSI
    KLN_D_OPSI -- "Tambah Klien" --> KLN_IN_ADD --> KLN_P_VAL --> KLN_D_VAL
    KLN_D_VAL -- "Tidak" --> KLN_ERR_ADD --> KLN_IN_ADD
    KLN_D_VAL -- "Ya" --> KLN_P_SAVE --> KLN_P_INC --> KLN_OUT_ADD --> KLN_END

    KLN_D_OPSI -- "Detail / Edit" --> KLN_IN_EDT --> KLN_P_EDT --> KLN_OUT_EDT --> KLN_END

    KLN_D_OPSI -- "Hapus Klien" --> KLN_IN_DEL --> KLN_OUT_CONF --> KLN_D_DEL
    KLN_D_DEL -- "Batal" --> KLN_P_CAN --> KLN_END
    KLN_D_DEL -- "Ya, Hapus" --> KLN_P_EXEC --> KLN_P_DEC --> KLN_OUT_DEL --> KLN_END
```

---

## 6. Flowchart Pengaturan Ketersediaan Jadwal Bimbingan (PK)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    SCH_START(["Mulai"]):::term
    SCH_P1["Akses Menu Atur Jadwal & Query Tabel atur_jadwal"]:::bw
    SCH_OUT1[/"Tampilkan Daftar Aturan Jadwal & Form Input (Filter Hari / Cari)"/]:::bw
    SCH_D_OP{"Pilih Operasi?"}:::bw

    SCH_IN[/"Pilih/Ketik Klien, Hari (Senin-Jumat), Jam Mulai & Opsional Tgl Bimbingan"/]:::bw
    SCH_P2["Cek Klien Terdaftar di Tabel klien & Validasi Jam Mulai"]:::bw
    SCH_D{"Klien Ada & Valid?"}:::bw
    SCH_ERR[/"Tampilkan Error: Klien Tidak Ditemukan"/]:::bw
    SCH_P3["Simpan/Update atur_jadwal & Sinkronkan jam_mulai di klien"]:::bw
    SCH_P4["Jika Tgl Diisi, Buat Sesi di jadwal_bimbingan (Status: Terjadwal)"]:::bw
    SCH_OUT_OK[/"Tampilkan Notifikasi Berhasil & Perbarui Tabel"/]:::bw

    SCH_IN_EH[/"Pilih Baris: Edit (Hari / Jam Mulai) atau Hapus"/]:::bw
    SCH_P_EH["Validasi & Update/Hapus Record di atur_jadwal & klien"]:::bw
    SCH_OUT_EH[/"Tampilkan Notifikasi Berhasil & Perbarui Tabel"/]:::bw

    SCH_END(["Selesai"]):::term

    SCH_START --> SCH_P1 --> SCH_OUT1 --> SCH_D_OP
    SCH_D_OP -- "Tambah / Atur" --> SCH_IN --> SCH_P2 --> SCH_D
    SCH_D -- "Tidak" --> SCH_ERR --> SCH_IN
    SCH_D -- "Ya" --> SCH_P3 --> SCH_P4 --> SCH_OUT_OK --> SCH_END
    SCH_D_OP -- "Edit / Hapus" --> SCH_IN_EH --> SCH_P_EH --> SCH_OUT_EH --> SCH_END
```

---

## 7. Flowchart Penjadwalan Bimbingan & Hubungi Klien (PK)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    BIMB_START(["Mulai"]):::term
    BIMB_P1["Akses Menu Jadwal Bimbingan & Query Tabel jadwal_bimbingan"]:::bw
    BIMB_OUT1[/"Tampilkan Tabel Jadwal, Tombol Hubungi Klien & Aksi"/]:::bw
    BIMB_D_OP{"Pilih Operasi?"}:::bw

    BIMB_IN[/"Klik Tambah Jadwal -> Pilih Klien, Tgl, Jam, Status, PK & Keterangan"/]:::bw
    BIMB_P2["Validasi Kelengkapan Isian Wajib"]:::bw
    BIMB_D{"Valid?"}:::bw
    BIMB_ERR[/"Tampilkan Error Validasi"/]:::bw
    BIMB_P3["Simpan Record ke jadwal_bimbingan (Default PK Login)"]:::bw
    BIMB_P4["Perbarui Metrik Dashboard PK (Hari Ini & Minggu Ini)"]:::bw
    BIMB_OUT_OK[/"Notifikasi Berhasil & Perbarui Tabel"/]:::bw

    WA_IN[/"Klik Tombol Hubungi Klien pada Baris"/]:::bw
    WA_D{"No. Telepon Tersedia?"}:::bw
    WA_ERR[/"Tampilkan Alert: No. Telp Belum Ada"/]:::bw
    WA_P["Format Nomor HP (62...) & Susun Pesan Pengingat Jadwal"]:::bw
    WA_OUT[/"Buka WhatsApp (wa.me) di Tab Baru dengan Pesan Terisi"/]:::bw

    EH_IN[/"Klik Detail / Edit Jadwal / Hapus (atau Catat Kehadiran)"/]:::bw
    EH_P["Update Record jadwal_bimbingan atau Hapus (+ Foto Terkait)"]:::bw
    EH_OUT[/"Tampilkan Detail / Notifikasi Sukses & Perbarui Tabel"/]:::bw

    BIMB_END(["Selesai"]):::term

    BIMB_START --> BIMB_P1 --> BIMB_OUT1 --> BIMB_D_OP
    BIMB_D_OP -- "Tambah Jadwal" --> BIMB_IN --> BIMB_P2 --> BIMB_D
    BIMB_D -- "Tidak" --> BIMB_ERR --> BIMB_IN
    BIMB_D -- "Ya" --> BIMB_P3 --> BIMB_P4 --> BIMB_OUT_OK --> BIMB_END

    BIMB_D_OP -- "Hubungi Klien" --> WA_IN --> WA_D
    WA_D -- "Tidak" --> WA_ERR --> BIMB_END
    WA_D -- "Ya" --> WA_P --> WA_OUT --> BIMB_END

    BIMB_D_OP -- "Edit / Hapus" --> EH_IN --> EH_P --> EH_OUT --> BIMB_END
```

---

## 8. Flowchart Pencatatan Presensi & Bukti Kehadiran Klien (PK)

```mermaid
flowchart TD
    classDef bw fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef term fill:#ffffff,stroke:#000000,stroke-width:2px,color:#000000;

    PRES_START(["Mulai"]):::term
    PRES_P1["Klien Hadir Wajib Lapor; PK Akses Menu Catatan Kehadiran"]:::bw
    PRES_OUT1[/"Tampilkan Tabel Kehadiran & Tombol Aksi"/]:::bw
    PRES_D_OP{"Pilih Operasi?"}:::bw

    PRES_IN[/"Pilih Klien, Tgl & Jam Hadir, Status, Catatan & Foto/Kamera Base64"/]:::bw
    PRES_P2["Validasi Input & Format Bukti (JPG/PNG/WEBP/SVG/PDF, Maks 10MB)"]:::bw
    PRES_D{"Data & Berkas Valid?"}:::bw
    PRES_ERR[/"Tampilkan Error Validasi"/]:::bw
    PRES_P3["Simpan Foto ke /storage/kehadiran/ & Auto-Link / Buat Jadwal Bimbingan"]:::bw
    PRES_P4["Simpan ke kehadiran_klien & Sinkronkan Status di jadwal_bimbingan"]:::bw
    PRES_OUT_OK[/"Notifikasi Berhasil & Perbarui Tabel"/]:::bw

    PRES_EH_IN[/"Klik Detail / Edit Presensi / Hapus pada Baris"/]:::bw
    PRES_EH_P["Tampilkan Detail, Update Foto/Status, atau Hapus Foto + Jadwal Terkait"]:::bw
    PRES_EH_OUT[/"Tampilkan Rincian / Notifikasi Sukses & Perbarui Tabel"/]:::bw

    PRES_END(["Selesai"]):::term

    PRES_START --> PRES_P1 --> PRES_OUT1 --> PRES_D_OP
    PRES_D_OP -- "Catat Kehadiran" --> PRES_IN --> PRES_P2 --> PRES_D
    PRES_D -- "Tidak" --> PRES_ERR --> PRES_IN
    PRES_D -- "Ya" --> PRES_P3 --> PRES_P4 --> PRES_OUT_OK --> PRES_END
    PRES_D_OP -- "Detail / Edit / Hapus" --> PRES_EH_IN --> PRES_EH_P --> PRES_EH_OUT --> PRES_END
```

---

## Ringkasan Standar Simbol Flowchart yang Digunakan

| Simbol Flowchart | Nama Simbol | Fungsi dalam Sistem SIMBA |
|---|---|---|
| Kapsul / Oval | **Terminator** | Menandai awal (*Mulai*) dan akhir (*Selesai*) dari suatu alur sistem atau prosedur. |
| Jajar Genjang (*Parallelogram*) | **Input / Output** | Masukan dari pengguna (misal: input NIP, input formulir surat/klien, unggah berkas/foto) serta keluaran sistem (misal: pesan sukses, pesan kesalahan, unduhan berkas, buka WhatsApp). |
| Persegi Panjang (*Rectangle*) | **Process** | Eksekusi logika internal komputer (misal: validasi field, pencocokan hash password, operasi simpan/ubah/hapus di database & storage, pembaruan metrik dashboard). |
| Belah Ketupat (*Rhombus / Diamond*) | **Decision** | Penentu cabang keputusan berbasis kondisi logika (misal: *Valid & Role Sesuai?*, *Konfirmasi Hapus?*, *No. Telepon Tersedia?*). |
| Garis Panah (*Directed Flowline*) | **Flowline** | Aliran urutan instruksi program yang berjalan secara orthogonal teratur dari atas ke bawah (*top-down*). |
