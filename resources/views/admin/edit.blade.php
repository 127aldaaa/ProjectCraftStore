<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Edit Produk - Pink Admin</title>
    
    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <style>
        :root {
            --pink-primary: #ff69b4; 
            --pink-dark: #d63384;
        }
        .bg-pink { background-color: var(--pink-primary); }
        
        .btn-pink { 
            background-color: var(--pink-primary); 
            color: white; 
            font-weight: bold;
            border: none;
        }
        .btn-pink:hover { 
            background-color: var(--pink-dark); 
            color: white; 
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-lg">
                <div class="card-header bg-pink text-white">
                    <h5 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i> Edit Produk</h5>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('admin.update', $craft->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 
                        
                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $craft->nama_produk }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-gray-700">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="{{ $craft->harga }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-gray-700">Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $craft->stok }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ $craft->deskripsi }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Gambar Produk</label>
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <img src="{{ asset('storage/' . $craft->gambar) }}" class="img-fluid rounded shadow-sm">
                                </div>
                                <div class="col-md-9">
                                    <small class="text-muted d-block mb-2">Ganti gambar (Biarkan kosong jika tidak ingin mengubah):</small>
                                    <input type="file" name="gambar" class="form-control-file">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.index') }}" class="btn btn-secondary px-4">Batal</a>
                            
                            <button type="submit" class="btn btn-pink px-4">Simpan Perubahan</button>
                        </div>
                        
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>