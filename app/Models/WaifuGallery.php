<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaifuGallery extends Model
{
    use HasFactory;

    // 1. Definisikan nama tabel secara eksplisit agar sinkron dengan database bray!
    protected $table = 'waifu_galleries';

    // 2. Daftarkan kolom properti yang diizinkan untuk diisi data (Mass Assignment)
    protected $fillable = [
        'waifu_id',
        'foto_mini'
    ];

    // 3. Relasi Balik (Inverse Relationship): Tiap foto mini di galeri terikat pada satu waifu utama
    public function waifu()
    {
        return $this->belongsTo(Waifu::class, 'waifu_id');
    }
}