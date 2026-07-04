<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\Kriteria;
use App\Models\BobotGap;
use Illuminate\Support\Facades\DB;

class SpkProfileMatchingService
{
    /**
     * Menjalankan kalkulasi Profile Matching untuk guru pada mata pelajaran tertentu.
     */
    public function calculate($nama_mapel = null)
    {
        // 1. Ambil Data Kriteria
        $kriterias = Kriteria::all()->keyBy('id_kriteria');
        $kriteriaByAspek = $kriterias->groupBy('aspek');

        // 2. Ambil Bobot GAP
        $bobotGaps = BobotGap::pluck('bobot_nilai', 'selisih_gap')->toArray();

        // 3. Ambil Guru yang sudah memiliki nilai aktual lengkap
        $totalKriteria = $kriterias->count();
        if ($totalKriteria == 0) return []; // Belum ada kriteria

        $query = Guru::with('user');
        if ($nama_mapel) {
            $query->where('mata_pelajaran', $nama_mapel);
        }
        $gurus = $query->get();
        
        $hasilAkhir = [];

        foreach ($gurus as $guru) {
            $nilaiAktual = DB::table('nilai_aktual')
                ->where('id_guru', $guru->id_guru)
                ->pluck('nilai_profil', 'id_kriteria')
                ->toArray();
            
            // Skip jika nilai belum lengkap
            if (count($nilaiAktual) < $totalKriteria) continue;

            $perhitunganAspek = [];
            $totalNilaiAkhir = 0;

            // Bobot per aspek berdasarkan user
            // Pedagogik: 35%, Profesional: 40%, Sosial: 25%
            $bobotAspek = [
                'Pedagogik' => 0.35,
                'Profesional' => 0.40,
                'Sosial' => 0.25,
            ];

            foreach (['Pedagogik', 'Profesional', 'Sosial'] as $aspek) {
                if (!isset($kriteriaByAspek[$aspek])) continue;

                $totalCF = 0;
                $countCF = 0;
                $totalSF = 0;
                $countSF = 0;

                $detailGap = [];

                foreach ($kriteriaByAspek[$aspek] as $kriteria) {
                    $nAktual = $nilaiAktual[$kriteria->id_kriteria];
                    $nTarget = $kriteria->nilai_target;
                    
                    // Hitung Gap
                    $gap = $nAktual - $nTarget;
                    
                    // Konversi Bobot Gap
                    // Jika gap tidak ada di database, default 0
                    $bobotNilaiGap = isset($bobotGaps[$gap]) ? $bobotGaps[$gap] : 0;

                    $detailGap[$kriteria->id_kriteria] = [
                        'nama' => $kriteria->nama_kriteria,
                        'aktual' => $nAktual,
                        'target' => $nTarget,
                        'gap' => $gap,
                        'bobot_gap' => $bobotNilaiGap,
                        'jenis' => $kriteria->jenis_target
                    ];

                    if ($kriteria->jenis_target == 'Core') {
                        $totalCF += $bobotNilaiGap;
                        $countCF++;
                    } else {
                        $totalSF += $bobotNilaiGap;
                        $countSF++;
                    }
                }

                // Hitung Rata-rata CF dan SF
                $ncf = ($countCF > 0) ? ($totalCF / $countCF) : 0;
                $nsf = ($countSF > 0) ? ($totalSF / $countSF) : 0;

                // Hitung Total Nilai Aspek (60% NCF + 40% NSF)
                // Jika tidak ada CF atau SF, sesuaikan persentase (opsional, tapi asumsikan ada keduanya)
                $nilaiAspek = (0.6 * $ncf) + (0.4 * $nsf);

                $perhitunganAspek[$aspek] = [
                    'ncf' => $ncf,
                    'nsf' => $nsf,
                    'nilai_aspek' => $nilaiAspek,
                    'detail' => $detailGap
                ];

                $totalNilaiAkhir += ($nilaiAspek * $bobotAspek[$aspek]);
            }

            $hasilAkhir[] = [
                'guru' => $guru,
                'perhitungan_aspek' => $perhitunganAspek,
                'nilai_akhir' => round($totalNilaiAkhir, 4)
            ];
        }

        // Urutkan berdasarkan nilai akhir tertinggi
        usort($hasilAkhir, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        return $hasilAkhir;
    }
}
