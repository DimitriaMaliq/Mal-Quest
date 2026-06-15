<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $fillable = ['kuis_id', 'pertanyaan', 'pilihan', 'jawaban_benar', 'poin'];
    protected $casts = ['pilihan' => 'array'];

    public function kuis() { return $this->belongsTo(Kuis::class); }
}
