<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    use HasApiTokens,   HasFactory, Notifiable;
    protected $fillable = [
        'username',
        'password',
        'role',
        'nim',
        'nip'
    ];

    protected $hidden = [
        'password'
    ];

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }

    public function fotoBukti()
    {
        return $this->hasMany(FotoBukti::class, 'uploader_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }
}
