<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waifu extends Model
{
    use HasFactory;

    // Pastikan mengarah ke 'waifus' bray!
    protected $table = 'waifus';

    // Mengizinkan semua kolom diisi data
    protected $guarded = [];

    /**
     * Relasi One-to-Many (Satu Waifu punya Banyak Foto Galeri Mini)
     * Mengikat ke model WaifuGallery menggunakan foreign key 'waifu_id'
     */
    public function galleries()
    {
        return $this->hasMany(WaifuGallery::class, 'waifu_id');
    }
}