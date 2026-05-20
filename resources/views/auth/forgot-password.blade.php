<x-guest-layout>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Forgot Password</h3>
            <p class="text-muted mb-0">
                Enter your email address and we will send you a link to reset your password.
            </p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="mb-4">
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

        <button type="submit" class="btn btn-auth w-100 py-2 fw-semibold mb-3">
            Email Password Reset Link
        </button>

        <p class="text-center mb-0">
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-success">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to login
            </a>
        </p>
    </form>
</x-guest-layout>
