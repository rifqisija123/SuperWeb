<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koordinator extends Model
{
    protected $fillable = [
        'user_id',
        'province_id', 'city_id', 'district_id', 'village_id',
        'nama', 'nik', 'no_hp', 'alamat', 'tps', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public function relawans()
    {
        return $this->hasMany(Relawan::class);
    }

    public function campaignAssignments()
    {
        return $this->hasMany(CampaignCoordinator::class);
    }
}
