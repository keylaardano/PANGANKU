<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('product_scans', 'data_penjual')) {
            Schema::table('product_scans', fn (Blueprint $t) => $t->json('data_penjual')->nullable());
        }
    }

    public function down(): void
    {  
    }
};
