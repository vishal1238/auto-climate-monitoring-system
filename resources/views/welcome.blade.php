<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auto Climate Monitoring System — Smart Agriculture SaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --green: #22c55e;
            --green-dark: #15803d;
            --cyan: #06b6d4;
            --dark: #0b1220;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.18);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: "Inter", sans-serif;
            color: #e5eef5;
            background: var(--dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .display-font {
            font-family: "Space Grotesk", sans-serif;
        }

        .navbar-future {
            background: rgba(8, 15, 28, 0.72);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .navbar-future.scrolled {
            background: rgba(8, 15, 28, 0.92);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        }

        .nav-link-future {
            color: rgba(255, 255, 255, 0.78) !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link-future:hover { color: #fff !important; }

        .btn-glow {
            background: linear-gradient(135deg, #22c55e, #06b6d4);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.85rem 1.8rem;
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.35);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(34, 197, 94, 0.5);
            color: #fff;
        }

        .btn-outline-glow {
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            border-radius: 999px;
            padding: 0.85rem 1.8rem;
            font-weight: 600;
            backdrop-filter: blur(8px);
            transition: all 0.25s ease;
        }

        .btn-outline-glow:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            transform: translateY(-2px);
        }

        .hero-future {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            padding: 7rem 0 4rem;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 15% 20%, rgba(34, 197, 94, 0.25), transparent 40%),
                radial-gradient(circle at 85% 10%, rgba(6, 182, 212, 0.22), transparent 35%),
                radial-gradient(circle at 50% 80%, rgba(21, 128, 61, 0.18), transparent 45%),
                linear-gradient(160deg, #071018 0%, #0b1220 45%, #0f1a2e 100%);
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(circle at center, black, transparent 75%);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            animation: floatOrb 8s ease-in-out infinite;
        }

        .orb-1 { width: 280px; height: 280px; top: 12%; left: 8%; background: rgba(34,197,94,0.15); animation-delay: 0s; }
        .orb-2 { width: 200px; height: 200px; top: 55%; right: 10%; background: rgba(6,182,212,0.14); animation-delay: 2s; }
        .orb-3 { width: 140px; height: 140px; bottom: 15%; left: 35%; background: rgba(59,130,246,0.12); animation-delay: 4s; }

        @keyframes floatOrb {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-18px) scale(1.05); }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #86efac;
            font-size: 0.85rem;
            font-weight: 600;
            animation: fadeUp 0.8s ease;
        }

        .hero-title {
            font-size: clamp(2.4rem, 5vw, 4.2rem);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -0.02em;
            animation: fadeUp 0.9s ease 0.1s both;
        }

        .gradient-text {
            background: linear-gradient(135deg, #86efac, #22d3ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            color: rgba(229, 238, 245, 0.78);
            font-size: 1.12rem;
            max-width: 620px;
            animation: fadeUp 1s ease 0.2s both;
        }

        .hero-actions { animation: fadeUp 1s ease 0.3s both; }

        .glass-panel {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(18px);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .glass-panel:hover {
            transform: translateY(-6px);
            border-color: rgba(34, 197, 94, 0.35);
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.35);
        }

        .stat-pill {
            padding: 1rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-value {
            font-family: "Space Grotesk", sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.6); }
            70% { box-shadow: 0 0 0 12px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .section-dark {
            padding: 5.5rem 0;
            position: relative;
        }

        .section-alt {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.04));
        }

        .feature-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(34,197,94,0.25), rgba(6,182,212,0.2));
            color: #86efac;
            font-size: 1.2rem;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .chart-wrap { height: 280px; }

        .contact-glass {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            border-radius: 24px;
        }

        .form-control-future {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            border-radius: 12px;
            padding: 0.85rem 1rem;
        }

        .form-control-future:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(34, 197, 94, 0.5);
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.15);
            color: #fff;
        }

        .form-control-future::placeholder { color: rgba(255,255,255,0.45); }

        .footer-future {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 3rem 0 1.5rem;
            color: rgba(255,255,255,0.65);
        }

        .footer-future a { color: rgba(255,255,255,0.75); text-decoration: none; }
        .footer-future a:hover { color: #86efac; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 991.98px) {
            .hero-future { padding-top: 6rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-future fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold display-font" href="#home">
                <i class="fa-solid fa-leaf text-success me-2"></i>Auto Climate
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#live-data">Live Data</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#weather">Weather</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#crop-ai">Crop AI</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-future" href="#contact">Contact</a></li>
                </ul>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-glow btn-sm">Dashboard</a>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-glow btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-glow btn-sm">Get Started</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <section id="home" class="hero-future">
        <div class="hero-bg"></div>
        <div class="hero-grid"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge mb-3">
                        <span class="pulse-dot"></span> Smart Agriculture SaaS Platform
                    </div>
                    <h1 class="hero-title mb-3">
                        Monitor Climate.<br>
                        <span class="gradient-text">Grow Smarter.</span>
                    </h1>
                    <p class="hero-sub mb-4">
                        Real-time sensor intelligence, AI crop recommendations, weather-aware irrigation, and automated alerts — all in one futuristic farming dashboard.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-glow btn-lg">Open Dashboard</a>
                            <a href="{{ route('crop-recommendations.index') }}" class="btn btn-outline-glow btn-lg">Crop AI</a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-glow btn-lg">Start Free</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-glow btn-lg">Login</a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="glass-panel p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 display-font">Live Sensor Feed</h6>
                            <span class="badge rounded-pill text-bg-success"><i class="fa-solid fa-signal me-1"></i> Online</span>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="stat-pill">
                                    <small class="text-white-50">Temperature</small>
                                    <div class="stat-value text-danger">{{ $latestData?->temperature ?? '32.5' }}°C</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-pill">
                                    <small class="text-white-50">Humidity</small>
                                    <div class="stat-value text-info">{{ $latestData?->humidity ?? '68' }}%</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-pill">
                                    <small class="text-white-50">Soil Moisture</small>
                                    <div class="stat-value text-success">{{ $latestData?->soil_moisture ?? '41' }}%</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-pill">
                                    <small class="text-white-50">Rain Status</small>
                                    <div class="stat-value">{{ $latestData?->rain_status ?? 'Dry' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="chart-wrap">
                            <canvas id="heroChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="live-data" class="section-dark section-alt">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="display-font fw-bold">Real-Time Climate Intelligence</h2>
                <p class="text-white-50 mb-0">Track every metric that matters for precision agriculture.</p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['icon' => 'fa-temperature-high', 'title' => 'Heat Monitoring', 'desc' => 'Detect heat stress early with live temperature streams.', 'color' => 'text-danger'],
                    ['icon' => 'fa-droplet', 'title' => 'Humidity Control', 'desc' => 'Balance ambient moisture for optimal crop growth.', 'color' => 'text-info'],
                    ['icon' => 'fa-seedling', 'title' => 'Soil Analytics', 'desc' => 'Smart moisture thresholds trigger irrigation alerts.', 'color' => 'text-success'],
                    ['icon' => 'fa-cloud-sun-rain', 'title' => 'Weather Sync', 'desc' => '7-day forecast with rain, wind, and UV insights.', 'color' => 'text-warning'],
                ] as $item)
                    <div class="col-md-6 col-lg-3 reveal">
                        <div class="glass-panel p-4 h-100">
                            <span class="feature-icon-wrap mb-3"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                            <h5 class="display-font">{{ $item['title'] }}</h5>
                            <p class="text-white-50 small mb-0">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="weather" class="section-dark">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="display-font fw-bold">7-Day Weather Forecast</h2>
                <p class="text-white-50 mb-0">Rain prediction, wind speed, and UV index for smarter irrigation planning.</p>
            </div>

            @if(!empty($forecastDays))
                <div class="row g-3 mb-4">
                    @foreach($forecastDays as $day)
                        <div class="col-6 col-md-4 col-lg reveal">
                            <div class="glass-panel p-3 h-100 text-center">
                                <small class="text-white-50">{{ $day['label'] }} · {{ $day['full_date'] }}</small>
                                <i class="fa-solid {{ $day['icon'] }} fa-2x my-2 text-success d-block"></i>
                                <div class="small text-white-50 mb-1">{{ $day['condition'] }}</div>
                                <div class="stat-value">{{ $day['temp_max'] }}° / {{ $day['temp_min'] }}°</div>
                                <div class="small mt-2 text-info"><i class="fa-solid fa-cloud-rain"></i> Rain {{ $day['rain_probability'] }}%</div>
                                <div class="small text-white-50"><i class="fa-solid fa-wind"></i> {{ $day['wind_speed'] }} km/h · UV {{ $day['uv_index'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(!empty($irrigationSuggestions))
                    <div class="glass-panel p-4 reveal">
                        <h5 class="display-font mb-3"><i class="fa-solid fa-bell text-success me-2"></i>Smart Irrigation Alert</h5>
                        @foreach($irrigationSuggestions as $suggestion)
                            <div class="stat-pill mb-2">
                                <i class="fa-solid fa-circle-info text-info me-2"></i>{{ $suggestion }}
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="alert alert-warning reveal">{{ $forecastError ?? 'Forecast data is temporarily unavailable.' }}</div>
            @endif
        </div>
    </section>

    <section id="crop-ai" class="section-dark section-alt">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    <span class="hero-badge mb-3"><i class="fa-solid fa-wheat-awn"></i> AI Crop Engine</span>
                    <h2 class="display-font fw-bold mb-3">
                        Best crop for current conditions:
                        <span class="gradient-text">{{ $cropRecommendation['best_crop'] ?? 'Wheat' }}</span>
                    </h2>
                    <p class="text-white-50">{{ $cropRecommendation['summary'] ?? 'AI recommendations based on live climate and soil data.' }}</p>
                    <div class="progress mt-3 mb-2" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $cropRecommendation['confidence'] ?? 75 }}%"></div>
                    </div>
                    <small class="text-white-50">Confidence: {{ $cropRecommendation['confidence'] ?? 75 }}% · Season: {{ $cropRecommendation['season'] ?? 'Current' }}</small>
                    @auth
                        <div class="mt-4">
                            <a href="{{ route('crop-recommendations.index') }}" class="btn btn-glow">View Full Crop AI</a>
                        </div>
                    @else
                        <div class="mt-4">
                            <a href="{{ route('register') }}" class="btn btn-glow">Unlock Crop AI Dashboard</a>
                        </div>
                    @endauth
                </div>
                <div class="col-lg-6 reveal">
                    <div class="glass-panel p-4">
                        <h6 class="display-font mb-3">Analyzed Factors</h6>
                        <div class="d-grid gap-2">
                            @foreach(($cropRecommendation['factors'] ?? []) as $factor)
                                <div class="stat-pill d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-white-50 d-block">{{ $factor['label'] }}</small>
                                        <strong>{{ $factor['value'] }}</strong>
                                    </div>
                                    <span class="badge text-bg-{{ $factor['status'] === 'optimal' ? 'success' : 'warning' }}">{{ ucfirst($factor['status']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="section-dark">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="display-font fw-bold">Built for Modern Farms</h2>
                <p class="text-white-50">Professional-grade tools in a simple, beautiful interface.</p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['fa-faucet-drip', 'Smart Irrigation', 'Automate pump control based on soil and weather data.'],
                    ['fa-bell', 'Smart Notifications', 'Rain-aware irrigation suggestions delivered instantly.'],
                    ['fa-wheat-awn', 'AI Crop Engine', 'Get crop recommendations from live climate conditions.'],
                    ['fa-chart-line', 'Trend Analytics', 'Dynamic charts reveal patterns across sensor history.'],
                    ['fa-shield-halved', 'Reliable Alerts', 'Threshold-based warnings for critical field events.'],
                    ['fa-mobile-screen', 'Fully Responsive', 'Monitor your farm from desktop, tablet, or phone.'],
                ] as [$icon, $title, $desc])
                    <div class="col-md-6 col-lg-4 reveal">
                        <div class="glass-panel p-4 h-100">
                            <span class="feature-icon-wrap mb-3"><i class="fa-solid {{ $icon }}"></i></span>
                            <h5 class="display-font">{{ $title }}</h5>
                            <p class="text-white-50 mb-0">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="about" class="section-dark section-alt">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1200&q=80" alt="Smart farming" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-lg-6 reveal">
                    <h2 class="display-font fw-bold mb-3">The Future of Smart Climate Farming</h2>
                    <p class="text-white-50">Auto Climate Monitoring System combines IoT sensors, weather APIs, and AI-driven recommendations to help farmers save water, reduce risk, and increase yield.</p>
                    <ul class="list-unstyled d-grid gap-2 mt-4">
                        @foreach(['Live sensor dashboards with glass UI', '7-day forecast & irrigation intelligence', 'AI crop recommendations by season', 'Automated alerts & notification center'] as $point)
                            <li><i class="fa-solid fa-circle-check text-success me-2"></i>{{ $point }}</li>
                        @endforeach
                    </ul>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-glow mt-4">Create Your Account</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <div class="contact-glass p-4 p-md-5">
                        <h2 class="display-font fw-bold text-center mb-2">Contact Us</h2>
                        <p class="text-white-50 text-center mb-4">Questions about smart farming? We're here to help.</p>

                        @if (session('contact_success'))
                            <div class="alert alert-success">{{ session('contact_success') }}</div>
                        @endif
                        @error('contact')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="contact_name" class="form-label">Name</label>
                                <input id="contact_name" type="text" name="name" value="{{ old('name') }}" class="form-control form-control-future @error('name') is-invalid @enderror" placeholder="Your name" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="contact_email" class="form-label">Email</label>
                                <input id="contact_email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-future @error('email') is-invalid @enderror" placeholder="your@email.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="contact_message" class="form-label">Message</label>
                                <textarea id="contact_message" name="message" rows="4" class="form-control form-control-future @error('message') is-invalid @enderror" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-glow btn-lg px-5">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-future">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="display-font text-white">Auto Climate</h5>
                    <p class="mb-0">Professional smart agriculture monitoring platform.</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white">Quick Links</h6>
                    <ul class="list-unstyled mb-0 d-grid gap-1">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white">Connect</h6>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <p class="text-center mb-0 small">© {{ date('Y') }} Auto Climate Monitoring System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if (session('contact_success') || $errors->has('contact') || $errors->has('name') || $errors->has('email') || $errors->has('message'))
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        @endif

        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 40));

        document.querySelectorAll('.reveal').forEach((el) => {
            new IntersectionObserver(([entry], obs) => {
                if (entry.isIntersecting) { el.classList.add('visible'); obs.unobserve(el); }
            }, { threshold: 0.15 }).observe(el);
        });

        const labels = @json($chartLabels ?? ['06:00','09:00','12:00','15:00','18:00','21:00','00:00']);
        const tempData = @json($temperatureData ?? [28,30,32,33,31,29,27]);
        const humData = @json($humidityData ?? [55,58,62,68,65,60,57]);
        const soilData = @json($soilData ?? [38,40,42,41,39,37,36]);

        new Chart(document.getElementById('heroChart'), {
            type: 'line',
            data: {
                labels,
                datasets: [
                    { label: 'Temp °C', data: tempData, borderColor: '#f87171', backgroundColor: 'rgba(248,113,113,0.12)', fill: true, tension: 0.4 },
                    { label: 'Humidity %', data: humData, borderColor: '#38bdf8', backgroundColor: 'rgba(56,189,248,0.1)', fill: true, tension: 0.4 },
                    { label: 'Soil %', data: soilData, borderColor: '#4ade80', backgroundColor: 'rgba(74,222,128,0.1)', fill: true, tension: 0.4 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#cbd5e1', boxWidth: 12 } } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } }
                }
            }
        });
    </script>
    @include('partials.cookie-consent')
</body>
</html>
