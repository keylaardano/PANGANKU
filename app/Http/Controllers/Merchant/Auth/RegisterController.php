<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function create()
    {
        return view('merchant.auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_merchant' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:merchants,email'],
            'no_hp' => ['required', 'string', 'max:20'],

            'kota' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],

            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ]);

        Merchant::create([
            'nama_merchant' => $validated['nama_merchant'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'kota' => $validated['kota'],
            'kecamatan' => $validated['kecamatan'],
            'password' => $validated['password'],
        ]);

        return redirect('/merchant/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
