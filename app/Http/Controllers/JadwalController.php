<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function sekolah()
    {
        $jadwals = \App\Models\JadwalMengajar::with(['guru', 'mapel', 'kelas'])->orderBy('jam_mulai', 'asc')->get();
        $kelases = \App\Models\Kelas::orderByRaw('CAST(tingkat_kelas AS UNSIGNED) ASC')->orderBy('nama_kelas', 'asc')->get();
        $haris = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        $jadwalMatrix = [];
        foreach ($jadwals as $j) {
            $jadwalMatrix[$j->id_kelas][$j->hari][] = $j;
        }
        
        return view('jadwal.sekolah', compact('kelases', 'haris', 'jadwalMatrix'));
    }

    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'kepala_sekolah') {
            $jadwals = \App\Models\JadwalMengajar::with(['guru', 'mapel', 'kelas'])->orderBy('jam_mulai', 'asc')->get();
            $kelases = \App\Models\Kelas::orderByRaw('CAST(tingkat_kelas AS UNSIGNED) ASC')->orderBy('nama_kelas', 'asc')->get();
            $haris = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            
            $jadwalMatrix = [];
            foreach ($jadwals as $j) {
                $jadwalMatrix[$j->id_kelas][$j->hari][] = $j;
            }
            
            return view('jadwal.sekolah', compact('kelases', 'haris', 'jadwalMatrix'));
        }

        if ($role === 'guru') {
            $guru = \App\Models\Guru::where('id_user', auth()->user()->id_user)->first();
            if (!$guru) {
                return back()->with('error', 'Data guru Anda belum terdaftar lengkap di sistem.');
            }
            
            $jadwals = \App\Models\JadwalMengajar::with(['mapel', 'kelas'])
                ->where('id_guru', $guru->id_guru)
                ->orderBy('hari', 'asc')
                ->orderBy('jam_mulai', 'asc')
                ->get();
                
            $haris = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            
            $jadwalMatrix = [];
            foreach ($jadwals as $j) {
                $jadwalMatrix[$j->hari][] = $j;
            }
            
            return view('jadwal.guru', compact('guru', 'haris', 'jadwalMatrix'));
        }

        $jadwals = \App\Models\JadwalMengajar::with(['guru', 'mapel', 'kelas'])->orderBy('hari', 'asc')->paginate(10);
        $gurus = \App\Models\Guru::orderBy('nama_guru', 'asc')->get();
        $mapels = \App\Models\Mapel::orderBy('nama_mapel', 'asc')->get();
        $kelases = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        
        return view('jadwal.index', compact('jadwals', 'gurus', 'mapels', 'kelases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_mapel' => 'required|exists:mapel,id_mapel',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.'
        ]);

        // Cek kesesuaian Mapel Guru
        $guru = \App\Models\Guru::find($request->id_guru);
        $mapel = \App\Models\Mapel::find($request->id_mapel);
        
        if ($guru && $mapel && $guru->mata_pelajaran !== $mapel->nama_mapel) {
            return redirect()->back()->withInput()->with('error', "Gagal! Guru {$guru->nama_guru} terdaftar untuk mengajar mapel {$guru->mata_pelajaran}, bukan {$mapel->nama_mapel}.");
        }

        // Cek Bentrok Jadwal
        $conflict = \App\Models\JadwalMengajar::where('hari', $request->hari)
            ->where(function ($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })
            ->where(function ($query) use ($request) {
                $query->where('id_guru', $request->id_guru)
                      ->orWhere('id_kelas', $request->id_kelas);
            })->exists();

        if ($conflict) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan! Jadwal bentrok untuk Guru atau Kelas tersebut di hari dan jam yang sama.');
        }

        \App\Models\JadwalMengajar::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jadwal = \App\Models\JadwalMengajar::findOrFail($id);
        
        $request->validate([
            'id_guru' => 'required|exists:guru,id_guru',
            'id_mapel' => 'required|exists:mapel,id_mapel',
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.'
        ]);

        // Cek kesesuaian Mapel Guru
        $guru = \App\Models\Guru::find($request->id_guru);
        $mapel = \App\Models\Mapel::find($request->id_mapel);
        
        if ($guru && $mapel && $guru->mata_pelajaran !== $mapel->nama_mapel) {
            return redirect()->back()->withInput()->with('error', "Gagal memperbarui! Guru {$guru->nama_guru} terdaftar untuk mengajar mapel {$guru->mata_pelajaran}, bukan {$mapel->nama_mapel}.");
        }

        // Cek Bentrok Jadwal
        $conflict = \App\Models\JadwalMengajar::where('hari', $request->hari)
            ->where('id_jadwal', '!=', $id)
            ->where(function ($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })
            ->where(function ($query) use ($request) {
                $query->where('id_guru', $request->id_guru)
                      ->orWhere('id_kelas', $request->id_kelas);
            })->exists();

        if ($conflict) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui! Jadwal bentrok untuk Guru atau Kelas tersebut di hari dan jam yang sama.');
        }

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = \App\Models\JadwalMengajar::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function checkConflict(Request $request)
    {
        $id_guru = $request->id_guru;
        $id_kelas = $request->id_kelas;
        $hari = $request->hari;
        $jam_mulai = $request->jam_mulai;
        $jam_selesai = $request->jam_selesai;

        if (!$id_guru || !$id_kelas || !$hari || !$jam_mulai || !$jam_selesai) {
            return response()->json(['conflict' => false]);
        }

        $conflict = \App\Models\JadwalMengajar::with(['guru', 'kelas'])
            ->where('hari', $hari)
            ->where(function ($query) use ($jam_mulai, $jam_selesai) {
                $query->where('jam_mulai', '<', $jam_selesai)
                      ->where('jam_selesai', '>', $jam_mulai);
            })
            ->where(function ($query) use ($id_guru, $id_kelas) {
                $query->where('id_guru', $id_guru)
                      ->orWhere('id_kelas', $id_kelas);
            })->first();

        if ($conflict) {
            $conflictType = ($conflict->id_guru == $id_guru) ? 'Guru (' . $conflict->guru->nama_guru . ')' : 'Kelas (' . $conflict->kelas->nama_kelas . ')';
            $message = "Terdeteksi bentrok dengan jadwal $conflictType pada jam " . date('H:i', strtotime($conflict->jam_mulai)) . " - " . date('H:i', strtotime($conflict->jam_selesai)) . ".";
            return response()->json(['conflict' => true, 'message' => $message]);
        }

        return response()->json(['conflict' => false]);
    }
}
