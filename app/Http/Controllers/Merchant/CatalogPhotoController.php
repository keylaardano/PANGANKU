<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatalogPhotoController extends Controller
{
    public function uploadPhotos(Request $request, $productId)
    {
        $merchant = Auth::guard('merchant')->user();

        if (!$merchant) {
            abort(401, 'Silakan login sebagai merchant.');
        }

        $product = Product::where('id', $productId)
            ->where('merchant_id', $merchant->id)
            ->firstOrFail();

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:5'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'sudut_foto' => ['nullable', 'array'],
            'sudut_foto.*' => ['nullable', 'in:depan,samping,atas'],
        ]);

        $uploadedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $merchant,
                $product,
                &$uploadedFiles
            ) {
                foreach ($request->file('photos') as $index => $photo) {
                    $sudutFoto = $request->input("sudut_foto.$index", 'depan');

                    $path = Storage::disk('product_photos')->putFile(
                        'merchant_' . $merchant->id,
                        $photo
                    );

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan foto produk.');
                    }

                    $uploadedFiles[] = $path;

                    ProductImage::create([
                        'product_id' => $product->id,
                        'foto_produk' => $path,
                        'sudut_foto' => $sudutFoto,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('product_photos')->delete($path);
            }

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto produk berhasil diunggah!',
            'product_id' => $product->id,
        ], 201);
    }

    /**
     * Foto khusus merchant pemilik produk.
     */
    public function showPhoto($imageId)
    {
        $merchant = Auth::guard('merchant')->user();

        if (!$merchant) {
            abort(401);
        }

        $image = ProductImage::where('id', $imageId)
            ->whereHas('product', function ($query) use ($merchant) {
                $query->where('merchant_id', $merchant->id);
            })
            ->firstOrFail();

        return $this->sendPhoto($image);
    }

    /**
     * Foto katalog dan riwayat pesanan pembeli.
     */
    public function showCatalogPhoto($imageId)
    {
        $image = ProductImage::where('id', $imageId)->firstOrFail();

        return $this->sendPhoto($image);
    }

    /**
     * Mengambil foto dari disk yang benar.
     */
    private function sendPhoto(ProductImage $image)
    {
        $disk = Storage::disk('product_photos');

        if (!$disk->exists($image->foto_produk)) {
            $disk = Storage::disk('public');
        }

        abort_unless(
            $disk->exists($image->foto_produk),
            404,
            'Foto produk tidak ditemukan.'
        );

        return response()->file(
            $disk->path($image->foto_produk),
            [
                'Content-Type' => $disk->mimeType($image->foto_produk)
                    ?: 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        );
    }

    public function deletePhoto($imageId)
    {
        $merchant = Auth::guard('merchant')->user();

        if (!$merchant) {
            abort(401);
        }

        $image = ProductImage::where('id', $imageId)
            ->whereHas('product', function ($query) use ($merchant) {
                $query->where('merchant_id', $merchant->id);
            })
            ->firstOrFail();

        Storage::disk('product_photos')->delete($image->foto_produk);

        $image->delete();

        return back()->with('success', 'Foto produk berhasil dihapus!');
    }
}
