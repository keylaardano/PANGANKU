<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['foto_profil', 'no_hp'] as $kolom) {
            if (! Schema::hasColumn('users', $kolom)) {
                Schema::table('users', fn (Blueprint $table) => $table->string($kolom)->nullable());
            }
        }
    }

    // Sengaja tidak menghapus kolom, supaya data pengguna tidak hilang
    public function down(): void
    {
    }
};
