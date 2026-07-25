<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoriController extends Controller
{
    public function index()
    {
        // Ambil data unik periode ajaran dan tanggal hitung
        $historis = \App\Models\Histori::select('periode_ajaran', 'tanggal_hitung')
            ->distinct()
            ->orderBy('tanggal_hitung', 'desc')
            ->get();
            
        return view('spk.histori.index', compact('historis'));
    }
    
    public function show(\Illuminate\Http\Request $request)
    {
        $periode = $request->query('periode');
        $selectedMapel = $request->query('mapel');
        
        if (!$periode) {
            abort(404);
        }
        
        $historisQuery = \App\Models\Histori::with(['hasil_perangkingan.guru'])
            ->where('periode_ajaran', $periode);
            
        $historis = $historisQuery->get();
            
        if ($historis->isEmpty()) {
            abort(404);
        }
        
        $tanggal_hitung = $historis->first()->tanggal_hitung;
        
        // Ambil semua mapel unik untuk dropdown
        $mapels = [];
        foreach ($historis as $h) {
            $hasil = $h->hasil_perangkingan;
            if ($hasil && !in_array($hasil->mata_pelajaran, $mapels)) {
                $mapels[] = $hasil->mata_pelajaran;
            }
        }
        sort($mapels);
        
        // Kelompokkan berdasarkan mata pelajaran HANYA JIKA dipilih
        $hasilPerMapel = [];
        if ($selectedMapel && in_array($selectedMapel, $mapels)) {
            foreach ($historis as $h) {
                $hasil = $h->hasil_perangkingan;
                if (!$hasil->guru) continue; // Skip jika guru sudah terhapus permanen dari database dan relation menjadi null
                
                $mapel = $hasil->mata_pelajaran;
                
                if ($mapel === $selectedMapel) {
                    // Format object agar mirip dengan struktur SpkProfileMatchingService
                    $hasilPerMapel[$mapel][] = (object)[
                        'guru' => $hasil->guru,
                        'total_akhir' => $hasil->nilai_akhir,
                        'peringkat' => $hasil->peringkat,
                        'cf' => $hasil->nilai_cf,
                        'sf' => $hasil->nilai_sf,
                        'pedagogik' => $hasil->nilai_pedagogik,
                        'profesional' => $hasil->nilai_profesional,
                        'sosial' => $hasil->nilai_sosial
                    ];
                }
            }
            
            // Urutkan ulang setiap mapel berdasarkan total_akhir secara dinamis
            foreach ($hasilPerMapel as $mapel => &$hasilGroup) {
                usort($hasilGroup, function($a, $b) {
                    return $b->total_akhir <=> $a->total_akhir;
                });
            }
        }
        
        return view('spk.histori.show', compact('hasilPerMapel', 'periode', 'tanggal_hitung', 'mapels', 'selectedMapel'));
    }

    public function destroy(\Illuminate\Http\Request $request)
    {
        $periode = $request->query('periode');
        
        if (!$periode) {
            return redirect()->back()->with('error', 'Periode ajaran tidak valid.');
        }

        // Ambil semua id_hasil untuk periode ini
        $idHasils = \App\Models\Histori::where('periode_ajaran', $periode)->pluck('id_hasil');

        if ($idHasils->isEmpty()) {
            return redirect()->back()->with('error', 'Data histori tidak ditemukan.');
        }

        // Menghapus data di hasil_perangkingan akan memicu cascade delete di tabel histori
        \App\Models\HasilPerangkingan::whereIn('id_hasil', $idHasils)->delete();

        return redirect()->route('histori.index')->with('success', "Histori periode $periode berhasil dihapus secara permanen.");
    }
}
