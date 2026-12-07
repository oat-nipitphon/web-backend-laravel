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

            $table->string('wallet_key', 255)->unique();
            $table->foreign('wallet_key')->references('wallet_key')->on('user_wallets')->onDelete('cascade');

            $table->string('user_key', 255)->unique();
            $table->foreign('user_key')->references('user_key')->on('users')->onDelete('cascade');

            $table->double('point');
            $table->string('detail')->nullable();
            $table->enum('status', ['in', 'out'])->default(null)->change();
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
