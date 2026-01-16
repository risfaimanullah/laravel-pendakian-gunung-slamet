<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaki_id');
            $table->string('kode_reservasi', 16)->unique();

            $table->string('nama', 255);
            $table->integer('usia');
            $table->string('no_telepon', 255);
            $table->string('no_telepon_darurat', 255)->nullable();
            $table->string('alamat', 255);

            // jumlah total anggota rombongan (termasuk ketua)
            $table->integer('jumlah_anggota')->default(1);
            $table->enum('jenis_kegiatan', ['Tektok', 'Camp'])->default('Tektok');
            $table->json('anggota_data')->nullable();
            $table->string('surat_sehat')->nullable();

            $table->date('tanggal_naik');
            $table->date('tanggal_turun');

            $table->integer('status')->default(0);
            $table->string('alasan_penolakan', 500)->nullable();
            $table->text('laporan_mendaki')->nullable();
            $table->timestamp('laporan_mendaki_at')->nullable();
            $table->enum('metode_pembayaran', ['bayar di pos', 'transfer'])->default('bayar di pos');
            $table->string('bukti_pembayaran')->nullable();

            $table->timestamps();

            $table->foreign('pendaki_id')
                ->references('id')
                ->on('pendakis')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
