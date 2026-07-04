<?php

$migrations = [
    'create_users_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['staf_tu', 'kepala_sekolah', 'guru']);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('username')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
}
PHP,

    'create_gurus_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->string('nip', 50)->unique();
            $table->string('nama_guru');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_tlp', 20)->nullable();
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
}
PHP,

    'create_kriterias_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('nama_kriteria');
            $table->enum('jenis_target', ['Core', 'Secondary']);
            $table->integer('nilai_target');
            $table->enum('aspek', ['Pedagogik', 'Profesional', 'Sosial']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
}
PHP,

    'create_mapels_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('mapel', function (Blueprint $table) {
            $table->id('id_mapel');
            $table->string('kode_mapel', 20)->unique();
            $table->string('nama_mapel');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel');
    }
}
PHP,

    'create_kelas_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('tingkat_kelas', 10);
            $table->string('nama_kelas', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
}
PHP,

    'create_jadwal_mengajars_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('jadwal_mengajar', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->string('hari', 20);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_mapel');
            $table->unsignedBigInteger('id_kelas');
            
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
            $table->foreign('id_mapel')->references('id_mapel')->on('mapel')->onDelete('cascade');
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_mengajar');
    }
}
PHP,

    'create_bobot_gaps_table' => <<<'PHP'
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
}
PHP,

    'create_nilai_aktuals_table' => <<<'PHP'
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
}
PHP,

    'create_hasil_perangkingans_table' => <<<'PHP'
    public function up(): void
    {
        Schema::create('hasil_perangkingan', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->decimal('nilai_cf', 8, 2);
            $table->decimal('nilai_sf', 8, 2);
            $table->decimal('nilai_akhir', 8, 2);
            $table->integer('peringkat')->nullable();
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_mapel');
            
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
            $table->foreign('id_mapel')->references('id_mapel')->on('mapel')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perangkingan');
    }
}
PHP,

    'create_historis_table' => <<<'PHP'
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
}
PHP,
];

$files = glob(__DIR__ . '/database/migrations/*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    foreach ($migrations as $key => $replacement) {
        if (strpos($file, $key) !== false) {
            $newContent = preg_replace('/public function up\(\): void.*\}\n\}/s', $replacement, $content);
            file_put_contents($file, $newContent);
            echo "Updated: " . basename($file) . "\n";
        }
    }
}
