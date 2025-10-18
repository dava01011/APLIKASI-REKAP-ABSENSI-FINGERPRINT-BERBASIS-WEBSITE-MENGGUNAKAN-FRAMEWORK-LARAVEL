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
        Schema::create('detail_presensi', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('presensi_id');
    $table->unsignedBigInteger('user_id'); // dari tabel users dengan role siswa
    $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('alpha');
    $table->time('jam_masuk')->nullable();
    $table->time('jam_pulang')->nullable();
    $table->string('dispensasi', 150)->nullable();
    $table->timestamps();

    $table->foreign('presensi_id')->references('id')->on('presensi')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_presensi');
    }
};
