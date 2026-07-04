<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        $stats = [];
        
        if ($role === 'staf_tu' || $role === 'kepala_sekolah') {
            $stats['total_guru'] = \App\Models\Guru::count();
            $stats['total_mapel'] = \App\Models\Mapel::count();
            $stats['total_kriteria'] = \App\Models\Kriteria::count();
            $stats['total_kelas'] = \App\Models\Kelas::count();
        } elseif ($role === 'guru') {
            $guru = \App\Models\Guru::where('id_user', auth()->user()->id_user)->first();
            if ($guru) {
                $stats['jadwal_count'] = \App\Models\JadwalMengajar::where('id_guru', $guru->id_guru)->count();
            } else {
                $stats['jadwal_count'] = 0;
            }
        }
        
        return view('dashboard', compact('role', 'stats'));
    }
}
