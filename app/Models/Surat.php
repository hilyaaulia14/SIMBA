<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat';
    protected $primaryKey = 'id_surat';

    protected $fillable = [
        'id_pegawai',
        'nama_surat',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_pegawai');
    }

    public function suratMasuk()
    {
        return $this->hasMany(SuratMasuk::class, 'id_surat', 'id_surat');
    }

    public function suratKeluar()
    {
        return $this->hasMany(SuratKeluar::class, 'id_surat', 'id_surat');
    }
}
