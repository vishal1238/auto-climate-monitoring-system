<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Auto Climate Monitoring System') }}</title>

    {{-- Bootstrap and Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        /* Page background with dark overlay for better readability */
        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-image:
                linear-gradient(rgba(12, 20, 14, 0.72), rgba(12, 20, 14, 0.72)),
                url("https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=1500&q=80");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Glassmorphism authentication card style */
        .auth-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 1.1rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.16);
            animation: cardFadeIn 0.7s ease;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #ffffff;
            background: linear-gradient(135deg, #1b7f3a, #2ca24f);
            box-shadow: 0 10px 18px rgba(27, 127, 58, 0.35);
        }

        .brand-text {
            color: #f3fff6;
            letter-spacing: 0.4px;
        }

        .input-icon-group .input-group-text {
            border-radius: 0.9rem 0 0 0.9rem;
            border-color: #d4e9da;
            background-color: #f3fbf5;
            color: #1b7f3a;
        }

        .input-icon-group .form-control {
            border-radius: 0 0.9rem 0.9rem 0;
            border-color: #d4e9da;
            padding: 0.8rem 0.95rem;
        }

        .input-icon-group .form-control:focus {
            border-color: #27a148;
            box-shadow: 0 0 0 0.2rem rgba(39, 161, 72, 0.18);
        }

        .btn-auth {
            background: linear-gradient(135deg, #1b7f3a, #2ca24f);
            border: none;
            color: #fff;
            border-radius: 0.9rem;
            transition: all 0.25s ease;
            box-shadow: 0 10px 18px rgba(27, 127, 58, 0.26);
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 22px rgba(27, 127, 58, 0.35);
            color: #fff;
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    @php
        $isRegisterPage = request()->routeIs('register');
    @endphp

    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-4 mb-md-5">
                <a href="{{ url('/') }}" class="text-decoration-none d-inline-block">
                    <span class="brand-logo mb-3">
                        <i class="fa-solid fa-leaf"></i>
                    </span>
                    <h2 class="brand-text fw-bold mb-0">Auto Climate</h2>
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 {{ $isRegisterPage ? 'col-md-10 col-lg-8' : 'col-md-8 col-lg-5' }}">
                <div class="auth-card p-4 p-md-5">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.cookie-consent')
</body>
</html>
