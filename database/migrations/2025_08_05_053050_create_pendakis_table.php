<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pendakis', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pendaki', 6)->unique();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->cascadeOnDelete();

            $table->enum('id_kewarganegaraan', ['WNI', 'WNA'])->default('WNI');
            $table->enum('id_identitas', ['KTP', 'Kartu Pelajar', 'SIM', 'Passport', 'KIAS'])->default('KTP');
            $table->text('foto_identitas')->nullable();

            $table->string('nama_lengkap', 255);
            $table->string('nomor_identitas', 255)->unique();
            $table->string('no_telepon', 255);
            $table->string('email', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();

            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->integer('usia');
            $table->integer('berat_badan');
            $table->integer('tinggi_badan');
            $table->string('alamat', 255);
            $table->integer('is_verified')->default(0);
            $table->boolean('is_blacklisted')->default(false);
            $table->string('blacklist_reason')->nullable();
            $table->date('blacklist_start')->nullable();
            $table->date('blacklist_end')->nullable();

            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('pendakis');
    }
};
