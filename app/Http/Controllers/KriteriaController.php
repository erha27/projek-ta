<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriterias = Kriteria::orderBy('id_kriteria', 'asc')->paginate(10);
        return view('spk.kriteria.index', compact('kriterias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'jenis_target' => 'required|in:Core,Secondary',
            'nilai_target' => 'required|integer|min:1|max:5',
            'aspek' => 'required|in:Pedagogik,Profesional,Sosial',
        ]);

        Kriteria::create($request->all());

        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        $request->validate([
            'nama_kriteria' => 'required|string|max:255',
            'jenis_target' => 'required|in:Core,Secondary',
            'nilai_target' => 'required|integer|min:1|max:5',
            'aspek' => 'required|in:Pedagogik,Profesional,Sosial',
        ]);

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil dihapus!');
    }
}
