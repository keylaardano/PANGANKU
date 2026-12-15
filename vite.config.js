import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/checkout.js',
                'resources/js/home.js',
                'resources/js/jelajah.js',
                'resources/js/keranjang.js',
                'resources/js/landing.js',
                'resources/js/merchant/auth.js',
                'resources/js/merchant/keuangan.js',
                'resources/js/merchant/order-detail.js',
                'resources/js/merchant/merchant.js',
                'resources/js/merchant/produk-detail.js',
                'resources/js/merchant/produk.js',
                'resources/js/merchant/profil.js',
                'resources/js/merchant/scan.js',
                'resources/js/order-success.js',
                'resources/js/product-detail.js',
                'resources/css/app.css',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
