<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { background-color: #ffe6f2; font-family: 'Nunito', sans-serif; }
        .card-cart { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 50px; background-color: white; padding: 20px; }
        .cart-header-title { color: #ff69b4; font-weight: 800; font-size: 1.5rem; margin-bottom: 20px; }
        .alert-custom { background-color: #d4edda; color: #155724; border-color: #c3e6cb; border-radius: 5px; font-weight: 600; }
        .table-custom thead { background-color: #ffb6c1; color: white; border: none; }
        .table-custom th { border: none; font-weight: 700; padding: 15px; }
        .table-custom td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #f0f0f0; color: #6c757d; font-weight: 600; }
        .text-price { color: #888; }
        .text-total-row { color: #d9534f; font-weight: 800; }
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd; margin-right: 15px; }
        .product-name { color: #6c757d; font-weight: 700; font-size: 1rem; }
        .btn-delete { background-color: #e74a3b; color: white; border-radius: 50%; width: 35px; height: 35px; padding: 0; display: flex; align-items: center; justify-content: center; border: none; transition: 0.3s; }
        .btn-delete:hover { background-color: #c0392b; }
        .grand-total-amount { color: #d9534f; font-weight: 800; font-size: 1.3rem; margin-left: 10px; }
        .btn-grey { background-color: #6c757d; color: white; font-weight: 700; padding: 10px 20px; border-radius: 5px; }
        .btn-checkout { background-color: #ff69b4; color: white; font-weight: 700; padding: 10px 20px; border-radius: 5px; }
        .btn-checkout:hover { background-color: #d63384; color: white; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="card-cart">
        
        <div class="cart-header-title">
            <i class="fas fa-shopping-cart mr-2"></i> Keranjang Belanjaan Kamu
        </div>

        @if(session('success'))
        <div class="alert alert-custom mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th width="40%">Produk</th>
                        <th width="20%">Harga</th>
                        <th width="15%">Jumlah</th>
                        <th width="15%">Total</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    
                    @forelse($carts as $cart)
                        {{-- PENTING: Gunakan 'produk' sesuai nama relasi di Controller & Model --}}
                        @if(empty($cart->produk)) @continue @endif

                        @php 
                            // Hitung subtotal berdasarkan jumlah
                            $subtotal = $cart->produk->harga * $cart->jumlah; 
                            $grandTotal += $subtotal;
                        @endphp

                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/' . $cart->produk->gambar) }}" class="img-thumb" alt="Produk">
                                    <span class="product-name">{{ $cart->produk->nama_produk }}</span>
                                </div>
                            </td>
                            <td class="text-price">Rp {{ number_format($cart->produk->harga, 0, ',', '.') }}</td>
                            
                            <td class="text-price">{{ $cart->jumlah }} pcs</td>

                            <td class="text-total-row">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.delete', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete mx-auto">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <h5 class="text-muted">Keranjang masih kosong nih...</h5>
                            </td>
                        </tr>
                    @endforelse

                    @if(!$carts->isEmpty())
                    <tr>
                        <td colspan="3" class="text-right border-0 pt-4">
                            <span class="grand-total-label font-weight-bold" style="color:#888; font-size:1.1rem;">Total Pembayaran:</span>
                        </td>
                        <td colspan="2" class="border-0 pt-4 text-left">
                            <span class="grand-total-amount">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('home') }}" class="btn btn-grey">
                <i class="fas fa-arrow-left mr-1"></i> Lanjut Belanja
            </a>

            @if(!$carts->isEmpty())
            <a href="{{ route('checkout.show') }}" class="btn btn-checkout">
                Checkout Sekarang <i class="fas fa-arrow-right ml-1"></i>
            </a>
            @endif
        </div>

    </div>
</div>

</body>
</html>