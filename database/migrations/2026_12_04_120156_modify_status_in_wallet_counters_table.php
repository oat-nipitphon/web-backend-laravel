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
        Schema::table('wallet_counters', function (Blueprint $table) {
            //
            $table->enum('status', ['in', 'out'])->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallet_counters', function (Blueprint $table) {
            //
            $table->enum('status', ['in', 'out'])->default('')->change();
        });
    }
};
