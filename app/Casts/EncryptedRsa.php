<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class EncryptedRsa implements CastsAttributes
{
    /**
     * Called every time you READ the attribute (e.g. $user->phone).
     * We decrypt the base64 ciphertext with the private key.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $privateKey = openssl_pkey_get_private(
            file_get_contents(env('RSA_PRIVATE_KEY_PATH')),
            env('RSA_KEY_PASSPHRASE')
        );

        if ($privateKey === false) {
            return '[unable to load private key]';
        }

        $ok = openssl_private_decrypt(
            base64_decode($value),
            $plain,
            $privateKey,
            OPENSSL_PKCS1_OAEP_PADDING
        );

        return $ok ? $plain : '[decryption failed]';
    }

    /**
     * Called every time you WRITE the attribute (e.g. $user->phone = '0400 ...').
     * We encrypt with the public key and store base64 ciphertext.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        if ($value === null || $value === '') {
            return [$key => null];
        }

        $publicKey = openssl_pkey_get_public(
            file_get_contents(env('RSA_PUBLIC_KEY_PATH'))
        );

        openssl_public_encrypt(
            (string) $value,
            $encrypted,
            $publicKey,
            OPENSSL_PKCS1_OAEP_PADDING
        );

        return [$key => base64_encode($encrypted)];
    }
}
