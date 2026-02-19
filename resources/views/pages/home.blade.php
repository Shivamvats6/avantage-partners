@extends('layouts.app')

@section('title', 'Home - Avantage Partners')

@section('content')

    <!-- ================= HERO / VIDEO BANNER SECTION ================= -->
    <section class="relative w-full overflow-hidden rounded-b-[40px]">

        <!-- VIDEO BACKGROUND -->
        <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover">

            <source src="{{ asset('assets/images/Home-slide.mp4') }}" type="video/mp4">

        </video>

        <!-- CONTENT WRAPPER -->
        <div class="relative z-10 w-full px-6 md:px-16 py-28 md:py-36">

            <div class="text-center max-w-5xl mx-auto text-white">

                <!-- Heading -->
                <h1 class="font-heading font-bold
                       text-3xl md:text-5xl lg:text-5xl
                       leading-tight mb-8"
                    data-aos="fade-up">

                    Cost-Effective, Extended Finance &
                    Accounting Team You Can Trust

                </h1>

                <!-- Description -->
                <p class="text-3xl md:text-lg text-white/90
                      leading-relaxed mb-6" data-aos="fade-up"
                    data-aos-delay="150">

                    Your long-term ally, not merely a vendor. We deliver institutional-grade
                    finance operations for small and mid-sized businesses across the USA,
                    Canada, UK, Australia and the Middle East.

                </p>

                <!-- Sub Text -->
                <p class="text-sm md:text-base text-white/80 mb-10" data-aos="fade-up" data-aos-delay="250">

                    Senior-led delivery. Secure offshore execution. Seamless onboarding.

                </p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-5" data-aos="fade-up"
                    data-aos-delay="350">

                    <!-- Primary Button -->
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center gap-3
                          bg-[#0B3041] hover:bg-[#3C8778]
                          text-white
                          px-8 py-4 rounded-full
                          font-semibold transition duration-300">

                        <i class="fa-solid fa-calendar-check"></i>
                        Schedule A Discovery Call

                    </a>

                    <!-- Secondary Button -->
                    <a href="{{ route('services') }}"
                        class="inline-flex items-center gap-3
                          text-white border border-white/50
                          hover:border-[#3C8778] hover:text-[#3C8778]
                          px-8 py-4 rounded-full
                          font-semibold transition duration-300">

                        Explore Our Services
                        <i class="fa-solid fa-paper-plane"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- ================= SMB GROWTH CHALLENGE SECTION ================= -->
    <section class="py-20 bg-[#F5F7F9]">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER TEXT -->
            <div class="text-center max-w-3xl mx-auto mb-16">

                <h2 class="font-heading text-3xl md:text-5xl font-bold text-black mb-4" data-aos="fade-up">

                    The SMB Growth Challenge.

                </h2>

                <h3 class="text-2xl md:text-4xl font-semibold text-gray-500 mb-6" data-aos="fade-up" data-aos-delay="100">

                    The Case for Outsourcing

                </h3>

                <p class="text-gray-600 text-lg leading-relaxed" data-aos="fade-up" data-aos-delay="200">

                    Growing businesses often face the same finance constraints. Talent,
                    leadership bandwidth, cost escalation, and operational drag.

                </p>

            </div>

            <!-- CARDS GRID -->
            <div class="grid md:grid-cols-2 gap-8">

                <!-- CARD 1 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-6 items-start"
                    data-aos="fade-up">

                    <!-- ICON -->
                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/talent.png') }}" alt="Talent Icon"
                            class="w-20 h-20 object-contain">

                    </div>

                    <!-- CONTENT -->
                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Talent Trap. Hiring Challenge
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            A constant cycle of hiring and skilling-up, compounded by high attrition.
                            It is a drain on both capital and resources.
                        </p>
                    </div>

                </div>


                <!-- CARD 2 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-5"
                    data-aos="fade-up" data-aos-delay="100">

                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/burden.png') }}" alt="Talent Icon"
                            class="w-20 h-20 object-contain">

                    </div>

                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Operational Burden. Transactional Oversight
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            Internal teams require constant oversight and workflow management,
                            adding a heavy layer of administrative responsibilities.
                        </p>
                    </div>

                </div>

                <!-- CARD 3 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-5"
                    data-aos="fade-up" data-aos-delay="200">

                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/graph.png') }}" alt="Talent Icon"
                            class="w-16 h-16 object-contain">

                    </div>

                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Leadership Deficit. Strategic Gap
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            Lack of access to Controllers or Strategic Finance. SMBs remain stuck in
                            basic record-keeping without a forward-looking lens.
                        </p>
                    </div>

                </div>

                <!-- CARD 4 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-5"
                    data-aos="fade-up" data-aos-delay="300">

                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/loss.png') }}" alt="Talent Icon" class="w-20 h-20 object-contain">

                    </div>

                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Opportunity Loss. Management Distraction
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            Leaders spend significant time away from core strategy, business
                            operations, and growth.
                        </p>
                    </div>

                </div>

                <!-- CARD 5 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-5"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/growth.png') }}" alt="Talent Icon"
                            class="w-16 h-16 object-contain">

                    </div>

                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Margin Pressure. Escalating Local Costs
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            Rising salaries and overheads create unsustainable pressure on margins,
                            making local scaling cost-prohibitive.
                        </p>
                    </div>

                </div>


                <!-- CARD 6 -->
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition duration-300 flex gap-5"
                    data-aos="fade-up" data-aos-delay="300">

                    <div class="flex items-start justify-center shrink-0">

                        <img src="{{ asset('assets/images/hub.png') }}" alt="Talent Icon" class="w-20 h-20 object-contain">

                    </div>

                    <div>
                        <h4 class="font-semibold text-lg mb-2">
                            The Opportunity Loss. Management Distraction
                        </h4>

                        <p class="text-gray-600 text-sm leading-relaxed">
                            Leaders spend significant time away from core strategy, business
                            operations, and growth.
                        </p>
                    </div>

                </div>


            </div>

        </div>

    </section>

    <!-- ================= WHY AVANTAGE SECTION ================= -->
    <section class="py-20 bg-[#F4F6F8]">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT CONTENT -->
                <div data-aos="fade-right">

                    <h2 class="font-heading text-4xl md:text-5xl font-bold mb-6">
                        Why Avantage?
                    </h2>

                    <h3 class="text-2xl md:text-4xl text-gray-500 font-semibold mb-10">
                        Institutional Rigor, Boutique Agility
                    </h3>

                    <!-- LIST -->
                    <div class="grid sm:grid-cols-2 gap-y-6 gap-x-10 mb-10">

                        <!-- ITEM -->
                        <div class="flex items-center gap-4">
                            <i class="fa-solid fa-circle-check text-[#C04F15] text-xl"></i>
                            <span class="text-lg">Leadership Oversight</span>
                        </div>

                        <div class="flex items-center gap-4">
                            <i class="fa-solid fa-circle-check text-[#C04F15] text-xl"></i>
                            <span class="text-lg">24/7 Redundancy</span>
                        </div>

                        <div class="flex items-center gap-4">
                            <i class="fa-solid fa-circle-check text-[#C04F15] text-xl"></i>
                            <span class="text-lg">Up to 50% Cost Advantage</span>
                        </div>

                        <div class="flex items-center gap-4">
                            <i class="fa-solid fa-circle-check text-[#C04F15] text-xl"></i>
                            <span class="text-lg">Zero-Cost Transition</span>
                        </div>

                    </div>

                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        A secure delivery model built to run finance operations with discipline,
                        reliability, and measurable outcomes
                    </p>

                    <a href="{{ route('operation') }}"
                        class="inline-flex items-center gap-3 font-semibold text-[#0B3041] hover:text-[#3C8778] transition">

                        See How We Deliver
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

                <!-- RIGHT IMAGE -->
                <div data-aos="fade-left">

                    <img src="{{ asset('assets/images/rigor.png') }}" alt="Why Avantage"
                        class="w-full rounded-2xl shadow-lg">

                </div>

            </div>

        </div>

    </section>
    <!-- ================= VALUE PILLARS SECTION ================= -->
    <section class="relative py-24 text-white">

        <!-- BG IMAGE -->
        <div class="absolute inset-0 -z-10">
            <img src="{{ asset('assets/images/pillar-bg.png') }}" class="w-full h-full object-cover">
        </div>

        <div class="max-w-6xl mx-auto px-6">

            <h2 class="font-heading text-4xl md:text-5xl font-bold mb-16 text-[#C04F15]" data-aos="fade-up">

                Avantage Value Pillars

            </h2>

            <!-- LIST -->
            <div class="space-y-10">

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            Leadership Pedigree. Client-First Model
                        </h4>

                        <p class="text-white/80 mt-2">
                            Senior leadership is directly involved in engagement design and quality oversight
                            to ensure reliable outcomes.
                        </p>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up" data-aos-delay="100">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            Strategic End-to-End Partner. Beyond Bookkeeping
                        </h4>

                        <p class="text-white/80 mt-2">
                            More than transaction processing. We support controllership and forward-looking
                            finance needs with strong governance.
                        </p>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up" data-aos-delay="200">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            Client Team Extension. Seamless Delivery
                        </h4>

                        <p class="text-white/80 mt-2">
                            A Western corporate mindset powered by a high-impact India delivery engine,
                            enabling culturally aligned execution.
                        </p>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up" data-aos-delay="300">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            World Class Infrastructure. Uncompromising Security
                        </h4>

                        <p class="text-white/80 mt-2">
                            A secure delivery centre with dual-ISP and layered redundancy.
                            Strong DLP controls support enterprise-grade data protection.
                        </p>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up" data-aos-delay="400">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            Professional Expertise. Institutional Depth
                        </h4>

                        <p class="text-white/80 mt-2">
                            Big firm domain depth with the flexibility and speed of a boutique partner.
                        </p>
                    </div>

                </div>

                <!-- ITEM -->
                <div class="flex gap-6 items-start" data-aos="fade-up" data-aos-delay="500">

                    <i class="fa-solid fa-circle-check text-white text-2xl mt-1"></i>

                    <div>
                        <h4 class="text-xl font-semibold">
                            Commercial Value. Clear ROI
                        </h4>

                        <p class="text-white/80 mt-2">
                            Transparent commercials with measurable efficiency and cost advantage.
                            No hidden costs. Zero-cost transition.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= COMPREHENSIVE SERVICES SECTION ================= -->
    <section class="py-24 bg-[#F4F6F8]">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="text-center max-w-4xl mx-auto mb-16">

                <h2 class="font-heading text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up">

                    Comprehensive Services Across Accounting & Finance

                </h2>

                <p class="text-gray-500 text-lg md:text-xl leading-relaxed" data-aos="fade-up" data-aos-delay="100">

                    Delivering core F&A processes while unlocking efficiencies through
                    analytical and strategic insights.

                </p>

            </div>

            <!-- CONTENT GRID -->
            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- LEFT IMAGE -->
                <div data-aos="fade-right">

                    <img src="{{ asset('assets/images/finance.png') }}" alt="Finance Services"
                        class="w-full rounded-2xl shadow-lg">

                </div>

                <!-- RIGHT CONTENT -->
                <div data-aos="fade-left">

                    <ul class="space-y-5 text-gray-700 text-lg">

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Financial Reporting. Accurate, timely and auditable
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Core Accounting. Efficient, compliant and process driven
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Taxation Support. Back-end support for tax related compliances
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Analytics and Automation. Translate data into real-time business intelligence
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Strategic Finance. Forward-looking support for smarter business decisions
                        </li>

                        <li class="flex gap-3">
                            <span class="mt-2 w-2 h-2 bg-black rounded-full"></span>
                            Specialized Services. Collaboratively offered by partner firms
                        </li>

                    </ul>

                    <!-- CTA BUTTON -->
                    <div class="mt-10">

                        <a href="{{ route('services') }}"
                            class="inline-flex items-center justify-center
                              bg-[#0B3041] hover:bg-[#3C8778]
                              text-white font-semibold
                              px-8 py-4 rounded-xl
                              transition duration-300">

                            Explore Our Services

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= INDUSTRY SOLUTIONS SECTION ================= -->
<section class="industry-section py-24 bg-[#F4F6F8]">

    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADER -->
        <div class="text-center mb-16">

            <h2 class="font-heading text-3xl md:text-5xl font-bold"
                data-aos="fade-up">

                Industry Solutions

            </h2>

        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">

            <!-- ITEM 1 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up">

                <div class="industry-icon icon-blue">
                    <i class="fa-solid fa-hotel"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Hospitality.
                    </h4>

                    <p class="font-medium text-gray-800 mb-2">
                        Multi-property hotel accounting
                    </p>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        Standardised accounting, daily and monthly reconciliations,
                        and KPI reporting.
                    </p>
                </div>

            </div>

            <!-- ITEM 2 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up"
                 data-aos-delay="100">

                <div class="industry-icon icon-green">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Real Estate.
                    </h4>

                    <p class="font-medium text-gray-800 mb-2">
                        Property and portfolio accounting
                    </p>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        Entity-wise books, rent rolls, investor reporting,
                        and clean month-end close.
                    </p>
                </div>

            </div>

            <!-- ITEM 3 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up"
                 data-aos-delay="200">

                <div class="industry-icon icon-purple">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Retail and Convenience Stores.
                    </h4>

                    <p class="font-medium text-gray-800 mb-2">
                        High volume accounting
                    </p>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        POS settlements, sales tax support,
                        and structured cost tracking.
                    </p>
                </div>

            </div>

            <!-- ITEM 4 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up"
                 data-aos-delay="300">

                <div class="industry-icon icon-orange">
                    <i class="fa-solid fa-truck"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Logistics and Transportation.
                    </h4>

                    <p class="font-medium text-gray-800 mb-2">
                        Fleet and route accounting
                    </p>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        Billing, collections, cost visibility,
                        and profitability reporting.
                    </p>
                </div>

            </div>

            <!-- ITEM 5 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up"
                 data-aos-delay="400">

                <div class="industry-icon icon-red">
                    <i class="fa-solid fa-gas-pump"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Fuel Retail.
                    </h4>

                    <p class="font-medium text-gray-800 mb-2">
                        Gas stations and EV infrastructure
                    </p>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        Operational accounting discipline with sales
                        and settlement alignment.
                    </p>
                </div>

            </div>

            <!-- ITEM 6 -->
            <div class="industry-card flex gap-5 items-start"
                 data-aos="fade-up"
                 data-aos-delay="500">

                <div class="industry-icon icon-teal">
                    <i class="fa-solid fa-utensils"></i>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-1">
                        Restaurant and Franchise Chains
                    </h4>

                    <p class="text-gray-500 text-sm leading-relaxed">
                        Revenue tracking, cost control,
                        and finance governance for scale.
                    </p>
                </div>

            </div>

        </div>

        <!-- CTA BUTTON -->
        <div class="text-center mt-16"
             data-aos="zoom-in">

            <a href="{{ route('industry') }}"
               class="cta-btn inline-flex items-center justify-center">

                View Industry Solutions

            </a>

        </div>

    </div>

</section>


<style>

/* CARD */
.industry-card{

transition:.4s ease;

}

.industry-card:hover{

transform:translateY(-6px);

}

/* ICON BASE */
.industry-icon{

width:64px;
height:64px;

display:flex;
align-items:center;
justify-content:center;

border-radius:18px;

font-size:26px;
color:white;

flex-shrink:0;

transition:.4s;

box-shadow:0 10px 25px rgba(0,0,0,.15);

}

.industry-card:hover .industry-icon{

transform:scale(1.15) rotate(8deg);

}

/* ICON COLORS */

.icon-blue{
background:linear-gradient(135deg,#2563eb,#60a5fa);
}

.icon-green{
background:linear-gradient(135deg,#059669,#34d399);
}

.icon-purple{
background:linear-gradient(135deg,#7c3aed,#a78bfa);
}

.icon-orange{
background:linear-gradient(135deg,#ea580c,#fb923c);
}

.icon-red{
background:linear-gradient(135deg,#dc2626,#f87171);
}

.icon-teal{
background:linear-gradient(135deg,#0d9488,#5eead4);
}


/* CTA BUTTON */

.cta-btn{

background:#0B3041;
color:white;

font-weight:600;

padding:16px 40px;

border-radius:12px;

transition:.4s;

}

.cta-btn:hover{

background:#3C8778;

transform:scale(1.07);

box-shadow:0 20px 40px rgba(0,0,0,.25);

}


/* MOBILE */

@media(max-width:768px){

.industry-icon{

width:56px;
height:56px;
font-size:22px;

}

}

</style>

    <!-- ================= SECURITY & DATA PROTECTION SECTION ================= -->
    <section class="py-24 bg-[#F4F6F8] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT IMAGE -->
                <div class="relative" data-aos="fade-right" data-aos-duration="1200">

                    <img src="{{ asset('assets/images/security-data.png') }}" alt="Security and Data Protection"
                        class="w-full max-w-lg mx-auto rounded-3xl
                            transition duration-700 hover:scale-105">

                </div>

                <!-- RIGHT CONTENT -->
                <div data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">

                    <h2 class="font-heading text-3xl md:text-5xl font-bold mb-6">

                        Security and Data Protection

                    </h2>

                    <p class="text-gray-600 text-lg leading-relaxed mb-8">

                        Data security is non-negotiable. Our delivery environment is
                        access-controlled and process-driven, with strong confidentiality
                        practices and robust operational controls designed for financial
                        data handling.

                    </p>

                    <!-- CTA BUTTON -->
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center gap-3
                          text-[#0B3041] font-semibold text-lg
                          transition duration-300
                          hover:text-[#3C8778]
                          hover:translate-x-2
                          hover:scale-105">

                        Discuss Security Requirements
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= LEADERSHIP PEDIGREE SECTION ================= -->
    <section class="py-24 bg-[#F4F6F8] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT CONTENT -->
                <div data-aos="fade-right" data-aos-duration="1200">

                    <h2 class="font-heading text-3xl md:text-5xl font-bold mb-6 leading-tight">

                        Leadership with Institutional Pedigree

                    </h2>

                    <p class="text-gray-600 text-lg md:text-xl leading-relaxed mb-10">

                        Senior leadership remains directly involved in delivery oversight,
                        governance, and client outcomes.

                    </p>

                    <!-- CTA BUTTON -->
                    <a href="{{ route('team') }}"
                        class="inline-flex items-center justify-center
                          border border-gray-300
                          text-[#0B3A2D] font-semibold
                          px-8 py-3 rounded-xl
                          transition duration-300
                          hover:bg-[#051D40]
                          hover:text-white
                          hover:scale-105
                          hover:translate-x-1">

                        Meet Our Leadership

                    </a>

                </div>

                <!-- RIGHT IMAGE -->
<div class="relative flex justify-center lg:justify-end w-full"
     data-aos="zoom-in"
     data-aos-duration="1200"
     data-aos-delay="200">

    <!-- IMAGE WRAPPER -->
    <div class="relative group w-full flex justify-center lg:justify-end">

        <!-- MAIN IMAGE -->
        <img src="{{ asset('assets/images/leader2.jpg') }}"
             alt="Leadership Team"
             class="
                relative
                rounded-[32px]

                /* FULL WIDTH CONTROL */
                w-full
                max-w-2xl lg:max-w-3xl

                /* PREMIUM SHADOW */
                shadow-[0_30px_80px_rgba(0,0,0,0.30)]

                /* SMOOTH ANIMATION */
                transition-all duration-700 ease-out

                /* HOVER EFFECT */
                hover:scale-[1.05]
                hover:-translate-y-3
                hover:shadow-[0_40px_100px_rgba(0,0,0,0.40)]
             ">

    </div>

</div>


            </div>

        </div>

    </section>

    <!-- ================= TESTIMONIAL SECTION ================= -->

<section class="testimonial-section">

    <div class="testimonial-container">

        <!-- HEADING -->
        <h2 class="testimonial-heading" data-aos="fade-up">
            What Customers are Saying?
        </h2>


        <!-- SLIDER WRAPPER -->
        <div class="testimonial-slider-wrapper">

            <!-- SLIDER -->
            <div class="testimonial-slider" id="testimonialSlider">


                <!-- CARD 1 -->
                <div class="testimonial-card">

                    <div class="testimonial-left">

                        <div class="testimonial-image-wrapper">

                            <img src="{{ asset('assets/images/ishan.png') }}" class="testimonial-image">

                            <img src="{{ asset('assets/images/choice.png') }}" class="testimonial-brand">

                        </div>

                    </div>


                    <div class="testimonial-right">

                        <!-- QUOTE ICON -->
    <div class="testimonial-quote">
        <i class="fa-solid fa-quote-right"></i>
    </div>

                        <!-- STARS -->
                        <div class="testimonial-stars">
                            ★★★★★
                        </div>

                        <!-- QUOTE -->
                        <p class="testimonial-text">
                            “Avantage Partners did far more than streamline our hotel accounting.
                            They gave us clear visibility into profitability through structured
                            financials, variance analysis, and KPI-driven reporting. Their dashboards
                            helped us understand revenue behaviour, cost movement, and margins
                            at a level we never had earlier, which directly supported operational
                            and pricing decisions.”
                        </p>

                        <!-- AUTHOR -->
                        <h4 class="testimonial-author">
                            Ishan Sood
                        </h4>

                        <p class="testimonial-role">
                            Hotel Operations & Management
                        </p>

                    </div>

                </div>



                <!-- CARD 2 -->
                <div class="testimonial-card">

                    <div class="testimonial-left">

                        <div class="testimonial-image-wrapper">

                            <img src="{{ asset('assets/images/ishan.png') }}" class="testimonial-image">

                            <img src="{{ asset('assets/images/choice.png') }}" class="testimonial-brand">

                        </div>

                    </div>


                    <div class="testimonial-right">

                        <!-- QUOTE ICON -->
    <div class="testimonial-quote">
        <i class="fa-solid fa-quote-right"></i>
    </div>

                        <div class="testimonial-stars">★★★★★</div>

                        <p class="testimonial-text">
                            “Avantage Partners did far more than streamline our hotel accounting.
                            They gave us clear visibility into profitability through structured
                            financials, variance analysis, and KPI-driven reporting.”
                        </p>

                        <h4 class="testimonial-author">Ishan Sood</h4>

                        <p class="testimonial-role">
                            Hotel Operations & Management
                        </p>

                    </div>

                </div>



                <!-- CARD 3 -->
                <div class="testimonial-card">

                    <div class="testimonial-left">

                        <div class="testimonial-image-wrapper">

                            <img src="{{ asset('assets/images/ishan.png') }}" class="testimonial-image">

                            <img src="{{ asset('assets/images/choice.png') }}" class="testimonial-brand">

                        </div>

                    </div>


                    <div class="testimonial-right">

                        <!-- QUOTE ICON -->
    <div class="testimonial-quote">
        <i class="fa-solid fa-quote-right"></i>
    </div>

                        <div class="testimonial-stars">★★★★★</div>

                        <p class="testimonial-text">
                            “Avantage Partners did far more than streamline our hotel accounting.
                            They gave us clear visibility into profitability through structured reporting.”
                        </p>

                        <h4 class="testimonial-author">Ishan Sood</h4>

                        <p class="testimonial-role">
                            Hotel Operations & Management
                        </p>

                    </div>

                </div>


            </div>



            <!-- CONTROLS -->
            <div class="testimonial-controls">

                <button class="testimonial-btn" onclick="scrollTestimonials(-1)">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <button class="testimonial-btn outline" onclick="scrollTestimonials(1)">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

        </div>

    </div>

</section>



<style>

/* SECTION */

.testimonial-section{
    padding:100px 0;
    background:#f8fafc;
}

.testimonial-container{
    max-width:1200px;
    margin:auto;
    padding:0 24px;
}


/* HEADING */

.testimonial-heading{
    font-size:42px;
    font-weight:700;
    margin-bottom:60px;
}


/* SLIDER */

.testimonial-slider-wrapper{
    position:relative;
    overflow:hidden;
}

.testimonial-slider{
    display:flex;
    gap:40px;
    transition:0.5s ease;
}


/* CARD */

.testimonial-card{
    min-width:100%;
    display:flex;
    align-items:center;
    gap:60px;
}


/* LEFT IMAGE */

.testimonial-image-wrapper{
    position:relative;
}

.testimonial-image{
    width:380px;
    border-radius:12px;
}

.testimonial-brand{
    position:absolute;
    bottom:-20px;
    right:-20px;
    width:160px;
}


/* QUOTE ICON */

.testimonial-quote{

    position:absolute;

    top:0;

    right:0;

    font-size:60px;

    color:#f97316;

    opacity:0.9;

}

.testimonial-right{

    max-width:600px;

    position:relative;

    padding-top:40px;

}



/* STARS */

.testimonial-stars{
    color:#f97316;
    font-size:32px;
    margin-bottom:20px;
}


/* TEXT */

.testimonial-text{
    font-size:18px;
    line-height:1.8;
    color:#374151;
    margin-bottom:25px;
}


/* AUTHOR */

.testimonial-author{
    font-size:20px;
    font-weight:700;
}

.testimonial-role{
    color:#6b7280;
}


/* CONTROLS */

.testimonial-controls{
    margin-top:3px;
    display:flex;
    gap:10px;
    justify-content:flex-end;
    margin-right: 15px;
}


.testimonial-btn.outline{
    background:transparent;
    border:1px solid #f97316;
    color:#f97316;
}
.testimonial-btn{

    width:55px;
    height:55px;
    border-radius:50%;
    border:none;
    background:#f97316;
    color:#fff;
    cursor:pointer;
    transition:0.3s;
    margin-bottom: 20px;

}

.testimonial-btn:hover{

    background:#051D40;

}



/* RESPONSIVE */

@media(max-width:992px){

.testimonial-card{
flex-direction:column;
text-align:center;
}

.testimonial-image{
width:100%;
}

}

</style>



<script>

let index = 0;

function scrollTestimonials(direction){

    const slider = document.getElementById("testimonialSlider");

    const total = slider.children.length;

    index += direction;

    if(index < 0) index = 0;
    if(index > total - 1) index = total - 1;

    slider.style.transform = `translateX(-${index * 100}%)`;

}

</script>

    <!-- ================= OPERATING MODEL SECTION ================= -->
<section class="py-24 bg-[#F4F6F8]">

<div class="max-w-7xl mx-auto px-6">

<!-- HEADER -->
<div class="text-center max-w-3xl mx-auto mb-16">

<h2 class="font-heading text-3xl md:text-5xl font-bold mb-4">
Avantage Operating Model
</h2>

<p class="text-gray-500 text-lg">
A governed, secure, and scalable operating model designed for reliable finance delivery.
</p>

</div>


<!-- MAIN GRID -->
<div class="grid lg:grid-cols-[340px_1fr] gap-16 items-start">

<!-- LEFT SIDE TABS (SMALLER WIDTH) -->
<div class="space-y-4">

<div class="model-tab active" data-tab="tab1">
<div class="model-icon icon-blue">
<i class="fa-solid fa-users"></i>
</div>
<span>Dedicated Client Pods</span>
</div>

<div class="model-tab" data-tab="tab2">
<div class="model-icon icon-orange">
<i class="fa-solid fa-shield-halved"></i>
</div>
<span>Clear Governance & Oversight</span>
</div>

<div class="model-tab" data-tab="tab3">
<div class="model-icon icon-purple">
<i class="fa-solid fa-lock"></i>
</div>
<span>Secure & Controlled Access</span>
</div>

<div class="model-tab" data-tab="tab4">
<div class="model-icon icon-green">
<i class="fa-solid fa-diagram-project"></i>
</div>
<span>Standardised Processes</span>
</div>

<div class="model-tab" data-tab="tab5">
<div class="model-icon icon-red">
<i class="fa-solid fa-chart-line"></i>
</div>
<span>Performance Tracking</span>
</div>

</div>


<!-- RIGHT SIDE CONTENT (ICON REMOVED + BIG TEXT) -->
<div id="modelContentBox" class="model-content-box">

<h3 id="modelTitle">
Dedicated Client Pods
</h3>

<p id="modelText">
Each client is supported by a dedicated delivery team with defined roles, responsibilities, and backup coverage. <br>
Clear ownership ensures continuity, minimal dependency on individuals, and uninterrupted execution during peak periods or absences.
</p>

</div>

</div>



<!-- STATIC CARDS (UNCHANGED) -->
<div class="grid md:grid-cols-2 gap-10 mt-16">

<div class="bg-[#6B9F94] text-white rounded-2xl p-8 flex gap-6 items-center">

<img src="{{ asset('assets/images/onshore.png') }}" class="w-36">

<div>
<h4 class="font-semibold text-xl mb-2">
Onshore – Client Location
</h4>

<p class="text-white/90 text-sm">
Client-facing coordination, approvals, governance alignment,
and strategic oversight.
</p>

</div>

</div>


<div class="bg-[#EDE5DD] rounded-2xl p-8 flex gap-6 items-center">

<img src="{{ asset('assets/images/offshore.png') }}" class="w-36">

<div>
<h4 class="font-semibold text-xl mb-2 text-black">
Offshore – Avantage Delivery Centre
</h4>

<p class="text-gray-600 text-sm">
Secure execution of finance processes with trained resources,
redundancy, and operational controls.
</p>

</div>

</div>

</div>

</div>
</section>



<style>

/* LEFT TAB CARD SMALLER */

.model-tab{

display:flex;
align-items:center;
gap:14px;

padding:14px 16px;

border-radius:12px;

background:white;

cursor:pointer;

transition:.4s;

font-weight:500;

font-size:15px;

box-shadow:0 6px 16px rgba(0,0,0,.06);

}


.model-tab:hover{

transform:translateX(6px);

box-shadow:0 16px 30px rgba(0,0,0,.12);

}


.model-tab.active{

background:#0B3A2D;
color:white;

}


/* ICON SMALLER */

.model-icon{

width:44px;
height:44px;

border-radius:10px;

display:flex;
align-items:center;
justify-content:center;

font-size:18px;

color:white;

flex-shrink:0;

}


/* COLORS */

.icon-blue{background:linear-gradient(135deg,#2563eb,#60a5fa);}
.icon-orange{background:linear-gradient(135deg,#ea580c,#fb923c);}
.icon-purple{background:linear-gradient(135deg,#7c3aed,#a78bfa);}
.icon-green{background:linear-gradient(135deg,#059669,#34d399);}
.icon-red{background:linear-gradient(135deg,#dc2626,#f87171);}



/* RIGHT CONTENT BOX PREMIUM */

.model-content-box{

background:white;

padding:60px;

border-radius:20px;

box-shadow:0 40px 80px rgba(0,0,0,.12);

transition:.5s;

}


.model-content-box:hover{

transform:translateY(-6px);

box-shadow:0 50px 100px rgba(0,0,0,.18);

}



/* TITLE BIGGER */

#modelTitle{

font-size:34px;

font-weight:600;

margin-bottom:18px;

color:#C04F15;


}



/* TEXT BIGGER */

#modelText{

font-size:20px;

line-height:1.9;

color:#475569;

max-width:700px;

}



/* MOBILE */

@media(max-width:1024px){

.grid{

grid-template-columns:1fr !important;

}

.model-content-box{

padding:40px;

}

#modelTitle{

font-size:26px;

}

#modelText{

font-size:17px;

}

}

</style>



<script>

const tabs=document.querySelectorAll(".model-tab");

const title=document.getElementById("modelTitle");
const text=document.getElementById("modelText");

const contentData={

tab1:{
title:"Dedicated Client Pods",
text:"Each client is supported by a dedicated delivery team with defined roles, responsibilities, and backup coverage. <br>Clear ownership ensures continuity, minimal dependency on individuals, and uninterrupted execution during peak periods or absences."
},

tab2:{
title:"Clear Governance & Oversight",
text:"Structured review mechanisms, escalation paths, and leadership oversight ensure accountability and consistency. <br> Senior supervision, periodic reviews, and defined communication cadence maintain control, visibility, and alignment with business priorities."
},

tab3:{
title:"Secure & Controlled Access",
text:"Access to systems and data is role-based, monitored, and aligned with client security requirements. <br>User permissions, activity controls, and confidentiality safeguards are implemented to protect financial data at every stage of processing."
},

tab4:{
title:"Standardised Processes",
text:"Documented workflows, SOPs, and checklists reduce dependency on individuals and ensure continuity. <br>Version-controlled documentation, transition playbooks, and structured handovers enable predictable, audit-ready delivery."
},

tab5:{
title:"Performance Tracking",
text:"Delivery is tracked through agreed SLAs, quality checks, and ongoing process optimisation. <br>Periodic performance reviews, root-cause analysis, and workflow enhancements drive measurable efficiency and accuracy gains."
}

};


tabs.forEach(tab=>{

tab.addEventListener("mouseenter",()=>{

tabs.forEach(t=>t.classList.remove("active"));

tab.classList.add("active");

const key=tab.dataset.tab;

title.innerHTML=contentData[key].title;

text.innerHTML=contentData[key].text;

});

});

</script>




@endsection
