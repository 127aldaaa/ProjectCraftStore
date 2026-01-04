<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Craft Store</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <style>
        body { background-color: #ffe6f2; font-family: 'Nunito', sans-serif; }
        
        /* Navbar Gradient Pink */
        .navbar-pink { background: linear-gradient(90deg, #ff69b4, #d63384); }
        
        /* Judul Halaman */
        .page-title { color: #c2185b; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Card Produk */
        .card-product { border: none; border-radius: 15px; transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden; background: white; }
        .card-product:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(255, 105, 180, 0.2) !important; }
        
        /* Gambar Produk */
        .img-container { height: 250px; width: 100%; background-color: #fff0f5; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .img-product { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .card-product:hover .img-product { transform: scale(1.05); }
        
        /* Teks Harga & Tombol */
        .text-price { color: #d63384; font-size: 1.2rem; font-weight: 800; }
        .btn-cart-direct { background-color: #ff69b4; color: white; font-weight: bold; }
        .btn-cart-direct:hover { background-color: #c2185b; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-pink shadow fixed-top">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ route('home') }}">
                <i class="fas fa-heart mr-2"></i> Craft Store
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    
                    <li class="nav-item mr-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-light text-pink font-weight-bold" style="color: #d63384;">
                            <i class="fas fa-shopping-cart"></i> <span class="d-none d-md-inline">Keranjang</span>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white font-weight-bold" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Halo, {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            
                            @if(Auth::user()->email == 'admin@gmail.com')
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Dashboard Admin
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif
                            
                            <a class="dropdown-item" href="{{ route('user.orders') }}">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i> Riwayat Pesanan
                            </a>
                            
                            <div class="dropdown-divider"></div>
                            
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-nav').submit();">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                            </a>
                            <form id="logout-nav" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        
        <div class="text-center mb-5">
            <h1 class="page-title">KATALOG PRODUK</h1>
            <p class="text-gray-600">temukan kerajinan tangan lucu favoritmu di sini!</p>
        </div>

        <div class="row">
            @forelse($crafts as $craft)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="card card-product shadow-sm h-100">
                        <div class="img-container">
                            <img src="{{ asset('storage/' . $craft->gambar) }}" class="img-product" alt="{{ $craft->nama_produk }}">
                        </div>

                        <div class="card-body text-center p-3">
                            <h5 class="font-weight-bold text-dark mb-1" style="font-size: 1rem;">{{ $craft->nama_produk }}</h5>
                            <p class="text-muted small mb-2">
                                {{ Str::limit($craft->deskripsi, 40) }}
                            </p>
                            <div class="text-price mb-3">
                                Rp {{ number_format($craft->harga, 0, ',', '.') }}
                            </div>
                            
                            <div class="row no-gutters">
                                <div class="col-6 pr-1">
                                    <form action="{{ route('cart.add', $craft->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-block btn-sm text-white font-weight-bold" style="border-radius: 20px 0 0 20px; font-size: 12px;">
                                            <i class="fas fa-cart-plus"></i> Cart
                                        </button>
                                    </form>
                                </div>

                                <div class="col-6 pl-1">
                                    <a href="{{ route('checkout.show') }}" class="btn btn-cart-direct btn-block btn-sm font-weight-bold" style="border-radius: 0 20px 20px 0; font-size: 12px;">
                                        Beli <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> 
            @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-box-open fa-4x" style="color: #ffb6c1;"></i>
                    </div>
                    <h3 class="text-gray-600">Yah, produknya belum ada nih.. 🌸</h3>
                </div>
            @endforelse
        </div>
    </div>

    <footer class="text-center py-4 bg-white shadow-top">
        <p class="mb-0 text-gray-600 font-weight-bold">Copyright &copy; Craft Store By SAA</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>