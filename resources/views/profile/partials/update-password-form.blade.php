<section class="glass-card p-3 p-lg-4 h-100">
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Change Password</h5>
        <p class="text-muted mb-0">Use a strong password to protect your account.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control form-control-lg rounded-3" autocomplete="current-password">
            @if($errors->updatePassword->get('current_password'))
                <small class="text-danger">{{ $errors->updatePassword->first('current_password') }}</small>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">New Password</label>
            <input id="update_password_password" name="password" type="password" class="form-control form-control-lg rounded-3" autocomplete="new-password">
            @if($errors->updatePassword->get('password'))
                <small class="text-danger">{{ $errors->updatePassword->first('password') }}</small>
            @endif
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control form-control-lg rounded-3" autocomplete="new-password">
            @if($errors->updatePassword->get('password_confirmation'))
                <small class="text-danger">{{ $errors->updatePassword->first('password_confirmation') }}</small>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-green px-4" type="submit">Update Password</button>
            @if (session('status') === 'password-updated')
                <span class="small text-success">Saved.</span>
            @endif
        </div>
    </form>
</section>
