<?php
namespace App\Http\Controllers;

use App\Models\ProgresUser;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller {
    public function index() {

        $riwayat = ProgresUser::where('user_id', Auth::id())
            ->with(['materi', 'kuis'])
            ->orderBy('created_at', 'desc')
            ->get();

        $rataRata   = round($riwayat->avg('nilai') ?? 0, 1);
        $totalLulus = $riwayat->where('lulus', true)->count();
        $totalKuis  = $riwayat->count();

        return view('progress.index', compact('riwayat', 'rataRata', 'totalLulus', 'totalKuis'));
    }
}
