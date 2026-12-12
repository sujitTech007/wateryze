

    <!-- news-section -->
    <!-- <section class="news-section">
        <div class="auto-container">
            <div class="sec-title text-center">
                <h1>Clean Water. Clear Compliance. Smarter Business</h1>
            </div>
            <div class="row clearfix">
                <div class="col-lg-6 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="blog-details.html"><img src="images/news_1.jpg"
                                        alt=""></a></figure>
                            <div class="lower-content">
                                <div class="inner">
                                    <ul class="info-box clearfix mb-3">
                                        <li><a href="#"><i class="fa-solid fa-user"></i>Emal Kanson</a></li>
                                        <li>Oct 25, 2019</li>
                                        <li><a href="#"><i class="fa-solid fa-comment"></i>Comments
                                                34</a></li>
                                    </ul>
                                    <h2><a href="blog-details.html">Insights & Resources for Smarter Compliance</a></h2>
                                    <p class="text">From understanding wastewater treatment basics to mastering
                                        digital compliance...</p>
                                    <div class="lower-box clearfix">
                                        <div class="btn-box pull-left"><a href="blog-details.html">Read More</a></div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 news-block">
                    <div class="news-block-one wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="blog-details.html"><img src="images/news_2.jpg" alt=""
                                        style="    height: 370px;"></a></figure>
                            <div class="lower-content">
                                <div class="inner">
                                    <ul class="info-box clearfix mb-3">
                                        <li><a href="#"><i class="fa-solid fa-user"></i>Mahfuz Riad</a></li>
                                        <li>Oct 24, 2019</li>
                                        <li><a href="#"><i class="fa-solid fa-comment"></i>Comments
                                                22</a></li>
                                    </ul>
                                    <h2><a href="blog-details.html">Wastewater, Compliance & Sustainability</a></h2>
                                    <p class="text">We bring you the latest updates on wastewater regulations,
                                        environmental best practices ...</p>
                                    <div class="lower-box clearfix">
                                        <div class="btn-box pull-left"><a href="blog-details.html">Read More</a></div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- news-section end -->


    <!-- clients-section  -->
    <!-- <section class="clients-section">
        <div class="auto-container">
            <div class="top-title clearfix">
                <div class="title-inner">
                    <div class="sec-title">
                        <h1>Trusted Partners</h1>
                    </div>
                </div>
                <div class="text-inner">
                    <div class="text">We collaborate with leading laboratories, sensor providers, and environmental
                        consultants to deliver reliable, sustainable, and regulation-ready wastewater treatment
                        solutions.</div>
                </div>
            </div>
            <div class="clients-carousel owl-carousel owl-theme owl-nav-none owl-dots-none">
                <figure class="image-box"><a href="#"><img src="images/client_1.png" alt=""></a></figure>
                <figure class="image-box"><a href="#"><img src="images/client_2.png" alt=""></a></figure>
                <figure class="image-box"><a href="#"><img src="images/client_3.png" alt=""></a></figure>
                <figure class="image-box"><a href="#"><img src="images/client_4.png" alt=""></a></figure>
                <figure class="image-box"><a href="#"><img src="images/client_5.png" alt=""></a></figure>
            </div>
        </div>
    </section> -->
    <!-- clients-section end -->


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
    <script src="{{ asset('public/front/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/front/js/owl.js') }}"></script>
    <script src="{{ asset('public/front/js/wow.js') }}"></script>
    <script src="{{ asset('public/front/js/validation.js') }}"></script>
    <script src="{{ asset('public/front/js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset('public/front/js/scrollbar.js') }}"></script>

    <!-- main-js -->
    <script src="{{ asset('public/front/js/script.js') }}"></script>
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

</body>

</html>