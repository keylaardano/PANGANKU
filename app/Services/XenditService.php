<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class XenditService
{
    private function client()
    {
        $secretKey = config('services.xendit.secret_key');
        $baseUrl = config('services.xendit.base_url');

        if (empty($secretKey) || empty($baseUrl)) {
            throw new RuntimeException(
                'Konfigurasi Xendit belum lengkap.'
            );
        }

        return Http::withBasicAuth($secretKey, '')
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout(30)
            ->baseUrl(rtrim($baseUrl, '/'));
    }

    private function get(string $endpoint, array $headers = []): array
    {
        try {
            $response = $this->client()
                ->withHeaders($headers)
                ->get($endpoint);

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Xendit API error. HTTP ' .
                    $response->status() . ': ' .
                    $response->body()
                );
            }

            $result = $response->json();

            if (!is_array($result)) {
                throw new RuntimeException(
                    'Respons Xendit tidak valid.'
                );
            }

            return $result;

        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Xendit.',
                0,
                $e
            );
        }
    }

    public function createPaymentSession(array $params): array
    {
        try {
            $response = $this->client()
                ->post('/sessions', $params);

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Xendit API error. HTTP ' .
                    $response->status() . ': ' .
                    $response->body()
                );
            }

            $result = $response->json();

            if (!is_array($result)) {
                throw new RuntimeException(
                    'Respons Xendit tidak valid.'
                );
            }

            return $result;

        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Xendit.',
                0,
                $e
            );
        }
    }

    public function getPaymentSession(string $sessionId): array
    {
        return $this->get(
            '/sessions/' . urlencode($sessionId)
        );
    }

    public function getPayment(string $paymentId): array
    {
        return $this->get(
            '/v3/payments/' . urlencode($paymentId),
            [
                'api-version' => '2024-11-11',
            ]
        );
    }
}