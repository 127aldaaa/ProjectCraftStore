<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\ProjectCraftStore;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. TAMPILKAN KERANJANG
    public function index()
    {
        // Ambil semua isi keranjang milik user yang sedang login
        $carts = Cart::where('user_id', Auth::id())->with('produk')->get();
        return view('user.cart', compact('carts'));
    }

    // 2. TAMBAH KE KERANJANG
    public function store(Request $request, $id)
    {
        // Cek dulu, produk ini udah ada di keranjang user belum?
        $cek = Cart::where('user_id', Auth::id())
                    ->where('project_craft_store_id', $id)
                    ->first();

        if($cek) {
            // Kalau udah ada, kita tambah jumlahnya aja
            $cek->increment('jumlah');
        } else {
            // Kalau belum ada, bikin baru
            Cart::create([
                'user_id' => Auth::id(),
                'project_craft_store_id' => $id,
                'jumlah' => 1
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Berhasil masuk keranjang! 🛒');
    }

    // 3. HAPUS DARI KERANJANG
    public function destroy($id)
    {
        Cart::destroy($id);
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
    // ... fungsi index, store, destroy yang lama biarkan saja ...

    // 4. TAMPILKAN HALAMAN CHECKOUT
    public function viewCheckout()
    {
        // Ambil data keranjang si user
        $carts = Cart::where('user_id', Auth::id())->with('produk')->get();

        // Kalau keranjang kosong, tendang balik ke home
        if($carts->isEmpty()){
            return redirect()->route('home')->with('error', 'Keranjangmu kosong, belanja dulu yuk!');
        }

        return view('user.checkout', compact('carts'));
    }
} // <--- Pastikan ini kurung penutup class Controller
