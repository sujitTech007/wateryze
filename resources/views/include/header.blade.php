
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

    @php
        /*
        |--------------------------------------------------------------------------
        | Wateryze SEO Configuration
        |--------------------------------------------------------------------------
        */

        $seoPages = [

            'home' => [
                'title' => 'Wateryze | Wastewater Treatment Solutions',
                'description' => 'Discover smarter wastewater treatment solutions with Wateryze. Simplify water management, monitor water quality, and support environmental compliance for businesses.',
            ],

            'about' => [
                'title' => 'About Us | Wateryze',
                'description' => 'Learn about Wateryze and our mission to simplify water and wastewater management through chemical intelligence, monitoring solutions, and expert support.',
            ],

            'service' => [
                'title' => 'Solutions | Wateryze',
                'description' => 'Explore Wateryze solutions for water treatment, chemical management, sensor monitoring, wastewater tracking, and compliance support for businesses.',
            ],

            'industry' => [
                'title' => 'Industries | Wateryze',
                'description' => 'Discover water and wastewater management solutions for spas and skin clinics, wineries and breweries, and small FMCG manufacturers.',
            ],

            'subscription' => [
                'title' => 'Subscription Plans | Wateryze',
                'description' => 'Explore Wateryze subscription options for chemical treatment kits, monitoring solutions, water management, and expert support.',
            ],

            'contact' => [
                'title' => 'Contact Us | Wateryze',
                'description' => 'Get in touch with Wateryze to learn more about water treatment solutions, wastewater management, subscriptions, and business support.',
            ],

            'terms' => [
                'title' => 'Terms and Conditions | Wateryze',
                'description' => 'Read the terms and conditions governing the use of Wateryze services, website, and platform.',
            ],

            'privacy' => [
                'title' => 'Privacy Policy | Wateryze',
                'description' => 'Learn how Wateryze collects, uses, and protects your personal information when you use our website and services.',
            ],

            'faq' => [
                'title' => 'Frequently Asked Questions | Wateryze',
                'description' => 'Find answers to frequently asked questions about Wateryze water treatment solutions, wastewater management, monitoring, and services.',
            ],

            'login' => [
                'title' => 'Login | Wateryze',
                'description' => 'Log in to your Wateryze account.',
            ],

            'signup' => [
                'title' => 'Create Account | Wateryze',
                'description' => 'Create your Wateryze account to access platform services and solutions.',
            ],

            'forgot' => [
                'title' => 'Forgot Password | Wateryze',
                'description' => 'Reset your Wateryze account password.',
            ],

            'reset' => [
                'title' => 'Reset Password | Wateryze',
                'description' => 'Reset your Wateryze account password securely.',
            ],

            'otp' => [
                'title' => 'Verify Account | Wateryze',
                'description' => 'Verify your Wateryze account using the OTP sent to you.',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Identify Current Route
        |--------------------------------------------------------------------------
        */

        $currentSeoPage = 'home';

        if (request()->routeIs('about')) {
            $currentSeoPage = 'about';

        } elseif (request()->routeIs('service')) {
            $currentSeoPage = 'service';

        } elseif (request()->routeIs('industry')) {
            $currentSeoPage = 'industry';

        } elseif (request()->routeIs('subscription')) {
            $currentSeoPage = 'subscription';

        } elseif (request()->routeIs('contact', 'contact.submit')) {
            $currentSeoPage = 'contact';

        } elseif (request()->routeIs('terms')) {
            $currentSeoPage = 'terms';

        } elseif (request()->routeIs('privacy')) {
            $currentSeoPage = 'privacy';

        } elseif (request()->routeIs('faq')) {
            $currentSeoPage = 'faq';

        } elseif (request()->routeIs('login', 'login.store')) {
            $currentSeoPage = 'login';

        } elseif (request()->routeIs('signup', 'signup.store')) {
            $currentSeoPage = 'signup';

        } elseif (request()->routeIs('password.forgot', 'password.forgot.send')) {
            $currentSeoPage = 'forgot';

        } elseif (request()->routeIs('password.reset.form', 'password.reset.update')) {
            $currentSeoPage = 'reset';

        } elseif (request()->routeIs('otp.show', 'otp.verify', 'otp.resend')) {
            $currentSeoPage = 'otp';
        }

        /*
        |--------------------------------------------------------------------------
        | SEO Meta Values
        |--------------------------------------------------------------------------
        */

        $seoTitle = $seoPages[$currentSeoPage]['title'] ?? 'Wateryze | Water Treatment Solutions';

        $seoDescription = $seoPages[$currentSeoPage]['description'] ?? 'Discover water and wastewater management solutions with Wateryze.';

        /*
        |--------------------------------------------------------------------------
        | Canonical URL
        |--------------------------------------------------------------------------
        | Removes query strings from canonical URL.
        */

        $canonicalUrl = url()->current();

        /*
        |--------------------------------------------------------------------------
        | Robots Configuration
        |--------------------------------------------------------------------------
        | UAT / Development Website
        */

        $robotsContent = 'noindex, nofollow, noarchive';

    @endphp

    <!-- SEO Title -->
    <title>{{ $seoTitle }}</title>

    <!-- SEO Description -->
    <meta name="description" content="{{ $seoDescription }}">

    <!-- Robots Meta -->
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="googlebot" content="{{ $robotsContent }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Website Information -->
    <meta name="author" content="Wateryze">
    <meta name="application-name" content="Wateryze">

    <!-- Open Graph SEO -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Wateryze">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">

    <!-- Twitter SEO -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('public/assets/images/favicon.png') }}" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=PT+Sans:400,400i,700,700i&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link href="{{ asset('public/assets/css/all.min.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/flaticon.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/owl.carousel.min.css') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/jquery.fancybox.min.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/animate.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/imagebg.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/color.css?v=1.0') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/style.css?v=1.2') }}" rel="stylesheet">

    <link href="{{ asset('public/assets/css/responsive.css?v=1.0') }}" rel="stylesheet">

    <!-- Country phone input styles -->
    @if (request()->routeIs('signup', 'contact'))
        <link rel="stylesheet" href="{{ asset('public/assets/css/intlTelInput.css') }}">

        <style>
            .iti {
                width: 100%;
            }
        </style>
    @endif

    <style>
       
    </style>

