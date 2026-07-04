<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\JadwalMengajar;
use Carbon\Carbon;

class DataSekolahSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Membuat data dummy Mapel...');
        $mapels = [
            'MAT' => 'Matematika',
            'ING' => 'Bahasa Inggris',
            'IND' => 'Bahasa Indonesia',
            'IPA' => 'IPA',
            'IPS' => 'IPS',
            'PJK' => 'PJOK'
        ];

        foreach ($mapels as $kode => $nama) {
            Mapel::firstOrCreate(['kode_mapel' => $kode], ['nama_mapel' => $nama]);
        }

        $this->command->info('Membuat data dummy Kelas...');
        $kelases = [
            '7' => ['7A', '7B'],
            '8' => ['8A', '8B'],
            '9' => ['9A', '9B']
        ];
        foreach ($kelases as $tingkat => $namaKelasList) {
            foreach ($namaKelasList as $namaKelas) {
                Kelas::firstOrCreate(['nama_kelas' => $namaKelas], ['tingkat_kelas' => $tingkat]);
            }
        }

        $this->command->info('Membuat data dummy Jadwal Mengajar...');
        $haris = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jams = [
            ['07:00', '08:30'],
            ['08:30', '10:00'],
            ['10:15', '11:45'],
            ['12:30', '14:00']
        ];

        $allGuru = Guru::all();
        $allMapel = Mapel::all();
        $allKelas = Kelas::all();

        if ($allGuru->count() > 0 && $allMapel->count() > 0 && $allKelas->count() > 0) {
            // Kita buat 20 jadwal acak tanpa bentrok
            $jadwalCount = 0;
            $maxAttempts = 50;
            
            for ($i = 0; $i < $maxAttempts && $jadwalCount < 20; $i++) {
                $guru = $allGuru->random();
                // Mapel should ideally match the Guru's mapel, wait, Guru has mata_pelajaran string.
                // But Mapel model is used in Jadwal. We find Mapel that matches Guru's mapel string.
                $mapel = $allMapel->where('nama_mapel', $guru->mata_pelajaran)->first();
                
                if (!$mapel) {
                    $mapel = $allMapel->random();
                }

                $kelas = $allKelas->random();
                $hari = $haris[array_rand($haris)];
                $jam = $jams[array_rand($jams)];
                $jam_mulai = $jam[0];
                $jam_selesai = $jam[1];

                // Check conflict
                $conflict = JadwalMengajar::where('hari', $hari)
                    ->where(function ($query) use ($jam_mulai, $jam_selesai) {
                        $query->where('jam_mulai', '<', $jam_selesai)
                              ->where('jam_selesai', '>', $jam_mulai);
                    })
                    ->where(function ($query) use ($guru, $kelas) {
                        $query->where('id_guru', $guru->id_guru)
                              ->orWhere('id_kelas', $kelas->id_kelas);
                    })->exists();

                if (!$conflict) {
                    JadwalMengajar::create([
                        'id_guru' => $guru->id_guru,
                        'id_mapel' => $mapel->id_mapel,
                        'id_kelas' => $kelas->id_kelas,
                        'hari' => $hari,
                        'jam_mulai' => $jam_mulai,
                        'jam_selesai' => $jam_selesai
                    ]);
                    $jadwalCount++;
                }
            }
            $this->command->info("Berhasil membuat {$jadwalCount} jadwal mengajar!");
        } else {
            $this->command->error("Data Guru, Mapel, atau Kelas belum ada! Silakan jalankan seeder yang lain dulu.");
        }
    }
}
