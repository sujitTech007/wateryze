@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100 bg-white">
        <div class="col-md-6 p-5">
            <div class="auth_form_section">
            <div>
                <h1 class="fw-bold mb-1 fs-4">
                {{ $purpose === 'signup' ? 'Verify your email' : ($purpose === 'password_reset' ? 'Verify password reset' : 'Verify your sign-in') }}
            </h1>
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
                <button type="submit" class="btn btn-signup w-100 fw-bold">
                    Verify and continue
                </button>
            </form>

            <form action="{{ route('otp.resend') }}" method="POST">
                @csrf
                <p class="text-muted small fs-14">You can request a new code once per minute, up to 3 times.</p>
                <button type="submit" class="btn btn-link p-0 ">Resend verification code</button>
            </form>
            </div>
            </div>
            
        </div>
        <div class="col-md-6 position-relative d-none d-md-flex align-items-center justify-content-center">
            <img src="{{ asset('public/assets/images/auth-thumb.webp') }}" alt="auth thumb" class="img-fluid w-100 h-100 object-fit-cover position-absolute">
        </div>
    </div>
</div>

@include('include.footer')
