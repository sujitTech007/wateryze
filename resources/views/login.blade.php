@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100 bg-white">
        <div class="col-md-6 p-5">
            <div class="auth_form_section">
                <div>
                    <h1 class="fw-bold mb-1 fs-3">Login</h1>
                <p class="text-muted mb-4">Login to access your account</p>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    @if ($planId)
                        <input type="hidden" name="plan_id" value="{{ $planId }}">
                    @endif

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <input id="password" name="password" type="password"
                                class="form-control pe-5 @error('password') is-invalid @enderror"
                                autocomplete="current-password" required>
                            <button type="button"
                                class="btn p-0 border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y me-3 text-secondary w-auto"
                                data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        

                    <div class="form-check mb-4">
                        <input id="remember" name="remember" class="form-check-input" type="checkbox" value="1"
                            @checked(old('remember'))>
                        <label for="remember" class="form-check-label fs-14">Remember me</label>
                    </div>
                    <p class="text-end mb-3">
                        <a class="fs-14" href="{{ route('password.forgot') }}">Forgot password?</a>
                    </p>
                    </div>

                    <button type="submit" class="btn btn-signup w-100 fw-bold">
                        Login
                    </button>
                </form>

                <p class="text-center small mt-3 fs-14">
                    Don’t have an account? <a href="{{ route('signup') }}">Sign up</a>
                </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 position-relative d-none d-md-flex align-items-center justify-content-center">
            <img src="{{ asset('public/assets/images/auth-thumb.webp') }}" alt="auth thumb" class="img-fluid w-100 h-100 object-fit-cover position-absolute">
        </div>
    </div>
</div>

@include('include.footer')
