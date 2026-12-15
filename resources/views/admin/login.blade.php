<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wateryze | Administrator login</title>

    <link rel="icon" href="{{ asset('public/assets/images/favicon.png') }}" type="image/x-icon">
    <link href="{{ asset('public/assets/css/all.min.css?v=1.0') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=PT+Sans:400,400i,700,700i&display=swap" rel="stylesheet">
    <style>
body{
    font-family: "PT Sans", sans-serif;
    font-size: 14px;
}
.fs-14{
    font-size: 14px;
}
form .form-control{
    width: 100%;
    min-height: 48px;
    font-size: 15px;
    font-weight: 400;
    color: rgb(51, 51, 51);
    background-color: rgb(255, 255, 255);
    box-shadow: none;
    padding: 12px 16px;
    border-width: 1px;
    border-style: solid;
    border-color: #f8f9fa;
    border-image: none;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
}
form .form-control:hover {
    border-color: #f8f9fa;
}

/* Focus Effect */
form .form-control:focus {
    color: #333333;
    background-color: #ffffff;
    border-color: #f8f9fa;
    outline: none;
    box-shadow: none;
}

    </style>
</head>

<body class="bg-light">


<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            {{-- Header --}}
            <div class="text-center px-4 pt-5 pb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3"
                     style="width:65px;height:65px;background:#eaf3ff;color:#2f6db5;">
                    <i class="fa-solid fa-droplet fa-2x"></i>
                </div>
            
                <h4 class="fw-bold mb-2">Welcome Back!</h4>
                <p class="text-muted mb-0 fs-14">
                    Sign in to access your administrator dashboard.
                </p>
            </div>

            <div class="px-4 px-md-5 pb-5">

                {{-- Success Message --}}
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="alert alert-danger small" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="email">
                            Email Address
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">
                                <i class="fa-regular fa-envelope text-muted"></i>
                            </span>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="form-control bg-light border-start-0 ps-0"
                                placeholder="Enter your email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">
                            Password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">
                                <i class="fa-solid fa-lock text-muted"></i>
                            </span>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control bg-light border-start-0 ps-0"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                id="remember"
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <label class="form-check-label text-muted small" for="remember">
                                Remember me
                            </label>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="btn w-100 py-3 text-white fw-semibold rounded-3"
                            style="background:#2f6db5;">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>
                        Sign In to Dashboard
                    </button>
                </form>

                {{-- Footer --}}
                <div class="text-center mt-4 fs-14">
                    <p class="text-muted small mb-1">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        Secure Administrator Access
                    </p>
                    <p class="text-muted small mb-0">
                        &copy; {{ date('Y') }} Wateryze. All Rights Reserved.
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>


</body>
</html>