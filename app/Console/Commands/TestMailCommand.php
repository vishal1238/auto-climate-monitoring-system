<?php

namespace App\Console\Commands;

use App\Services\ContactDeliveryService;
use App\Services\MailConfigService;
use Illuminate\Console\Command;
use Throwable;

class TestMailCommand extends Command
{
    protected $signature = 'mail:test {email? : Recipient address (defaults to contact recipient)}';

    protected $description = 'Send a test email to verify SMTP configuration';

    public function handle(): int
    {
        if (! MailConfigService::canSendContact()) {
            $this->error(MailConfigService::contactConfigurationError());

            return self::FAILURE;
        }

        $recipient = $this->argument('email') ?? config('contact.recipient');
        $via = MailConfigService::isSmtpDeliverable() ? 'SMTP ('.config('mail.default').')' : 'Web3Forms';

        $this->info("Sending test contact email to {$recipient} via {$via}");

        try {
            app(ContactDeliveryService::class)->send([
                'name' => 'Mail Test',
                'email' => config('mail.from.address', config('contact.recipient')),
                'message' => 'This is a test message from php artisan mail:test',
            ]);
        } catch (Throwable $e) {
            $this->error('Failed to send: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Test email sent successfully. Check the inbox (and spam folder).');

        return self::SUCCESS;
    }
}
