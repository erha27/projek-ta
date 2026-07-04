<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mapels = \App\Models\Mapel::orderBy('nama_mapel', 'asc')->paginate(10);
        return view('mapel.index', compact('mapels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mapel,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
        ]);

        \App\Models\Mapel::create($request->only('kode_mapel', 'nama_mapel'));

        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil ditambahkan!');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mapel = \App\Models\Mapel::findOrFail($id);
        
        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mapel,kode_mapel,'.$mapel->id_mapel.',id_mapel',
            'nama_mapel' => 'required|string|max:100',
        ]);

        $mapel->update($request->only('kode_mapel', 'nama_mapel'));

        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mapel = \App\Models\Mapel::findOrFail($id);
        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Data Mata Pelajaran berhasil dihapus!');
    }
}
