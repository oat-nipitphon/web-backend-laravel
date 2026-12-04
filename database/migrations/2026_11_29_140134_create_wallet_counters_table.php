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
        Schema::create('wallet_counters', function (Blueprint $table) {
            $table->id();
            $table->string('user_key', 12);
            $table->string('wallet_key', 20);
            $table->foreign('user_key')->references('user_key')->on('users')->onDelete('cascade');
            $table->foreign('wallet_key')->references('wallet_key')->on('user_wallets')->onDelete('cascade');
            $table->double('point');
            $table->string('detail')->nullable();
            $table->enum('status', ['in', 'out'])->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_counters');
    }
};
