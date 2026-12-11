@include('include.header')

<section class="page-title centred">
    <div class="page-title-bg">
        <img src="{{ asset('public/front/images/water_bg.jpg') }}" alt="">
    </div>
    <div class="auto-container">
        <div class="content-box">
            <h1>Frequently Asked Questions</h1>
        </div>
    </div>
    <div class="page-title-wave">
        <img src="{{ asset('public/front/images/wave.png') }}" alt="wave">
    </div>
</section>

@include('include.faq-section', ['preview' => false])

@include('include.footer')
