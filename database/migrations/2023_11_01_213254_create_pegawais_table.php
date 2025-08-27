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
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('jabatan')->nullable();
            $table->bigInteger('poksi_id')->nullable()->unsigned();
            $table->string('email')->unique()->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->enum('jenis_kelamin',['Laki-laki','Perempuan'])->default('Laki-laki')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->text('formatted_address')->nullable();
            $table->text('latitude_alamat')->nullable();
            $table->text('longitude_alamat')->nullable();
            $table->boolean('is_aktif')->default(1);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
