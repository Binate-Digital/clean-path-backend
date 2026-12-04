<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use RuntimeException;

/**
 * Application-layer AES-256-GCM for journal bodies.
 * Prefix "gcm:" distinguishes from legacy Laravel Crypt payloads.
 */
class AesGcmEncryptor
{
    public function encrypt(string $plaintext): string
    {
        $key = $this->key();
        $iv = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($cipher === false) {
            throw new RuntimeException('AES-GCM encrypt failed.');
        }

        return 'gcm:'.base64_encode($iv.'|'.$tag.'|'.$cipher);
    }

    public function decrypt(string $payload): string
    {
        if (str_starts_with($payload, 'gcm:')) {
            $raw = base64_decode(substr($payload, 4), true);
            if ($raw === false || ! str_contains($raw, '|')) {
                throw new RuntimeException('Invalid AES-GCM payload.');
            }
            [$iv, $tag, $cipher] = explode('|', $raw, 3);
            $plain = openssl_decrypt($cipher, 'aes-256-gcm', $this->key(), OPENSSL_RAW_DATA, $iv, $tag);
            if ($plain === false) {
                throw new RuntimeException('AES-GCM decrypt failed.');
            }

            return $plain;
        }

        // Legacy Laravel Crypt fallback for older journal rows.
        return Crypt::decryptString($payload);
    }

    private function key(): string
    {
        $configured = (string) config('services.crypto.journal_key', '');
        if ($configured !== '') {
            $decoded = base64_decode($configured, true);

            return $decoded !== false && strlen($decoded) === 32 ? $decoded : hash('sha256', $configured, true);
        }

        $appKey = (string) config('app.key');
        if (str_starts_with($appKey, 'base64:')) {
            $appKey = base64_decode(substr($appKey, 7), true) ?: $appKey;
        }

        return hash('sha256', 'cp-journal|'.$appKey, true);
    }
}
