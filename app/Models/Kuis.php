<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuis extends Model {
    protected $table = 'kuis';

    protected $fillable = [
        'materi_id',
        'judul',
        'durasi_menit',
        'nilai_lulus',
        'aktif',
    ];

    public function materi() {
        return $this->belongsTo(Materi::class);
    }

    public function soals() {
        return $this->hasMany(Soal::class);
    }

    public function progresUsers() {
        return $this->hasMany(ProgresUser::class);
    }
}
