<?php

namespace App\Domain;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class StoreSettings
{
    private const KEYS = ['phone', 'secondary_phone', 'address', 'workshop_email', 'search_console', 'analytics', 'pixel'];

    public static function publicValues(): array
    {
        return self::cache()->remember(self::key(), now()->addMinutes(5), fn () => DB::table('site_settings')
            ->whereIn('key', self::KEYS)->whereNotNull('value')->where('value', '<>', '')->pluck('value', 'key')->all());
    }

    public static function invalidate(): void
    {
        self::cache()->forget(self::key());
    }

    private static function cache()
    {
        return Cache::store(app()->environment('testing') ? 'array' : 'file');
    }

    private static function key(): string
    {
        return 'autocare.public-settings.'.app()->environment();
    }
}
