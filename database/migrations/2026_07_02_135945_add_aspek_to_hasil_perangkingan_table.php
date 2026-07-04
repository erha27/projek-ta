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
        Schema::table('hasil_perangkingan', function (Blueprint $table) {
            $table->decimal('nilai_pedagogik', 8, 2)->nullable()->after('mata_pelajaran');
            $table->decimal('nilai_profesional', 8, 2)->nullable()->after('nilai_pedagogik');
            $table->decimal('nilai_sosial', 8, 2)->nullable()->after('nilai_profesional');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_perangkingan', function (Blueprint $table) {
            $table->dropColumn(['nilai_pedagogik', 'nilai_profesional', 'nilai_sosial']);
        });
    }
};
