<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\ProjectCraftStore;

class OrderController extends Controller
{
    // 1. TAMPILKAN HALAMAN RIWAYAT PESANAN (Fungsi yang tadi hilang)
    public function index()
    {
        // Mengambil pesanan milik user yang login beserta rincian barangnya
        $orders = Order::with('items.produk')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.orders', compact('orders'));
    }

    // 2. PROSES SIMPAN PESANAN (Fungsi Checkout)
    public function store(Request $request)
    {
        return redirect()->route('user.orders')->with('success', 'Pesanan Berhasil!');
    }
    
}