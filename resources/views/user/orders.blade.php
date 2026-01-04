<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan Saya Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #fff0f5; 
            font-family: 'Nunito', sans-serif; 
        }
        .navbar-pink {
            background-color: #ff69b4;
            color: white;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .card-order {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(255, 105, 180, 0.15);
            background: white;
            overflow: hidden;
            margin-bottom: 25px;
            border-left: 6px solid #ff69b4;
        }
        .card-header-pink {
            background-color: #fff9fb;
            border-bottom: 1px solid #ffe4ed;
            padding: 15px 20px;
            font-weight: 700;
            color: #ff69b4;
        }
        .status-badge {
            background-color: #ff69b4;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
        }
        .btn-pink {
            background-color: #ff69b4;
            border-color: #ff69b4;
            color: white;
            border-radius: 25px;
            padding: 8px 25px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-pink:hover {
            background-color: #ff1493;
            color: white;
            transform: translateY(-2px);
        }
        .price-text {
            color: #ff1493;
            font-size: 1.2rem;
            font-weight: 800;
        }
        .product-item {
            padding: 10px 0;
            border-bottom: 1px dashed #ffe4ed;
        }
        .product-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <div class="navbar-pink text-center">
        <h4 class="m-0 font-weight-bold"><i class="fas fa-shopping-bag mr-2"></i> CRAFT STORE</h4>
    </div>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="font-weight-bold" style="color: #ff1493;">Riwayat Pesanan</h3>
            <a href="{{ url('/') }}" class="btn btn-pink">
                <i class="fas fa-home mr-2"></i> Kembali Belanja
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #d1e7dd; border-radius: 10px;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        @forelse($orders as $order)
            <div class="card card-order">
                <div class="card-header-pink d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-receipt mr-2"></i> ID Pesanan: #{{ $order->id }}</span>
                    <span class="status-badge">{{ $order->status }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="text-muted small mb-3">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                    
                    <div class="product-list mb-4">
                        @foreach($order->items as $item)
                            <div class="product-item">
                                <span class="font-weight-bold" style="color: #555;">
                                    • {{ $item->produk->nama_produk ?? 'Produk' }}
                                </span>
                                <span class="text-muted ml-2">({{ $item->jumlah }}x)</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="small text-muted text-uppercase font-weight-bold">Total Pembayaran</div>
                        <div class="price-text">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x mb-3" style="color: #ffb6c1;"></i>
                <h5 class="text-muted">Kamu belum punya pesanan nih. Yuk belanja! 🌸</h5>
            </div>
        @endforelse
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>