<?php
$models = [
    'Guru' => ['table' => 'guru', 'pk' => 'id_guru'],
    'Kriteria' => ['table' => 'kriteria', 'pk' => 'id_kriteria'],
    'Mapel' => ['table' => 'mapel', 'pk' => 'id_mapel'],
    'Kelas' => ['table' => 'kelas', 'pk' => 'id_kelas'],
    'JadwalMengajar' => ['table' => 'jadwal_mengajar', 'pk' => 'id_jadwal'],
    'BobotGap' => ['table' => 'bobot_gap', 'pk' => 'id_gap'],
    'NilaiAktual' => ['table' => 'nilai_aktual', 'pk' => 'id_nilai'],
    'HasilPerangkingan' => ['table' => 'hasil_perangkingan', 'pk' => 'id_hasil'],
    'Histori' => ['table' => 'histori', 'pk' => 'id_histori'],
];

foreach ($models as $model => $props) {
    $file = __DIR__ . '/app/Models/' . $model . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (strpos($content, '$table') === false) {
            $insert = "{\n    protected \$table = '{$props['table']}';\n    protected \$primaryKey = '{$props['pk']}';\n    protected \$guarded = [];";
            $content = preg_replace('/\{/', $insert, $content, 1);
            file_put_contents($file, $content);
            echo "Updated \$model\n";
        }
    }
}
