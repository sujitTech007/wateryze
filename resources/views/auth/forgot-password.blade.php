@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden mt-5 mb-5 bg-white w-100">
        <div class="col-md-6">
             <div class="auth_form_section">
                <div>
                    <h1 class="fw-bold mb-1 fs-4">Forgot password?</h1>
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
                        <button type="submit" class="btn btn-signup w-100 fw-bold py-3">
                            Send verification code
                        </button>
                    </form>

                    <p class="text-center small fs-14 mt-3"><a href="{{ route('login') }}">Back to login</a></p>
                </div>
                </div>
        </div>
         <div class="col-md-6 position-relative d-none d-md-flex align-items-center justify-content-center">
            <img src="{{ asset('public/assets/images/auth-thumb.webp') }}" alt="auth thumb" class="img-fluid w-100 h-100 object-fit-cover position-absolute">
        </div>
        
    </div>
</div>

@include('include.footer')
