@extends('layouts.app')

@section('content')
    <!-- ================= FAQ BANNER ================= -->
    <section class="faq-banner relative flex items-center">



        <!-- CONTENT -->
        <div class="max-w-7xl mx-auto px-6 w-full">

            <div class="faq-banner-content" data-aos="fade-right" data-aos-duration="1200">

                <!-- TITLE -->
                <h1 class="faq-title split-text">
                    Industry
                </h1>

                <!-- BREADCRUMB -->
                <div class="faq-breadcrumb-wrapper">

                    <a href="/" class="faq-breadcrumb-link">
                        Home
                    </a>

                    <span class="faq-breadcrumb-separator">
                        ›
                    </span>

                    <span class="faq-breadcrumb-current">
                        Industry
                    </span>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= STYLES ================= -->
    <style>
        /* ================= BANNER ================= */

        .faq-banner {

            background-image: url('{{ asset('assets/images/avantage-partners-banner.png') }}');

            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;

            min-height: 420px;

        }

        /* CONTENT POSITION */

        .faq-banner-content {

            max-width: 500px;

        }

        /* TITLE */

        .faq-title {

            font-size: 52px;
            font-weight: 700;

            color: white;

            margin-bottom: 18px;

            letter-spacing: -0.5px;

        }

        /* BREADCRUMB BOX */

        .faq-breadcrumb-wrapper {

            display: inline-flex;
            align-items: center;
            gap: 10px;

            border: 1px solid rgba(255, 255, 255, 0.5);

            padding: 8px 18px;

            border-radius: 6px;

            backdrop-filter: blur(4px);

            transition: .3s;

        }

        /* LINK */

        .faq-breadcrumb-link {

            color: white;
            font-size: 14px;
            text-decoration: none;

            transition: .3s;

        }

        .faq-breadcrumb-link:hover {

            color: #3C8778;

        }

        /* CURRENT */

        .faq-breadcrumb-current {

            color: white;
            font-size: 14px;

        }

        /* SEPARATOR */

        .faq-breadcrumb-separator {

            color: white;
            opacity: .8;

        }


        /* ================= SPLIT TEXT ANIMATION ================= */

        .split-text span {

            opacity: 0;
            transform: translateY(20px);

            display: inline-block;

            animation: letterFade .6s forwards;

        }

        @keyframes letterFade {

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* ================= RESPONSIVE ================= */

        @media(max-width:1024px) {

            .faq-title {
                font-size: 42px;
            }

        }

        @media(max-width:768px) {

            .faq-banner {

                min-height: 320px;

                background-position: center;

            }

            .faq-title {
                font-size: 34px;
            }

        }
    </style>


    <!-- ================= LETTER ANIMATION SCRIPT ================= -->

    <script>
        document.querySelectorAll(".split-text").forEach(el => {

            let text = el.innerText;

            el.innerHTML = "";

            text.split("").forEach((char, i) => {

                let span = document.createElement("span");

                span.innerText = char;

                span.style.animationDelay = (i * 0.05) + "s";

                el.appendChild(span);

            });

        });
    </script>

    <!-- ================= ULTRA PREMIUM INDUSTRY SOLUTIONS ================= -->

    <section class="industry-premium-section">

        <div class="gradient-bg"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">

            <!-- HEADER -->
            <div class="text-center mb-24">

                <h2 class="industry-title" data-aos="fade-up">
                    Industry Solutions
                </h2>

                <p class="industry-subtitle" data-aos="fade-up" data-aos-delay="200">
                    Finance & Accounting delivery tailored to industry-specific operating models and reporting needs.
                </p>

            </div>



            <!-- ================= ITEM ================= -->

            <div class="industry-row" data-aos="fade-right">

                <div class="industry-image">

                    <img src="{{ asset('assets/images/hotel.jpg') }}">

                    <div class="image-glow"></div>

                </div>


                <div class="industry-card glass-card">

                    <div class="card-glow"></div>

                    <div class="industry-card-header">

                        <div class="industry-icon hospitality">
                            <i class="fa-solid fa-hotel"></i>
                        </div>

                        <div>

                            <h3>Hospitality</h3>

                            <p class="industry-card-subtitle">
                                Multi-Property Hotel Accounting
                            </p>

                        </div>

                    </div>


                    <p class="industry-card-desc">
                        Hospitality businesses operate with high transaction volumes and multiple revenue streams.
                    </p>


                    <ul class="industry-list">

                        <li><span class="dot"></span>Property-wise accounting</li>

                        <li><span class="dot"></span>Monthly reconciliations</li>

                        <li><span class="dot"></span>Revenue tracking</li>

                        <li><span class="dot"></span>Vendor invoice processing</li>

                    </ul>

                </div>

            </div>



            <!-- ================= ITEM ================= -->

            <div class="industry-row reverse" data-aos="fade-left">

                <div class="industry-image">

                    <img src="{{ asset('assets/images/retails.jpg') }}">

                    <div class="image-glow"></div>

                </div>


                <div class="industry-card glass-card">

                    <div class="card-glow"></div>

                    <div class="industry-card-header">

                        <div class="industry-icon retail">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                        <div>

                            <h3>Retail & Convenience Stores</h3>

                            <p class="industry-card-subtitle">
                                High Volume Accounting
                            </p>

                        </div>

                    </div>


                    <p class="industry-card-desc">
                        Accounting support for retail chains and multi-store operations.
                    </p>


                    <ul class="industry-list">

                        <li><span class="dot"></span>POS reconciliation</li>

                        <li><span class="dot"></span>Inventory accounting</li>

                        <li><span class="dot"></span>Vendor reconciliation</li>

                        <li><span class="dot"></span>Financial reporting</li>

                    </ul>

                </div>

            </div>



            <!-- ================= ITEM ================= -->

            <div class="industry-row" data-aos="fade-up">

                <div class="industry-image">

                    <img src="{{ asset('assets/images/logistics.jpg') }}">

                    <div class="image-glow"></div>

                </div>


                <div class="industry-card glass-card">

                    <div class="card-glow"></div>

                    <div class="industry-card-header">

                        <div class="industry-icon logistics">
                            <i class="fa-solid fa-truck"></i>
                        </div>

                        <div>

                            <h3>Logistics & Transportation</h3>

                            <p class="industry-card-subtitle">
                                Fleet Accounting
                            </p>

                        </div>

                    </div>


                    <p class="industry-card-desc">
                        Finance solutions for logistics and fleet operators.
                    </p>


                    <ul class="industry-list">

                        <li><span class="dot"></span>Fleet cost tracking</li>

                        <li><span class="dot"></span>Fuel accounting</li>

                        <li><span class="dot"></span>Route profitability</li>

                        <li><span class="dot"></span>Operational dashboards</li>

                    </ul>

                </div>

            </div>

            <!-- ================= ITEM 4 ================= -->

            <div class="industry-row reverse" data-aos="fade-up">

                <div class="industry-image">

                    <img src="{{ asset('assets/images/fuel.jpg') }}">

                    <div class="image-glow"></div>

                </div>


                <div class="industry-card glass-card">

                    <div class="card-glow"></div>

                    <div class="industry-card-header">

                        <div class="industry-icon fuel">
                            <i class="fa-solid fa-gas-pump"></i>
                        </div>

                        <div>

                            <h3>Fuel Retail & EV Infrastructure</h3>

                            <p class="industry-card-subtitle">
                                Fuel Station Accounting
                            </p>

                        </div>

                    </div>


                    <p class="industry-card-desc">
                        Accounting and reporting solutions designed for fuel stations and EV infrastructure operators with
                        accurate reconciliation and performance tracking.
                    </p>


                    <ul class="industry-list">

                        <li><span class="dot"></span>Daily fuel sales reconciliation</li>

                        <li><span class="dot"></span>Inventory and margin tracking</li>

                        <li><span class="dot"></span>Vendor and supply chain accounting</li>

                        <li><span class="dot"></span>Location-level financial reporting</li>

                    </ul>

                </div>

            </div>



            <!-- ================= ITEM 5 ================= -->

            <div class="industry-row" data-aos="fade-up">

                <div class="industry-image">

                    <img src="{{ asset('assets/images/manufacturing.jpg') }}">

                    <div class="image-glow"></div>

                </div>


                <div class="industry-card glass-card">

                    <div class="card-glow"></div>

                    <div class="industry-card-header">

                        <div class="industry-icon manufacturing">
                            <i class="fa-solid fa-industry"></i>
                        </div>

                        <div>

                            <h3>Industrial & Manufacturing</h3>

                            <p class="industry-card-subtitle">
                                Production Finance Support
                            </p>

                        </div>

                    </div>


                    <p class="industry-card-desc">
                        Structured accounting solutions designed to support manufacturing operations, production tracking,
                        and cost optimisation.
                    </p>


                    <ul class="industry-list">

                        <li><span class="dot"></span>Cost accounting and production tracking</li>

                        <li><span class="dot"></span>Inventory and warehouse accounting</li>

                        <li><span class="dot"></span>Vendor reconciliation and reporting</li>

                        <li><span class="dot"></span>Financial planning and analysis</li>

                    </ul>

                </div>

            </div>

        </div>
    </section>



    <!-- ================= ULTRA PREMIUM CSS ================= -->

    <style>
        /* SECTION */

        .industry-premium-section {

            position: relative;

            padding: 140px 0;

            background: #0f172a;

            overflow: hidden;

        }


        /* GRADIENT BACKGROUND LIGHT */

        .gradient-bg {

            position: absolute;

            width: 600px;

            height: 600px;

            background: radial-gradient(circle, #f97316, transparent 70%);

            top: -200px;

            left: -200px;

            opacity: .15;

            filter: blur(120px);

            animation: moveGlow 8s infinite alternate;

        }


        @keyframes moveGlow {

            0% {
                transform: translate(0, 0)
            }

            100% {
                transform: translate(200px, 200px)
            }

        }


        /* TITLE */

        .industry-title {

            font-size: 52px;

            font-weight: 700;

            color: white;

            margin-bottom: 18px;

        }


        .industry-subtitle {

            color: #94a3b8;

            font-size: 20px;

        }


        /* ROW */

        .industry-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 80px;

            margin-bottom: 120px;

            align-items: center;

        }


        .industry-row.reverse {

            direction: rtl;

        }

        .industry-row.reverse .industry-card {

            direction: ltr;

        }


        /* IMAGE */

        .industry-image {

            position: relative;

        }


        .industry-image img {

            width: 100%;

            border-radius: 20px;

            transition: .6s;

        }


        .industry-image:hover img {

            transform: scale(1.06);

        }


        /* IMAGE GLOW */

        .image-glow {

            position: absolute;

            inset: 0;

            background: linear-gradient(45deg, #f97316, transparent);

            opacity: 0;

            border-radius: 20px;

            transition: .5s;

        }


        .industry-image:hover .image-glow {

            opacity: .3;

        }



        /* GLASS CARD */

        .glass-card {

            position: relative;

            background: rgba(255, 255, 255, 0.05);

            backdrop-filter: blur(20px);

            border-radius: 20px;

            padding: 40px;

            border: 1px solid rgba(255, 255, 255, 0.08);

            transition: .5s;

        }


        .glass-card:hover {

            transform: translateY(-12px);

        }


        /* CARD GLOW */

        .card-glow {

            position: absolute;

            inset: 0;

            background: linear-gradient(120deg, #f97316, transparent);

            opacity: 0;

            border-radius: 20px;

            transition: .5s;

        }


        .glass-card:hover .card-glow {

            opacity: .2;

        }



        /* HEADER */

        .industry-card-header {

            display: flex;

            gap: 18px;

            align-items: center;

            margin-bottom: 18px;

        }


        .industry-card-header h3 {

            font-size: 26px;

            color: white;

            font-weight: 600;

        }


        .industry-card-subtitle {

            color: #f97316;

        }


        /* ICON */

        .industry-icon {

            width: 70px;

            height: 70px;

            border-radius: 16px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

            color: white;

            animation: floatIcon 3s infinite ease-in-out;

        }


        @keyframes floatIcon {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-8px)
            }

        }


        /* ICON COLORS */

        .hospitality {
            background: linear-gradient(135deg, #3b82f6, #60a5fa)
        }

        .retail {
            background: linear-gradient(135deg, #10b981, #34d399)
        }

        .logistics {
            background: linear-gradient(135deg, #6366f1, #818cf8)
        }

        /* ICON COLORS */

        .fuel {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .manufacturing {
            background: linear-gradient(135deg, #64748b, #94a3b8);
        }




        /* TEXT */

        .industry-card-desc {

            color: #cbd5e1;

            margin-bottom: 18px;

        }


        /* DOT LIST */

        .industry-list {

            list-style: none;

            padding: 0;

        }


        .industry-list li {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 10px;

            color: white;

        }


        /* PREMIUM DOT */

        .dot {

            width: 8px;

            height: 8px;

            background: #f97316;

            border-radius: 50%;

            box-shadow: 0 0 12px #f97316;

        }



        /* RESPONSIVE */

        @media(max-width:992px) {

            .industry-row {

                grid-template-columns: 1fr;

            }

            .industry-row.reverse {

                direction: ltr;

            }

            .industry-title {

                font-size: 36px;

            }

        }
    </style>

    <!-- ================= HOW WE DELIVER SECTION ================= -->
    <section class="solution-delivery-section">
        <div class="solution-overlay"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="solution-content" data-aos="fade-right">
                <h2 class="solution-title"> How We Deliver <br> Industry Solutions </h2>
                <p class="solution-subtitle"> Across all industries, delivery is supported by: </p>
                <ul class="solution-list">
                    <li> <span class="dot"></span> Dedicated client teams </li>
                    <li> <span class="dot"></span> Industry-aligned processes and SOPs </li>
                    <li> <span class="dot"></span> Secure delivery infrastructure </li>
                    <li> <span class="dot"></span> Leadership oversight and quality governance </li>
                </ul>
                <p class="solution-footer"> Industry-specific nuances are embedded within a standardised delivery
                    framework. </p>
            </div>
        </div>
    </section>
    <style>
        /* ================= SECTION ================= */
        .solution-delivery-section {
            position: relative;
            background-image: url('{{ asset('assets/images/solution.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 120px 0;
            overflow: hidden;
        }

        /* ================= BLUE OVERLAY ================= */
        .solution-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(5, 29, 64, 0.92) 0%, rgba(5, 29, 64, 0.88) 40%, rgba(5, 29, 64, 0.65) 70%, rgba(5, 29, 64, 0.30) 100%);
            z-index: 1;
        }

        /* ================= CONTENT ================= */
        .solution-content {
            max-width: 650px;
            transition: .5s ease;
        }

        /* HOVER EFFECT */
        .solution-delivery-section:hover .solution-content {
            transform: translateY(-6px);
        }

        /* ================= TITLE ================= */
        .solution-title {
            color: #f97316;
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        /* ================= SUBTITLE ================= */
        .solution-subtitle {
            color: #ffffff;
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 18px;
        }

        /* ================= LIST ================= */
        .solution-list {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }

        .solution-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e5e7eb;
            font-size: 17px;
            margin-bottom: 10px;
            transition: .3s;
        }

        /* DOT */
        .dot {
            width: 7px;
            height: 7px;
            background: #f97316;
            border-radius: 50%;
            display: inline-block;
            transition: .3s;
        }

        /* HOVER DOT ANIMATION */
        .solution-list li:hover .dot {
            transform: scale(1.6);
            box-shadow: 0 0 10px #f97316;
        }

        .solution-list li:hover {
            color: #ffffff;
            transform: translateX(6px);
        }

        /* ================= FOOTER TEXT ================= */
        .solution-footer {
            color: #ffffff;
            font-size: 18px;
            font-weight: 500;
            margin-top: 20px;
            opacity: .95;
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:1024px) {
            .solution-title {
                font-size: 38px;
            }

            .solution-subtitle {
                font-size: 20px;
            }
        }

        @media(max-width:768px) {
            .solution-delivery-section {
                padding: 80px 0;
            }

            .solution-title {
                font-size: 30px;
            }

            .solution-subtitle {
                font-size: 18px;
            }

            .solution-list li {
                font-size: 16px;
            }

            .solution-footer {
                font-size: 16px;
            }
        }
    </style> <!-- ================= AOS INIT ================= -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>

    <!-- ================= EXPLORE CPA CTA SECTION ================= -->
    <section class="relative py-16 px-4">
        <div class="max-w-7xl mx-auto"> <!-- CTA BOX -->
            <div class="explore-cta relative overflow-hidden rounded-[28px] px-8 py-16 text-center" data-aos="zoom-in">
                <!-- CONTENT -->
                <div class="max-w-3xl mx-auto"> <!-- TITLE -->
                    <h2 class="explore-title mb-6"> Discuss Your Industry Requirements </h2> <!-- TEXT -->
                    <p class="explore-desc mb-10"> If you’d like to discuss how Avantage can support your industry-specific
                        finance needs, we’d be happy to understand your requirements and outline a suitable delivery
                        approach. </p> <!-- BUTTON --> <a href="{{ route('contact') }}"
                        class="explore-btn mb-4 inline-block"> Schedule a Discovery Call </a>
                </div>
            </div>
        </div>
    </section> <!-- ================= INLINE CSS ================= -->
    <style>
        /* BG IMAGE ONLY */
        .explore-cta {
            background-image: url('{{ asset('assets/images/explore.png') }}');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* TITLE */
        .explore-title {
            font-size: 44px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: -0.4px;
        }

        /* DESC */
        .explore-desc {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.7;
        }

        /* BUTTON */
        .explore-btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.8);
            color: #ffffff;
            font-weight: 500;
            transition: all .45s cubic-bezier(.16, 1, .3, 1);
            backdrop-filter: blur(4px);
        }

        /* BUTTON HOVER */
        .explore-btn:hover {
            background: #f97316;
            /* Brand Orange Feel */
            border-color: #f97316;
            transform: translateY(-4px) scale(1.05);
        }

        /* MOBILE */
        @media (max-width: 1024px) {
            .explore-title {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .explore-cta {
                padding: 60px 24px;
            }

            .explore-title {
                font-size: 28px;
            }

            .explore-desc {
                font-size: 16px;
            }

            .explore-btn {
                padding: 12px 26px;
                font-size: 15px;
            }
        }
    </style>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>
@endsection
