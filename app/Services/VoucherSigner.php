<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;

class VoucherSigner
{
    public function sign(array $payload): string
    {
        $secret = config('services.vouchers.secret');

        if (! $secret) {
            throw new \RuntimeException('Voucher secret is not configured.');
        }

        $issuedAt = CarbonImmutable::now();

        $claims = array_merge([
            'iss' => config('services.vouchers.issuer', config('app.url')),
            'iat' => $issuedAt->timestamp,
        ], $payload);

        $body = $this->encode($claims);
        $signature = $this->encodeSignature($body, $secret);

        return $body.'.'.$signature;
    }

    public function verify(string $token): ?array
    {
        $secret = config('services.vouchers.secret');

        if (! $secret) {
            return null;
        }

        [$body, $signature] = array_pad(explode('.', $token, 2), 2, null);

        if (! $body || ! $signature) {
            return null;
        }

        $expected = $this->encodeSignature($body, $secret);

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $claims = json_decode($this->decode($body), true);

        if (! is_array($claims)) {
            return null;
        }

        $now = CarbonImmutable::now()->timestamp;

        $notBefore = Arr::get($claims, 'nbf');
        if ($notBefore && $now < $notBefore) {
            return null;
        }

        $expiresAt = Arr::get($claims, 'exp');
        if ($expiresAt && $now > $expiresAt) {
            return null;
        }

        return $claims;
    }

    private function encode(array $payload): string
    {
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
    }

    private function decode(string $segment): string
    {
        $padded = strtr($segment, '-_', '+/');
        $padded .= str_repeat('=', 4 - (strlen($padded) % 4 ?: 4));

        return base64_decode($padded) ?: '';
    }

    private function encodeSignature(string $body, string $secret): string
    {
        $hash = hash_hmac('sha256', $body, $secret, true);

        return rtrim(strtr(base64_encode($hash), '+/', '-_'), '=');
    }
}
