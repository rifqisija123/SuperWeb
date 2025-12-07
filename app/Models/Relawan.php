<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Relawan extends Model
{
    protected $fillable = [
        'user_id', 'koordinator_id', 'ormas_id',
        'province_id', 'city_id', 'district_id', 'village_id',
        'nama', 'nik', 'no_hp', 'alamat', 'tps', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function koordinator()
    {
        return $this->belongsTo(Koordinator::class);
    }

    public function ormas()
    {
        return $this->belongsTo(Ormas::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function campaignRelawans()
    {
        return $this->hasMany(CampaignRelawan::class);
    }
}
