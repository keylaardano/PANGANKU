<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Menyimpan perubahan data profil:
     * nama, email, dan nomor HP.
     */
    public function simpanData(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                'unique:' . $user->getTable() . ',email,' .
                    $user->getKey() . ',' . $user->getKeyName(),
            ],

            'no_hp' => [
                'sometimes',
                'required',
                'regex:/^\+?[0-9]{9,15}$/',
            ],
        ]);

        $user->forceFill($data);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Data profil berhasil diperbarui.',
            ...$data,
        ]);
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => [
                'required',
            ],

            'password_baru' => [
                'required',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ]);

        $user = $request->user();

        if (!Hash::check($data['password_lama'], $user->password)) {
            throw ValidationException::withMessages([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        DB::table($user->getTable())
            ->where($user->getKeyName(), $user->getKey())
            ->update([
                'password' => Hash::make($data['password_baru']),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.',
        ]);
    }

    /**
     * Method update foto.
     * Proses upload foto menggunakan FotoProfilController.
     */
    public function updateFoto(Request $request)
    {
        return redirect()->route('profil');
    }
}
