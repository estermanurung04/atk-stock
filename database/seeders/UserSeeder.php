<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (Petugas Gudang)
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'name' => 'Petugas ATK Satker OP 2',
                'email' => 'admin@atk.com',
                'password' => Hash::make('12345'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // Kepala Balai
        DB::table('users')->updateOrInsert(
            ['username' => 'kepala'],
            [
                'name' => 'Kepala Balai BBWS Sumatera II',
                'email' => 'kepala@bbws.com',
                'password' => Hash::make('kepala123'),
                'role' => 'kepala',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }
}