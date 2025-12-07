<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeluargaForm extends Model
{
    protected $table = 'keluarga_forms';

    protected $fillable = [
        'kunjungan_id',
        'jumlah_anggota_memiliki_ktp',
        'alamat_keluarga',
    ];

    /**
     * Relasi ke KunjunganForm
     */
    public function kunjungan()
    {
        return $this->belongsTo(KunjunganForm::class);
    }
    
    public function members()
    {
        return $this->hasMany(KeluargaMember::class);
    }
}
