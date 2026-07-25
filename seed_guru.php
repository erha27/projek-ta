<?php

use App\Models\User;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kriteria;
use App\Models\NilaiAktual;
use App\Models\JadwalMengajar;
use App\Models\HasilPerangkingan;
use App\Models\Histori;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Faker\Factory as Faker;

$faker = Faker::create('id_ID');

// Hapus only guru users, ignore constraints momentarily
Schema::disableForeignKeyConstraints();
HasilPerangkingan::truncate();
Histori::truncate();
JadwalMengajar::truncate();
NilaiAktual::truncate();
Guru::truncate();
DB::table('users')->where('role', 'guru')->delete();
Schema::enableForeignKeyConstraints();

DB::transaction(function() use ($faker) {
    $mapels = Mapel::all();
    $kriterias = Kriteria::all();
    
    $count = 0;

    foreach($mapels as $mapel) {
        for($i = 1; $i <= 3; $i++) {
            $username = 'guru_mapel' . $mapel->id_mapel . '_' . $i;
            
            // Create user
            $user = User::create([
                'username' => $username,
                'password' => Hash::make('password123'),
                'role' => 'guru'
            ]);

            // Create guru
            $guru = Guru::create([
                'id_user' => $user->id_user,
                'nama_guru' => $faker->name,
                'nip' => $faker->unique()->numerify('19##########01'),
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'no_tlp' => $faker->phoneNumber,
                'mata_pelajaran' => $mapel->nama_mapel,
                'status_pegawai' => $faker->randomElement(['PNS', 'PPPK', 'Honorer'])
            ]);

            // Create nilai aktual (random antara 3 - 5)
            foreach($kriterias as $kriteria) {
                // If secondary factor, maybe give a slightly lower chance of 5, or just random
                NilaiAktual::create([
                    'id_guru' => $guru->id_guru,
                    'id_kriteria' => $kriteria->id_kriteria,
                    'nilai_profil' => rand(3, 5)
                ]);
            }
            
            $count++;
        }
    }
    
    echo "Berhasil membuat $count guru beserta nilai aktualnya untuk seluruh mapel!\n";
});
