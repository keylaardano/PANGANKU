<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $v = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::guard('merchant')->attempt($v)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        } $r->session()->regenerate();
        return redirect()->route('merchant.beranda');
    }

    public function register(Request $r)
    {
        $v = $r->validate(['nama_merchant' => 'required|string|max:150', 'email' => 'required|email|max:255|unique:merchants,email', 'no_hp' => 'required|string|max:20', 'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[0-9]/']]);
        Auth::guard('merchant')->login(Merchant::create($v));
        $r->session()->regenerate();
        return redirect()->route('merchant.profil');
    }

    public function logout(Request $r)
    {
        Auth::guard('merchant')->logout();
        $r->session()->regenerate();
        $r->session()->regenerateToken();
        return redirect()->route('merchant.login');
    }
}
