<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BobotGap;

class BobotGapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gaps = [
            ['selisih_gap' => 0, 'bobot_nilai' => 5.0, 'keterangan' => 'Tidak ada selisih (Kompetensi Sesuai)'],
            ['selisih_gap' => 1, 'bobot_nilai' => 4.5, 'keterangan' => 'Kompetensi individu kelebihan 1 tingkat'],
            ['selisih_gap' => -1, 'bobot_nilai' => 4.0, 'keterangan' => 'Kompetensi individu kekurangan 1 tingkat'],
            ['selisih_gap' => 2, 'bobot_nilai' => 3.5, 'keterangan' => 'Kompetensi individu kelebihan 2 tingkat'],
            ['selisih_gap' => -2, 'bobot_nilai' => 3.0, 'keterangan' => 'Kompetensi individu kekurangan 2 tingkat'],
            ['selisih_gap' => 3, 'bobot_nilai' => 2.5, 'keterangan' => 'Kompetensi individu kelebihan 3 tingkat'],
            ['selisih_gap' => -3, 'bobot_nilai' => 2.0, 'keterangan' => 'Kompetensi individu kekurangan 3 tingkat'],
            ['selisih_gap' => 4, 'bobot_nilai' => 1.5, 'keterangan' => 'Kompetensi individu kelebihan 4 tingkat'],
            ['selisih_gap' => -4, 'bobot_nilai' => 1.0, 'keterangan' => 'Kompetensi individu kekurangan 4 tingkat'],
        ];

        foreach ($gaps as $gap) {
            BobotGap::create($gap);
        }
    }
}
