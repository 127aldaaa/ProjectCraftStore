<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fc; font-family: 'Nunito', sans-serif; }
        .btn-pink { background-color: #ff69b4; color: white; border: none; font-weight: bold; }
        .btn-pink:hover { background-color: #d63384; color: white; }
        .card-header-pink { background-color: #ff69b4; color: white; font-weight: 700; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header-pink card-header">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Produk Baru
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Gantungan Kunci Macrame" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" placeholder="15000" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Stok (Pcs)</label>
                                    <input type="number" name="stok" class="form-control" placeholder="10" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Deskripsi Produk</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan detail produk..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Upload Gambar Produk</label>
                            <input type="file" name="gambar" class="form-control-file" required>
                            <small class="text-muted">Format: JPG, PNG. Maks 2MB.</small>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-pink btn-block shadow">SIMPAN PRODUK</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-block mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>