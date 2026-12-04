<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoGaleri extends Model
{
    use HasFactory;

    protected $table = 'foto_galeris';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
    ];

    public function getGambarUrlAttribute(): string
    {
        if (str_starts_with($this->gambar, 'images/galeri/')) {
            return asset($this->gambar);
        }

        return asset('storage/' . $this->gambar);
    }
}
