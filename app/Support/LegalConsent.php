<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LegalConsent
{
    public const VERSION = 'piloto-1';

    public static function validate(Request $request): void
    {
        $request->validate([
            'terms' => 'required|accepted',
            'privacy' => 'required|accepted',
            'legal_version' => ['required', Rule::in([self::VERSION])],
        ]);
    }

    public static function record(User $user): void
    {
        $user->termsVersion = self::VERSION;
        $user->privacyVersion = self::VERSION;
        $user->legalAcceptedAt = now();
    }
}
