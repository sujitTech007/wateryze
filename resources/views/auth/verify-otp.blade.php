@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden mt-5 mb-5" style="max-width:100%; background:#fff;">
        <div class="col-md-6 p-5">
            <h3 class="fw-bold mb-1">
                {{ $purpose === 'signup' ? 'Verify your email' : ($purpose === 'password_reset' ? 'Verify password reset' : 'Verify your sign-in') }}
            </h3>
            <p class="text-muted mb-4">
                Enter the 4-digit code we sent to <strong>{{ $email }}</strong>.
                The code expires in 10 minutes.
            </p>

            <form action="{{ route('otp.verify') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="otp" class="form-label">4-digit verification code</label>
                    <input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{4}"
                        maxlength="4" autocomplete="one-time-code"
                        class="form-control @error('otp') is-invalid @enderror"
                        aria-describedby="otp-error" required autofocus>
                    @error('otp')
                        <div id="otp-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="w-100 py-2 mb-3"
                    style="background:#2f6db5;border:none;color:#fff;border-radius:8px;font-weight:600;">
                    Verify and continue
                </button>
            </form>

            <form action="{{ route('otp.resend') }}" method="POST">
                @csrf
                <p class="text-muted small">You can request a new code once per minute, up to 3 times.</p>
                <button type="submit" class="btn btn-link p-0">Resend verification code</button>
            </form>
        </div>
    </div>
</div>

@include('include.footer')
