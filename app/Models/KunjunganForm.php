<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunjunganForm extends Model
{
    protected $fillable = [
        'task_id', 'relawan_id', 'campaign_id',
        'foto_kunjungan', 'latitude', 'longitude',
        'nama', 'nik', 'umur', 'penghasilan',
        'pekerjaan', 'pendidikan', 'foto_ktp',
        'status_verifikasi', 'verified_by', 'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function relawan()
    {
        return $this->belongsTo(Relawan::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(Koordinator::class, 'verified_by');
    }

    public function kepuasan()
    {
        return $this->hasOne(KepuasanAnswer::class, 'kunjungan_id');
    }

    public function keluargaForm()
    {
        return $this->hasOne(KeluargaForm::class, 'kunjungan_id');
    }
}
