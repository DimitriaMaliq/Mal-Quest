<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;

class AdminMateriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materis = Materi::withCount('kuis')->get();
        return view('admin.materi.index', compact('materis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.materi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nama'  => 'required|string|max:255',
        'ikon'  => 'required|string',
        'warna' => 'required|string',
    ]);

    Materi::create($request->only('nama','ikon','warna','deskripsi','konten'));
    return redirect()->route('admin.materi.index')
        ->with('success', 'Materi berhasil ditambahkan!');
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
    public function edit(Materi $materi)
    {
         return view('admin.materi.edit', compact('materi'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Materi $materi)
{
    $request->validate([
        'nama'  => 'required|string|max:255',
        'ikon'  => 'required|string',
        'warna' => 'required|string',
    ]);

    $materi->update($request->only('nama','ikon','warna','deskripsi','konten'));
    return redirect()->route('admin.materi.index')
        ->with('success', 'Materi berhasil diupdate!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materi $materi)
    {
           $materi->delete();
        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus!');
    }
}
