<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Klien extends Model
{
    use HasFactory;

    protected $table = 'klien';
    protected $primaryKey = 'id_klien';

    protected $fillable = [
        'no_register',
        'nama_klien',
        'asal_upt',
        'nomor_telepon',
        'jenis_kelamin',
        'tindak_pidana',
        'jenis_bimbingan',
        'alamat',
        'keterangan',
    ];

    public function jadwalBimbingan()
    {
        return $this->hasMany(JadwalBimbingan::class, 'id_klien', 'id_klien');
    }

    public function kehadiranKlien()
    {
        return $this->hasMany(KehadiranKlien::class, 'id_klien', 'id_klien');
    }
}
