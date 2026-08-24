<?php

namespace Libs;

class Jwt
{
    private static string $secretKey = '78be1acf11a8c018427d595ae7e867bc345c4b83938d685707ab824cdf7c3275';

    private const ALGORITHM = 'HS256';

    public function __construct(){}

    /**
     * Gera um JWT.
     */
    static function generate(mixed $data, int $expiration = 3600): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => self::ALGORITHM
        ];

        $now = time();

        $payload = [
            'iat' => $now,
            'exp' => $now + $expiration,
            'data' => $data
        ];

        $headerEncoded = self::base64UrlEncode(
            json_encode($header)
        );

        $payloadEncoded = self::base64UrlEncode(
            json_encode($payload)
        );

        $signature = hash_hmac(
            'sha256',
            $headerEncoded . '.' . $payloadEncoded,
            self::$secretKey,
            true
        );

        $signatureEncoded = self::base64UrlEncode($signature);

        return $headerEncoded . '.' .
               $payloadEncoded . '.' .
               $signatureEncoded;
    }

    /**
     * Valida o JWT.
     */
    static function validate(string $token): bool
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return false;
        }

        [$headerEncoded, $payloadEncoded, $signatureEncoded] = $parts;

        $header = json_decode(
            self::base64UrlDecode($headerEncoded),
            true
        );

        $payload = json_decode(
            self::base64UrlDecode($payloadEncoded),
            true
        );

        if (!$header || !$payload) {
            return false;
        }

        // Verifica o algoritmo
        if (($header['alg'] ?? null) !== self::ALGORITHM) {
            return false;
        }

        // Verifica expiração
        if (!isset($payload['exp']) || $payload['exp'] < time()) {
            return false;
        }

        // Recalcula a assinatura
        $signature = hash_hmac(
            'sha256',
            $headerEncoded . '.' . $payloadEncoded,
            self::$secretKey,
            true
        );

        $signatureEncodedCalculated = self::base64UrlEncode($signature);

        // Compara as assinaturas de forma segura
        return hash_equals(
            $signatureEncodedCalculated,
            $signatureEncoded
        );
    }

    /**
     * Decodifica o JWT e retorna os dados.
     *
     * Não valida o token.
     * Use validate() antes.
     */
    static function decode(string $token): ?object
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        $payload = json_decode(
            self::base64UrlDecode($parts[1]));

        if (!is_object($payload)) {
            return null;
        }

        return $payload;
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(
            strtr(
                base64_encode($data),
                '+/',
                '-_'
            ),
            '='
        );
    }

    private static function base64UrlDecode(string $data): string
    {
        return base64_decode(
            strtr(
                $data,
                '-_',
                '+/'
            )
        );
    }
}