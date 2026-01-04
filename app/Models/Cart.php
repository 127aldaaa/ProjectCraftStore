<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    // Ini PENTING: Harus sama persis dengan yang ada di Controller kamu
    protected $fillable = [
        'user_id',
        'project_craft_store_id', // Pastikan ini sesuai codingan controller
        'jumlah'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Produk
    // Nama fungsi 'produk' ini wajib sama dengan yang dipanggil di Controller: with('produk')
    public function produk()
    {
        return $this->belongsTo(ProjectCraftStore::class, 'project_craft_store_id', 'id');
    }
}