</head>


<!-- page wrapper -->



<body class="boxed_wrapper">

    <!-- MAIN HEADER -->

    <header class="main-header">

        <div class="container">

            <div class="header-inner d-flex align-items-center justify-content-between">



                <!-- Logo -->

                <a href="{{ route('home') }}" class="logo d-flex align-items-center">
                    <img src="{{ asset('public/assets/images/logo.png') }}" alt="Wateryze Logo">

                </a>

                

                <!-- Navigation Sidebar -->
                <div class="main-menu">

               

                    <ul class="nav">

                        <li>
                            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                        </li>

                        <li>
                            <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>About</a>
                        </li>

                        <li>
                            <a href="{{ route('service') }}" @class(['active' => request()->routeIs('service')])>Service</a>
                        </li>

                        <li>
                            <a href="{{ route('industry') }}" @class(['active' => request()->routeIs('industry')])>Industries</a>
                        </li>
                        <li>
                            <a href="{{ route('solution') }}" @class(['active' => request()->routeIs('solution')])>solution</a>
                        </li>

                        <li>
                            <a href="{{ route('subscription') }}" @class(['active' => request()->routeIs('subscription')])>Subscription</a>
                        </li>

                        <li>
                            <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a>
                        </li>

                    </ul>

                </div>



                <!-- Buttons -->

                <div class="header-buttons">

                    @auth
                        
                        <a href="{{ route('user.dashboard') }}" class="btn btn-login"><span class="me-2">{{ auth()->user()->first_name }}</span></a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-login">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                        <a href="{{ route('signup') }}" class="btn btn-signup">Sign Up</a>
                    @endauth

                </div>
                <!-- Mobile Toggle Button -->
                <div class="mobile-nav-toggler">
                    <i class="fas fa-bars"></i>
                </div>

                <!-- Background Overlay -->
                <div class="mobile-menu-overlay"></div>



           

                



            </div>

        </div>

    </header>


    @if (session('status'))
        <div class="container mt-3">
            <div class="alert alert-success mb-0" role="status">{{ session('status') }}</div>
        </div>
    @endif