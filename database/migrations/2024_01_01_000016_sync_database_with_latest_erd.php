<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. pegawai: hapus kolom email (tidak ada di ERD terbaru)
        if (Schema::hasTable('pegawai') && Schema::hasColumn('pegawai', 'email')) {
            Schema::table('pegawai', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }

        // 2. surat: tambah relasi id_pegawai (pegawai mengelola surat)
        if (Schema::hasTable('surat') && !Schema::hasColumn('surat', 'id_pegawai')) {
            Schema::table('surat', function (Blueprint $table) {
                $table->foreignId('id_pegawai')
                    ->nullable()
                    ->after('nama_surat')
                    ->constrained('pegawai', 'id_pegawai')
                    ->onDelete('set null');
            });

            $defaultAdminId = DB::table('pegawai')->where('id_role', 1)->value('id_pegawai')
                ?? DB::table('pegawai')->value('id_pegawai');

            if ($defaultAdminId) {
                DB::table('surat')->whereNull('id_pegawai')->update(['id_pegawai' => $defaultAdminId]);
            }
        }

        // 3. surat_masuk: rename tgl_diterima -> tgl_surat_diterima
        if (Schema::hasTable('surat_masuk') && Schema::hasColumn('surat_masuk', 'tgl_diterima') && !Schema::hasColumn('surat_masuk', 'tgl_surat_diterima')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->renameColumn('tgl_diterima', 'tgl_surat_diterima');
            });
        }

        // 4. surat_keluar: hapus lampiran & keterangan (tidak ada di ERD terbaru)
        if (Schema::hasTable('surat_keluar')) {
            $dropCols = array_values(array_filter(['lampiran', 'keterangan'], fn ($col) => Schema::hasColumn('surat_keluar', $col)));
            if (!empty($dropCols)) {
                Schema::table('surat_keluar', function (Blueprint $table) use ($dropCols) {
                    $table->dropColumn($dropCols);
                });
            }
        }

        // 5. klien: rename telepon -> nomor_telepon, hapus tgl_lahir & jam_mulai
        if (Schema::hasTable('klien')) {
            if (Schema::hasColumn('klien', 'telepon') && !Schema::hasColumn('klien', 'nomor_telepon')) {
                Schema::table('klien', function (Blueprint $table) {
                    $table->renameColumn('telepon', 'nomor_telepon');
                });
            }

            $dropKlienCols = array_values(array_filter(['tgl_lahir', 'jam_mulai'], fn ($col) => Schema::hasColumn('klien', $col)));
            if (!empty($dropKlienCols)) {
                Schema::table('klien', function (Blueprint $table) use ($dropKlienCols) {
                    $table->dropColumn($dropKlienCols);
                });
            }
        }

        // 6. jadwal_bimbingan: tambah nomor_telepon, isi dari klien, lalu hapus keterangan
        if (Schema::hasTable('jadwal_bimbingan')) {
            if (!Schema::hasColumn('jadwal_bimbingan', 'nomor_telepon')) {
                Schema::table('jadwal_bimbingan', function (Blueprint $table) {
                    $table->string('nomor_telepon', 30)->nullable()->after('jam_mulai');
                });

                if (Schema::hasTable('klien') && Schema::hasColumn('klien', 'nomor_telepon')) {
                    DB::statement('UPDATE jadwal_bimbingan jb LEFT JOIN klien k ON jb.id_klien = k.id_klien SET jb.nomor_telepon = k.nomor_telepon WHERE jb.nomor_telepon IS NULL');
                }
            }

            if (Schema::hasColumn('jadwal_bimbingan', 'keterangan')) {
                Schema::table('jadwal_bimbingan', function (Blueprint $table) {
                    $table->dropColumn('keterangan');
                });
            }
        }

        // 7. kehadiran_klien: rename catatan -> evaluasi (pertahankan status_kehadiran)
        if (Schema::hasTable('kehadiran_klien') && Schema::hasColumn('kehadiran_klien', 'catatan') && !Schema::hasColumn('kehadiran_klien', 'evaluasi')) {
            Schema::table('kehadiran_klien', function (Blueprint $table) {
                $table->renameColumn('catatan', 'evaluasi');
            });
        }

        // 8. Hapus tabel atur_jadwal (tidak ada di ERD terbaru)
        Schema::dropIfExists('atur_jadwal');
    }

    public function down(): void
    {
        if (!Schema::hasTable('atur_jadwal')) {
            Schema::create('atur_jadwal', function (Blueprint $table) {
                $table->id('id_atur_jadwal');
                $table->foreignId('id_klien')->constrained('klien', 'id_klien')->onDelete('cascade');
                $table->string('hari', 20);
                $table->time('jam_mulai');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('kehadiran_klien') && Schema::hasColumn('kehadiran_klien', 'evaluasi') && !Schema::hasColumn('kehadiran_klien', 'catatan')) {
            Schema::table('kehadiran_klien', function (Blueprint $table) {
                $table->renameColumn('evaluasi', 'catatan');
            });
        }

        if (Schema::hasTable('jadwal_bimbingan')) {
            if (!Schema::hasColumn('jadwal_bimbingan', 'keterangan')) {
                Schema::table('jadwal_bimbingan', function (Blueprint $table) {
                    $table->string('keterangan', 255)->nullable()->after('jam_mulai');
                });
            }
            if (Schema::hasColumn('jadwal_bimbingan', 'nomor_telepon')) {
                Schema::table('jadwal_bimbingan', function (Blueprint $table) {
                    $table->dropColumn('nomor_telepon');
                });
            }
        }

        if (Schema::hasTable('klien')) {
            if (Schema::hasColumn('klien', 'nomor_telepon') && !Schema::hasColumn('klien', 'telepon')) {
                Schema::table('klien', function (Blueprint $table) {
                    $table->renameColumn('nomor_telepon', 'telepon');
                });
            }
            if (!Schema::hasColumn('klien', 'tgl_lahir')) {
                Schema::table('klien', function (Blueprint $table) {
                    $table->date('tgl_lahir')->nullable()->after('jenis_kelamin');
                });
            }
            if (!Schema::hasColumn('klien', 'jam_mulai')) {
                Schema::table('klien', function (Blueprint $table) {
                    $table->time('jam_mulai')->nullable()->after('tgl_lahir');
                });
            }
        }

        if (Schema::hasTable('surat_keluar')) {
            if (!Schema::hasColumn('surat_keluar', 'lampiran')) {
                Schema::table('surat_keluar', function (Blueprint $table) {
                    $table->string('lampiran', 100)->nullable()->after('perihal');
                });
            }
            if (!Schema::hasColumn('surat_keluar', 'keterangan')) {
                Schema::table('surat_keluar', function (Blueprint $table) {
                    $table->text('keterangan')->nullable()->after('lampiran');
                });
            }
        }

        if (Schema::hasTable('surat_masuk') && Schema::hasColumn('surat_masuk', 'tgl_surat_diterima') && !Schema::hasColumn('surat_masuk', 'tgl_diterima')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->renameColumn('tgl_surat_diterima', 'tgl_diterima');
            });
        }

        if (Schema::hasTable('surat') && Schema::hasColumn('surat', 'id_pegawai')) {
            Schema::table('surat', function (Blueprint $table) {
                $table->dropForeign(['id_pegawai']);
                $table->dropColumn('id_pegawai');
            });
        }

        if (Schema::hasTable('pegawai') && !Schema::hasColumn('pegawai', 'email')) {
            Schema::table('pegawai', function (Blueprint $table) {
                $table->string('email', 100)->nullable()->after('jabatan');
            });
        }
    }
};
