<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectCraftStore;

// WAJIB: Tulisannya harus "class UserController", TIDAK BOLEH "class ShopController"
class UserController extends Controller
{
    public function index()
    {
        $crafts = ProjectCraftStore::all();
        // Pastikan view mengarah ke folder 'user'
        return view('user.index', compact('crafts'));
    }
}