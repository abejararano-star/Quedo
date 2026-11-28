<?php

use App\Support\AccountPassword;

require dirname(__DIR__).'/vendor/autoload.php';

function check(bool $condition, string $description): void
{
    if (!$condition) {
        fwrite(STDERR, "Falló: $description".PHP_EOL);
        exit(1);
    }
    echo "OK $description", PHP_EOL;
}

$password = 'Clave de prueba Quedo';
$current = AccountPassword::hash($password);
check(AccountPassword::verify($password, $current), 'una contraseña nueva se verifica');
check(!AccountPassword::verify('clave incorrecta', $current), 'una contraseña incorrecta se rechaza');
check(!AccountPassword::canHash("clave\0alterada"), 'se rechazan caracteres nulos');

$legacy = 'scrypt:00112233445566778899aabbccddeeff:'
    .'0a96fedd2505b117ee22407b76c022fc82c27841202ce5bf19fef77554064b02f5e4035b118965be1695c827d771da9ded369469e7c02f8c6db0af88eb95cc52';
$hasSodium = function_exists('sodium_crypto_pwhash_scryptsalsa208sha256');
check(AccountPassword::verify($password, $legacy) === $hasSodium, 'la contraseña heredada depende de Sodium');
check(!AccountPassword::verify('clave incorrecta', $legacy), 'el acceso heredado rechaza una clave incorrecta');

$maximum = str_repeat('a', 72);
$bcrypt = password_hash($maximum, PASSWORD_BCRYPT);
check(AccountPassword::verify($maximum, $bcrypt), 'las contraseñas bcrypt existentes siguen funcionando');
check(!AccountPassword::verify($maximum.'extra', $bcrypt), 'bcrypt no acepta una contraseña truncada');
