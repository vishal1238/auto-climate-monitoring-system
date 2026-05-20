<section class="glass-card p-3 p-lg-4 h-100">
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Profile Information</h5>
        <p class="text-muted mb-0">Update your name and email address.</p>
    </div>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Name</label>
            <input id="name" name="name" type="text" class="form-control form-control-lg rounded-3" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" name="email" type="email" class="form-control form-control-lg rounded-3" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-green px-4" type="submit">Save Changes</button>
            @if (session('status') === 'profile-updated')
                <span class="small text-success">Saved.</span>
            @endif
        </div>
    </form>
</section>
