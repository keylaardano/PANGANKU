<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FotoProfilController extends Controller
{
    public function simpan(Request $request)
    {
        $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $user = $request->user();

        $file = $request->file('foto');

        $folder = storage_path('app/private/profil');

        File::ensureDirectoryExists($folder);

        $nama = 'user-' . $user->id . '-' .
            uniqid() . '.' . $file->extension();

        // Simpan foto baru
        $file->move($folder, $nama);

        $fotoLama = $user->foto_profil;

        $link = route('foto.lihat', [
            'nama' => $nama
        ], false);

        // Simpan lokasi foto ke database
        $user->forceFill([
            'foto_profil' => $link
        ])->save();

        // Hapus foto lama jika ada
        if ($fotoLama) {
            $namaLama = basename($fotoLama);

            if ($namaLama !== $nama) {
                File::delete($folder . '/' . $namaLama);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil disimpan.',
            'foto' => $link
        ]);
    }

    public function lihat(string $nama)
    {
        $path = storage_path(
            'app/private/profil/' . basename($nama)
        );

        abort_unless(File::isFile($path), 404);

        return response()->file($path);
    }
}
