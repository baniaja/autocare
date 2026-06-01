<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->decimal('total_biaya', 15, 2)->nullable()->change();
            $table->integer('kilometer_sekarang')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->decimal('total_biaya', 15, 2)->nullable(false)->change();
            $table->integer('kilometer_sekarang')->nullable()->change();
        });
    }
};

