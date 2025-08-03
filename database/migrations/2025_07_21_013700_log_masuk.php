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
        Schema::create('log_masuk', function (Blueprint $table) {
            $table->id('id_log_masuk'); // Pastikan ini primary key yang benar
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('user', 'id')->onDelete('cascade'); // PASTIKAN 'user_id'
            $table->integer('jumlah_masuk'); // PASTIKAN 'jumlah_masuk'
            $table->timestamp('tanggal_masuk')->useCurrent(); // PASTIKAN 'tanggal_masuk' dan tambahkan useCurrent()
            $table->text('keterangan')->nullable();
            // HAPUS BARIS-BARIS INI JIKA MASIH ADA DARI VERSI SEBELUMNYA:
            // $table->string('asal');
            // $table->date('tanggal');
            // $table->integer('jumlah');
            // $table->unsignedBigInteger('id_user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_masuk');
    }
};