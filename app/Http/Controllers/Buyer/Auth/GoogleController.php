<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $email = $googleUser->getEmail();
            $googleId = $googleUser->getId();

            // Pastikan email Google sudah terverifikasi.
            if (
                empty($email) ||
                ! ($googleUser->user['verified_email'] ?? false)
            ) {
                return redirect()->route('register')
                    ->with('error', 'Email Google belum terverifikasi.');
            }

            // Cari akun berdasarkan Google ID terlebih dahulu.
            $user = User::where('google_id', $googleId)->first();

            if (! $user) {
                // Jika email sudah terdaftar, hubungkan ke akun tersebut.
                $user = User::where('email', $email)->first();

                if ($user) {
                    // Jangan mengambil alih akun Google lain.
                    if (
                        $user->google_id &&
                        $user->google_id !== $googleId
                    ) {
                        return redirect()->route('login')
                            ->with('error', 'Email sudah terhubung dengan akun Google lain.');
                    }

                    $user->update([
                        'google_id' => $googleId,
                        'verifikasi_email' => $user->verifikasi_email ?? now(),
                    ]);
                } else {
                    // Buat akun baru.
                    $user = User::create([
                        'nama' => $googleUser->getName() ?: 'Pengguna Google',
                        'email' => $email,
                        'google_id' => $googleId,
                        'password' => Str::random(40),
                        'verifikasi_email' => now(),
                    ]);
                }
            }

            Auth::guard('web')->login($user);

            request()->session()->regenerate();

            return redirect()->route('home')
                ->with('success', 'Berhasil masuk menggunakan Google.');

        } catch (Throwable $e) {
            report($e);

            return redirect()->route('register')
                ->with('error', 'Login Google gagal. Silakan coba kembali.');
        }
    }
}
