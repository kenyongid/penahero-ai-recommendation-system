<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('midtrans_environment', 12)->nullable();
            $table->string('midtrans_status', 24)->nullable();
            $table->string('midtrans_transaction_id', 64)->nullable();
            $table->text('midtrans_redirect_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['midtrans_environment', 'midtrans_status', 'midtrans_transaction_id', 'midtrans_redirect_url']);
        });
    }
};
