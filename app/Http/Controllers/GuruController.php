<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Guru;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Guru::with('user');

        // Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$search}%");
            });
        }

        // Fitur Pengelompokan / Filter
        if ($request->filled('mapel')) {
            $query->where('mata_pelajaran', $request->mapel);
        }
        
        if ($request->filled('status')) {
            $query->where('status_pegawai', $request->status);
        }
        
        if ($request->filled('jk')) {
            $query->where('jenis_kelamin', $request->jk);
        }

        // Ambil daftar unik mapel untuk dropdown filter
        $mapel_options = Guru::whereNotNull('mata_pelajaran')->where('mata_pelajaran', '!=', '')->distinct()->pluck('mata_pelajaran');
        
        // Ambil semua data mapel resmi untuk form tambah/edit guru
        $all_mapels = \App\Models\Mapel::orderBy('nama_mapel', 'asc')->pluck('nama_mapel');

        $gurus = $query->orderBy('nama_guru', 'asc')->paginate(10)->withQueryString();
        return view('guru.index', compact('gurus', 'mapel_options', 'all_mapels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nip' => 'required|string|max:50|unique:guru,nip',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp' => 'nullable|string|max:15',
            'mata_pelajaran' => 'nullable|string|max:100',
            'status_pegawai' => 'nullable|in:PNS,PPPK,Honorer',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            // Create User account for the teacher
            $user = \App\Models\User::create([
                'username' => $request->username,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'role' => 'guru',
            ]);

            // Create Guru profile
            Guru::create([
                'nama_guru' => $request->nama,
                'nip' => $request->nip,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_tlp' => $request->no_telp,
                'mata_pelajaran' => $request->mata_pelajaran,
                'status_pegawai' => $request->status_pegawai,
                'id_user' => $user->id_user,
            ]);
        });

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $guru = Guru::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:100',
            'nip' => 'required|string|max:50|unique:guru,nip,'.$guru->id_guru.',id_guru',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp' => 'nullable|string|max:15',
            'mata_pelajaran' => 'nullable|string|max:100',
            'status_pegawai' => 'nullable|in:PNS,PPPK,Honorer',
            // Update akun user jika username diisi
            'username' => 'nullable|string|max:255|unique:users,username,'.$guru->id_user.',id_user',
            'password' => 'nullable|string|min:6',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $guru) {
            $guru->update([
                'nama_guru' => $request->nama,
                'nip' => $request->nip,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_tlp' => $request->no_telp,
                'mata_pelajaran' => $request->mata_pelajaran,
                'status_pegawai' => $request->status_pegawai,
            ]);
            
            if ($request->filled('username') || $request->filled('password')) {
                $userData = [];
                if ($request->filled('username')) $userData['username'] = $request->username;
                if ($request->filled('password')) $userData['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
                
                if ($guru->user) {
                    $guru->user->update($userData);
                }
            }
        });

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $guru = Guru::findOrFail($id);
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($guru) {
            $id_user = $guru->id_user;
            $guru->delete();
            // Hapus juga akun usernya
            if ($id_user) {
                \App\Models\User::where('id_user', $id_user)->delete();
            }
        });

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus!');
    }
}
