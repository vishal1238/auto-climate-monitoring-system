<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Create Account</h3>
            <p class="text-muted mb-0">Sign up to start monitoring your smart agriculture system</p>
        </div>

        {{-- Name input with icon --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Full Name</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control"
                    placeholder="Enter your full name"
                    required
                    autofocus
                    autocomplete="name"
                >
            </div>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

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
                    placeholder="Create a password"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Confirm password input with icon --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-auth w-100 py-2 fw-semibold mb-3">
            Register
        </button>

        <p class="text-center mb-0">
            <span class="text-muted">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-success">Login</a>
        </p>
    </form>
</x-guest-layout>
