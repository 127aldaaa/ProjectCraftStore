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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            
            // 1. Punya Siapa (Relasi ke tabel users)
            // 'cascade' artinya kalau user dihapus, keranjangnya ikut kehapus
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // 2. Produk Apa (Relasi ke tabel project_craft_stores)
            // Pastikan nama tabel produkmu benar 'project_craft_stores'
            $table->foreignId('project_craft_store_id')->constrained()->onDelete('cascade'); 
            
            // 3. Jumlah (Default 1 pcs)
            $table->integer('jumlah')->default(1); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};