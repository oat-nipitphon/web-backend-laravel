<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wallet_log_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_key')->unique();
            $table->string('wallet_key')->unique();
            $table->foreign('wallet_key')->references('wallet_key')->on('user_wallets')->onDelete('cascade');
            $table->double('point');
            $table->string('type');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_log_transactions');
    }
};
