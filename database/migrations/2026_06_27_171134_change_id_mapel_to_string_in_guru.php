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
            $table->dropForeign(['id_mapel']);
            $table->dropColumn('id_mapel');
            $table->string('mata_pelajaran', 100)->nullable()->after('no_tlp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('mata_pelajaran');
            $table->unsignedBigInteger('id_mapel')->nullable()->after('no_tlp');
            $table->foreign('id_mapel')->references('id_mapel')->on('mapel')->onDelete('set null');
        });
    }
};
