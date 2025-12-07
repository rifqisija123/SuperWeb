<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'email',
        'password',
        'plain_password',
        'role',
        'status',
    ];

    protected $hidden = ['password'];

    public function koordinator()
    {
        return $this->hasOne(Koordinator::class);
    }

    public function relawan()
    {
        return $this->hasOne(Relawan::class);
    }
}
