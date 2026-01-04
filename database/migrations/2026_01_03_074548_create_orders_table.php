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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // --- INI KOLOM YANG KITA TAMBAHKAN ---
            $table->foreignId('user_id'); // ID Pembeli (dari tabel users)
            $table->string('nama_produk'); // Nama barang yg dibeli
            $table->integer('jumlah'); // Jumlah pcs
            $table->decimal('total_harga', 15, 0); // Total uang yg harus dibayar
            $table->text('catatan')->nullable(); // Request user (Warna/Tulisan), boleh kosong
            $table->string('bukti_transfer'); // Lokasi file gambar bukti TF
            $table->string('status')->default('Dikemas'); // Status otomatis "Dikemas" saat baru pesan
            // -------------------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};