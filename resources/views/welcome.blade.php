<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <style>
        /* Background Pink Muda */
        body { background-color: #ffe6f2; font-family: 'Nunito', sans-serif; }
        
        /* Navbar Pink Solid (Sesuai Gambar) */
        .navbar-pink { background-color: #ff69b4; }
        
        /* Tombol Keranjang Putih Teks Pink */
        .btn-cart-nav {
            background-color: white;
            color: #ff69b4;
            font-weight: 800;
            border: none;
        }
        .btn-cart-nav:hover {
            background-color: #f8f9fa;
            color: #d63384;
        }

        /* Judul Katalog */
        .page-title { color: #c2185b; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Card Produk */
        .card-product { border: none; border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden; background: white; }
        .card-product:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(255, 105, 180, 0.2) !important; }
        
        /* Gambar Produk */
        .img-container { height: 250px; width: 100%; background-color: #fff0f5; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .img-product { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .card-product:hover .img-product { transform: scale(1.05); }
        
        /* Teks Harga & Tombol Beli */
        .text-price { color: #d63384; font-size: 1.3rem; font-weight: 800; }
        .btn-beli { background-color: #ff69b4; color: white; font-weight: bold; border-radius: 0 20px 20px 0; }
        .btn-beli:hover { background-color: #c2185b; color: white; }
        .btn-cart-yellow { background-color: #f6c23e; color: white; font-weight: bold; border-radius: 20px 0 0 20px; }
        .btn-cart-yellow:hover { background-color: #dfa00e; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-pink shadow fixed-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ url('/') }}" style="font-size: 1.5rem;">
                <i class="fas fa-heart mr-2"></i> Craft Store
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    
                    <li class="nav-item mr-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-cart-nav shadow-sm">
                            <i class="fas fa-shopping-cart mr-1"></i> Keranjang
                        </a>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white font-weight-bold" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 1.1rem;">
                                Halo, {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                
                                @if(Auth::user()->email == 'admin@gmail.com')
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard Admin</a>
                                    <div class="dropdown-divider"></div>
                                @endif
                                
                                <a class="dropdown-item" href="{{ route('user.orders') }}">Riwayat Pesanan</a>
                                
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-nav').submit();">
                                    Keluar
                                </a>
                                <form id="logout-nav" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </li>

                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light rounded-pill px-4 mr-2 font-weight-bold">
                                <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="btn btn-sm btn-light text-pink rounded-pill px-4 font-weight-bold" style="color: #ff69b4;">
                                Daftar
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        
        <div class="text-center mb-5">
            <h1 class="page-title" style="font-size: 2.5rem;">KATALOG PRODUK</h1>
            <p class="text-gray-600" style="font-size: 1.1rem;">Temukan kerajinan tangan lucu favoritmu di sini!</p>
        </div>

        <div class="row">
            @forelse($crafts as $craft)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="card card-product shadow-sm h-100">
                        <div class="img-container">
                            <img src="{{ asset('storage/' . $craft->gambar) }}" class="img-product" alt="{{ $craft->nama_produk }}">
                        </div>

                        <div class="card-body text-center p-3">
                            <h5 class="font-weight-bold text-dark mb-1">{{ $craft->nama_produk }}</h5>
                            <p class="text-muted small mb-2">deskripsi</p>
                            <div class="text-price mb-3">
                                Rp {{ number_format($craft->harga, 0, ',', '.') }}
                            </div>
                            
                            <div class="row no-gutters">
                                <div class="col-6 pr-1">
                                    <form action="{{ route('cart.add', $craft->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-cart-yellow btn-block btn-sm">
                                            <i class="fas fa-shopping-cart"></i> Cart
                                        </button>
                                    </form>
                                </div>
                                <div class="col-6 pl-1">
                                    <a href="{{ route('checkout.show') }}" class="btn btn-beli btn-block btn-sm">
                                        Beli <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> 
            @empty
                <div class="col-12 text-center py-5">
                    <h3 class="text-gray-600">Belum ada produk nih.. 🌸</h3>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>