<section class="glass-card p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Account Settings</h5>
            <p class="text-muted mb-0">Delete your account if you no longer need access.</p>
        </div>
        <button class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
            Delete Account
        </button>
    </div>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-4 border-0 shadow">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Confirm Account Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <p class="text-muted">
                            This action permanently removes your account data. Enter your password to continue.
                        </p>
                        <label for="delete_password" class="form-label fw-semibold">Password</label>
                        <input id="delete_password" name="password" type="password" class="form-control rounded-3" placeholder="Enter password">
                        @if($errors->userDeletion->get('password'))
                            <small class="text-danger">{{ $errors->userDeletion->first('password') }}</small>
                        @endif
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
