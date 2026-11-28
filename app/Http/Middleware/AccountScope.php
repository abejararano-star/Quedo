<?php
namespace App\Http\Middleware;
use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountScope {
    private static function fingerprint(User $user): string {
        return hash_hmac('sha256', $user->passwordHash, config('app.key'));
    }
    public static function stamp(Request $request, User $user): void {
        $request->session()->put('quedo_password_fingerprint', self::fingerprint($user));
    }
    public static function allowsTests(): bool {
        return app()->environment('local') && in_array(parse_url((string) config('app.url'), PHP_URL_HOST), ['localhost','127.0.0.1','[::1]'], true);
    }
    public function handle(Request $request, Closure $next) {
        $user = $request->user();
        $fingerprint = $request->session()->get('quedo_password_fingerprint');
        if ($user && (($user->isTest && !self::allowsTests())
            || !is_string($fingerprint) || !hash_equals(self::fingerprint($user), $fingerprint))) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        $response = $next($request);
        $response->headers->set('Cache-Control','private, no-store');
        $response->headers->set('X-Content-Type-Options','nosniff');
        $response->headers->set('X-Frame-Options','DENY');
        $response->headers->set('Referrer-Policy','strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy',"object-src 'none'; base-uri 'none'; frame-ancestors 'none'");
        return $response;
    }
}
