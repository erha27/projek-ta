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
        Schema::create('hasil_perangkingan', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->decimal('nilai_cf', 8, 2);
            $table->decimal('nilai_sf', 8, 2);
            $table->decimal('nilai_akhir', 8, 2);
            $table->integer('peringkat')->nullable();
            $table->unsignedBigInteger('id_guru');
            $table->string('mata_pelajaran');
            
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perangkingan');
    }
};
