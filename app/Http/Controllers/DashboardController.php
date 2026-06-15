<?php
namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index() {
        $materis     = Materi::with('kuis')->get();  // ← tambah with('kuis')
        $rekomendasi = $materis->first();
        return view('dashboard.index', compact('materis', 'rekomendasi'));
    }
}
