<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('xendit_payment_session_id')->nullable()->after('midtrans_snap_token');
            $table->string('xendit_payment_id')->nullable()->after('xendit_payment_session_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'xendit_payment_session_id',
                'xendit_payment_id',
            ]);
        });
    }
};
