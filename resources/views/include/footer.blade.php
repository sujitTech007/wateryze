
    <!-- main-footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="border-shap">
                <div class="border-3" style="background-image: url({{ asset('public/front/images/border-4.png') }});"></div>
            </div>
            <div class="auto-container">
                <div class="inner-box clearfix">
                    <div class="subscribe-form pull-left">
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="subscribe-form"
                            data-newsletter-form novalidate>
                            @csrf
                            <div class="form-group">
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Email address to subscribe"
                                    maxlength="254"
                                    autocomplete="email"
                                    aria-label="Email address to subscribe"
                                    aria-describedby="newsletter-subscribe-feedback"
                                    required
                                >
                                <button type="submit" class="theme-btn style-two">
                                    Subscribe
                                </button>
                            </div>
                            <div id="newsletter-subscribe-feedback" class="small mt-2"
                                data-newsletter-feedback role="status" aria-live="polite" hidden></div>
                            @error('email')
                                <div class="text-danger small" role="alert">{{ $message }}</div>
                            @enderror
                        </form>

                    </div>
                    <div class="footer-social pull-right">
                        <ul class="social-links clearfix">
                            <li><a href="https://www.facebook.com/wateryze" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/wateryzedotcom/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/wateryze/" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-upper">
            <div class="auto-container">
                <div class="widget-section wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                    <div class="row clearfix">
                        <div class="col-lg-4 col-md-6 col-sm-12 footer-column">
                            <div class="logo-widget footer-widget">
                                <figure class="footer-logo"><a href="{{ route('home') }}"><img src="{{ asset('public/front/images/footer.png') }}" alt="Wateryze"></a></figure>
                                <div class="text">A subscription-based platform that simplifies wastewater treatment and
                                    compliance for small and mid-sized businesses across Canada.</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 footer-column">
                            <div class="links-widget footer-widget">
                                <h3 class="widget-title">About Us</h3>
                                <div class="widget-content">
                                    <ul class="list clearfix">
                                        <li><a href="{{ route('service') }}">Why Choose Us</a></li>
                                        <li><a href="{{ route('industry') }}">Industries We Serve</a></li>
                                        <li><a href="{{ route('contact') }}">Contact us</a></li>
                                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                                        <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
                                        <li><a href="{{ route('privacy') }}">Privacy & Cookies Policy</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="shediul-widget footer-widget">
                                <h3 class="widget-title">Business Hours</h3>
                                <div class="widget-content">
                                    <ul class="list clearfix">
                                        <li>Monday-Friday: 9am to 5pm</li>
                                        <li>Saturday: 10am to 4pm</li>
                                        <li>Sunday: Closed</li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-lg-4 col-md-6 col-sm-12 footer-column">
                            <div class="contact-widget footer-widget">
                                <h3 class="widget-title">Contact us</h3>
                                <div class="widget-content">
                                    <ul class="list clearfix">
                                        <li>Vancouver - British Columbia</li>
                                        <!-- <li>Call Us <a href="tel:12078761059">+1 207-876-1059</a></li> -->
                                        <li>E-mail: <a href="mailto:info@wateryze.com"> info@wateryze.com</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="auto-container p-0">
                <div class="copyright">Copyrights &copy; {{ date('Y') }} <a href="{{ route('home') }}">Wateryze Platform</a>. All rights reserved.
                </div>
            </div>
        </div>
    </footer>
    <!-- main-footer end -->


    <!--Scroll to top-->
    <button class="scroll-top scroll-to-target" data-target="html">
        <span class="fas fa-angle-up"></span>
    </button>


    <!-- jequery plugins -->
    <script src="{{ asset('public/front/js/jquery.js') }}"></script>
    <script src="{{ asset('public/front/js/popper.min.js') }}"></script>
    <script src="{{ asset('public/front/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/front/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/front/js/wow.js') }}"></script>
    <script src="{{ asset('public/front/js/validation.js') }}"></script>
    <script src="{{ asset('public/front/js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('public/front/js/scrollbar.js') }}"></script>

    <!-- main-js -->
    <script src="{{ asset('public/front/js/script.js') }}"></script>
    <script>

