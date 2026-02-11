<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\fotoBukti;
use App\Models\Notifikasi;
use App\Models\Ulasan;
use App\Models\User;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'user_id',
        'lokasi',
        'deskripsi',
        'status',
        'alasan_penolakan'
    ];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fotoBukti()
    {
        return $this->hasMany(FotoBukti::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
