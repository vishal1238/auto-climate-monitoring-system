<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auto Climate Monitoring System</title>

    {{-- Bootstrap + Font Awesome CDNs --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: #1f2937;
            background-color: #f8fff8;
        }

        .section-padding {
            padding: 5rem 0;
        }

        .brand-green {
            color: #1b7f3a;
        }

        .navbar-custom {
            background: rgba(17, 24, 39, 0.85);
            backdrop-filter: blur(6px);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #1b7f3a, #2ca24f);
            border: none;
            color: #fff;
            box-shadow: 0 10px 18px rgba(27, 127, 58, 0.25);
            transition: all 0.25s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 22px rgba(27, 127, 58, 0.35);
            color: #fff;
        }

        .hero-section {
            min-height: 100vh;
            position: relative;
            background-image:
                linear-gradient(rgba(10, 20, 12, 0.65), rgba(10, 20, 12, 0.7)),
                url("https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=1600&q=80");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
        }

        .hero-content {
            animation: fadeUp 1s ease;
        }

        .hero-title {
            font-size: clamp(2rem, 4vw, 3.4rem);
            font-weight: 700;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            max-width: 780px;
            margin: 0 auto;
            color: #ebf6ed;
        }

        .feature-card,
        .testimonial-card,
        .dashboard-preview-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 24px rgba(17, 24, 39, 0.08);
            transition: all 0.25s ease;
        }

        .feature-card:hover,
        .testimonial-card:hover,
        .dashboard-preview-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 30px rgba(17, 24, 39, 0.14);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
            background: linear-gradient(135deg, #1b7f3a, #2ca24f);
        }

        .stats-section {
            background: linear-gradient(135deg, #1a6d34, #155829);
            color: #fff;
        }

        .stat-number {
            font-size: 2.1rem;
            font-weight: 700;
        }

        .about-image {
            border-radius: 1rem;
            width: 100%;
            object-fit: cover;
            box-shadow: 0 12px 22px rgba(0, 0, 0, 0.12);
        }

        .dashboard-mini-card {
            background: #f6fcf7;
            border-radius: 0.9rem;
            padding: 1rem;
            border-left: 5px solid #1b7f3a;
        }

        .avatar-placeholder {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #d1fae5, #86efac);
            color: #14532d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .footer-custom {
            background: #111827;
            color: #d1d5db;
        }

        .footer-custom a {
            color: #d1d5db;
            text-decoration: none;
        }

        .footer-custom a:hover {
            color: #86efac;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#home">
                <i class="fa-solid fa-seedling me-2 text-success"></i>Auto Climate
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-success rounded-pill px-3">Dashboard</a>
                @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-light rounded-pill px-3">Signup</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section id="home" class="hero-section">
        <div class="container hero-content">
            <h1 class="hero-title mb-3">Smart Climate Monitoring for Modern Agriculture</h1>
            <p class="hero-subtitle mb-4">
                Monitor temperature, humidity, soil moisture, and irrigation status in real-time to improve crop health and save water.
            </p>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-gradient btn-lg rounded-pill px-5 py-3">Go to Dashboard</a>
            @else
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('login') }}" class="btn btn-gradient btn-lg rounded-pill px-5 py-3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-semibold">Signup</a>
                </div>
            @endauth
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Powerful Features for Smart Farming</h2>
                <p class="text-muted">Everything needed to monitor climate and automate irrigation decisions.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-temperature-high"></i></span>
                        <h5 class="fw-semibold">Temperature Monitoring</h5>
                        <p class="text-muted mb-0">Track temperature changes quickly to protect crops from heat stress.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-droplet"></i></span>
                        <h5 class="fw-semibold">Humidity Tracking</h5>
                        <p class="text-muted mb-0">Monitor humidity levels to maintain better plant growth conditions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-seedling"></i></span>
                        <h5 class="fw-semibold">Soil Moisture Detection</h5>
                        <p class="text-muted mb-0">Know when soil moisture drops below threshold values instantly.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-faucet-drip"></i></span>
                        <h5 class="fw-semibold">Smart Irrigation Control</h5>
                        <p class="text-muted mb-0">Turn pumps ON/OFF directly from the dashboard for fast response.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-bell"></i></span>
                        <h5 class="fw-semibold">Automated Alerts</h5>
                        <p class="text-muted mb-0">Receive automatic alerts for low moisture and high temperature.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card feature-card h-100 p-4">
                        <span class="feature-icon mb-3"><i class="fa-solid fa-chart-column"></i></span>
                        <h5 class="fw-semibold">Climate Reports</h5>
                        <p class="text-muted mb-0">Visualize historical records and trends to improve decisions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistics Section --}}
    <section class="stats-section section-padding">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3">
                    <div class="stat-number" data-counter="500">0</div>
                    <p class="mb-0">Farms Connected</p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-number" data-counter="1000">0</div>
                    <p class="mb-0">Climate Records</p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-number">24/7</div>
                    <p class="mb-0">Monitoring</p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-number" data-counter="99">0</div>
                    <p class="mb-0">Accurate Alerts (%)</p>
                </div>
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img
                        src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1200&q=80"
                        alt="Smart farming field"
                        class="about-image"
                    >
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">About Smart Climate Farming</h2>
                    <p class="text-muted">
                        Auto Climate Monitoring System helps farmers make better decisions with real-time climate insights and easy automation.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Smart farming based on live climate data</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Water saving through soil moisture-based irrigation</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Early alerts to protect crops from extreme conditions</li>
                        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i>Simple automation suitable for beginner users</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Dashboard Preview Section --}}
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Dashboard Preview</h2>
                <p class="text-muted">A quick look at how monitoring and pump control appears in your system.</p>
            </div>

            <div class="card dashboard-preview-card p-4 p-md-5">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="dashboard-mini-card">
                            <small class="text-muted">Temperature</small>
                            <h4 class="mb-0">32.5°C</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dashboard-mini-card">
                            <small class="text-muted">Humidity</small>
                            <h4 class="mb-0">68%</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dashboard-mini-card">
                            <small class="text-muted">Soil Moisture</small>
                            <h4 class="mb-0">41%</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="dashboard-mini-card">
                            <small class="text-muted">Pump Status</small>
                            <h4 class="mb-0 text-success">ON</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials Section --}}
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">What Farmers Say</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card testimonial-card h-100 p-4">
                        <div class="avatar-placeholder mb-3">RK</div>
                        <h6 class="fw-bold">Ramesh Kumar</h6>
                        <p class="text-muted mb-0">"Very easy to use. I can check climate status and control the pump quickly."</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card testimonial-card h-100 p-4">
                        <div class="avatar-placeholder mb-3">PS</div>
                        <h6 class="fw-bold">Priya Sharma</h6>
                        <p class="text-muted mb-0">"Alerts help me react faster when soil moisture goes low. Great for water saving."</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card testimonial-card h-100 p-4">
                        <div class="avatar-placeholder mb-3">AM</div>
                        <h6 class="fw-bold">Arjun Mehta</h6>
                        <p class="text-muted mb-0">"This dashboard gives me confidence with climate reports and daily monitoring."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="contact" class="section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <h2 class="fw-bold mb-3 text-center">Contact Us</h2>
                        <p class="text-muted text-center mb-4">Have questions? Send us a message and we will get back to you.</p>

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
                                <input
                                    id="contact_name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                                    placeholder="Enter your name"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="contact_email" class="form-label">Email</label>
                                <input
                                    id="contact_email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                                    placeholder="Enter your email"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="contact_message" class="form-label">Message</label>
                                <textarea
                                    id="contact_message"
                                    name="message"
                                    class="form-control form-control-lg @error('message') is-invalid @enderror"
                                    rows="4"
                                    placeholder="Write your message"
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-gradient btn-lg rounded-pill px-5">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer-custom pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-white">Auto Climate Monitoring System</h5>
                    <p class="mb-0">Modern smart agriculture monitoring for better crop outcomes and water efficiency.</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white">Quick Links</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white">Follow Us</h6>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <p class="text-center mb-0">© {{ date('Y') }} Auto Climate Monitoring System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        @if (session('contact_success') || $errors->has('contact') || $errors->has('name') || $errors->has('email') || $errors->has('message'))
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        @endif

        // Simple animated counters for the statistics section.
        const counterElements = document.querySelectorAll("[data-counter]");
        const animateCounter = (element) => {
            const target = Number(element.getAttribute("data-counter"));
            let current = 0;
            const step = Math.ceil(target / 60);

            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    element.textContent = target + "+";
                    clearInterval(timer);
                } else {
                    element.textContent = current + "+";
                }
            }, 25);
        };

        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counterElements.forEach((counter) => counterObserver.observe(counter));
    </script>

    {{-- Cookie consent banner (shows only on first visit) --}}
    @include('partials.cookie-consent')
</body>
</html>
