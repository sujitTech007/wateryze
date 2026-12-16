@include('include.header')

    <section class="page-title centred">

        <div class="page-title-bg">

            <img src="{{ asset('public/assets/images/water_bg.jpg') }}" alt="water">

        </div>



        <div class="auto-container">

            <div class="content-box">

                <h1>About Us</h1>

            </div>

        </div>



        <!-- Bottom Wave Image -->

        <div class="page-title-wave">

            <img src="{{ asset('public/assets/images/wave.png') }}" alt="wave">

        </div>



    </section>

    <!-- End Page Title -->







    <!-- feature-section -->

        <section class="wateryze-about section-lg mt-5">
            <div class="container">
                <div class="row align-items-center g-4">

                    <!-- Left Image -->
                    <div class="col-lg-6">
                        <img src="{{ asset('public/assets/images/about-wateryze.webp') }}"
                            alt="Wateryze wastewater management solutions"
                            class="img-fluid rounded">
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-6">
                        <div class="ps-0 pt-3 pt-md-0 ps-md-5">
                            <span class="theme-text-color">ABOUT WATERYZE</span>

                            <h2 class="section-title mb-4">
                                Making Wastewater Management Simpler and Smarter
                            </h2>

                            <p>
                                Wateryze helps small and mid-sized businesses across Canada
                                manage wastewater treatment with greater confidence. We bring
                                together practical treatment solutions, smart monitoring,
                                and expert guidance to simplify everyday water management
                                and compliance requirements.
                            </p>

                            <p>
                                Our approach focuses on helping businesses understand their
                                water quality, improve operational processes, and reduce
                                the environmental impact of wastewater discharge.
                            </p>

                          
                        </div>
                    </div>

                </div>
            </div>
        </section>


    <!-- feature-section end -->





    <!-- video-section -->

    <section class="video-section">

        <div class="auto-container">

            <div class="upper-content">

                <div id="video_block_one">

                    <div class="video-inner">

                        <div class="video-box wow fadeInLeft p-0" data-wow-delay="00ms" data-wow-duration="1500ms">

                            <img src="{{ asset('public/assets/images/video-img-01.png') }}" alt="video-thumb" class="w-100">
                            <?php
                                /*
                                <div class="video-btn">
                                    <a href="https://www.youtube.com/watch?v=nfP5N9Yc72A&amp;t=28s" class="lightbox-image"
                                        data-caption=""><i class="fa fa-play-circle"></i></a>
                                </div>
                                */
                                ?>

                        </div>

                    </div>

                </div>

                <div class="top-title clearfix">

                    <div class="title-inner">

                        <div class="sec-title">

                            <h3>Helping To Improve</h3>

                        </div>

                    </div>

                    <div class="text-inner">

                        <div class="text">We empower small businesses to manage water treatment with ease, ensuring

                            cleaner water discharge, extended equipment life, and verified compliance.</div>

                    </div>

                </div>

            </div>

            <div class="lower-content">

                <div class="row clearfix">

                    <div class="col-lg-4 col-md-6 col-sm-12 image-column">

                        <figure class="image-box wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms"><a

                                href="{{ asset('public/assets/images/video_1.jpg') }}" class="lightbox-image" data-fancybox="gallery"><img

                                    src="{{ asset('public/assets/images/video-img-3.png') }}" alt="video"></a></figure>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 image-column">

                        <figure class="image-box wow flipInY" data-wow-delay="300ms" data-wow-duration="1500ms"><a

                                href="{{ asset('public/assets/images/video_2.jpg') }}" class="lightbox-image" data-fancybox="gallery"><img

                                    src="{{ asset('public/assets/images/video_1.jpg') }}" alt="video"></a></figure>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-12 image-column">

                        <figure class="image-box wow flipInY" data-wow-delay="600ms" data-wow-duration="1500ms"><a

                                href="{{ asset('public/assets/images/video_3.jpg') }}" class="lightbox-image" data-fancybox="gallery"><img

                                    src="{{ asset('public/assets/images/video_3.jpg') }}" alt="video"></a></figure>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- video-section end -->



    <style>

        .icon-wrapper {

            text-align: center;

            color: #fff;

        }



        /* Container */

        .icon-image-box {

            position: relative;


            margin: 0 auto;
                background: #f5a93f;
    border-radius: 50%;
    width: 100px;
    height: 100px;
    padding: 20px;

        }



        /* Yellow tilted background image */

        .icon-bg {

            width: 100%;

            height: auto;

            transform: rotate(-12deg);

        }


        /* Text */

        .icon-wrapper h3 {

            font-size: 18px;

            font-weight: 600;

            margin-bottom: 10px;

        }



        .icon-wrapper p {

            font-size: 14px;

            line-height: 1.6;

            opacity: 0.85;

            max-width: 260px;

            margin: 0 auto;

        }

    </style>



    <!-- filtration-process -->

    <section class="filtration-process bg-color-2 py-5">

        
