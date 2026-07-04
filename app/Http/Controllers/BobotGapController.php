<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BobotGap;

class BobotGapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bobots = BobotGap::orderBy('selisih_gap', 'desc')->paginate(15);
        return view('spk.bobot_gap.index', compact('bobots'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'selisih_gap' => 'required|integer|unique:bobot_gap,selisih_gap',
            'bobot_nilai' => 'required|numeric|min:1|max:5',
            'keterangan' => 'nullable|string|max:255',
        ]);

        BobotGap::create($request->all());

        return redirect()->route('bobot_gap.index')->with('success', 'Data Bobot GAP berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bobot = BobotGap::findOrFail($id);
        
        $request->validate([
            'selisih_gap' => 'required|integer|unique:bobot_gap,selisih_gap,'.$bobot->id_gap.',id_gap',
            'bobot_nilai' => 'required|numeric|min:1|max:5',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $bobot->update($request->all());

        return redirect()->route('bobot_gap.index')->with('success', 'Data Bobot GAP berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bobot = BobotGap::findOrFail($id);
        $bobot->delete();

        return redirect()->route('bobot_gap.index')->with('success', 'Data Bobot GAP berhasil dihapus!');
    }
}
