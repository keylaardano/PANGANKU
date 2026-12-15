<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlamatPengirimanController extends Controller
{
    private function milikSaya()
    {
        return AlamatPengiriman::where('user_id', Auth::id());
    }

    private function formatAlamat($alamat)
    {
        $detail = $alamat->alamat_lengkap ?? '';

        return [
            'id' => $alamat->id,
            'label' => $alamat->label,
            'provinsi' => '',
            'kota' => '',
            'kecamatan' => '',
            'kode_pos' => '',
            'detail' => $detail,
            'alamat_lengkap' => $detail,
            'latitude' => $alamat->latitude,
            'longitude' => $alamat->longitude,
            'utama' => (bool) $alamat->is_primary,
            'is_primary' => (bool) $alamat->is_primary,
            'aktif' => true,
        ];
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'label' => 'required|string|max:50',
            'provinsi' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'detail' => 'nullable|string|max:2000',
            'alamat_lengkap' => 'nullable|string|max:2000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'utama' => 'sometimes|boolean',
            'is_primary' => 'sometimes|boolean',
            'aktif' => 'sometimes|boolean',
        ]);
    }

    private function susunAlamat(array $data)
    {
        $bagian = [
            $data['detail'] ?? null,
            $data['kecamatan'] ?? null,
            $data['kota'] ?? null,
            $data['provinsi'] ?? null,
            $data['kode_pos'] ?? null,
        ];

        $alamat = trim(implode(', ', array_filter(
            $bagian,
            fn ($nilai) => $nilai !== null && $nilai !== ''
        )));

        return $alamat !== ''
            ? $alamat
            : ($data['alamat_lengkap'] ?? '');
    }

    public function index()
    {
        $alamat = $this->milikSaya()
            ->orderByDesc('is_primary')
            ->orderBy('id')
            ->get()
            ->map(fn ($item) => $this->formatAlamat($item));

        return response()->json($alamat);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $alamat = DB::transaction(function () use ($data) {
            $sudahAda = $this->milikSaya()->exists();

            $utama = (bool) (
                $data['utama']
                ?? $data['is_primary']
                ?? false
            );

            if (!$sudahAda) {
                $utama = true;
            }

            if ($utama) {
                $this->milikSaya()->update([
                    'is_primary' => false,
                ]);
            }

            return AlamatPengiriman::create([
                'user_id' => Auth::id(),
                'label' => $data['label'],
                'alamat_lengkap' => $this->susunAlamat($data),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'is_primary' => $utama,
            ]);
        });

        return response()->json([
            'message' => 'Alamat berhasil disimpan.',
            'alamat' => $this->formatAlamat($alamat),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        if ($request->isMethod('delete')) {
            return $this->destroy($id);
        }

        $data = $this->validasi($request);

        $alamat = DB::transaction(function () use ($data, $id) {
            $alamat = $this->milikSaya()
                ->lockForUpdate()
                ->findOrFail($id);

            $utama = (bool) (
                $data['utama']
                ?? $data['is_primary']
                ?? $alamat->is_primary
            );

            if ($utama) {
                $this->milikSaya()
                    ->where('id', '!=', $alamat->id)
                    ->update(['is_primary' => false]);
            }

            $alamat->update([
                'label' => $data['label'],
                'alamat_lengkap' => $this->susunAlamat($data),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'is_primary' => $utama,
            ]);

            return $alamat->fresh();
        });

        return response()->json([
            'message' => 'Alamat berhasil diperbarui.',
            'alamat' => $this->formatAlamat($alamat),
        ]);
    }

    public function aturUtama($id)
    {
        $alamat = DB::transaction(function () use ($id) {
            $alamat = $this->milikSaya()
                ->lockForUpdate()
                ->findOrFail($id);

            $this->milikSaya()->update([
                'is_primary' => false,
            ]);

            $alamat->update([
                'is_primary' => true,
            ]);

            return $alamat->fresh();
        });

        return response()->json([
            'message' => 'Alamat utama berhasil diubah.',
            'alamat' => $this->formatAlamat($alamat),
        ]);
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $alamat = $this->milikSaya()
                ->lockForUpdate()
                ->findOrFail($id);

            $utama = $alamat->is_primary;

            $alamat->delete();

            if ($utama) {
                $pengganti = $this->milikSaya()
                    ->oldest('id')
                    ->first();

                if ($pengganti) {
                    $pengganti->update([
                        'is_primary' => true,
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Alamat berhasil dihapus.',
        ]);
    }
}