<div class="auto-container">

    <div class="top-title clearfix">

        <div class="title-inner">
            <div class="sec-title">
                <h3 class="text-white">How Our Platform Works</h3>
            </div>
        </div>

        <div class="text-inner">
            <div class="text">
                We simplify wastewater treatment and compliance for small and mid-sized businesses
                through a step-by-step process that ensures clean discharge, regulatory alignment, and
                sustainability.
            </div>
        </div>

    </div>

    <div class="row clearfix gy-0 gy-md-5">

        <!-- Step 1: Business Assessment -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white.png') }}" class="icon-foreground w-100" alt="Business Assessment">
                    </div>

                    <h3>Business Assessment</h3>

                    <div class="text">
                        Customers provide their business type, water usage patterns, and location for an initial assessment.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 2: Chemical Kit Matching -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white_2.png') }}" class="icon-foreground w-100" alt="Chemical Kit Matching">
                    </div>

                    <h3>Chemical Kit Matching</h3>

                    <div class="text">
                        Our AI-powered engine matches the optimal chemical treatment kit based on the business profile and regional requirements.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 3: Sensor Installation -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white_3.png') }}" class="icon-foreground w-100" alt="Sensor Installation">
                    </div>

                    <h3>Sensor Installation</h3>

                    <div class="text">
                        Plug-and-play sensors are installed to monitor pH, turbidity, TDS, and ORP in real time.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 4: Monthly Kit Delivery -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="900ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white_4.png') }}" class="icon-foreground w-100" alt="Monthly Kit Delivery">
                    </div>

                    <h3>Monthly Kit Delivery</h3>

                    <div class="text">
                        Pre-calibrated chemical kits are delivered monthly with clear dosing instructions and QR tracking.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 5: Real-time Monitoring -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white.png') }}" class="icon-foreground w-100" alt="Real-time Monitoring">
                    </div>

                    <h3>Real-time Monitoring</h3>

                    <div class="text">
                        The dashboard tracks water quality metrics and provides alerts when monitored parameters exceed defined thresholds.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 6: Compliance Reporting -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white_2.png') }}" class="icon-foreground w-100" alt="Compliance Reporting">
                    </div>

                    <h3>Compliance Reporting</h3>

                    <div class="text">
                        Automated reports are generated to provide audit-ready records aligned with local and federal regulations.
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 7: Expert Support -->
        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
            <div class="single-item wow slideInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <div class="inner-box">

                    <div class="icon-image-box">
                        
                        <img src="{{ asset('public/assets/images/icon-white_3.png') }}" class="icon-foreground w-100" alt="Expert Support">
                    </div>

                    <h3>Expert Support</h3>

                    <div class="text">
                        Customers receive monthly consultations with water treatment experts and access to a certified technician network.
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>


    </section>

    <!-- filtration-process end -->


