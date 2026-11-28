<?php

namespace App\Domain;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class FormKey
{
    public static function issue(Request $request, string $purpose): string
    {
        $nonce = Str::random(32);

        return $nonce.'.'.self::sign($request, $purpose, $nonce);
    }

    public static function verify(Request $request, string $purpose, string $token): string
    {
        [$nonce, $signature] = array_pad(explode('.', $token, 2), 2, '');
        if (! preg_match('/^[A-Za-z0-9]{32}$/D', $nonce) || ! hash_equals(self::sign($request, $purpose, $nonce), $signature)) {
            throw ValidationException::withMessages(['form' => 'This form has expired. Reload the page and try again.']);
        }

        return $signature;
    }

    private static function sign(Request $request, string $purpose, string $nonce): string
    {
        return hash_hmac('sha256', $purpose.'|'.$request->session()->token().'|'.$nonce, config('app.key'));
    }
}
