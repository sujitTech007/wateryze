@include('include.header')

    <section class="page-title centred">

        <!-- Background Image -->
        <div class="page-title-bg">
            <img src="{{ asset('public/assets/images/water_bg.jpg') }}" alt="water">
        </div>

        <div class="auto-container">
            <div class="content-box">
                <h1>Contact us</h1>
            </div>
        </div>

        <!-- Bottom Wave Image -->
        <div class="page-title-wave">
            <img src="{{ asset('public/assets/images/wave.png') }}" alt="wave">
        </div>

    </section>
    <!-- End Page Title -->
           


    <!-- contact-section -->
    <section class="contact-section sec-pad">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-4 col-md-12 col-sm-12 info-column">
                    <div class="info-box">
                        <h2 class="title-text">Contact Information</h2>
                        <ul class="info-list clearfix wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <!-- <li><i class="fas fa-phone"></i><strong>Call Us</strong> <a href="tel:12078761059">+1 207-876-1059</a></li> -->
                            <li><i class="fas fa-map-marker-alt"></i> <strong> Vancouver </strong>- British Columbia</li>
                            <li><i class="fas fa-envelope"></i><strong>E-mail:</strong> <a href="mailto:info@wateryze.com">info@wateryze.com</a></li>
                            <li><i class="fas fa-clock"></i> <strong> Monday-Friday:</strong> 9am to 5pm<br /> <strong> Saturday:</strong> 10am to 4pm<br /> <strong> Sunday:</strong> Closed</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12 inner-column">
                    <div class="inner-box">
                        <h2 class="title-text">Send a Message</h2>
                        <div class="form-inner">
                            <form method="post" action="{{ route('contact.submit') }}" id="contact-form" class="default-form">
                                @csrf
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <label for="contact-username">Your Name</label>
                                        <input id="contact-username" type="text" name="username" value="{{ old('username') }}" required maxlength="100" placeholder="Enter your name" autocomplete="name" class="@error('username') is-invalid @enderror">
                                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <label for="contact-email">Email address</label>
                                        <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required maxlength="254" placeholder="Enter your email" autocomplete="email" class="@error('email') is-invalid @enderror">
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <label for="contact-business-type">Business Type</label>
                                        <select id="contact-business-type" name="business_type" required class="@error('business_type') is-invalid @enderror">
                                            <option value="">Select your industry</option>
                                            @foreach ($contactIndustries as $value => $label)
                                                <option value="{{ $value }}" @selected(old('business_type') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('business_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <label for="contact-phone">Phone number</label>
                                        <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" required minlength="4" maxlength="15" pattern="[0-9]{4,15}" inputmode="numeric" autocomplete="tel-national" title="Enter 4 to 15 digits without spaces or symbols." data-contact-phone class="@error('phone') is-invalid @enderror @error('country_code') is-invalid @enderror" placeholder="Enter your phone number">
                                        <input id="contact-country-code" type="hidden" name="country_code" value="{{ old('country_code', '+1') }}">
                                        <input id="contact-phone-country" type="hidden" name="phone_country" value="{{ old('phone_country', 'ca') }}">
                                        @error('phone')<div class="invalid-feedback fs-12">{{ $message }}</div>@enderror
                                        @error('country_code')<div class="invalid-feedback fs-12">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <label for="contact-message">Message</label>
                                        <textarea id="contact-message" name="message" required maxlength="2000" placeholder="Enter your message" class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <label for="contact-captcha" class="fs-14 m-0">Security check: what is {{ $captchaQuestion }}?</label>
                                        <input id="contact-captcha" type="number" name="captcha_answer" required min="2" max="18"
                                            inputmode="numeric" autocomplete="off"
                                            class="@error('captcha_answer') is-invalid @enderror border border-2 border-secondary rounded px-2 py-1 fs-14" style="min-width:150px" placeholder="Enter your answer">
                                        </div>
                                        @error('captcha_answer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group message-btn">
                                        <button type="submit" name="submit-form">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact-section end -->

@include('include.footer')