<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestGemini extends Command
{
    protected $signature = 'gemini:test';

    protected $description = 'Check Gemini credentials and configured model without displaying secrets';

    public function handle(): int
    {
        $key = trim((string) config('services.gemini.api_key'));
        $model = trim((string) config('services.gemini.model'));
        if (!$key || !preg_match('/^[a-zA-Z0-9._-]+$/', $model)) {
            $this->error('Konfigurasi Gemini belum valid.');
            return 1;
        }
        try {
            $r = Http::withHeaders(['x-goog-api-key' => $key])->connectTimeout(10)->timeout(120)->post('https://generativelanguage.googleapis.com/v1beta/models/'.$model.':generateContent', ['contents' => [['parts' => [['text' => 'Reply OK']]]]]);
            $this->line('Model: '.$model.' | HTTP '.$r->status());
            if (!$r->successful()) {
                $reason = (string) $r->json('error.details.0.reason');
                if (preg_match('/^[A-Z_]{1,100}$/', $reason)) {
                    $this->error($reason);
                } $this->error('Gemini HTTP '.$r->status().': '.($r->status() === 503 ? 'Layanan sedang sibuk.' : ($r->status() === 429 ? 'Batas permintaan atau kuota.' : 'Periksa konfigurasi dan akses model.')));
                return 1;
            }
            $this->info('Gemini API berhasil merespons.');
            return 0;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->error('Koneksi gagal. Periksa internet dan sertifikat CA PHP.');
            return 1;
        }
    }
}
