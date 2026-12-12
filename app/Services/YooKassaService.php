<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class YooKassaService
{
    private const API_URL = 'https://api.yookassa.ru/v3';

    /**
     * @return array<string, mixed>|null
     */
    public function createRedirectPayment(array $payload, string $idempotenceKey): ?array
    {
        try {
            $response = $this->client()
                ->retry(2, 1000, fn (Throwable $e) => $e instanceof ConnectionException)
                ->withHeaders(['Idempotence-Key' => $idempotenceKey])
                ->post(self::API_URL.'/payments', $payload);
        } catch (ConnectionException $e) {
            Log::warning('YooKassa: ошибка соединения при создании платежа', ['error' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('YooKassa: ошибка создания платежа', ['status' => $response->status(), 'body' => $response->json()]);

            return null;
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPayment(string $paymentId): ?array
    {
        try {
            $response = $this->client()
                ->retry(2, 1000, fn (Throwable $e) => $e instanceof ConnectionException)
                ->get(self::API_URL.'/payments/'.$paymentId);
        } catch (ConnectionException $e) {
            Log::warning('YooKassa: ошибка соединения при получении платежа', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return null;
        }

        return $response->successful() ? $response->json() : null;
    }

    private function client()
    {
        return Http::withBasicAuth(
            config('services.yookassa.shop_id'),
            config('services.yookassa.secret_key'),
        )
            ->connectTimeout(5)
            ->timeout(15)
            ->acceptJson()
            ->withOptions(['proxy' => ['no' => 'api.yookassa.ru']]);
    }
}
