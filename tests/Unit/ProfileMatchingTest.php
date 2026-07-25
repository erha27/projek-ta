<?php

namespace Tests\Unit;

use Tests\TestCase; 
use App\Services\SpkProfileMatchingService;
use App\Models\Kriteria;
use App\Models\BobotGap;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class ProfileMatchingTest extends TestCase
{
    use RefreshDatabase; 

    public function test_eksekusi_fungsi_calculate_berhasil_menghitung_dan_mengurutkan_ranking()
    {
        // 0. BUAT DATA AKUN USER TIRUAN (Sesuai kolom SQL aslimu)
        User::unguard();
        $user1 = User::create([
            'username' => 'guru_a_test', 
            'password' => bcrypt('123'),
            'role'     => 'guru'
        ]);
        
        $user2 = User::create([
            'username' => 'guru_b_test', 
            'password' => bcrypt('123'),
            'role'     => 'guru'
        ]);
        User::reguard();

        // 1. PERSIAPAN DATA KRITERIA & BOBOT GAP TIRUAN
        Kriteria::unguard();
        $kriteria = Kriteria::create([
            'nama_kriteria' => 'Kriteria Tes Pedagogik',
            'aspek'         => 'Pedagogik',
            'jenis_target'  => 'Core',
            'nilai_target'  => 4
        ]);
        Kriteria::reguard();

        BobotGap::insert([
            ['selisih_gap' => 1, 'bobot_nilai' => 4.5],
            ['selisih_gap' => 0, 'bobot_nilai' => 5.0]
        ]);

        // 2. BUAT DATA GURU TIRUAN (Sesuai kolom SQL aslimu)
        Guru::unguard();
        $guru1 = Guru::create([
            'id_user'        => $user1->id_user ?? $user1->id, 
            'nip'            => '123456001', 
            'nama_guru'      => 'Guru A', 
            'jenis_kelamin'  => 'L', 
            'mata_pelajaran' => 'Matematika'
        ]);

        $guru2 = Guru::create([
            'id_user'        => $user2->id_user ?? $user2->id,
            'nip'            => '123456002', 
            'nama_guru'      => 'Guru B', 
            'jenis_kelamin'  => 'P', 
            'mata_pelajaran' => 'Matematika'
        ]);
        Guru::reguard();

        // 3. INPUT NILAI AKTUAL KE TABEL RELASI (Sesuai ID kustom)
        DB::table('nilai_aktual')->insert([
            'id_guru'      => $guru1->id_guru ?? $guru1->id, 
            'id_kriteria'  => $kriteria->id_kriteria ?? $kriteria->id, 
            'nilai_profil' => 5
        ]);
        
        DB::table('nilai_aktual')->insert([
            'id_guru'      => $guru2->id_guru ?? $guru2->id, 
            'id_kriteria'  => $kriteria->id_kriteria ?? $kriteria->id, 
            'nilai_profil' => 4
        ]);

        // 4. EKSEKUSI FUNGSI CALCULATE (ACT)
        $service = new SpkProfileMatchingService();
        $hasil = $service->calculate('Matematika');

        // 5. VALIDASI HASIL (ASSERT)
        $this->assertCount(2, $hasil);

        // Guru B (Gap 0 = 5.0) harus ranking 1 (index 0)
        // Guru A (Gap 1 = 4.5) harus ranking 2 (index 1)
        $this->assertEquals('Guru B', $hasil[0]['guru']->nama_guru);
        $this->assertEquals('Guru A', $hasil[1]['guru']->nama_guru);

        $this->assertIsNumeric($hasil[0]['nilai_akhir']);
    }
}