@include('include.header')

<div class="container min-vh-100 d-flex align-items-center justify-content-center mt-5">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100 bg-white">
        <div class="col-md-6">
            <div class="auth_form_section h-100 p-5 mw-100">
                <div>
            <h1 class="fw-bold mb-1 fs-3">Sign up</h1>
            <p class="text-muted mb-4">Sign up to access your personal account.</p>

            <form action="{{ route('signup.store') }}" method="POST">
                @csrf
                @if ($planId)
                    <input type="hidden" name="plan_id" value="{{ $planId }}">
                @endif

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="first_name" class="form-label mb-0">First Name</label>
                        <input id="first_name" name="first_name" type="text"
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name') }}" maxlength="100" autocomplete="given-name" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="last_name" class="form-label mb-0">Last Name</label>
                        <input id="last_name" name="last_name" type="text"
                            class="form-control @error('last_name') is-invalid @enderror"
                            value="{{ old('last_name') }}" maxlength="100" autocomplete="family-name" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="email" class="form-label mb-0">Email</label>
                        <input id="email" name="email" type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" maxlength="255" autocomplete="email"
                            pattern="[^@\s]+@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?"
                            title="Enter a valid email address, for example name@example.com."
                            aria-describedby="email-error" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="email-error" class="text-danger small" role="alert"></div>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="phone" class="form-label mb-0">Phone Number</label>
                        <input id="phone" name="phone" type="tel"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" maxlength="10" autocomplete="tel"
                            inputmode="numeric" pattern="[0-9]{10}" placeholder="10-digit phone number"
                            title="Enter exactly 10 digits." aria-describedby="phone-error" required>
                        <label id="country-code-label" for="country_code" class="form-label small mt-2 mb-0">
                            Country calling code
                        </label>
                        <input id="country_code" name="country_code" type="text"
                            class="form-control @error('country_code') is-invalid @enderror"
                            value="{{ old('country_code', '+1') }}" maxlength="4" autocomplete="tel-country-code"
                            inputmode="tel" pattern="\+[1-9][0-9]{0,2}" placeholder="+1"
                            title="Enter a country calling code, for example +1." required>
                        <input id="phone_country" name="phone_country" type="hidden" value="{{ old('phone_country') }}">
                        @error('country_code')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        @error('phone')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        <div id="phone-error" class="text-danger small" role="alert"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="password" class="form-label mb-0">Password</label>
                        <div class="position-relative">
                            <input id="password" name="password" type="password"
                                class="form-control pe-5 @error('password') is-invalid @enderror"
                                autocomplete="new-password" minlength="8" aria-describedby="password-requirements" required>
                            <button type="button"
                                class="btn p-0 border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y me-3 text-secondary"
                                data-password-toggle="password" aria-label="Show password" aria-pressed="false">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="password_confirmation" class="form-label mb-0">Confirm Password</label>
                        <div class="position-relative">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                class="form-control pe-5" autocomplete="new-password" minlength="8" required>
                            <button type="button"
                                class="btn p-0 border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y me-3 text-secondary"
                                data-password-toggle="password_confirmation" aria-label="Show password" aria-pressed="false">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div id="password-requirements" class="form-text fs-11">
                            Use at least 8 characters, including an uppercase letter, a lowercase letter, a number, and a symbol.
                        </div>
                </div>

                <div class="form-check mb-4 mt-2">
                    <input id="terms" name="terms" class="form-check-input @error('terms') is-invalid @enderror"
                        type="checkbox" value="1" @checked(old('terms')) required>
                    <label for="terms" class="form-check-label fs-14">
                        I agree to the <a href="{{ route('terms') }}">Terms</a> and have read the
                        <a href="{{ route('privacy') }}">Privacy Policy</a>.
                    </label>
                    @error('terms')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-signup w-100 fw-bold py-3">
                    Create account
                </button>
            </form>

            <p class="text-center small fs-14">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
        </div>
        </div>

        <div class="col-md-6 position-relative d-none d-md-flex align-items-center justify-content-center">
            <img src="{{ asset('public/assets/images/signup.png') }}" alt="auth thumb" class="img-fluid w-100 h-100 object-fit-cover position-absolute">
        </div>
        
    </div>
</div>

@include('include.footer')
