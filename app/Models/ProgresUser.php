<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresUser extends Model
{
    protected $fillable = ['user_id','materi_id','kuis_id','nilai','lulus','selesai_at'];
    protected $casts = ['lulus' => 'boolean', 'selesai_at' => 'datetime'];

    public function materi() {
    return $this->belongsTo(\App\Models\Materi::class, 'materi_id');
}

public function kuis() {
    return $this->belongsTo(\App\Models\Kuis::class, 'kuis_id');
}
}
