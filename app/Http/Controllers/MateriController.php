<?php
namespace App\Http\Controllers;

use App\Models\Materi;

class MateriController extends Controller {
    public function index() {
        $materis = Materi::with('kuis')->get();
        return view('materi.index', compact('materis'));
    }

    public function show(Materi $materi) {
        $kuis = $materi->kuis;
        return view('materi.show', compact('materi', 'kuis'));
    }
}
