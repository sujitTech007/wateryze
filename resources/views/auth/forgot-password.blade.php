@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden mt-5 mb-5" style="max-width:100%; background:#fff;">
        <div class="col-md-6 p-5">
            <h3 class="fw-bold mb-1">Forgot password?</h3>
            <p class="text-muted mb-4">Enter your account email and we will send you a verification code.</p>

            <form action="{{ route('password.forgot.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" autocomplete="email" maxlength="255" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="w-100 py-2 mb-3"
                    style="background:#2f6db5;border:none;color:#fff;border-radius:8px;font-weight:600;">
                    Send verification code
                </button>
            </form>

            <p class="text-center small"><a href="{{ route('login') }}">Back to login</a></p>
        </div>
    </div>
</div>

@include('include.footer')
