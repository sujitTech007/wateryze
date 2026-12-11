@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden mt-5 mb-5" style="max-width:100%; background:#fff;">
        <div class="col-md-6 p-5">
            <h3 class="fw-bold mb-1">Set a new password</h3>
            <p class="text-muted mb-4">Choose a new password for {{ $email }}.</p>

            <form action="{{ route('password.reset.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="password" class="form-label">New password</label>
                    <input id="password" name="password" type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        autocomplete="new-password" minlength="8" aria-describedby="password-requirements" required autofocus>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="password-requirements" class="form-text">
                        Use at least 8 characters, including an uppercase letter, a lowercase letter, a number, and a symbol.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="form-control" autocomplete="new-password" minlength="8" required>
                </div>

                <button type="submit" class="w-100 py-2 mb-3"
                    style="background:#2f6db5;border:none;color:#fff;border-radius:8px;font-weight:600;">
                    Change password
                </button>
            </form>
        </div>
    </div>
</div>

@include('include.footer')
