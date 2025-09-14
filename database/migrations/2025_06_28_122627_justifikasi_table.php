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
        Schema::create('justifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja')->nullable();
            $table->string('nama_kegiatan')->nullable();
            $table->string('total_nilai')->nullable();
            $table->string('terbilang_nilai')->nullable();
            $table->string('waktu_penggunaan')->nullable();
            $table->string('cost_center')->nullable();
            $table->string('id_project')->nullable();
            $table->string('budget_saat_ini')->nullable();
            $table->longtext('latar_belakang')->nullable();
            $table->longtext('aspek_strategis_bisnis')->nullable();
            $table->string('saat_penggunaan')->nullable();
            $table->string('penutup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('justifikasi');
    }
};
