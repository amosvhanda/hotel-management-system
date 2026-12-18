<?php

namespace App\Providers;

use App\Models\SmtpSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const SMTP_CACHE_KEY = 'hotel.smtp_settings';

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $appUrl = (string) config('app.url');

        // Behind Traefik, PHP sees HTTP on the internal network. Always generate
        // absolute links/assets from APP_URL so HTTPS pages never emit http:// assets.
        if (str_starts_with($appUrl, 'https://')) {
            URL::forceRootUrl(rtrim($appUrl, '/'));
            URL::forceScheme('https');
        }

        static::applySmtpSettings();
    }

    /**
     * Use the SMTP details saved in Admin → Settings → SMTP, when they are filled in.
     * Cached so every page load does not hit MySQL / information_schema.
     */
    public static function applySmtpSettings(): void
    {
        try {
            $smtp = Cache::remember(self::SMTP_CACHE_KEY, 3600, function () {
                try {
                    return SmtpSetting::query()->orderBy('id')->first();
                } catch (\Throwable $e) {
                    return null;
                }
            });
        } catch (\Throwable $e) {
            return;
        }

        if (! $smtp || blank($smtp->host)) {
            return;
        }

        Config::set('mail.default', $smtp->mailer ?: 'smtp');
        Config::set('mail.mailers.smtp', array_merge(config('mail.mailers.smtp', []), [
            'transport'  => 'smtp',
            'host'       => $smtp->host,
            'port'       => (int) ($smtp->port ?: 587),
            'username'   => $smtp->username,
            'password'   => $smtp->password,
            'encryption' => $smtp->encryption ?: null,
        ]));

        Config::set('mail.from', [
            'address' => $smtp->from_address ?: config('mail.from.address'),
            'name'    => config('app.name'),
        ]);
    }

    public static function flushSmtpCache(): void
    {
        Cache::forget(self::SMTP_CACHE_KEY);
    }
}
