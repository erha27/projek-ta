<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kriteria;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // Pastikan kita punya kriteria
        $kriterias = Kriteria::all();
        if ($kriterias->count() == 0) {
            $this->command->info('Kriteria belum ada! Jalankan KriteriaSeeder terlebih dahulu.');
            return;
        }

        $mapels = ['Matematika', 'Bahasa Inggris', 'Bahasa Indonesia', 'IPA', 'IPS'];
        
        $faker = \Faker\Factory::create('id_ID');

        $this->command->info('Membuat data dummy Guru dan Nilai Aktual...');

        foreach ($mapels as $mapel) {
            // Buat 3-5 guru per mapel
            $jumlahGuru = rand(3, 5);
            
            for ($i = 0; $i < $jumlahGuru; $i++) {
                // 1. Buat User
                $username = strtolower(str_replace(' ', '', $faker->unique()->name));
                $user = User::create([
                    'username' => substr($username, 0, 15) . rand(10,99),
                    'password' => Hash::make('password'),
                    'role' => 'guru'
                ]);

                // 2. Buat Guru
                $guru = Guru::create([
                    'nip' => $faker->unique()->numerify('198#########001'),
                    'nama_guru' => $faker->name,
                    'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                    'no_tlp' => $faker->phoneNumber,
                    'mata_pelajaran' => $mapel,
                    'status_pegawai' => $faker->randomElement(['PNS', 'PPPK', 'Honorer']),
                    'id_user' => $user->id_user
                ]);

                // 3. Buat Nilai Aktual
                foreach ($kriterias as $k) {
                    // Random nilai 2 sampai 5, agar hasilnya variatif
                    $nilai = rand(2, 5);
                    DB::table('nilai_aktual')->insert([
                        'id_guru' => $guru->id_guru,
                        'id_kriteria' => $k->id_kriteria,
                        'nilai_profil' => $nilai,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('Data dummy berhasil di-generate!');
    }
}
