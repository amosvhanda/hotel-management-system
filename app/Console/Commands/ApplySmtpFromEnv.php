<?php

namespace App\Console\Commands;

use App\Models\SmtpSetting;
use App\Providers\AppServiceProvider;
use Illuminate\Console\Command;

/**
 * Upsert Admin → Email (SMTP) from MAIL_* env so production can use the same
 * Gmail (or other) credentials without committing secrets to git.
 */
class ApplySmtpFromEnv extends Command
{
    protected $signature = 'smtp:apply-env {--force : Overwrite even when smtp_settings.host is already set}';

    protected $description = 'Copy MAIL_* from .env into smtp_settings and apply them';

    public function handle(): int
    {
        $host = config('mail.mailers.smtp.host') ?: env('MAIL_HOST');
        if (blank($host) || in_array($host, ['mailpit', '127.0.0.1', 'localhost', 'null'], true)) {
            $this->warn('MAIL_HOST is empty or local — leaving smtp_settings unchanged.');

            return self::SUCCESS;
        }

        $smtp = SmtpSetting::orderBy('id')->first() ?? new SmtpSetting();
        if ($smtp->exists && filled($smtp->host) && ! $this->option('force')) {
            $this->info("smtp_settings already has host={$smtp->host} (use --force to overwrite).");
            AppServiceProvider::applySmtpSettings();

            return self::SUCCESS;
        }

        $smtp->fill([
            'mailer'       => env('MAIL_MAILER', 'smtp'),
            'host'         => $host,
            'port'         => (string) (env('MAIL_PORT') ?: 587),
            'username'     => env('MAIL_USERNAME'),
            'password'     => env('MAIL_PASSWORD'),
            'encryption'   => env('MAIL_ENCRYPTION', 'tls'),
            'from_address' => env('MAIL_FROM_ADDRESS') ?: $smtp->from_address,
        ])->save();

        AppServiceProvider::flushSmtpCache();
        AppServiceProvider::applySmtpSettings();
        $this->info("SMTP applied: {$smtp->host}:{$smtp->port} from {$smtp->from_address}");

        return self::SUCCESS;
    }
}
