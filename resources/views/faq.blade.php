@include('include.header')

<section class="page-title centred">
    <div class="page-title-bg">
        <img src="{{ asset('public/assets/images/water_bg.jpg') }}" alt="water">
    </div>
    <div class="auto-container">
        <div class="content-box">
            <h1>FAQ</h1>
        </div>
    </div>
    <div class="page-title-wave">
        <img src="{{ asset('public/assets/images/wave.png') }}" alt="wave">
    </div>
</section>

@include('include.faq-section', ['preview' => false])

@include('include.footer')
