<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('merchant_demo_withdrawals', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('merchant_id')->index();
            $table->decimal('amount', 18, 2); $table->string('bank', 20);
            $table->string('account_last4', 4); $table->timestamp('created_at');
        });
        Schema::create('merchant_demo_withdrawal_items', function (Blueprint $table) {
            $table->id(); $table->foreignId('withdrawal_id')->constrained('merchant_demo_withdrawals');
            $table->unsignedBigInteger('order_item_id')->unique(); $table->unsignedBigInteger('order_id')->index();
        });
    }
    public function down(): void {
        Schema::dropIfExists('merchant_demo_withdrawal_items');
        Schema::dropIfExists('merchant_demo_withdrawals');
    }
};