<section class="composition-section bg-color-1">

        <div class="border-shap">

            <div class="border-1" style="background-image: url(images/border-1.png);"></div>

            <div class="border-2" style="background-image: url(images/border-2.png);"></div>

        </div>

        <div class="auto-container">

            <div class="sec-title text-center mb-5">

                <h2>Why Choose Our Platform?</h2>

            </div>

            <div class="upper-content mb-0">

                <div class="row clearfix">

                    <div class="col-lg-4 col-md-12 col-sm-12 left-column">

                        <div class="inner-box">

                            <div class="single-item wow slideInLeft text-end" data-wow-delay="0ms" data-wow-duration="1500ms">

                                <figure class="icon-box">



                                    <img src="{{ asset('public/assets/images/water_drop_1.png') }}" alt="Avoid regulatory fines">

                                </figure>

                                <h3>Avoid regulatory fines</h3>



                                <div class="text">
                                    Our platform ensures you’re always inspection-ready with automated reports and accurate chemical...
                                </div>

                            </div>

                            <div class="single-item wow slideInLeft text-end" data-wow-delay="300ms" data-wow-duration="1500ms">

                                <figure class="icon-box">



                                    <img src="{{ asset('public/assets/images/water_drop_1.png') }}" alt="Reduce chemical waste & impact">

                                </figure>

                                <h3>Reduce chemical <br>waste &amp; impact</h3>



                                <div class="text">Our pre-calibrated kits are tailored to your water quality and

                                    industry needs...</div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-12 col-sm-12 image-column">

                        <div class="image-box">

                            <div class="pattern-bg" style="background-image: url({{ asset('public/assets/images/icons/pattern-2.png') }});"></div>

                            <figure class="image wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms"><img src="{{ asset('public/assets/images/water_glass_1.png') }}" alt="water glass" style="width: 215px; margin-bottom: 20px;">

                            </figure>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-12 col-sm-12 right-column">

                        <div class="inner-box">

                            <div class="single-item wow slideInRight" data-wow-delay="0ms" data-wow-duration="1500ms">

                                <figure class="icon-box">



                                    <img src="{{ asset('public/assets/images/water_drop_1.png') }}" alt="Save time with automated reporting">

                                </figure>

                                <h3>Save time with automated reporting</h3>



                                <div class="text">Our system automatically collects data from your sensors, generates

                                    compliance reports...</div>

                            </div>

                            <div class="single-item wow slideInRight" data-wow-delay="300ms" data-wow-duration="1500ms">

                                <figure class="icon-box">



                                    <img src="{{ asset('public/assets/images/water_drop_1.png') }}" alt="Affordable subscription model">

                                </figure>

                                <h3>Affordable subscription model</h3>



                                <div class="text">Our model replaces that with a low-cost, predictable monthly

                                    subscription...</div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



        </div>

    </section>







    <!-- team-section -->

    <section class="team-section pt-5">

        <div class="auto-container">



            <div class="top-title centred">

                <div class="sec-title " style="text-align: left;">

                    <h3>Meet Our Leadership Team</h3>

                </div>

                <p class="text" style="text-align: left;">

                    Our leadership team brings together expertise in water chemistry,

                    environmental compliance, and digital innovation.

                </p>

            </div>

            <div class="owl-slider">
                <div id="carousel" class="owl-carousel">
                    <div class="item">

                                <!-- CEO -->
                                <div class="team-card text-center">

                                    <div class="team-image">
                                        <img src="{{ asset('public/assets/images/tan-dinh-ho.jpg') }}"
                                            class="img-fluid"
                                            alt="Tan Dinh, Ho - CEO">
                                    </div>

                                    <div class="team-info">
                                        <h3>Tan Dinh, Ho</h3>
                                        <span>Co-founder &amp; Chief Executive Officer</span>
                                    </div>

                                </div>
                            </div>
                            
                    <div class="item">
                    <!-- COO -->
                    <div class="team-card text-center">

                        <div class="team-image">
                            <img src="{{ asset('public/assets/images/an-quoc-nguyen.jpg') }}"
                                class="img-fluid"
                                alt="An Quoc, Nguyen - COO">
                        </div>

                        <div class="team-info">
                            <h3>An Quoc, Nguyen</h3>
                            <span>Co-founder &amp; Chief Operating Officer (COO)</span>
                        </div>

                    </div>
                    </div>
                    
                    <div class="item">
                    <!-- CMO -->
                    <div class="team-card text-center">

                        <div class="team-image">
                            <img src="{{ asset('public/assets/images/minh-trang-cao.jpg') }}"
                                class="img-fluid"
                                alt="Minh Trang, Cao - CMO">
                        </div>

                        <div class="team-info">
                            <h3>Minh Trang, Cao</h3>
                            <span>Co-founder &amp; Chief Marketing Officer (CMO)</span>
                        </div>

                    </div>
                    </div>
                    
                    <div class="item">
                    <!-- CBDO -->
                    <div class="team-card text-center">

                        <div class="team-image">
                            <img src="{{ asset('public/assets/images/trung-diem-nguyen.jpg') }}"
                                class="img-fluid"
                                alt="Trung Diem, Nguyen - CBDO">
                        </div>

                        <div class="team-info">
                            <h3>Trung Diem, Nguyen</h3>
                            <span>Co-founder &amp; Chief Business Development Officer (CBDO)</span>
                        </div>

                    </div>
                    </div>
                    
                    <div class="item">
                    <!-- CFO -->
                    <div class="team-card text-center">

                        <div class="team-image">
                            <img src="{{ asset('public/assets/images/xuan-dai-nguyen.jpg') }}"
                                class="img-fluid"
                                alt="Xuan Dai, Nguyen - CFO">
                        </div>

                        <div class="team-info">
                            <h3>Xuan Dai, Nguyen</h3>
                            <span>Co-founder &amp; Chief Financial Officer (CFO)</span>
                        </div>

                    </div>
                    </div>

                </div>
            </div>





        </div>

    </section>

    <!-- team-section end -->










@include('include.footer')