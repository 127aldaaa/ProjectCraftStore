<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f8f9fc; font-family: 'Nunito', sans-serif; overflow-x: hidden; }
        
        .sidebar { 
            min-height: 100vh; 
            background-color: #ff69b4; 
            padding: 20px 0;
            position: relative;
        }

        .sidebar-brand { 
            color: white;
            font-size: 1.25rem; 
            font-weight: 800; 
            padding: 0 20px; 
            margin-bottom: 30px; 
            text-transform: uppercase; 
            display: flex;
            align-items: center;
        }

        .nav-item { list-style: none; }

        .nav-link { 
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.9) !important; 
            padding: 12px 20px; 
            font-weight: 600; 
            text-decoration: none !important;
        }

        .nav-link-shop {
            background-color: rgba(0,0,0,0.2);
            margin: 0 10px 15px 10px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .nav-link:hover { background-color: rgba(255,255,255,0.2); color: white !important; }
        .nav-link.active { background-color: white !important; color: #ff69b4 !important; border-radius: 20px 0 0 20px; margin-left: 10px; }
        .nav-link i { width: 25px; }

        .main-content { padding: 25px; }
        .card-summary { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 20px; background: white; border-left: 5px solid #ff69b4; }
        .summary-value { font-size: 1.4rem; font-weight: 800; color: #5a5c69; }
        .card-table { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; overflow: hidden; }
        .card-header-pink { background-color: #ff69b4; color: white; font-weight: 700; padding: 15px 20px; }
        
        /* Pewarnaan teks pink untuk harga */
        .text-pink { color: #ff69b4 !important; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar col-md-2 p-0">
        <div class="sidebar-brand">
            <i class="fas fa-laugh-wink mr-2"></i> Craft Store
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link nav-link-shop">
                    <i class="fas fa-shopping-bag mr-2"></i> LIHAT TOKO
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link active">
                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link">
                    <i class="fas fa-box mr-2"></i> Data Produk
                </a>
            </li>

            <li class="nav-item mt-5">
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
        </ul>
    </div>

    <div class="main-content col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="font-weight:700; color:#5a5c69;">Ringkasan Penjualan</h2>
            <div class="text-muted small">Halo, Admin!</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card-summary">
                    <div class="small font-weight-bold text-muted text-uppercase">Total Produk</div>
                    <div class="summary-value">{{ $total_produk ?? 8 }} Item</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-summary" style="border-left-color: #1cc88a;">
                    <div class="small font-weight-bold text-muted text-uppercase">Total Stok Barang</div>
                    <div class="summary-value">{{ $total_stok ?? 80 }} Pcs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-summary" style="border-left-color: #f6c23e;">
                    <div class="small font-weight-bold text-muted text-uppercase">Estimasi Nilai Aset</div>
                    <div class="summary-value">Rp {{ number_format($nilai_aset ?? 1040000, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="card-table">
            <div class="card-header-pink">
                <i class="fas fa-shopping-bag mr-2"></i> Pesanan Masuk & Request
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="bg-light text-muted small text-uppercase font-weight-bold">
                            <th class="pl-4">#</th>
                            <th>Data Pembeli & Alamat</th>
                            <th>Produk Pesanan</th>
                            <th>Total Bayar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Bukti TF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $index => $order)
                        <tr>
                            <td class="pl-4 font-weight-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="small">{{ $order->catatan ?? 'Tidak ada data pengiriman' }}</div>
                            </td>
                            <td>
                                <div class="small">
                                    @foreach($order->items as $item)
                                        <div>• {{ $item->produk->nama_produk ?? 'Produk' }} ({{ $item->jumlah }}x)</div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="font-weight-bold text-pink">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-warning py-2 px-3 rounded-pill">{{ $order->status }}</span>
                            </td>
                            <td class="text-center">
                                @if($order->bukti_transfer)
                                    <a href="{{ asset('storage/bukti_tf/' . $order->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                        <i class="fas fa-image mr-1"></i> Cek Foto
                                    </a>
                                @else
                                    <span class="text-muted small">N/A</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                    <h6 class="text-muted font-weight-bold">Belum ada pesanan masuk, Sabar ya! 🌸</h6>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>