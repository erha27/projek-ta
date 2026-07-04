<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Histori extends Model
{
    protected $table = 'histori';
    protected $primaryKey = 'id_histori';
    protected $guarded = [];

    public function hasil_perangkingan()
    {
        return $this->belongsTo(HasilPerangkingan::class, 'id_hasil', 'id_hasil');
    }
}
