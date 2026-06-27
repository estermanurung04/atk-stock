<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'Kertas & Glossy',
            'Amplop',
            'DVD/CD',
            'Ballpoint/Pensil',
            'Buku & Agenda',
            'Map & Odner',
            'Lem & Perekat',
            'Tinta & Catridge',
            'Spidol & Stabilo',
            'Pelubang & Hekter',
            'Penggaris & Penghapus',
            'Klip & Cutter & Isolasi',
            'HDD/Flash Disk',
            'Bantal Stempel',
            'Kalkulator',
            'Kotak Arsip & Baterai'
        ];

        foreach ($kategoris as $kat) {
            DB::table('kategoris')->insert([
                'nama_kategori' => $kat,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}