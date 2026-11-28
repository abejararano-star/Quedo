<?php

use App\Models\User;
use App\Support\AccountPassword;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

$readPassword = function (Command $command): ?string {
    $password = $command->secret('Contraseña para Quedo', false);
    $confirmation = $command->secret('Confirma la contraseña', false);
    if (!is_string($password) || $password !== $confirmation || mb_strlen($password) < 12 || mb_strlen($password) > 128) {
        $command->error('Las dos contraseñas deben coincidir y tener entre 12 y 128 caracteres.');
        return null;
    }
    if (!AccountPassword::canHash($password)) {
        $command->error(AccountPassword::UNSUPPORTED_PASSWORD);
        return null;
    }
    return $password;
};

Artisan::command('quedo:crear-admin {email} {--nombre=Administrador}', function () use ($readPassword) {
    $email = strtolower(trim($this->argument('email')));
    $name = trim($this->option('nombre'));
    $validation = validator(
        ['email' => $email, 'nombre' => $name],
        ['email' => 'required|email|max:190', 'nombre' => 'required|string|min:2|max:100'],
    );
    if ($validation->fails()) {
        $this->error('Usa un correo válido y un nombre de 2 a 100 caracteres.');
        return 1;
    }
    $password = $readPassword($this);
    if ($password === null) return 1;

    $admin = new User;
    $admin->id = (string) Str::ulid();
    $admin->name = $name;
    $admin->email = $email;
    $admin->passwordHash = AccountPassword::hash($password);
    $admin->role = 'ADMIN';
    $admin->isTest = false;
    try {
        $admin->save();
    } catch (UniqueConstraintViolationException) {
        $this->error('Ya existe una cuenta con ese correo.');
        return 1;
    }

    $this->info('Cuenta de administración creada. Puedes ingresar desde /acceso.');
    return 0;
})->purpose('Crea una cuenta de administración mediante la consola');

Artisan::command('quedo:restablecer-clave {email}', function () use ($readPassword) {
    $email = strtolower(trim($this->argument('email')));
    $account = User::where('email', $email)->first();
    if (!$account) {
        $this->error('No existe una cuenta con ese correo.');
        return 1;
    }
    $password = $readPassword($this);
    if ($password === null) return 1;

    $account->passwordHash = AccountPassword::hash($password);
    $account->save();
    $this->info('Contraseña actualizada. La cuenta conserva su perfil y sus anuncios.');
    return 0;
})->purpose('Cambia la contraseña de una cuenta existente mediante la consola');
