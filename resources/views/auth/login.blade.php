<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Welcome Back</h3>
            <p class="text-muted mb-0">Login to monitor your smart agriculture system</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        {{-- Email input with icon --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Password input with icon --}}
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                <label class="form-check-label text-muted" for="remember_me">Remember me</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-decoration-none small fw-semibold text-success">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-auth w-100 py-2 fw-semibold mb-3">
            Login
        </button>

        <p class="text-center mb-0">
            <span class="text-muted">New here?</span>
            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold text-success">Create an account</a>
        </p>
    </form>
</x-guest-layout>
