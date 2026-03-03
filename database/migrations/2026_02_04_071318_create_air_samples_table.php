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
    Schema::create('air_samples', function (Blueprint $table) {
    $table->id();
    $table->string('kode_sampel'); // ✅ ADA DI SINI
    $table->float('ph');
    $table->float('kekeruhan');
    $table->float('suhu');
    $table->string('status');
    $table->text('keterangan')->nullable();
    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('air_samples');
    }
};
