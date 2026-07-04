<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelases = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->paginate(10);
        return view('kelas.index', compact('kelases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tingkat_kelas' => 'required|string|max:10',
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
        ]);

        \App\Models\Kelas::create($request->only('tingkat_kelas', 'nama_kelas'));

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan!');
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
        $kelas = \App\Models\Kelas::findOrFail($id);
        
        $request->validate([
            'tingkat_kelas' => 'required|string|max:10',
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,'.$kelas->id_kelas.',id_kelas',
        ]);

        $kelas->update($request->only('tingkat_kelas', 'nama_kelas'));

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = \App\Models\Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil dihapus!');
    }
}