$(document).ready(function () {

    // Open / Close Mobile Menu
    $(document).on('click', '.mobile-nav-toggler', function (e) {
        e.preventDefault();

        $('body').toggleClass('mobile-menu-visible');

        if ($('body').hasClass('mobile-menu-visible')) {
            $('body').css('overflow', 'hidden');
        } else {
            $('body').css('overflow', '');
        }
    });

    // Close menu when clicking navigation links
    $(document).on('click', '.mobile-menu .navigation a, .mobile-menu .main-menu a', function () {

        if ($(this).attr('href') !== '#') {
            $('body').removeClass('mobile-menu-visible');
            $('body').css('overflow', '');
        }

    });

    // Close menu on backdrop click
    $(document).on('click', '.mobile-menu .menu-backdrop, .mobile-menu .close-btn', function () {

        $('body').removeClass('mobile-menu-visible');
        $('body').css('overflow', '');

    });

    // Close menu on desktop screen resize
    $(window).on('resize', function () {

        if ($(window).width() > 991) {
            $('body').removeClass('mobile-menu-visible');
            $('body').css('overflow', '');
        }

    });

});

    </script>
    <script src="{{ asset('public/front/js/newsletter-subscription.js?v=1.0') }}" defer></script>
    @if (request()->routeIs('contact'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{ asset('public/front/js/contact-form.js?v=1.0') }}" defer></script>
    @endif
    @auth
        <form id="checkout-return-form" action="{{ route('user.subscription.abandon') }}" method="post" hidden>
            @csrf
        </form>
        <script src="{{ asset('public/user/js/checkout-return.js?v=1.0') }}" defer></script>
    @endauth
    @if (session('success') || session('error') || session('warning') || $errors->any())
        <div hidden>
            @foreach (['success', 'error', 'warning'] as $flashType)
                @if (session($flashType))
                    <span data-flash-{{ $flashType }}>{{ session($flashType) }}</span>
                @endif
            @endforeach
            @if ($errors->any())
                <div data-toast-errors>{{ implode(' ', $errors->all()) }}</div>
            @endif
        </div>
    @endif
    <script src="{{ asset('public/user/js/toast-notifications.js?v=1.0') }}" defer></script>
    @if (config('services.google_maps.api_key'))
        <script src="{{ asset('public/user/js/address-autocomplete.js?v=1.1') }}" data-google-maps-api-key="{{ config('services.google_maps.api_key') }}" defer></script>
    @endif
    @if (request()->routeIs('signup'))
        <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.15.1/build/js/intlTelInput.min.js"></script>
        <script src="{{ asset('public/front/js/country-phone.js') }}"></script>
    @endif
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const password = document.getElementById(button.dataset.passwordToggle);
                const visible = password.type === 'password';
                password.type = visible ? 'text' : 'password';
                const icon = button.querySelector('i');
                icon.classList.toggle('fa-eye', !visible);
                icon.classList.toggle('fa-eye-slash', visible);
                button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
                button.setAttribute('aria-pressed', String(visible));
            });
        });
    </script>
    <script>
        $(document).ready(function () {

    // Open / Close Sidebar
    $('.mobile-nav-toggler').on('click', function () {

        $('.main-header .main-menu').toggleClass('active');
        $('.mobile-menu-overlay').toggleClass('active');

        $(this).toggleClass('active');

        $('body').toggleClass('mobile-menu-visible');

    });

    // Close on Overlay Click
    $('.mobile-menu-overlay').on('click', function () {
        closeMobileMenu();
    });

    // Close on Menu Link Click
    $('.main-header .main-menu .nav a').on('click', function () {
        closeMobileMenu();
    });

    // Close on Escape
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMobileMenu();
        }
    });

    function closeMobileMenu() {

        $('.main-header .main-menu').removeClass('active');
        $('.mobile-menu-overlay').removeClass('active');
        $('.mobile-nav-toggler').removeClass('active');

        $('body').removeClass('mobile-menu-visible');

    }

});
    </script>
    <script>
jQuery("#carousel").owlCarousel({
  autoplay: true,
  rewind: false, /* use rewind if you don't want loop */
  margin: 20,
  loop: true,
   /*
  animateOut: 'fadeOut',
  animateIn: 'fadeIn',
  */
  responsiveClass: true,
  autoHeight: true,
  autoplayTimeout: 7000,
  smartSpeed: 800,
  nav: true,
  navText: [
                '<i class="fas fa-chevron-left"></i>',
                '<i class="fas fa-chevron-right"></i>'
            ],
  responsive: {
    0: {
      items: 1
    },

    600: {
      items: 3
    },

    1024: {
      items: 4
    },

    1366: {
      items: 4
    }
  }
});

    </script>

</body>

</html>