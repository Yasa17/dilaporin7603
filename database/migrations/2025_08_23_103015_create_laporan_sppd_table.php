<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_sppd', function (Blueprint $table) {
            $table->id();
            $table->string('keterangan');
            $table->time('start_time');
            $table->time('end_time');
            $table->date('tanggal');
            $table->foreignId('sppd_id')->references('id')->on('sppd')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_sppd');
    }
};
