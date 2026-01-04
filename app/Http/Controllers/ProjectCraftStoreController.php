<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectCraftStore;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 

class ProjectCraftStoreController extends Controller
{
    // --- 1. DASHBOARD ---
    public function dashboard()
    {
        $total_produk = ProjectCraftStore::count();
        $total_stok = ProjectCraftStore::sum('stok');
        $nilai_aset = ProjectCraftStore::sum(DB::raw('harga * stok'));
        
        try {
            $orders = Order::with('user')->latest()->take(5)->get();
        } catch (\Exception $e) {
            $orders = collect([]);
        }

        return view('dashboard', compact('total_produk', 'total_stok', 'nilai_aset', 'orders'));
    }

    // --- 2. LIST PRODUK (Perbaikan Disini) ---
    public function index()
    {
        $crafts = ProjectCraftStore::all();
        // UBAH DARI 'products.index' JADI 'admin.index'
        return view('admin.index', compact('crafts'));
    }

    // --- 3. FORM TAMBAH (Perbaikan Disini) ---
    public function create()
    {
        // UBAH DARI 'products.create' JADI 'admin.create'
        return view('admin.create');
    }

    // --- 4. SIMPAN DATA ---
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('gambar')->store('public');
        $imageName = basename($imagePath);

        ProjectCraftStore::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $imageName,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // --- 5. FORM EDIT (Perbaikan Disini) ---
    public function edit($id)
    {
        $craft = ProjectCraftStore::findOrFail($id);
        // UBAH DARI 'products.edit' JADI 'admin.edit'
        return view('admin.edit', compact('craft'));
    }

    // --- 6. UPDATE DATA ---
    public function update(Request $request, $id)
    {
        $craft = ProjectCraftStore::findOrFail($id);
        
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
             if($craft->gambar) Storage::delete('public/'.$craft->gambar);
             $path = $request->file('gambar')->store('public');
             $data['gambar'] = basename($path);
        }

        $craft->update($data);
        
        return redirect()->route('products.index')->with('success', 'Update Berhasil');
    }

    // --- 7. HAPUS DATA ---
    public function destroy($id)
    {
        $craft = ProjectCraftStore::findOrFail($id);
        if ($craft->gambar) Storage::delete('public/' . $craft->gambar);
        $craft->delete();
        return redirect()->route('products.index')->with('success', 'Dihapus!');
    }
}