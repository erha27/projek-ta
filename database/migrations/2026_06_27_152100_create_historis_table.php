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
        Schema::create('histori', function (Blueprint $table) {
            $table->id('id_histori');
            $table->date('tanggal_hitung');
            $table->string('periode_ajaran', 20);
            $table->unsignedBigInteger('id_hasil');
            
            $table->foreign('id_hasil')->references('id_hasil')->on('hasil_perangkingan')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histori');
    }
};
