<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kuis;
use App\Models\Materi;
use Illuminate\Http\Request;

class AdminKuisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kuis = Kuis::with('materi')->withCount('soals')->get();
        return view('admin.kuis.index', compact('kuis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materis = Materi::all();
        return view('admin.kuis.create', compact('materis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $request->validate([
        'materi_id'    => 'required|exists:materis,id',
            'judul'        => 'required|string|max:255',
            'durasi_menit' => 'required|integer|min:1',
            'nilai_lulus'  => 'required|integer|min:0|max:100',
        ]);

        Kuis::create($request->only('materi_id','judul','durasi_menit','nilai_lulus'));
        return redirect()->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil ditambahkan!');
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
        public function edit(Kuis $kuis)
    {
        $materis = Materi::all();
        return view('admin.kuis.edit', compact('kuis', 'materis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kuis $kuis) {
        $request->validate([
            'materi_id'    => 'required|exists:materis,id',
            'judul'        => 'required|string|max:255',
            'durasi_menit' => 'required|integer|min:1',
            'nilai_lulus'  => 'required|integer|min:0|max:100',
        ]);

        $kuis->update($request->only('materi_id','judul','durasi_menit','nilai_lulus'));
        return redirect()->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kuis $kuis) {
        $kuis->delete();
        return redirect()->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil dihapus!');
    }
}
