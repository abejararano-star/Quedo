<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Support\LegalConsent;
use App\Support\AccountPassword;
use App\Http\Middleware\AccountScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class Account {
    public function login(Request $r) {
        $data = $r->validate(['email'=>'required|email|max:190','password'=>'required|string|max:128']);
        $key = 'login-email:'.hash_hmac('sha256',strtolower($data['email']),config('app.key'));
        if (RateLimiter::tooManyAttempts($key,10)) throw ValidationException::withMessages(['email'=>'Espera unos minutos antes de volver a intentar.']);
        $user = User::where('email', strtolower($data['email']))->first();
        $valid = AccountPassword::verify($data['password'], $user?->passwordHash ?? AccountPassword::DUMMY_HASH);
        if (!$user || !$valid || ($user->isTest && !AccountScope::allowsTests())) {
            RateLimiter::hit($key,900);
            throw ValidationException::withMessages(['email'=>'Revisa el correo y la contraseña.']);
        }
        Auth::login($user);
        AccountScope::stamp($r, $user);
        RateLimiter::clear($key);
        $r->session()->regenerate();
        return redirect($user->panel());
    }
    public function register(Request $r) {
        $data = $r->validate(['name'=>'required|string|min:2|max:100','email'=>'required|email|max:190|unique:User,email',
            'password'=>'required|string|min:12|max:128','perfil'=>'required|in:huesped,anfitrion']);
        LegalConsent::validate($r);
        if (!AccountPassword::canHash($data['password'])) {
            throw ValidationException::withMessages(['password' => AccountPassword::UNSUPPORTED_PASSWORD]);
        }
        $user = new User;
        $user->id = (string) Str::ulid();
        $user->name = $data['name'];
        $user->email = strtolower($data['email']);
        $user->passwordHash = AccountPassword::hash($data['password']);
        $user->role = $data['perfil'] === 'anfitrion' ? 'HOST' : 'GUEST';
        LegalConsent::record($user);
        $user->save();
        Auth::login($user);
        AccountScope::stamp($r, $user);
        $r->session()->regenerate();
        return redirect($user->panel());
    }
    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
