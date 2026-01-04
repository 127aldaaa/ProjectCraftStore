<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProjectCraftStoreController; 
use App\Models\ProjectCraftStore;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes 
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN DEPAN ---
Route::get('/', function () {
    $crafts = ProjectCraftStore::all(); 
    return view('welcome', compact('crafts'));
});

// --- 2. AUTHENTICATION ---
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        if(Auth::user()->email == 'admin@gmail.com'){
             return redirect()->intended('dashboard'); 
        }
        return redirect()->intended('home');
    }

    return back()->withErrors(['email' => 'Email atau password salah!']);
});

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:8',
    ]);
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);
    Auth::login($user);
    return redirect('/home');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// --- 3. ROUTES USER & ADMIN ---
Route::middleware(['auth'])->group(function () {
    
    // --- KHUSUS ADMIN ---
    Route::get('/dashboard', [ProjectCraftStoreController::class, 'dashboard'])->name('dashboard');

    // CRUD Produk
    Route::resource('products', ProjectCraftStoreController::class);

    // --- KHUSUS USER ---
    Route::get('/home', [UserController::class, 'index'])->name('home');
    
    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'store'])->name('cart.add');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.delete');

    // checkout & order
    Route::get('/checkout', [CartController::class, 'viewCheckout'])->name('checkout.show');
    Route::post('/checkout/process', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('user.orders');
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'index'])->name('user.orders');
});