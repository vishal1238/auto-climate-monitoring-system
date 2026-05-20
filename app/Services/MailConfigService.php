<?php

namespace App\Services;

class MailConfigService
{
    /**
     * @var list<string>
     */
    private const NON_DELIVERING_MAILERS = ['log', 'array'];

    public static function isSmtpDeliverable(): bool
    {
        $mailer = (string) config('mail.default');

        if (in_array($mailer, self::NON_DELIVERING_MAILERS, true)) {
            return false;
        }

        if ($mailer !== 'smtp') {
            return true;
        }

        return filled(config('mail.mailers.smtp.username'))
            && filled(config('mail.mailers.smtp.password'));
    }

    public static function canSendContact(): bool
    {
        return self::isSmtpDeliverable() || filled(config('services.web3forms.access_key'));
    }

    public static function canSendPasswordReset(): bool
    {
        return self::isSmtpDeliverable();
    }

    public static function configurationError(): string
    {
        $mailer = (string) config('mail.default');

        if ($mailer === 'log') {
            return 'Email is not configured for delivery. Set MAIL_MAILER=smtp in .env, add MAIL_PASSWORD (Gmail App Password), then run: php artisan config:clear. Or add a free WEB3FORMS_ACCESS_KEY from https://web3forms.com for the contact form only.';
        }

        if ($mailer === 'smtp' && ! self::isSmtpDeliverable()) {
            return 'Gmail SMTP is incomplete. Set MAIL_PASSWORD to a Gmail App Password (create one at https://myaccount.google.com/apppasswords), then run: php artisan config:clear. Alternatively, add WEB3FORMS_ACCESS_KEY from https://web3forms.com for contact messages only.';
        }

        return 'Email delivery is not configured. Check MAIL_* settings in your .env file.';
    }

    public static function contactConfigurationError(): string
    {
        if (self::canSendContact()) {
            return '';
        }

        return self::configurationError();
    }
}
