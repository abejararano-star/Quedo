<?php

use App\Http\Middleware\AccountScope;
use App\Models\User;
use App\Support\LegalConsent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $error): void {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
});
config([
    'app.key' => 'quedo-test-key',
    'session.driver' => 'array',
    'database.default' => 'sqlite',
    'database.connections.sqlite.database' => ':memory:',
]);

function requireResult(bool $condition, string $description): void
{
    if (!$condition) throw new RuntimeException($description);
    echo "OK $description", PHP_EOL;
}

$fields = ['terms' => 'on', 'privacy' => 'on', 'legal_version' => LegalConsent::VERSION];
foreach (['terms', 'privacy', 'legal_version'] as $field) {
    $invalid = $fields;
    $invalid[$field] = 'obsoleta';
    try {
        LegalConsent::validate(Request::create('/registro', 'POST', $invalid));
        throw new RuntimeException("Se aceptó $field inválido.");
    } catch (ValidationException $error) {
        requireResult(isset($error->errors()[$field]), "se rechaza $field inválido");
    }
}
LegalConsent::validate(Request::create('/registro', 'POST', $fields));
Schema::create('User', function ($table) {
    $table->string('id')->primary();
    $table->string('passwordHash');
    $table->boolean('isTest')->default(false);
});
$migration = require dirname(__DIR__).'/database/migrations/2026_11_28_000001_add_legal_consent_to_user.php';
$migration->up();
$user = new User;
$user->id = 'consent-test';
$user->passwordHash = 'previous-test-hash';
LegalConsent::record($user);
$user->save();
$saved = $user->fresh();
requireResult($saved->termsVersion === LegalConsent::VERSION && $saved->privacyVersion === LegalConsent::VERSION
    && $saved->legalAcceptedAt !== null, 'se registran las versiones y la fecha');

$request = Request::create('/huesped');
$request->setLaravelSession(app('session')->driver());
$request->setUserResolver(fn () => $user);
AccountScope::stamp($request, $user);
$middleware = new AccountScope;
$middleware->handle($request, fn () => response('OK'));
requireResult($request->session()->has('quedo_password_fingerprint'), 'la sesión vigente se conserva');
$user->passwordHash = 'changed-test-hash';
$middleware->handle($request, fn () => response('OK'));
requireResult(!$request->session()->has('quedo_password_fingerprint'), 'la sesión previa se invalida al cambiar la clave');
