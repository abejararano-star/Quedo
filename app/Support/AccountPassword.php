<?php

namespace App\Support;

class AccountPassword
{
    public const DUMMY_HASH = '$2y$12$roGY4pFAhtUg/aoYTuIpzudrx4P4peJasF.CS4v2NwZTbsqS7j6KC';
    public const UNSUPPORTED_PASSWORD = 'La contraseña contiene un carácter inválido o supera el tamaño admitido por el servidor.';

    public static function canHash(string $password): bool
    {
        return !str_contains($password, "\0") && (defined('PASSWORD_ARGON2ID') || strlen($password) <= 72);
    }

    public static function hash(string $password): string
    {
        return defined('PASSWORD_ARGON2ID')
            ? password_hash($password, PASSWORD_ARGON2ID)
            : password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verify(string $password, string $hash): bool
    {
        if (preg_match('/^scrypt:([a-f0-9]{32}):([a-f0-9]{128})$/D', $hash, $legacy)) {
            if (!function_exists('sodium_crypto_pwhash_scryptsalsa208sha256')) {
                password_verify($password, self::DUMMY_HASH);
                return false;
            }
            $derived = sodium_crypto_pwhash_scryptsalsa208sha256(64, $password, $legacy[1], 524288, 16777216);
            return hash_equals(hex2bin($legacy[2]), $derived);
        }

        if (password_get_info($hash)['algoName'] === 'bcrypt'
            && (strlen($password) > 72 || str_contains($password, "\0"))) {
            return false;
        }
        return password_verify($password, $hash);
    }
}
