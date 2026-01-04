<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fc; font-family: 'Nunito', sans-serif; }
        .sidebar { min-height: 100vh; background-color: #ff69b4; color: white; padding-top: 20px; }
        .nav-link { color: rgba(255,255,255,0.9); padding: 10px 20px; font-weight: 600; text-decoration: none; display: block; }
        .nav-link:hover { color: white; padding-left: 30px; transition: 0.3s; background: rgba(255,255,255,0.1); }
        .btn-pink { background-color: #ff69b4; color: white; border: none; font-weight: bold; }
        .btn-pink:hover { background-color: #d63384; color: white; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>

<div class="d-flex">
    
    <div class="sidebar col-md-2 d-none d-md-block">
        <div class="text-center font-weight-bold mb-4" style="font-size: 1.2rem;">
            <i class="fas fa-laugh-wink mr-2"></i> Craft Store
        </div>
        
        <ul style="list-style: none; padding: 0;">
            <li>
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt mr-2" style="width:20px; text-align:center;"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" class="nav-link text-white font-weight-bold" style="background: rgba(255,255,255,0.2);">
                    <i class="fas fa-box mr-2" style="width:20px; text-align:center;"></i> Data Produk
                </a>
            </li>
            <li class="mt-4">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                    <i class="fas fa-sign-out-alt mr-2" style="width:20px; text-align:center;"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
        </ul>
    </div>

    <div class="col-md-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold text-secondary">Manajemen Produk</h2>
            <a href="{{ route('products.create') }}" class="btn btn-pink shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Produk
            </a>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success border-0 shadow-sm">
                <i class="fas fa-check-circle mr-1"></i> {{ $message }}
            </div>
        @endif

        <div class="card border-0 shadow-sm p-3 bg-white">
            <h5 class="card-title text-pink mb-3 font-weight-bold" style="color: #ff69b4;">Daftar Barang Tersedia</h5>
            
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="10%">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($crafts as $key => $craft)
                        <tr>
                            <td class="text-center align-middle">{{ $key + 1 }}</td>
                            <td class="text-center align-middle">
                                <img src="{{ asset('storage/' . $craft->gambar) }}" class="img-thumb shadow-sm">
                            </td>
                            <td class="align-middle font-weight-bold">{{ $craft->nama_produk }}</td>
                            <td class="align-middle text-muted small">{{ Str::limit($craft->deskripsi, 50) }}</td>
                            <td class="align-middle text-pink font-weight-bold">Rp {{ number_format($craft->harga, 0, ',', '.') }}</td>
                            <td class="align-middle">
                                <span class="badge badge-light border px-2 py-1">{{ $craft->stok }} pcs</span>
                            </td>
                            <td class="align-middle text-center">
                                <form action="{{ route('products.destroy', $craft->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                    <a href="{{ route('products.edit', $craft->id) }}" class="btn btn-sm btn-pink rounded-circle" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    
                                    @csrf 
                                    @method('DELETE')
                                    
                                    <button type="submit" class="btn btn-sm btn-danger rounded-circle" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 text-gray-300"></i>
                                <p>Belum ada produk. Yuk tambah sekarang!</p>
                            </td>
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