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
        Schema::create('user_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('wallet_key', 255)->unique();

            $table->string('user_key', 255)->unique();
            $table->foreign('user_key')->references('user_key')->on('users')->onDelete('cascade');

            $table->double('point')->default(0);
            $table->enum('status', ['enable', 'disable', 'pending'])->default('enable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_wallets');
    }
};
