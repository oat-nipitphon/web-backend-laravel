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
            $table->string('transfer_key');
            $table->string('wallet_key');
            $table->foreign('wallet_key')->references('wallet_key')->on('user_wallets')->onDelete('cascade');
            $table->double('point')->nullable();
            $table->string('type')->nullable();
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
