<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Admin - Craft Store</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffe6f2; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-register { border: none; border-radius: 20px; width: 450px; overflow: hidden; }
        .btn-pink { background-color: #ff69b4; color: white; border-radius: 50px; font-weight: bold; }
        .btn-pink:hover { background-color: #d63384; color: white; }
    </style>
</head>
<body>
    <div class="card card-register shadow-lg">
        <div class="card-body p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">🌸Register🌸 </h1>
            </div>
            <form class="user" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group"><input type="text" name="name" class="form-control form-control-user" placeholder="Nama Lengkap" required></div>
                <div class="form-group"><input type="email" name="email" class="form-control form-control-user" placeholder="Email Address" required></div>
                <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0"><input type="password" name="password" class="form-control form-control-user" placeholder="Password" required></div>
                    <div class="col-sm-6"><input type="password" name="password_confirmation" class="form-control form-control-user" placeholder="Ulangi Password" required></div>
                </div>
                <button type="submit" class="btn btn-pink btn-user btn-block">Daftar Sekarang</button>
            </form>
            <hr>
            <div class="text-center"><a class="small" href="{{ route('login') }}" style="color: #ff69b4;">Sudah punya akun? Login Disini!</a></div>
        </div>
    </div>
</body>
</html>