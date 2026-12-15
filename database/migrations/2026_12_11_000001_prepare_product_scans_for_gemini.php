<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('product_scans')) {
            Schema::create('product_scans', function (Blueprint $t) {
                $t->id();
                $t->foreignId('merchant_id')->constrained('merchants')->cascadeOnDelete();
                $t->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $t->string('nama_produk', 150);
                foreach (['foto_atas', 'foto_kanan', 'foto_kiri'] as $k) {
                    $t->string($k);
                }$t->string('grade', 1)->nullable();
                $t->decimal('skor_kualitas', 5, 2)->nullable();
                $t->text('catatan_ai')->nullable();
                $t->unsignedInteger('durasi_simpan_jam')->nullable();
                $t->timestamp('waktu_scan')->nullable();
                $t->string('status', 30)->default('menunggu');
                $t->timestamps();
            });
        }
        foreach (['kondisi_visual', 'rekomendasi_ai', 'hasil_analisis', 'model_ai'] as $k) {
            if (!Schema::hasColumn('product_scans', $k)) {
                Schema::table('product_scans', function (Blueprint $t) use ($k) {
                    if ($k === 'hasil_analisis') {
                        $t->json($k)->nullable();
                    } elseif ($k === 'model_ai') {
                        $t->string($k, 100)->nullable();
                    } else {
                        $t->text($k)->nullable();
                    }
                });
            }
        }
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE product_scans MODIFY status VARCHAR(30) NOT NULL DEFAULT 'menunggu'");
        }
    }

    public function down(): void
    {
    }  
};
