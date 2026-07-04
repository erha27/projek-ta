<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPerangkingan extends Model
{
    protected $table = 'hasil_perangkingan';
    protected $primaryKey = 'id_hasil';
    protected $fillable = [
        'id_guru',
        'mata_pelajaran',
        'nilai_cf',
        'nilai_sf',
        'nilai_pedagogik',
        'nilai_profesional',
        'nilai_sosial',
        'nilai_akhir',
        'peringkat',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function histori()
    {
        return $this->hasMany(Histori::class, 'id_hasil', 'id_hasil');
    }
}
