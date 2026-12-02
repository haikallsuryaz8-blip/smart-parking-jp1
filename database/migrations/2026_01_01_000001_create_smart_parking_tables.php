<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('users');
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('nama_lengkap');
            $table->string('password');
            $table->enum('role', ['admin', 'petugas', 'owner'])->default('petugas');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('tarif_parkir', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_kendaraan');
            $table->integer('tarif_per_jam');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('area_parkir', function (Blueprint $table) {
            $table->id();
            $table->string('nama_area');
            $table->integer('kapasitas');
            $table->integer('terisi')->default(0);
            $table->timestamps();
        });

        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor')->unique();
            $table->string('jenis_kendaraan');
            $table->string('pemilik')->nullable();
            $table->boolean('is_member')->default(false);
            $table->date('masa_berlaku_member')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi_parkir', function (Blueprint $table) {
            $table->id();
            $table->string('kode_karcis')->unique();
            $table->string('plat_nomor');
            $table->string('jenis_kendaraan');
            $table->foreignId('id_area')->constrained('area_parkir')->cascadeOnDelete();
            $table->foreignId('id_tarif')->constrained('tarif_parkir')->cascadeOnDelete();
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable();
            $table->integer('durasi_jam')->default(0);
            $table->integer('total_bayar')->default(0);
            $table->enum('status', ['MASUK', 'KELUAR'])->default('MASUK');
            $table->foreignId('id_petugas')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->text('aktivitas');
            $table->dateTime('waktu_aktivitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('transaksi_parkir');
        Schema::dropIfExists('kendaraan');
        Schema::dropIfExists('area_parkir');
        Schema::dropIfExists('tarif_parkir');
        Schema::dropIfExists('users');
    }
};
