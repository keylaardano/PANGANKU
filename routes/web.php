<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Merchant;

use App\Http\Controllers\Buyer\Auth\RegisterController;
use App\Http\Controllers\Buyer\Auth\LoginController;
use App\Http\Controllers\Buyer\Auth\GoogleController;
use App\Http\Controllers\Buyer\ProductDetailController;
use App\Http\Controllers\Buyer\KeranjangController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\XenditWebhookController;
use App\Http\Controllers\Buyer\OrderSuccessController;
use App\Http\Controllers\Buyer\PaymentStatusController;
use App\Http\Controllers\Buyer\DampakController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlamatPengirimanController;
use App\Http\Controllers\FotoProfilController;

// ==========================================
// HALAMAN UMUM
// ==========================================

Route::get('/landing', function () {
    return view('landing');
})->name('landing');

Route::get('/', function () {
    $products = Product::with([
        'merchant',
        'category',
        'images',
    ])
        ->where('status', 'aktif')
        ->whereHas('merchant', fn ($q) => $q->where('toko_aktif', true))
        ->where('stok', '>', 0)
        ->latest()
        ->take(8)
        ->get();

    return view('home', compact('products'));
})->name('home');

Route::get('/home', function () {
    return redirect()->route('home');
})->name('home.alternative');

Route::get('/jelajahi', function () {
    $products = Product::with([
        'merchant',
        'category',
        'images',
    ])
        ->where('status', 'aktif')
        ->whereHas('merchant', fn ($q) => $q->where('toko_aktif', true))
        ->where('stok', '>', 0)
        ->latest()
        ->get();

    $kecamatans = Merchant::query()
        ->whereNotNull('kecamatan')
        ->where('kecamatan', '!=', '')
        ->distinct()
        ->orderBy('kecamatan')
        ->pluck('kecamatan');

    return view('jelajah', compact('products', 'kecamatans'));
})->name('jelajah');

Route::get('/dampak', [DampakController::class, 'index'])
    ->name('dampak');

Route::post('/dampak/ulasan', [DampakController::class, 'storeUlasan'])
    ->middleware('auth:web')
    ->name('dampak.ulasan.store');

Route::get('/test-map', function () {
    return view('test-map');
})->name('test-map');

// ==========================================
// AUTH PEMBELI DAN PENJUAL
// ==========================================

Route::get('/register', function (Request $request) {

    $role = strtolower($request->query('role', 'pembeli'));

    if ($role === 'penjual') {
        return redirect()->route('merchant.register');
    }

    return view('auth.register');

})->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

Route::get('/login', function (Request $request) {

    $role = strtolower($request->query('role', 'pembeli'));

    if ($role === 'penjual') {
        return redirect()->route('merchant.login');
    }

    return view('auth.login');

})->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// ==========================================
// PRODUK
// ==========================================

Route::get('/produk/{id}', [ProductDetailController::class, 'show'])
    ->name('products.show');

// ==========================================
// XENDIT WEBHOOK
// ==========================================

Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle'])
    ->name('xendit.webhook');

// ==========================================
// PESANAN, KERANJANG, CHECKOUT
// ==========================================

Route::middleware('auth:web')->group(function () {

    Route::get('/riwayat-pesanan', [
        \App\Http\Controllers\Buyer\OrderHistoryController::class,
        'index'
    ])->name('buyer.pesanan.index');

    Route::post('/pesanan/{id}/ulasan/{merchant}', [
        \App\Http\Controllers\Buyer\OrderHistoryController::class,
        'review'
    ])->name('buyer.pesanan.review');

    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang/tambah/{productId}', [KeranjangController::class, 'store'])
        ->name('keranjang.store');

    Route::patch('/keranjang/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');

    Route::post('/checkout', [CheckoutController::class, 'prepare'])
        ->name('checkout.prepare');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/simpan', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/pesanan/{id}/berhasil', [OrderSuccessController::class, 'show'])
        ->name('buyer.pesanan.berhasil');

    Route::get('/pesanan/{id}/cek-pembayaran', [PaymentStatusController::class, 'check'])
        ->name('buyer.pesanan.cek-pembayaran');
});

