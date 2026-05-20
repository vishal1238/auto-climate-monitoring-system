<?php

namespace App\Services;

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class ContactDeliveryService
{
    /**
     * @param  array{name: string, email: string, message: string}  $contact
     */
    public function send(array $contact): void
    {
        if (MailConfigService::isSmtpDeliverable()) {
            Mail::to(config('contact.recipient'))
                ->send(new ContactFormSubmitted($contact));

            return;
        }

        if (filled(config('services.web3forms.access_key'))) {
            $this->sendViaWeb3Forms($contact);

            return;
        }

        throw new RuntimeException(MailConfigService::contactConfigurationError());
    }

    /**
     * @param  array{name: string, email: string, message: string}  $contact
     */
    private function sendViaWeb3Forms(array $contact): void
    {
        $response = Http::timeout(15)->asJson()->post('https://api.web3forms.com/submit', [
            'access_key' => config('services.web3forms.access_key'),
            'subject' => 'Contact form: '.$contact['name'],
            'from_name' => $contact['name'],
            'email' => $contact['email'],
            'message' => $contact['message'],
        ]);

        if (! $response->successful() || ! $response->json('success')) {
            throw new RuntimeException(
                $response->json('message') ?? 'Contact delivery failed. Please try again later.'
            );
        }
    }
}
