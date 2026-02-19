@extends('layouts.app')

@section('title','About Us - Avantage Partners')

@section('content')

<!-- ================= ABOUT BANNER ================= -->
<section class="relative w-full h-[320px] md:h-[420px] flex items-center">

    <!-- BG IMAGE -->
    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/about-banner.png') }}"
             alt="About Avantage Partners"
             class="w-full h-full object-cover">
    </div>



    <!-- CONTENT -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full">

        <!-- HEADING -->
        <h1 class="text-white font-heading text-4xl md:text-6xl font-bold mb-6"
            data-aos="fade-up"
            data-aos-duration="900">

            About Us

        </h1>

        <!-- BREADCRUMB -->
        <div class="inline-flex items-center gap-3
                    border border-white/40
                    text-white text-sm
                    px-5 py-2 rounded-md backdrop-blur-md"
             data-aos="fade-up"
             data-aos-delay="200">

            <a href="/" class="hover:text-[#3C8778] transition">Home</a>
            <span>›</span>
            <span class="text-white/80">About Us</span>

        </div>

    </div>

</section>

<!-- ================= ABOUT AVANTAGE PARTNERS ================= -->
<section class="py-24 bg-[#F4F6F8] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 rounded-[28px] overflow-hidden shadow-xl">

            <!-- LEFT IMAGE -->
            <div class="relative group overflow-hidden"
                 data-aos="fade-right"
                 data-aos-duration="1000">

                <!-- IMAGE -->
                <img src="{{ asset('assets/images/team.png') }}"
                     alt="Avantage Partners Team"
                     class="w-full h-full object-cover min-h-[420px]
                            transition duration-700 group-hover:scale-105">

                <!-- OVERLAY GRADIENT -->
                <div class="absolute inset-0
                            bg-gradient-to-r from-[#051D40]/60 via-[#051D40]/30 to-transparent">
                </div>

            </div>

            <!-- RIGHT CONTENT -->
            <div class="bg-[#0B3A4A] text-white p-10 md:p-14 flex flex-col justify-center">

                <!-- TITLE -->
                <h2 class="font-heading text-3xl md:text-4xl font-bold mb-6 text-[#F97316]"
                    data-aos="fade-up">

                    About Avantage Partners

                </h2>

                <!-- PARAGRAPH 1 -->
                <p class="text-white/90 leading-relaxed text-m mb-6"
                   data-aos="fade-up"
                   data-aos-delay="150">

                    Avantage Partners is a low-cost, full-stack Finance & Accounting (F&A)
                    outsourcing firm based in India. We support small to mid-sized
                    businesses across the USA, Canada, UK, Australia, and the Middle East,
                    delivering institutional-grade financial operations with meaningful
                    cost efficiency.

                </p>

                <!-- PARAGRAPH 2 -->
                <p class="text-white/90 leading-relaxed text-m"
                   data-aos="fade-up"
                   data-aos-delay="300">

                    We manage finance and accounting processes securely, seamlessly, and
                    reliably, acting as a true extension of our clients’ teams. By ensuring
                    back-office operations are efficient, compliant, and well-governed,
                    we enable business leaders to focus on scaling their businesses rather
                    than managing operational complexity.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- ================= BEYOND CORE ACCOUNTING ================= -->
<section class="py-24 bg-[#F4F6F8] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- LEFT CONTENT -->
            <div>

                <!-- HEADING -->
                <h2 class="font-heading text-3xl md:text-4xl font-bold mb-6"
                    data-aos="fade-up">

                    Beyond Core Accounting

                </h2>

                <!-- SUB TEXT -->
                <p class="text-gray-500 text-lg mb-6"
                   data-aos="fade-up"
                   data-aos-delay="120">

                    Our role goes beyond transactional accounting and bookkeeping.

                </p>

                <!-- PARA 1 -->
                <p class="text-gray-600 leading-relaxed text-lg mb-6"
                   data-aos="fade-up"
                   data-aos-delay="220">

                    Avantage supports clients with analytics-driven MIS, interactive
                    dashboards, KPI reporting, and structured process reengineering.
                    We convert raw financial data into actionable insights, enabling
                    management teams to take informed, data-led decisions with better
                    visibility into performance, cost drivers, and operational risks.

                </p>

                <!-- PARA 2 -->
                <p class="text-gray-600 leading-relaxed text-lg"
                   data-aos="fade-up"
                   data-aos-delay="320">

                    This approach helps businesses move from basic record-keeping to
                    controlled, insight-driven finance operations.

                </p>

            </div>

            <!-- RIGHT IMAGE -->
            <div class="relative group"
                 data-aos="zoom-in"
                 data-aos-delay="200">

                <img src="{{ asset('assets/images/beyond.png') }}"
                     alt="Finance Analytics Operations"
                     class="w-full rounded-[24px] shadow-xl
                            transition duration-700
                            group-hover:scale-105">

            </div>

        </div>

    </div>

</section>


<!-- ================= WHO WE WORK WITH ================= -->
<section class="relative py-28 overflow-hidden">

    <!-- BG IMAGE -->
    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/expert.png') }}"
             alt="Finance Experts Team"
             class="w-full h-full object-cover">
    </div>

    <!-- DARK OVERLAY -->
    <div class="absolute inset-0 bg-[#0B3041]/1"></div>

    <!-- CONTENT -->
    <div class="relative z-10 max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-start">

            <!-- LEFT SIDE -->
            <div>

                <!-- HEADING -->
                <h2 class="text-[#F97316] font-heading text-3xl md:text-4xl font-bold mb-6"
                    data-aos="fade-up">

                    Who We Work With

                </h2>

                <p class="text-white text-lg mb-6"
                   data-aos="fade-up"
                   data-aos-delay="150">

                    We partner with:

                </p>

                <!-- LIST -->
                <ul class="space-y-4 text-white/90 text-lg leading-relaxed">

                    <li data-aos="fade-up" data-aos-delay="250">
                        • Small and mid-sized businesses seeking reliable and scalable finance operations
                    </li>

                    <li data-aos="fade-up" data-aos-delay="300">
                        • Founder-led and PE-backed organizations requiring stronger financial controls
                    </li>

                    <li data-aos="fade-up" data-aos-delay="350">
                        • CFOs and finance leaders looking for dependable execution and visibility
                    </li>

                    <li data-aos="fade-up" data-aos-delay="400">
                        • CPA and accounting firms seeking offshore delivery support without compromising quality or confidentiality
                    </li>

                </ul>

            </div>

            <!-- RIGHT SIDE -->
            <div class="relative">

                <!-- DIVIDER LINE -->
                <div class="hidden lg:block absolute -left-10 top-0 bottom-0 w-[4px] bg-white rounded-full"></div>

                <!-- HEADING -->
                <h2 class="text-[#F97316] font-heading text-3xl md:text-4xl font-bold mb-6"
                    data-aos="fade-up">

                    Strategic Partnership for
                    <br class="hidden md:block">
                    CPA & Accounting Firms

                </h2>

                <!-- TEXT -->
                <p class="text-white/90 text-lg leading-relaxed"
                   data-aos="fade-up"
                   data-aos-delay="200">

                    In addition to direct client engagements, Avantage serves as a trusted
                    delivery partner for global CPA and accounting firms. We provide
                    specialised offshore support across bookkeeping, year-end
                    reconciliations, audit preparation, and tax filing support, allowing
                    firms to scale capacity without increasing overhead.

                    <br><br>

                    Our delivery model is designed to operate discreetly, securely, and in
                    alignment with firm-specific processes and quality standards.

                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= OUR APPROACH ================= -->
<section class="py-24 bg-[#F4F6F8] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT IMAGE -->
            <div class="relative group"
                 data-aos="fade-right"
                 data-aos-duration="1000">

                <img src="{{ asset('assets/images/approach.png') }}"
                     alt="Our Finance Delivery Approach"
                     class="w-full rounded-[24px] shadow-xl
                            transition duration-700
                            group-hover:scale-105">

                <!-- OPTIONAL SOFT OVERLAY -->
                <div class="absolute inset-0 rounded-[24px]
                            bg-gradient-to-t from-[#0B3041]/40 to-transparent
                            pointer-events-none">
                </div>

            </div>

            <!-- RIGHT CONTENT -->
            <div>

                <!-- HEADING -->
                <h2 class="font-heading text-3xl md:text-5xl font-bold mb-8"
                    data-aos="fade-up">

                    Our Approach

                </h2>

                <!-- LIST -->
                <ul class="space-y-5 text-gray-600 text-lg leading-relaxed">

                    <li data-aos="fade-up" data-aos-delay="150">
                        • Client-first engagement design with leadership oversight
                    </li>

                    <li data-aos="fade-up" data-aos-delay="220">
                        • Structured processes supported by documented SOPs
                    </li>

                    <li data-aos="fade-up" data-aos-delay="290">
                        • Strong emphasis on data security, confidentiality, and governance
                    </li>

                    <li data-aos="fade-up" data-aos-delay="360">
                        • Predictable delivery through dedicated teams and redundancy
                    </li>

                    <li data-aos="fade-up" data-aos-delay="430">
                        • Continuous improvement through analytics and process optimisation
                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>

@endsection
