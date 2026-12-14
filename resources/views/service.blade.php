@include('include.header')

    <!-- Page Title -->
    <section class="page-title centred">

        <!-- Background Image -->
        <div class="page-title-bg">
            <img src="{{ asset('public/assets/images/water_bg.jpg') }}" alt="water">
        </div>

        <div class="auto-container">
            <div class="content-box">
                <h1>Our Service</h1>
            </div>
        </div>

        <!-- Bottom Wave Image -->
        <div class="page-title-wave">
            <img src="{{ asset('public/assets/images/wave.png') }}" alt="wave">
        </div>

    </section>
    <!-- End Page Title -->


    <!-- fact-counter -->
    <section class="fact-counter padding_bottom_100">
        <div class="auto-container">
            <div class="sec-title text-center">
                <h3>We Provide Simple & Scalable <br> Compliance Solutions</h3>
                <p>From chemical kits to smart monitoring and automated reporting, our services are designed to help
                    spas, breweries, wineries, and FMCG manufacturers stay compliant, sustainable, and cost-efficient.
                </p>
            </div>
            <div class="row clearfix">
                <div class="col-lg-3 col-md-6 col-sm-12 counter-column">
                    <div class="counter-block wow slideInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="count-outer count-box">
                            <span class="count-text" data-speed="1500" data-stop="1000">1,000</span>+
                        </div>
                        <div class="text">Kits Delivered</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 counter-column">
                    <div class="counter-block wow slideInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                        <div class="count-outer count-box">
                            <span class="count-text" data-speed="1500" data-stop="500">500</span>+
                        </div>
                        <div class="text">Businesses Supported</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 counter-column">
                    <div class="counter-block wow slideInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                        <div class="count-outer count-box">
                            <span class="count-text" data-speed="1500" data-stop="12">100</span>+
                        </div>
                        <div class="text">Compliance Audits Automated</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 counter-column">
                    <div class="counter-block wow slideInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                        <div class="count-outer count-box">
                            <span class="count-text" data-speed="1500" data-stop="5">5</span>Steps
                        </div>
                        <div class="text">Filtration plant</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- fact-counter end -->


    <!-- service-section -->
    <section class="service-section bg-color-1">
        <div class="border-shap">
            <div class="border-1" style="background-image: url(images/border-1.png);"></div>
            <div class="border-2" style="background-image: url(images/border-2.png);"></div>
        </div>
        <div class="auto-container">
            <div class="top-title clearfix">
                <div class="title-inner">
                    <div class="sec-title">
                        <h3>What We Do</h3>
                    </div>
                </div>
                <div class="text-inner">
                    <p class="text">We deliver a complete wastewater treatment and compliance solution through
                        tailored kits, smart technology, and expert guidance.</p>
                </div>
            </div>
            <div class="row clearfix">
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_1.jpg') }}" alt="Smart Chemical Intelligence"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">Smart Chemical Intelligence</a></h3>
                                <p class="text">Our AI-powered engine delivers the right chemical kits for your
                                    business type, usage, and location. </p>

                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_2.jpg') }}" alt="Real-Time Compliance & Reporting"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">Real-Time Compliance & Reporting</a></h3>
                                <p class="text">Wateryze makes compliance simple with automated logs, alerts, and
                                    audit-ready reports.</p>
                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_6.jpg') }}" alt="Subscription Chemical Kits"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">Subscription Chemical Kits</a></h3>
                                <p class="text">Receive pre-mixed, pre-labeled chemical kits every month, customized
                                    for your needs.</p>

                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_3.jpg') }}" alt="Technician Access & Marketplace"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">Technician Access & Marketplace</a></h3>
                                <p class="text">Book certified experts for installation, calibration, and
                                    maintenance—all from your dashboard.</p>

                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_4.jpg') }}" alt="Equipment & Sensor Support"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">Equipment & Sensor Support</a></h3>
                                <p class="text">Plug-and-play IoT sensors and regular equipment checks give you
                                    real-time monitoring and insights.</p>
                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                    <div class="service-block-one wow flipInY" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <figure class="image-box"><a href="{{ route('subscription') }}"><img src="{{ asset('public/assets/images/service_card_5.jpg') }}" alt="ESG & Sustainability Tracking"></a>
                            </figure>
                            <div class="lower-content">
                                <h3><a href="{{ route('subscription') }}">ESG & Sustainability Tracking</a></h3>
                                <p class="text">Generate sustainability reports that support ESG goals and showcase
                                    your commitment to greener operations.</p>

                                <div class="btn-box"><a href="{{ route('subscription') }}">Order Now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- service-section end -->




    <!-- request-section -->
    <section class="request-section bg-color-2 py-5">
        <div class="bg-pattern" style="background-image: url(images/pattern-3.png);"></div>
        <div class="auto-container">
            <div class="sec-title text-center mb-3">
                <h2 class="text-white">Get Pure & Healthy  Drinking Water</h2>
                <p class="text-white">
    Experience cleaner, safer, and healthier drinking water with smart water purification and quality monitoring solutions.
</p>
            </div>
            <div class="inner-box inner_box_form">
                <form action="{{ route('service-request.submit') }}" method="POST" class="request-form">
                    @csrf
                    <div class="row clearfix">
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="service_interest">Service you are interested in</label>
                            <div class="select-box">
                                <select class="selectmenu @error('service_interest') is-invalid @enderror" id="service_interest" name="service_interest" required>
                                    <option value="">Choose a service</option>
                                    @foreach (\App\Models\ServiceRequest::SERVICE_OPTIONS as $value => $label)
                                        <option value="{{ $value }}" @selected(old('service_interest') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('service_interest')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="request_type">How can we help?</label>
                            <div class="select-box">
                                <select class="selectmenu @error('request_type') is-invalid @enderror" id="request_type" name="request_type" required>
                                    <option value="">Choose a request type</option>
                                    @foreach (\App\Models\ServiceRequest::REQUEST_TYPE_OPTIONS as $value => $label)
                                        <option value="{{ $value }}" @selected(old('request_type') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('request_type')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="name">Your name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" placeholder="Enter your full name" class="@error('name') is-invalid @enderror" required>
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="business_name">Business name</label>
                            <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" maxlength="160" autocomplete="organization" placeholder="Enter your business name" class="@error('business_name') is-invalid @enderror" required>
                            @error('business_name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="email">Email address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" placeholder="name@example.com" class="@error('email') is-invalid @enderror" required>
                            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                            <label for="phone">Phone number</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" inputmode="tel" placeholder="Enter your phone number" class="@error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                            <label for="location">Business location (city/province)</label>
                            <input id="location" type="text" name="location" value="{{ old('location') }}" maxlength="160" autocomplete="address-level2" placeholder="e.g. Vancouver, British Columbia" class="@error('location') is-invalid @enderror" required>
                            @error('location')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                            <label for="message">How can we help with your water treatment needs?</label>
                            <textarea id="message" name="message" rows="4" maxlength="5000" placeholder="Tell us a little about your requirements" class="@error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                            <div class="submit-box d-flex align-items-center justify-content-between">
                                <div>
                                    <label for="consent" style="display:flex; align-items:flex-start; gap:8px; cursor:pointer; margin:0; font-size:14px; color:#555;">
                                        <input id="consent" type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                                        <span>I agree that Wateryze may contact me about this request. I have read the <a href="{{ route('privacy') }}">Privacy Policy</a>.</span>
                                    </label>
                                    @error('consent')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <div class="btn-box pull-right mt-3">
                                    <button type="submit" class="theme-btn style-two">Send service request</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- request-section end -->
@include('include.footer')