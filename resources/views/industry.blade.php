@include('include.header')

    <section class="page-title centred">

        <!-- Background Image -->
        <div class="page-title-bg">
            <img src="{{ asset('public/assets/images/water_bg.jpg') }}" alt="">
        </div>

        <div class="auto-container">
            <div class="content-box">
                <h1>Industry</h1>
            </div>
        </div>

        <!-- Bottom Wave Image -->
        <div class="page-title-wave">
            <img src="{{ asset('public/assets/images/wave.png') }}" alt="wave">
        </div>

    </section>

    

    
<!-- Industries Introduction -->
<section class="info-section">
    <div class="info-card">

        <div class="info-image">
            <img src="{{ asset('public/assets/images/news-4.jpg') }}"
                 alt="Wateryze wastewater treatment solutions for Canadian industries">
        </div>

        <div class="info-text">
            <span>Industry Landscape</span>
            <h2>Wastewater Solutions for Growing Industries</h2>

            <p>
                Different industries have different water treatment and wastewater
                management requirements. Wateryze supports small and mid-sized
                businesses across Canada with industry-specific chemical treatment
                solutions, expert guidance, water quality monitoring, and compliance
                tracking.
            </p>

            <p>
                Our platform focuses on three key sectors: spas and skin clinics,
                wineries and breweries, and small FMCG manufacturers.
            </p>
        </div>

    </div>
</section>


<!-- Industry 1: Spas / Skin Clinics -->
<section class="info-section">
    <div class="info-card reverse">

        <div class="info-text">
            <h2>Spas & Skin Clinics</h2>

            <p>
                Spas and skin clinics depend on consistent water quality for
                facials, steamers, sanitation, and water recirculation systems.
                Poor water quality can lead to hard water scaling, chlorine
                irritation, and potential bacterial or microbial risks.
            </p>

            <p>
                Wateryze helps these businesses manage their water treatment needs
                through suitable chemical treatment kits, water quality monitoring,
                and expert guidance to support hygiene and operational requirements.
            </p>

            <h5 class="fw-bold my-2 mt-3">Key Water Treatment Needs</h5>

            <ul>
                <li>Soft and purified water for facials and steamers.</li>
                <li>Water quality management for sanitation and recirculation systems.</li>
                <li>Monitoring of pH and disinfection levels.</li>
                <li>Support for managing scaling and microbial risks.</li>
            </ul>
        </div>

        <div class="info-image">
            <img src="{{ asset('public/assets/images/industry-spa.webp') }}"
                 alt="Spa and skin clinic water treatment">
        </div>

    </div>
</section>


<!-- Industry 2: Wineries & Breweries -->
<section class="info-section">
    <div class="info-card">

        <div class="info-image">
            <img src="{{ asset('public/assets/images/industry-winery-brewery.webp') }}"
                 alt="Winery and brewery water treatment solutions">
        </div>

        <div class="info-text">
            <h2>Wineries & Breweries</h2>

            <p>
                Wineries and breweries require reliable process water for
                brewing, fermentation, equipment cleaning, and production.
                Their wastewater may contain organic matter, yeast, suspended
                solids, and fluctuating pH levels that require appropriate
                treatment before discharge.
            </p>

            <p>
                Wateryze supports these businesses with chemical treatment
                guidance, water quality monitoring, and wastewater compliance
                tracking to help manage treatment processes and discharge
                requirements.
            </p>

            <h5 class="fw-bold my-2 mt-3">Key Water Treatment Needs</h5>

            <ul>
                <li>Consistent process water for brewing and fermentation.</li>
                <li>Cleaning in Place (CIP) water management.</li>
                <li>Monitoring of pH and organic wastewater loads (COD/BOD).</li>
                <li>Management of yeast, suspended solids, and odour issues.</li>
                <li>Wastewater discharge monitoring and compliance records.</li>
            </ul>
        </div>

    </div>
</section>


<!-- Industry 3: Small FMCG Manufacturers -->
<section class="info-section">
    <div class="info-card reverse">

        <div class="info-text">
            <h2>Small FMCG Manufacturers</h2>

            <p>
                Small FMCG manufacturers need consistent water quality for
                product formulation, processing, equipment cleaning, and
                rinsing operations. Changes in water composition and chemical
                residues can affect production quality and wastewater discharge.
            </p>

            <p>
                Wateryze provides industry-specific chemical treatment solutions,
                expert consultation, and monitoring support to help manufacturers
                manage water quality and wastewater treatment more effectively.
            </p>

            <h5 class="fw-bold my-2 mt-3">Key Water Treatment Needs</h5>

            <ul>
                <li>Consistent water quality for product formulation and rinsing.</li>
                <li>Wastewater treatment before discharge.</li>
                <li>Monitoring of TDS and other important water quality parameters.</li>
                <li>Management of chemical residues and ammonia or chlorine traces.</li>
                <li>Water quality records and compliance reporting.</li>
            </ul>
        </div>

        <div class="info-image">
            <img src="{{ asset('public/assets/images/industry-fmcg-manufacturing.webp') }}"
                 alt="Small FMCG manufacturing and wastewater treatment">
        </div>

    </div>
</section>


<!-- Wateryze Market Opportunity -->
<section class="info-section">
    <div class="info-card">

        <div class="info-image">
            <img src="{{ asset('public/assets/images/industry-water-monitoring.webp') }}"
                 alt="Industrial water quality monitoring">
        </div>

        <div class="info-text">
            <h2>A Smarter Approach to Water Management</h2>

            <p>
                Businesses across these industries often face challenges in
                selecting the right treatment chemicals, maintaining accurate
                water quality records, and coordinating reliable service support.
            </p>

            <p>
                Wateryze brings together pre-calibrated chemical kits, expert
                consultations, sensor access, equipment health checks, and
                compliance tracking through a subscription-based platform.
                This integrated approach helps businesses simplify their
                wastewater management and make more informed operational decisions.
            </p>
        </div>

    </div>
</section>

   @include('include.footer')