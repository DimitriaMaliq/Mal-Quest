<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = ['nama', 'ikon', 'warna', 'deskripsi', 'konten'];

    public function kuis() {
        return $this->hasMany(Kuis::class);
    }
}
