<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Struktur database sudah menggunakan birth_date.
        // Tidak perlu menambahkan atau menghapus kolom lagi.
    }

    public function down(): void
    {
        // Tidak melakukan rollback otomatis karena
        // data tahun lahir sebelumnya sudah tidak tersedia.
    }
};
