<?php

namespace App\Domain;

use Illuminate\Http\Request;

final class BangladeshPhone
{
    public static function prepare(Request $request): void
    {
        $phone = $request->input('phone');
        if (is_string($phone)) {
            $normalized = preg_replace('/[\s()-]+/', '', $phone);
            $request->merge(['phone' => preg_replace('/^(?:\+88|0088|88)(?=01)/', '', $normalized)]);
        }
    }

    public static function rules(): array
    {
        return ['required', 'string', 'regex:/^01[3-9][0-9]{8}$/D'];
    }
}
