<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FotoBukti extends Model
{
    use HasFactory;
    protected $table = 'foto_bukti';
    protected $fillable = [
        'laporan_id',
        'uploader_id',
        'file_path',
        'tipe'
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}
