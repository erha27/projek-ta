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
        Schema::create('bobot_gap', function (Blueprint $table) {
            $table->id('id_gap');
            $table->integer('selisih_gap');
            $table->decimal('bobot_nilai', 3, 1);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_gap');
    }
};
