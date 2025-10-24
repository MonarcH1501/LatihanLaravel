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
        Schema::create('matakuliah', function (Blueprint $table) {
            $table->id();
            $table->string('kode_MK');
            $table->string('nama_matakuliah');
            $table->enum('jurusan',['Bisnis Digital', 'Sistem Teknologi Informasi', 'Kewirausahaan']);
            $table->foreignId('id_dosen')->nullable()->constrained('dosen')->nullOnDelete();
            $table->timestamps();   

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matakuliah');
        Schema::table('matakuliah', function (Blueprint $table) {
            $table->dropColumn('max_sks');
        });
    }
};
