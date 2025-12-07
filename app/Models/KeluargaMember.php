<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeluargaMember extends Model
{
    protected $fillable = [
        'keluarga_form_id',
        'nama',
        'nik',
        'umur',
        'pekerjaan',
        'penghasilan',
        'foto_ktp',
        'hubungan'
    ];

    public function keluargaForm()
    {
        return $this->belongsTo(KeluargaForm::class);
    }
}
