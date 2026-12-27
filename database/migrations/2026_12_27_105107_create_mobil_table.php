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
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mobil', 20)->unique();
            $table->string('merk', 100);
            $table->string('model', 100);
            $table->year('tahun');
            $table->string('no_polisi', 15)->unique();
            $table->integer('harga_sewa_harian');
            $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
