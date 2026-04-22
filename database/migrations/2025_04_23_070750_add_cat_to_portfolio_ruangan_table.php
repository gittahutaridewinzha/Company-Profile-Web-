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
        Schema::table('portfolio_ruangan', function (Blueprint $table) {
            $table->string('cat')->after('harga');
            $table->string('furniture')->after('cat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolio_ruangan', function (Blueprint $table) {
            //
        });
    }
};
