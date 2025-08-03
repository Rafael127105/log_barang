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
        Schema::create('log_keluar', function (Blueprint $table) {
            $table->id('id_log_keluar'); // Primary key
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->onDelete('cascade'); // Foreign key ke tabel barang
            $table->foreignId('user_id')->constrained('user', 'id')->onDelete('cascade'); // Foreign key ke tabel user
            $table->integer('jumlah_keluar'); // Jumlah barang keluar
            $table->timestamp('tanggal_keluar')->useCurrent(); // Tanggal keluar, default current timestamp
            $table->text('keterangan')->nullable(); // Keterangan tambahan, boleh kosong
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_keluar');
    }
};