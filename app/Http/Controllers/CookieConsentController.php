<?php

namespace App\Http\Controllers;

use App\Models\CookieConsent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CookieConsentController extends Controller
{
    /**
     * Store user's cookie consent choice in DB and set a browser cookie
     * so we don't show the popup again.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'choice' => ['required', 'in:accepted,declined'],
        ]);

        CookieConsent::create([
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'choice' => $validated['choice'],
        ]);

        return response()->json(['ok' => true])
            ->cookie(
                'cookie_consent',
                $validated['choice'],
                60 * 24 * 365 // 1 year
            );
    }
}

