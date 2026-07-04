<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SpkProfileMatchingService;

class PerangkinganController extends Controller
{
    protected $spkService;

    public function __construct(SpkProfileMatchingService $spkService)
    {
        $this->spkService = $spkService;
    }

    public function index(Request $request)
    {
        $selectedMapel = $request->query('mapel');

        // Ambil semua mapel unik dari tabel guru untuk dropdown
        $mapels = \Illuminate\Support\Facades\DB::table('guru')
                    ->select('mata_pelajaran')
                    ->whereNotNull('mata_pelajaran')
                    ->where('mata_pelajaran', '!=', '')
                    ->distinct()
                    ->pluck('mata_pelajaran');
                    
        $hasilPerMapel = [];

        // Hanya lakukan kalkulasi jika mapel sudah dipilih
        if ($selectedMapel && $mapels->contains($selectedMapel)) {
            $hasil = $this->spkService->calculate($selectedMapel);
            if (count($hasil) > 0) {
                $hasilPerMapel[$selectedMapel] = $hasil;
            }
        }

        return view('spk.perangkingan.index', compact('hasilPerMapel', 'mapels', 'selectedMapel'));
    }
    
    public function simpanHistori(Request $request)
    {
        $request->validate([
            'periode_ajaran' => 'required|string|max:20'
        ]);

        $periode = $request->periode_ajaran;
        
        // Cek apakah periode sudah ada di histori
        if (\App\Models\Histori::where('periode_ajaran', $periode)->exists()) {
            return redirect()->back()->with('error', 'Gagal menyimpan! Histori untuk periode ajaran tersebut sudah ada.');
        }

        $mapels = \Illuminate\Support\Facades\DB::table('guru')
                    ->select('mata_pelajaran')
                    ->whereNotNull('mata_pelajaran')
                    ->where('mata_pelajaran', '!=', '')
                    ->distinct()
                    ->pluck('mata_pelajaran');

        $tanggal_hitung = now()->format('Y-m-d');
        $hasData = false;

        foreach ($mapels as $mapel) {
            $hasil = $this->spkService->calculate($mapel);
            
            foreach ($hasil as $index => $h) {
                $hasData = true;
                
                // Hitung rata-rata CF dan SF dari semua aspek jika ada
                $totalCf = 0;
                $totalSf = 0;
                $countAspek = 0;
                
                if (isset($h['perhitungan_aspek'])) {
                    foreach ($h['perhitungan_aspek'] as $aspek) {
                        $totalCf += $aspek['ncf'] ?? 0;
                        $totalSf += $aspek['nsf'] ?? 0;
                        $countAspek++;
                    }
                }
                
                $rataCf = $countAspek > 0 ? $totalCf / $countAspek : 0;
                $rataSf = $countAspek > 0 ? $totalSf / $countAspek : 0;

                // Simpan ke hasil_perangkingan
                $hasilRecord = \App\Models\HasilPerangkingan::create([
                    'id_guru' => $h['guru']->id_guru,
                    'mata_pelajaran' => $mapel,
                    'nilai_cf' => $rataCf,
                    'nilai_sf' => $rataSf,
                    'nilai_pedagogik' => $h['perhitungan_aspek']['Pedagogik']['nilai_aspek'] ?? null,
                    'nilai_profesional' => $h['perhitungan_aspek']['Profesional']['nilai_aspek'] ?? null,
                    'nilai_sosial' => $h['perhitungan_aspek']['Sosial']['nilai_aspek'] ?? null,
                    'nilai_akhir' => $h['nilai_akhir'],
                    'peringkat' => $index + 1,
                ]);
                
                // Simpan ke histori
                \App\Models\Histori::create([
                    'tanggal_hitung' => $tanggal_hitung,
                    'periode_ajaran' => $periode,
                    'id_hasil' => $hasilRecord->id_hasil
                ]);
            }
        }

        if (!$hasData) {
            return redirect()->back()->with('error', 'Tidak ada hasil SPK yang bisa disimpan. Pastikan Anda telah melakukan penilaian.');
        }

        return redirect()->route('histori.index')->with('success', 'Hasil perangkingan berhasil disimpan sebagai histori.');
    }
    
    public function reset()
    {
        \App\Models\NilaiAktual::truncate();
        return redirect()->back()->with('success', 'Berhasil melakukan reset. Semua Nilai Aktual telah dikosongkan.');
    }
}