// ==========================================
// PROFIL PEMBELI
// ==========================================

Route::middleware('auth:web')->group(function () {

    Route::get('/profil', function () {
        return view('profil');
    })->name('profil');

    Route::post('/profil/update', [ProfileController::class, 'update'])
        ->name('profil.update');

    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profil.password');

    Route::post('/profil/foto', [ProfileController::class, 'updateFoto'])
        ->name('profil.foto');

    Route::post('/profil/simpan-data', [ProfileController::class, 'simpanData'])
        ->name('profil.simpan-data');

    Route::post('/profil/simpan-foto', [FotoProfilController::class, 'simpan'])
        ->name('profil.simpan-foto');

    Route::get('/foto-profil/{nama}', [FotoProfilController::class, 'lihat'])
        ->name('foto.lihat');

    Route::get('/alamat-pengiriman', [AlamatPengirimanController::class, 'index'])
        ->name('alamat.index');

    Route::post('/alamat-pengiriman', [AlamatPengirimanController::class, 'store'])
        ->name('alamat.store');

    Route::put('/alamat-pengiriman/{id}', [AlamatPengirimanController::class, 'update'])
        ->name('alamat.update');

    Route::delete('/alamat-pengiriman/{id}', [AlamatPengirimanController::class, 'destroy'])
        ->name('alamat.destroy');

    Route::post('/logout', function (Request $request) {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});

// ==========================================
// FOTO PRODUK KATALOG
// ==========================================

Route::get(
    '/katalog/foto/{imageId}',
    [\App\Http\Controllers\Merchant\CatalogPhotoController::class, 'showCatalogPhoto']
)->name('catalog.products.photo');

// ==========================================
// REDIRECT MERCHANT
// ==========================================

Route::redirect('/penjual/dashboard', '/merchant/beranda')
    ->name('merchant.dashboard');

// ==========================================
// ROUTE MERCHANT
// ==========================================

Route::prefix('merchant')->name('merchant.')->group(function () {

    Route::view('/login', 'merchant.login')->name('login');

    Route::view('/register', 'merchant.register')->name('register');

    Route::post('/login', [
        \App\Http\Controllers\Merchant\AuthController::class,
        'login'
    ])->middleware('throttle:10,1')->name('login.store');

    Route::post('/register', [
        \App\Http\Controllers\Merchant\AuthController::class,
        'register'
    ])->middleware('throttle:5,1')->name('register.store');

    Route::middleware(
        \App\Http\Middleware\AuthenticateMerchant::class
    )->group(function () {

        Route::get('/beranda', [
            \App\Http\Controllers\Merchant\DashboardController::class,
            'index'
        ])->name('beranda');

        Route::get('/foto/{imageId}', [
            \App\Http\Controllers\Merchant\CatalogPhotoController::class,
            'showPhoto'
        ])->name('photo');

        Route::get('/produk', [
            \App\Http\Controllers\Merchant\MerchantProductController::class,
            'index'
        ])->name('produk');

        Route::get('/produk/{id}', [
            \App\Http\Controllers\Merchant\MerchantProductController::class,
            'show'
        ])->name('produk.show');

        Route::post('/produk/{id}/edit', [
            \App\Http\Controllers\Merchant\MerchantProductController::class,
            'update'
        ])->name('produk.update');

        Route::post('/produk/{id}/nonaktif', [
            \App\Http\Controllers\Merchant\MerchantProductController::class,
            'destroy'
        ])->name('produk.destroy');

        Route::post('/produk/{id}/scan-ulang', [
            \App\Http\Controllers\Merchant\ProductRescanController::class,
            'analyze'
        ])->middleware('throttle:5,1')->name('produk.rescan');

        Route::post('/produk/{id}/scan-ulang/{scan}/terapkan', [
            \App\Http\Controllers\Merchant\ProductRescanController::class,
            'apply'
        ])->name('produk.rescan.apply');

        Route::get('/pesanan', [
            \App\Http\Controllers\Merchant\OrderController::class,
            'index'
        ])->name('pesanan');

        Route::post('/pesanan/{id}', [
            \App\Http\Controllers\Merchant\OrderController::class,
            'update'
        ])->name('pesanan.update');

        Route::get('/notifikasi', [
            \App\Http\Controllers\Merchant\NotificationController::class,
            'index'
        ])->name('notifikasi');

        Route::post('/notifikasi/baca', [
            \App\Http\Controllers\Merchant\NotificationController::class,
            'read'
        ])->name('notifikasi.baca');

        Route::get('/keuangan', [
            \App\Http\Controllers\Merchant\FinanceController::class,
            'index'
        ])->name('keuangan');

        Route::post('/keuangan/tarik-dana', [
            \App\Http\Controllers\Merchant\FinanceController::class,
            'withdraw'
        ])->middleware('throttle:5,1')->name('keuangan.withdraw');

        Route::get('/profil/image/{kind}', [
            \App\Http\Controllers\Merchant\ProfileController::class,
            'image'
        ])->whereIn('kind', ['photo', 'cover'])->name('profil.image');

        Route::get('/profil', [
            \App\Http\Controllers\Merchant\ProfileController::class,
            'index'
        ])->name('profil');

        Route::post('/profil', [
            \App\Http\Controllers\Merchant\ProfileController::class,
            'update'
        ])->name('profil.update');

        Route::post('/profil/password', [
            \App\Http\Controllers\Merchant\ProfileController::class,
            'password'
        ])->middleware('throttle:5,1')->name('profil.password');

        Route::delete('/profil/account', [
            \App\Http\Controllers\Merchant\ProfileController::class,
            'destroy'
        ])->middleware('throttle:5,1')->name('profil.destroy');

        Route::get('/scan', [
            \App\Http\Controllers\Merchant\ScanController::class,
            'index'
        ])->name('scan');

        Route::post('/scan', [
            \App\Http\Controllers\Merchant\ScanController::class,
            'store'
        ])->name('scan.store');

        Route::get('/scan/{id}', [
            \App\Http\Controllers\Merchant\ScanWorkflowController::class,
            'show'
        ])->name('scan.show');

        Route::get('/scan/{id}/foto/{angle}', [
            \App\Http\Controllers\Merchant\ScanWorkflowController::class,
            'photo'
        ])->name('scan.photo');

        Route::delete('/scan/{id}', [
            \App\Http\Controllers\Merchant\ScanWorkflowController::class,
            'destroy'
        ])->name('scan.destroy');

        Route::patch('/scan/{id}', [
            \App\Http\Controllers\Merchant\ScanWorkflowController::class,
            'update'
        ])->name('scan.update');

        Route::post('/scan/{id}/publish', [
            \App\Http\Controllers\Merchant\ScanWorkflowController::class,
            'publish'
        ])->name('scan.publish');

        Route::post('/logout', [
            \App\Http\Controllers\Merchant\AuthController::class,
            'logout'
        ])->name('logout');
    });

    Route::redirect('/', '/merchant/beranda');
});

// ==========================================
// REDIRECT PENJUAL LAMA
// ==========================================

Route::redirect('/beranda/penjual', '/merchant/beranda');

Route::get('/penjual/{page?}', function ($page = 'beranda') {

    abort_unless(in_array($page, [
        'login',
        'register',
        'beranda',
        'produk',
        'pesanan',
        'keuangan',
        'profil',
        'scan'
    ], true), 404);

    return redirect()->route(
        'merchant.' . $page,
        request()->query()
    );
});
