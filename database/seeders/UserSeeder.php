<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin_tu',
            'password' => Hash::make('password'),
            'role' => 'staf_tu',
        ]);

        User::create([
            'username' => 'kepsek',
            'password' => Hash::make('password'),
            'role' => 'kepala_sekolah',
        ]);

        User::create([
            'username' => 'guru1',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
    }
}
