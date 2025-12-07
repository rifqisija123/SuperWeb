<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KepuasanAnswer extends Model
{
     protected $table = 'kepuasan_answers';

    protected $fillable = [
        'kunjungan_id',
        'tau_paslon',
        'pernah_dikunjungi',
        'ingin_memilih'
    ];

    public function kunjungan()
    {
        return $this->belongsTo(KunjunganForm::class);
    }
}
