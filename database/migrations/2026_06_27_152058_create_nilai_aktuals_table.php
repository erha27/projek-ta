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
        Schema::create('nilai_aktual', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->integer('nilai_profil');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_kriteria');
            $table->unsignedBigInteger('id_gap')->nullable();
            
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria')->onDelete('cascade');
            $table->foreign('id_gap')->references('id_gap')->on('bobot_gap')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_aktual');
    }
};
