<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
   use HasFactory;

    // Mengizinkan kolom-kolom ini diisi data dari form
    protected $fillable = ['title','genre', 'synopsis', 'cover_image'];
    

    // Relasi: Satu Anime punya banyak Episode
    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
