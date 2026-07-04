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
        Schema::table('guru', function (Blueprint $table) {
            $table->unsignedBigInteger('id_mapel')->nullable()->after('no_tlp');
            $table->enum('status_pegawai', ['PNS', 'PPPK', 'Honorer'])->nullable()->after('id_mapel');

            $table->foreign('id_mapel')->references('id_mapel')->on('mapel')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropForeign(['id_mapel']);
            $table->dropColumn(['id_mapel', 'status_pegawai']);
        });
    }
};
