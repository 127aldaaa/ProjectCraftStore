<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f8f9fc; font-family: 'Nunito', sans-serif; overflow-x: hidden; font-size: 0.9rem; }
        
        /* SIDEBAR PINK */
        .sidebar { 
            min-height: 100vh; 
            background-color: #ff69b4; 
            color: white; 
            padding-top: 20px; 
        }

        .sidebar-brand { 
            font-size: 1.25rem; 
            font-weight: 800; 
            text-align: left; 
            padding: 0 20px; 
            margin-bottom: 25px; 
            text-transform: uppercase; 
            display: flex;
            align-items: center;
        }

        .nav-link { 
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.9) !important; 
            padding: 12px 20px; 
            font-weight: 600; 
            text-decoration: none !important;
        }

        .nav-link:hover { background-color: rgba(255,255,255,0.2); color: white !important; }
        
        .nav-link.active { 
            background-color: white !important; 
            color: #ff69b4 !important; 
            border-radius: 20px 0 0 20px; 
            margin-left: 10px; 
        }

        .nav-link i { width: 25px; }

        /* KONTEN UTAMA */
        .main-content { padding: 25px; }
        .card-summary { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 20px; background: white; border-left: 5px solid #ddd; }
        .card-pink { border-left-color: #ff69b4; }
        .card-green { border-left-color: #1cc88a; }
        .card-yellow { border-left-color: #f6c23e; }
        .summary-value { font-size: 1.4rem; font-weight: 800; color: #5a5c69; }

        /* TABEL */
        .card-table { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; overflow: hidden; }
        .card-header-pink { background-color: #ff69b4; color: white; font-weight: 700; padding: 15px 20px; }
        .table td { vertical-align: middle; padding: 15px; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar col-md-2 p-0">
        <div class="sidebar-brand mt-4">
            <i class="fas fa-laugh-wink mr-2"></i> Craft Store
        </div>
        
        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link">
                    <i class="fas fa-home"></i> Lihat Toko
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link">
                    <i class="fas fa-box"></i> Data Produk
                </a>
            </li>

            <li class="nav-item mt-5">
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
        </ul>
    </div>

    <div class="main-content col-md-10">
        <div class="mb-4">
            <h2 style="font-weight: 700; color: #5a5c69;">Dashboard Ringkasan Penjualan</h2>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card-summary card-pink">
                    <div class="text-muted small font-weight-bold">TOTAL PRODUK</div>
                    <div class="summary-value">{{ $total_produk ?? 8 }} Item</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-summary card-green">
                    <div class="text-muted small font-weight-bold">TOTAL STOK</div>
                    <div class="summary-value">{{ $total_stok ?? 80 }} Pcs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-summary card-yellow">
                    <div class="text-muted small font-weight-bold">ESTIMASI ASET</div>
                    <div class="summary-value">Rp {{ number_format($nilai_aset ?? 1040000, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="card-table">
            <div class="card-header-pink">
                <i class="fas fa-shopping-bag mr-2"></i> Pesanan Masuk
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="bg-light">
                            <th class="pl-4">#</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bukti TF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $order)
                        <tr>
                            <td class="pl-4">{{ $index + 1 }}</td>
                            <td>{{ $order->nama_penerima }}</td>
                            <td class="font-weight-bold text-pink">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge badge-warning p-2">{{ $order->status }}</span></td>
                            <td>
                                <a href="{{ asset('storage/public/bukti_tf/' . $order->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada pesanan masuk. 🌸</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>