<?php

namespace App\Http\Controllers;

use App\Services\ContactDeliveryService;
use App\Services\MailConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if (! MailConfigService::canSendContact()) {
            return redirect()
                ->to(url('/#contact'))
                ->withInput()
                ->withErrors(['contact' => MailConfigService::contactConfigurationError()]);
        }

        try {
            app(ContactDeliveryService::class)->send($validated);
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->to(url('/#contact'))
                ->withInput()
                ->withErrors([
                    'contact' => 'We could not send your message right now. Please try again later or email us directly at '.config('contact.recipient').'.',
                ]);
        }

        return redirect()
            ->to(url('/#contact'))
            ->with('contact_success', 'Thank you! Your message has been sent successfully.');
    }
}
