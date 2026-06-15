<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Kuis;
use Illuminate\Http\Request;

class AdminSoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $soals = Soal::with('kuis.materi')->get();
        return view('admin.soal.index', compact('soals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kuis = Kuis::with('materi')->get();
        return view('admin.soal.create', compact('kuis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate([
            'kuis_id'       => 'required|exists:kuis,id',
            'pertanyaan'    => 'required|string',
            'jawaban_benar' => 'required|string',
            'poin'          => 'required|integer|min:1',
        ]);

        // Proses pilihan A, B, C, D
        $pilihan = [
            'A' => $request->pilihan_a,
            'B' => $request->pilihan_b,
            'C' => $request->pilihan_c,
            'D' => $request->pilihan_d,
        ];

        Soal::create([
            'kuis_id'       => $request->kuis_id,
            'pertanyaan'    => $request->pertanyaan,
            'pilihan'       => $pilihan,
            'jawaban_benar' => strtoupper($request->jawaban_benar),
            'poin'          => $request->poin,
        ]);

        return redirect()->route('admin.soal.index')
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Soal $soal)
    {
        $kuis = Kuis::with('materi')->get();
        return view('admin.soal.edit', compact('soal', 'kuis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Soal $soal) {
        $request->validate([
            'kuis_id'       => 'required|exists:kuis,id',
            'pertanyaan'    => 'required|string',
            'jawaban_benar' => 'required|string',
            'poin'          => 'required|integer|min:1',
        ]);

        $pilihan = [
            'A' => $request->pilihan_a,
            'B' => $request->pilihan_b,
            'C' => $request->pilihan_c,
            'D' => $request->pilihan_d,
        ];

        $soal->update([
            'kuis_id'       => $request->kuis_id,
            'pertanyaan'    => $request->pertanyaan,
            'pilihan'       => $pilihan,
            'jawaban_benar' => strtoupper($request->jawaban_benar),
            'poin'          => $request->poin,
        ]);

        return redirect()->route('admin.soal.index')
            ->with('success', 'Soal berhasil diupdate!');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Soal $soal) {
        $soal->delete();
        return redirect()->route('admin.soal.index')
            ->with('success', 'Soal berhasil dihapus!');
    }
}
