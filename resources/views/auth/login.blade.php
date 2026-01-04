<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffe6f2; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-login { border: none; border-radius: 20px; width: 400px; overflow: hidden; }
        .btn-pink { background-color: #ff69b4; color: white; border-radius: 50px; font-weight: bold; }
        .btn-pink:hover { background-color: #d63384; color: white; }
    </style>
</head>
<body>
    <div class="card card-login shadow-lg">
        <div class="card-body p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">🌸Login🌸</h1>
            </div>
            <form class="user" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" class="form-control form-control-user" placeholder="Email Address..." required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-pink btn-user btn-block">Masuk</button>
            </form>
            <hr>
            <div class="text-center"><a class="small" href="{{ route('register') }}" style="color: #ff69b4;">Belum punya akun? Daftar!</a></div>
        </div>
    </div>
</body>
</html>