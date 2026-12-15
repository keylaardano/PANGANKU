
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buyer_addresses', function (Blueprint $table) {
            $table->string('nama_penerima', 100)->nullable()->change();
            $table->string('no_hp', 20)->nullable()->change();
            $table->text('alamat_lengkap')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('buyer_addresses', function (Blueprint $table) {
            $table->string('nama_penerima', 100)->nullable(false)->change();
            $table->string('no_hp', 20)->nullable(false)->change();
            $table->text('alamat_lengkap')->nullable(false)->change();
        });
    }
};
