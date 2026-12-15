<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Validation\Rule;
use App\Models\{Merchant,Product,Category,ProductImage,ProductScan,Order,OrderItem,Notification,Review};

class ProfileController extends Controller
{
    public function index(Request $r)
    {
        $m = $r->user('merchant');
        $toko = (object) ['nama' => $m->nama_merchant, 'pemilik' => $m->nama_pemilik, 'kategori' => $m->kategori_toko, 'email' => $m->email, 'telepon' => $m->no_hp, 'jam_buka' => $m->jam_buka, 'kota' => $m->kota, 'alamat' => $m->alamat_lengkap, 'deskripsi' => $m->deskripsi, 'aktif' => $m->toko_aktif, 'foto' => $m->foto_toko, 'sampul' => $m->foto_sampul];
        return view('merchant.profil', ['toko' => $toko, 'jumlahProduk' => $m->products()->count(), 'jumlahPesanan' => $m->orderItems()->distinct()->count('order_id'), 'rating' => $m->reviews()->avg('rating')]);
    }

    public function image(Request $r, string $kind)
    {
        $m = $r->user('merchant');
        abort_unless(in_array($kind, ['photo', 'cover'], true), 404);
        $path = $kind === 'photo' ? $m->foto_toko : $m->foto_sampul;
        $disk = Storage::disk('public');
        abort_unless($path && $disk->exists($path), 404);
        $content = $disk->get($path);
        $info = is_string($content) ? @getimagesizefromstring($content) : false;
        abort_unless($info && in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true), 404);
        return response($content, 200, ['Content-Type' => $info['mime'], 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function saveMedia(Request $r)
    {
        $m = $r->user('merchant');
        $v = $r->validate(['media_kind' => 'required|in:photo,cover', 'remove_media' => 'nullable|boolean', 'media' => 'required_unless:remove_media,1|nullable|image|mimes:jpeg,png,webp|max:5120']);
        $field = $v['media_kind'] === 'photo' ? 'foto_toko' : 'foto_sampul';
        $path = null;
        if (!$r->boolean('remove_media')) {
            $path = $r->file('media')->store('merchants/'.$m->id, 'public');
            if (!$path) {
                abort(500, 'Gagal menyimpan foto.');
            }
        }
        try {
            $m->{$field} = $path;
            $m->saveOrFail();
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            } throw $e;
        }
        return response()->json(['url' => $m->profileImageDataUri($v['media_kind']), 'message' => 'Perubahan foto berhasil disimpan.']);
    }

    public function update(Request $r)
    {
        if ($r->has('shop_visibility')) {
            $v = $r->validate(['shop_visibility' => 'required|boolean']);
            $m = $r->user('merchant');
            $m->toko_aktif = (bool) $v['shop_visibility'];
            $m->saveOrFail();
            return response()->json(['active' => (bool) $m->fresh()->toko_aktif]);
        }if ($r->has('media_kind')) {
            return $this->saveMedia($r);
        }$m = $r->user('merchant');
        $v = $r->validate(['nama' => 'required|string|max:150', 'pemilik' => 'nullable|string|max:60', 'kategori' => 'nullable|string|max:50', 'email' => ['required', 'email', 'max:255', Rule::unique('merchants', 'email')->ignore($m->id)], 'telepon' => 'required|string|max:20', 'jam_buka' => 'nullable|string|max:100', 'kota' => 'nullable|string|max:100', 'alamat' => 'nullable|string', 'deskripsi' => 'nullable|string', 'foto_toko' => 'nullable|image|mimes:jpeg,png,webp|max:5120', 'foto_sampul' => 'nullable|image|mimes:jpeg,png,webp|max:5120']);
        $data = ['nama_merchant' => $v['nama'], 'nama_pemilik' => $v['pemilik'] ?? null, 'kategori_toko' => $v['kategori'] ?? null, 'email' => $v['email'], 'no_hp' => $v['telepon'], 'jam_buka' => $v['jam_buka'] ?? null, 'kota' => $v['kota'] ?? null, 'alamat_lengkap' => $v['alamat'] ?? null, 'deskripsi' => $v['deskripsi'] ?? null];
        if ($r->hasAny(['latitude', 'longitude'])) {
            $coords = $r->validate([
                'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
                'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            ]);
            $data['latitude'] = $coords['latitude'] ?? null;
            $data['longitude'] = $coords['longitude'] ?? null;
            if ((string) $m->latitude !== (string) $data['latitude'] || (string) $m->longitude !== (string) $data['longitude']) {
                $data['google_place_id'] = null;
            }
        }
        if ($m->email !== $v['email']) {
            $data['verifikasi_email'] = null;
        }$newFiles = [];
        try {
            foreach (['foto_toko', 'foto_sampul'] as $k) {
                if ($r->hasFile($k)) {
                    $path = $r->file($k)->store('merchants', 'public');
                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan foto.');
                    } $newFiles[] = $path;
                    $data[$k] = $path;
                }
            }if ($r->boolean('hapus_sampul') && !$r->hasFile('foto_sampul')) {
                $data['foto_sampul'] = null;
            } if ($r->boolean('hapus_foto') && !$r->hasFile('foto_toko')) {
                $data['foto_toko'] = null;
            }  $messages = ['status' => 'Profil berhasil disimpan.'];
            foreach (['foto_toko' => 'profile_photo', 'foto_sampul' => 'profile_cover'] as $field => $key) {
                if (array_key_exists($field, $data) && $m->{$field} !== $data[$field]) {
                    $messages[$key] = $data[$field] === null ? 'Foto berhasil dihapus.' : 'Foto berhasil diperbarui.';
                }
            }  $m->update($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newFiles);
            throw $e;
        } $m->refresh();
        if ($r->expectsJson()) {
            return response()->json(['messages' => $messages, 'photo' => $m->profileImageDataUri('photo'), 'cover' => $m->profileImageDataUri('cover'), 'verified' => (bool) $m->verifikasi_email]);
        }return back()->with($messages);
    }

    public function password(Request $r)
    {
        $m = $r->user('merchant');
        $v = $r->validateWithBag('password', [
            'current_password' => ['required', 'string', 'current_password:merchant'],
            'password' => ['required', 'string', 'min:8', 'different:current_password', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.string' => 'Password saat ini harus berupa teks.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
            'password.regex' => 'Password harus mengandung minimal satu huruf kapital dan satu angka.',
            'password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_confirmation.string' => 'Konfirmasi password baru harus berupa teks.',
            'password_confirmation.same' => 'Konfirmasi password baru tidak sesuai.',
        ]);
        $m->update(['password' => $v['password']]);
        $r->session()->regenerate();
        if ($r->expectsJson()) {
            return response()->json(['message' => 'Password berhasil diperbarui.', 'token' => $r->session()->token()]);
        }
        return back()->with('profile_password', 'Password berhasil diperbarui.');
    }

    public function destroy(Request $r)
    {
        // Confirmation is presented in the authenticated profile UI; CSRF and transaction checks remain.
        $m = $r->user('merchant');
        try {
            DB::transaction(function () use ($m) {
                $locked = Merchant::query()->lockForUpdate()->findOrFail($m->id);
                if ($locked->orderItems()->exists() || $locked->reviews()->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['confirmation' => 'Akun memiliki riwayat transaksi atau ulasan. Hubungi pengelola untuk penghapusan akun.'])->errorBag('delete');
                }
                $locked->delete();
            });
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
            if ($r->expectsJson()) {
                return response()->json(['errors' => ['confirmation' => ['Akun tidak dapat dihapus karena masih memiliki data terkait.']]], 422);
            } return back()->withErrors(['confirmation' => 'Akun tidak dapat dihapus karena masih memiliki data terkait.'], 'delete');
        }
        Auth::guard('merchant')->logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        if ($r->expectsJson()) {
            return response()->json(['redirect' => route('merchant.login')]);
        }
        return redirect()->route('merchant.login');
    }
}
