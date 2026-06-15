<?php
namespace App\Http\Controllers;

use App\Models\Kuis;
use App\Models\ProgresUser;
use Illuminate\Http\Request;

class KuisController extends Controller {

    public function show(Kuis $kuis) {
        $soals = $kuis->soals()->get();
        return view('kuis.show', compact('kuis', 'soals'));
    }

    public function submit(Request $request, Kuis $kuis) {
        $soals        = $kuis->soals()->get();
        $jawabanBenar = 0;

        foreach ($soals as $soal) {
            $jawaban = $request->input("jawaban.{$soal->id}");
            if (strtoupper($jawaban) === strtoupper($soal->jawaban_benar)) {
                $jawabanBenar++;
            }
        }

        $totalSoal = $soals->count();
        $nilai     = $totalSoal > 0 ? round(($jawabanBenar / $totalSoal) * 100) : 0;
        $lulus     = $nilai >= $kuis->nilai_lulus;

        ProgresUser::create([
            'user_id'       => auth()->id() ?? 1,
            'materi_id'     => $kuis->materi_id,
            'kuis_id'       => $kuis->id,
            'nilai'         => $nilai,
            'lulus'         => $lulus,
            'selesai_at'    => now(),
        ]);

        return redirect()->route('kuis.hasil', $kuis)
            ->with('hasil', [
                'nilai'         => $nilai,
                'jawaban_benar' => $jawabanBenar,
                'total_soal'    => $totalSoal,
                'lulus'         => $lulus,
            ]);
    }

    public function hasil(Kuis $kuis) {
        $hasil = session('hasil');
        if (!$hasil) return redirect()->route('kuis.show', $kuis);
        return view('kuis.hasil', compact('kuis', 'hasil'));
    }
}
