<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kriterias = [
            ['nama_kriteria' => 'Pengelolaan Kelas', 'jenis_target' => 'Core', 'nilai_target' => 4, 'aspek' => 'Pedagogik'],
            ['nama_kriteria' => 'Perangkat Pembelajaran', 'jenis_target' => 'Secondary', 'nilai_target' => 3, 'aspek' => 'Pedagogik'],
            ['nama_kriteria' => 'Media & Teknologi', 'jenis_target' => 'Core', 'nilai_target' => 4, 'aspek' => 'Pedagogik'],
            ['nama_kriteria' => 'Linieritas Pendidikan', 'jenis_target' => 'Core', 'nilai_target' => 5, 'aspek' => 'Profesional'],
            ['nama_kriteria' => 'Penguasaan Materi', 'jenis_target' => 'Core', 'nilai_target' => 4, 'aspek' => 'Profesional'],
            ['nama_kriteria' => 'Masa Kerja', 'jenis_target' => 'Secondary', 'nilai_target' => 3, 'aspek' => 'Profesional'],
            ['nama_kriteria' => 'Kedisiplinan/Kehadiran', 'jenis_target' => 'Core', 'nilai_target' => 4, 'aspek' => 'Sosial'],
            ['nama_kriteria' => 'Komunikasi/Kerja Sama', 'jenis_target' => 'Secondary', 'nilai_target' => 3, 'aspek' => 'Sosial'],
        ];

        foreach ($kriterias as $kriteria) {
            Kriteria::create($kriteria);
        }
    }
}
