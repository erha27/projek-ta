<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\Kriteria;
use App\Models\BobotGap;
use App\Models\HasilPerangkingan;
use App\Models\Histori;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProfileMatchingService
{
    /**
     * Jalankan kalkulasi Profile Matching untuk posisi Mapel tertentu.
     */
    public function calculate($id_mapel, $periode_ajaran = null)
    {
        if (!$periode_ajaran) {
            // Misal default 2026/2027
            $periode_ajaran = date('Y') . '/' . (date('Y') + 1);
        }

        // Ambil guru yang memiliki nilai profil, idealnya difilter berdasarkan kualifikasi mapel,
        // tapi dalam algoritma ini kita asumsikan semua Guru bersaing untuk posisi Mapel ini.
        $gurus = Guru::with('nilai_aktual')->get();
        $kriterias = Kriteria::all();
        $bobotGaps = BobotGap::all();
        
        $hasil = [];
        
        foreach ($gurus as $guru) {
            $nilaiAspek = [
                'Pedagogik'   => ['cf_total' => 0, 'cf_count' => 0, 'sf_total' => 0, 'sf_count' => 0],
                'Profesional' => ['cf_total' => 0, 'cf_count' => 0, 'sf_total' => 0, 'sf_count' => 0],
                'Sosial'      => ['cf_total' => 0, 'cf_count' => 0, 'sf_total' => 0, 'sf_count' => 0],
            ];
            
            // Tahap 1 & 2: Hitung Gap dan Bobot
            foreach ($kriterias as $k) {
                // Ambil nilai aktual yang dimiliki guru untuk kriteria ini
                $aktual = $guru->nilai_aktual->where('id_kriteria', $k->id_kriteria)->first();
                
                // Jika guru belum dinilai, gap dihitung dari 0 (atau dilewati, tapi kita anggap 0)
                $nilai_profil = $aktual ? $aktual->nilai_profil : 0;
                
                $gap = $nilai_profil - $k->nilai_target;
                
                // Cari konversi bobot dari tabel bobot_gap
                $bobot = $bobotGaps->where('selisih_gap', $gap)->first();
                $nilaiBobot = $bobot ? (float) $bobot->bobot_nilai : 1.0; 
                
                // Tahap 3: Kelompokkan berdasarkan Aspek dan Jenis Factor (CF/SF)
                $aspek = $k->aspek;
                if ($k->jenis_target == 'Core') {
                    $nilaiAspek[$aspek]['cf_total'] += $nilaiBobot;
                    $nilaiAspek[$aspek]['cf_count']++;
                } else {
                    $nilaiAspek[$aspek]['sf_total'] += $nilaiBobot;
                    $nilaiAspek[$aspek]['sf_count']++;
                }
            }
            
            // Tahap 4: Hitung Total Nilai Per Aspek (60% CF + 40% SF)
            $totalPedagogik = $this->calculateAspek($nilaiAspek['Pedagogik']);
            $totalProfesional = $this->calculateAspek($nilaiAspek['Profesional']);
            $totalSosial = $this->calculateAspek($nilaiAspek['Sosial']);
            
            // Tahap 5: Hitung Total Nilai Akhir sesuai Persentase (35% A1 + 40% A2 + 25% A3)
            $nilaiAkhir = (0.35 * $totalPedagogik) + (0.40 * $totalProfesional) + (0.25 * $totalSosial);
            
            // Simpan ke array temporary
            $hasil[] = [
                'id_guru' => $guru->id_guru,
                'id_mapel' => $id_mapel,
                'nilai_cf' => $this->calculateAverage($nilaiAspek, 'cf'),
                'nilai_sf' => $this->calculateAverage($nilaiAspek, 'sf'),
                'nilai_akhir' => $nilaiAkhir,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Tahap 6: Urutkan dari nilai tertinggi ke terendah
        usort($hasil, function($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });
        
        // Simpan ke Database
        DB::beginTransaction();
        try {
            // Hapus hasil lama untuk mata pelajaran ini agar tidak double
            HasilPerangkingan::where('id_mapel', $id_mapel)->delete();
            
            foreach ($hasil as $index => &$item) {
                // Tentukan peringkat berdasarkan urutan array yang sudah di-sort
                $item['peringkat'] = $index + 1;
                $saved = HasilPerangkingan::create($item);
                
                // Simpan Riwayat
                Histori::create([
                    'tanggal_hitung' => Carbon::now()->toDateString(),
                    'periode_ajaran' => $periode_ajaran,
                    'id_hasil' => $saved->id_hasil,
                ]);
            }
            DB::commit();
            
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    /**
     * Hitung Nilai Aspek berdasarkan rumus 60% Core + 40% Secondary
     */
    private function calculateAspek($aspekData) {
        $avgCf = $aspekData['cf_count'] > 0 ? ($aspekData['cf_total'] / $aspekData['cf_count']) : 0;
        $avgSf = $aspekData['sf_count'] > 0 ? ($aspekData['sf_total'] / $aspekData['sf_count']) : 0;
        
        return (0.60 * $avgCf) + (0.40 * $avgSf);
    }
    
    /**
     * Hitung rata-rata global CF/SF (untuk ditampilkan di laporan)
     */
    private function calculateAverage($nilaiAspek, $type) {
        $total = 0;
        $count = 0;
        foreach ($nilaiAspek as $aspek) {
            $total += $aspek[$type . '_total'];
            $count += $aspek[$type . '_count'];
        }
        return $count > 0 ? ($total / $count) : 0;
    }
}
