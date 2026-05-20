@php
    $hasConsent = request()->cookie('cookie_consent') !== null;
@endphp

@if(!$hasConsent)
    <div id="cookieConsentBanner" class="cookie-banner shadow-lg">
        <div class="d-flex align-items-start gap-3">
            <div class="cookie-icon">
                <i class="fa-solid fa-cookie-bite"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold mb-1">We use cookies</div>
                <div class="small text-muted">
                    We use cookies to improve your experience and help this system work smoothly.
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" type="button" onclick="saveCookieChoice('declined')">
                    Decline
                </button>
                <button class="btn btn-sm btn-green rounded-pill px-3" type="button" onclick="saveCookieChoice('accepted')">
                    Accept
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Cookie consent banner (beginner-friendly, lightweight) */
        .cookie-banner {
            position: fixed;
            left: 1rem;
            right: 1rem;
            bottom: 1rem;
            z-index: 2000;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 18px;
            padding: 1rem 1.1rem;
            animation: cookieSlideUp .35s ease;
        }

        .cookie-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1b7f3a, #2ca24f);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        @keyframes cookieSlideUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (min-width: 992px) {
            .cookie-banner {
                max-width: 980px;
                margin: 0 auto;
            }
        }
    </style>

    <script>
        async function saveCookieChoice(choice) {
            const banner = document.getElementById('cookieConsentBanner');

            try {
                await fetch("{{ route('cookie-consent.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ choice })
                });
            } catch (e) {
                // If request fails, we still hide the banner to avoid blocking UX.
            }

            if (banner) banner.remove();
        }
    </script>
@endif

