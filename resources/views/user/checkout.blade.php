<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { background-color: #ffe6f2; font-family: 'Nunito', sans-serif; }
        .card-custom { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background-color: white; padding: 25px; margin-bottom: 20px; }
        .header-title { color: #ff69b4; font-weight: 800; font-size: 1.5rem; margin-bottom: 20px; border-bottom: 2px solid #ffeff5; padding-bottom: 10px; }
        .form-label { font-weight: 700; color: #6c757d; }
        .form-control { border-radius: 8px; border: 1px solid #ffb6c1; padding: 10px; }
        .form-control:focus { border-color: #ff69b4; box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25); }
        .btn-pink { background-color: #ff69b4; color: white; font-weight: 800; padding: 12px; border-radius: 8px; width: 100%; border: none; transition: 0.3s; }
        .btn-pink:hover { background-color: #d63384; color: white; }
        .btn-back { background-color: #6c757d; color: white; font-weight: 700; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .btn-back:hover { background-color: #5a6268; color: white; }
        .summary-total { display: flex; justify-content: space-between; margin-top: 15px; border-top: 2px dashed #ddd; padding-top: 15px; font-size: 1.2rem; color: #d9534f; font-weight: 800; }
        .img-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 10px; }
        
        .bank-info-box {
            background-color: #fff0f5; 
            border: 2px dashed #ff69b4; 
            border-radius: 10px; 
            padding: 15px;
            margin-bottom: 20px;
        }
        .bank-name { color: #ff69b4; font-weight: 800; font-size: 1.1rem; }
        .rek-number { font-size: 1.2rem; font-weight: 800; color: #333; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups! Ada yang belum diisi:</strong>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card-custom">
                <div class="header-title">
                    <i class="fas fa-truck mr-2"></i> Informasi Pengiriman
                </div>
                
                <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data"> 
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" class="form-control" name="nama_penerima" value="{{ Auth::user()->name }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="number" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan..." required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Kota / Kabupaten</label>
                            <input type="text" class="form-control" name="kota" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Kode Pos</label>
                            <input type="number" class="form-control" name="kode_pos">
                        </div>
                    </div>
                    
                    <hr class="my-4">

                    <div class="header-title" style="font-size: 1.2rem;">
                        <i class="fas fa-money-bill-wave mr-2"></i> Pembayaran
                    </div>

                    <div class="bank-info-box text-center">
                        <div class="bank-name"><i class="fas fa-university mr-2"></i>Transfer Bank BCA</div>
                        <div class="rek-number my-2">1234 - 5678 - 9000</div>
                        <div class="text-muted">A.n Craft Store Official</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Upload Bukti Transfer</label>
                        <input type="file" class="form-control h-auto" name="bukti_pembayaran" required accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Pastikan foto terlihat jelas.</small>
                    </div>

                </form>
            </div>
            
            <a href="{{ route('cart.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Keranjang
            </a>
        </div>

        <div class="col-lg-4">
            <div class="card-custom">
                <div class="header-title">
                    <i class="fas fa-clipboard-list mr-2"></i> Ringkasan
                </div>

                @php $grandTotal = 0; @endphp
                @foreach($carts as $cart)
                    @if(empty($cart->produk)) @continue @endif
                    @php 
                        $subtotal = $cart->produk->harga * $cart->jumlah;
                        $grandTotal += $subtotal;
                    @endphp
                    
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('storage/' . $cart->produk->gambar) }}" class="img-mini">
                        <div style="font-size: 0.9rem; line-height: 1.2;">
                            <div class="font-weight-bold text-dark">{{ $cart->produk->nama_produk }}</div>
                            <small class="text-muted">{{ $cart->jumlah }} x Rp {{ number_format($cart->produk->harga, 0, ',', '.') }}</small>
                        </div>
                        <div class="ml-auto font-weight-bold text-secondary">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div class="summary-total">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-pink mt-4">
                    BUAT PESANAN <i class="fas fa-paper-plane ml-1"></i>
                </button>
            </div>
        </div>
    </div>

</div>

</body>
</html>