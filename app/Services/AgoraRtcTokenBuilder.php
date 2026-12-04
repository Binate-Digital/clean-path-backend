<?php

namespace App\Services;

/**
 * Agora AccessToken2 (RTC) builder — activates when AGORA_APP_CERTIFICATE is set.
 * Based on Agora AccessToken2 packing (version 007).
 */
class AgoraRtcTokenBuilder
{
    public const ROLE_PUBLISHER = 1;

    public const ROLE_SUBSCRIBER = 2;

    public function buildToken(
        string $channel,
        int|string $uid,
        int $role = self::ROLE_PUBLISHER,
        ?int $expireSeconds = null
    ): ?string {
        $appId = (string) config('services.agora.app_id');
        $certificate = (string) config('services.agora.app_certificate');
        if ($appId === '' || $certificate === '') {
            return null;
        }

        $ttl = $expireSeconds ?? (int) config('services.agora.token_ttl_seconds', 3600);
        $expire = time() + max(60, $ttl);

        // Privilege map: joinChannel=1, publishAudio=2, publishVideo=3, publishData=4
        $privileges = [
            1 => $expire,
        ];
        if ($role === self::ROLE_PUBLISHER) {
            $privileges[2] = $expire;
            $privileges[3] = $expire;
            $privileges[4] = $expire;
        }

        $service = $this->packServiceRtc((string) $channel, (string) $uid, $privileges);
        $message = $this->packUint32($expire).$this->packUint32(random_int(1, 99999999)).$this->packUint32(1).$service;
        $signature = hash_hmac('sha256', $message, $certificate, true);
        $content = $this->packString($signature).$message;

        return '007'.$appId.base64_encode($content);
    }

    public function isReady(): bool
    {
        return filled(config('services.agora.app_id')) && filled(config('services.agora.app_certificate'));
    }

    private function packServiceRtc(string $channel, string $uid, array $privileges): string
    {
        // Service type 1 = RTC
        $body = $this->packUint16(1)
            .$this->packString($channel)
            .$this->packString($uid === '0' ? '' : $uid)
            .$this->packMapUint32($privileges);

        return $body;
    }

    private function packMapUint32(array $map): string
    {
        ksort($map);
        $out = $this->packUint16(count($map));
        foreach ($map as $key => $value) {
            $out .= $this->packUint16((int) $key).$this->packUint32((int) $value);
        }

        return $out;
    }

    private function packString(string $value): string
    {
        return $this->packUint16(strlen($value)).$value;
    }

    private function packUint16(int $value): string
    {
        return pack('v', $value & 0xFFFF);
    }

    private function packUint32(int $value): string
    {
        return pack('V', $value & 0xFFFFFFFF);
    }
}
