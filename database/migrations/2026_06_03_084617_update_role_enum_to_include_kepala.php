<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom role agar bisa menerima nilai 'admin', 'petugas', 'kepala'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas', 'kepala') NOT NULL DEFAULT 'petugas'");
    }

    public function down(): void
    {
        // Kembalikan ke semula
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas'");
    }
};