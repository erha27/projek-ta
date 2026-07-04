<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $gurus = Guru::with('user')->paginate(10);
        $totalKriteria = Kriteria::count();
        
        // Cek status penilaian tiap guru
        foreach ($gurus as $guru) {
            $nilaiCount = DB::table('nilai_aktual')->where('id_guru', $guru->id_guru)->count();
            $guru->status_penilaian = ($nilaiCount == $totalKriteria && $totalKriteria > 0) ? 'Lengkap' : 'Belum Lengkap';
        }

        return view('spk.penilaian.index', compact('gurus'));
    }

    public function edit($id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        $kriterias = Kriteria::orderBy('aspek')->orderBy('id_kriteria')->get();
        
        $nilaiAktual = DB::table('nilai_aktual')
            ->where('id_guru', $id)
            ->pluck('nilai_profil', 'id_kriteria')
            ->toArray();

        return view('spk.penilaian.edit', compact('guru', 'kriterias', 'nilaiAktual'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $kriterias = Kriteria::all();
        
        $rules = [];
        foreach ($kriterias as $k) {
            $rules['kriteria_'.$k->id_kriteria] = 'required|integer|min:1|max:5';
        }
        $request->validate($rules);

        foreach ($kriterias as $k) {
            $nilai = $request->input('kriteria_'.$k->id_kriteria);
            
            DB::table('nilai_aktual')->updateOrInsert(
                ['id_guru' => $id, 'id_kriteria' => $k->id_kriteria],
                ['nilai_profil' => $nilai, 'updated_at' => now()]
            );
        }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian aktual berhasil disimpan!');
    }
}
