<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE product_images MODIFY sudut_foto ENUM('depan','samping','atas','kanan','kiri') NOT NULL");
    }

    public function down(): void
    {
        DB::table('product_images')->whereIn('sudut_foto', ['kanan', 'kiri'])->update(['sudut_foto' => 'samping']);
        DB::statement("ALTER TABLE product_images MODIFY sudut_foto ENUM('depan','samping','atas') NOT NULL");
    }
};
