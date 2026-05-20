<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Reset Password</h3>
            <p class="text-muted mb-0">Choose a new password for your account.</p>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email Address</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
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

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">New Password</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter new password"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Confirm new password"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-auth w-100 py-2 fw-semibold mb-3">
            Reset Password
        </button>

        <p class="text-center mb-0">
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-success">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to login
            </a>
        </p>
    </form>
</x-guest-layout>
