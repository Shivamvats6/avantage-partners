@extends('layouts.app')

@section('title', 'Team - Avantage Partners')

@section('content')

    <!-- ================= TEAM BANNER ================= -->
    <section class="relative w-full overflow-hidden">

        <!-- BG IMAGE -->
        <div class="relative w-full h-[320px] md:h-[420px] flex items-center">

            <!-- Background Image -->
            <img src="{{ asset('assets/images/team-banner.png') }}" alt="Avantage Team Banner"
                class="absolute inset-0 w-full h-full object-cover">

            <!-- Overlay -->
            <div class="absolute inset-0 bg-[#0B3041]/50"></div>

            <!-- CONTENT -->
            <div class="relative z-10 max-w-7xl mx-auto px-6 w-full">

                <div class="max-w-2xl text-white">

                    <!-- Heading -->
                    <h1 class="font-heading font-bold
                           text-3xl md:text-5xl leading-tight mb-4"
                        data-aos="fade-up" data-aos-duration="1000">

                        The People Behind <br>
                        Avantage partners

                    </h1>

                    <!-- Breadcrumb -->
                    <div class="flex items-center gap-3 text-sm md:text-base" data-aos="fade-up" data-aos-delay="200">

                        <a href="/" class="hover:text-[#C04F15] transition">
                            Home
                        </a>

                        <span>›</span>

                        <span class="text-white/80">
                            Team
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= LEADERSHIP INTRO ================= -->
    <section class="py-20 md:py-28 bg-white">

        <div class="max-w-5xl mx-auto px-6 text-center">

            <!-- Heading -->
            <h2 class="font-heading font-bold
                   text-3xl md:text-4xl lg:text-6xl
                   leading-tight mb-6 text-[#0B0F19]"
                data-aos="fade-up" data-aos-duration="1000">

                Leadership with Institutional Pedigree

            </h2>

            <!-- Description -->
            <p class="text-gray-500
                  text-base md:text-xl
                  max-w-3xl mx-auto leading-relaxed"
                data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">

                Blending global strategic insights and domain knowledge with hands-on operational excellence

            </p>

        </div>

    </section>
    <!-- ================= ULTRA PREMIUM LEADERSHIP ================= -->
    <section class="py-28 bg-[#F4F6F8] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 space-y-32">

            <!-- ================= TARUN ================= -->
            <div class="grid lg:grid-cols-2 gap-20 items-center">

                <!-- IMAGE -->
                <div class="leader-card group" data-aos="fade-right">

                    <div class="leader-frame">
                        <img src="{{ asset('assets/images/tarun.png') }}" class="leader-img">
                    </div>

                    <!-- FLOAT CARD -->
                    <div class="leader-hover-card">

                        <h4>CA Tarun Kumar Gupta</h4>
                        <p class="role">Chief Growth Officer</p>

                        <div class="divider"></div>

                        <p class="exp">
                            Managing Partner, TAMS & Co<br>
                            30+ Years Experience
                        </p>

                        <!-- ONLY LINKEDIN -->
                        <div class="socials">
                            <a class="linkedin">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </div>

                    </div>

                </div>

                <!-- CONTENT -->
                <div data-aos="fade-left">

                    <h3 class="leader-name">CA Tarun Kumar Gupta</h3>
                    <p class="leader-role">Chief Growth Officer</p>

                    <div class="leader-divider"></div>

                    <ul class="leader-list">
                        <li>Assurance, Internal Controls, Project Financing, and Taxation</li>
                        <li>Provides institutional-grade advisory and operational oversight</li>
                        <li>Proven business development skills, with tailored client-focused engagements</li>
                        <li>FCA, Life Member of the Indian Institute of Arbitrators</li>
                        <li>Independent Member of the Board of listed and unlisted companies</li>
                    </ul>

                </div>

            </div>


            <!-- ================= AJAY ================= -->
            <div class="grid lg:grid-cols-2 gap-20 items-center">

                <div data-aos="fade-right">

                    <h3 class="leader-name">Ajay Gupta</h3>
                    <p class="leader-role">Chief Strategy Officer</p>

                    <div class="leader-divider"></div>

                    <ul class="leader-list">
                        <li>Investment banking, corporate strategy, business, operational & financial leadership</li>
                        <li>Leadership roles at Morgan Stanley (India Head of Energy & Utilities), Cairn Energy (Director of
                            Commercial & Strategy) and a Warburg Pincus/IFC backed venture</li>
                        <li>As CFO, specialized in value-focused leadership and led landmark transactions and F&A
                            outsourcing to Accenture, and a captive offshore centre in India driving continuous improvement
                            and operational transformation</li>
                        <li>Master's in Economics & MBA from BITS Pilani</li>
                    </ul>

                </div>


                <!-- IMAGE -->
                <div class="leader-card group" data-aos="fade-left">

                    <div class="leader-frame">
                        <img src="{{ asset('assets/images/ajay.png') }}" class="leader-img">
                    </div>

                    <div class="leader-hover-card">

                        <h4>Ajay Gupta</h4>
                        <p class="role">Chief Strategy Officer</p>

                        <div class="divider"></div>

                        <p class="exp">
                            Ex Morgan Stanley, Cairn Energy, CFO<br>
                            30+ Years Experience
                        </p>

                        <!-- ONLY LINKEDIN -->
                        <div class="socials">
                            <a class="linkedin">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= PANKAJ ================= -->
            <div class="grid lg:grid-cols-2 gap-20 items-center">

                <!-- IMAGE -->
                <div class="leader-card group" data-aos="fade-right">

                    <div class="leader-frame">
                        <img src="{{ asset('assets/images/pankaj.png') }}" class="leader-img">
                    </div>

                    <div class="leader-hover-card">

                        <h4>CA Pankaj Singhal</h4>
                        <p class="role">Chief Operating Officer</p>

                        <div class="divider"></div>

                        <p class="exp">
                            Ex Accenture, Genpact, R1<br>
                            20+ Years Experience
                        </p>

                        <!-- ONLY LINKEDIN -->
                        <div class="socials">
                            <a class="linkedin">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </div>

                    </div>

                </div>


                <!-- CONTENT -->
                <div data-aos="fade-left">

                    <h3 class="leader-name">CA Pankaj Singhal</h3>
                    <p class="leader-role">Chief Operating Officer</p>

                    <div class="leader-divider"></div>

                    <ul class="leader-list">
                        <li>Led business process delivery for global firms such as Accenture, Genpact, R1</li>
                        <li>Extensive cross-border experience across multiple industries managing end-to-end F&A processes
                            for global giants like Coca-Cola, Pfizer, Walmart, Abbott</li>
                        <li>Significant hands-on experience focused on seamless service delivery and client engagement, to
                            drive operational efficiencies and compliance</li>
                        <li>Expert in data management, analytics and technology solutions</li>
                    </ul>

                </div>

            </div>

        </div>

    </section>


    <style>
        /* ===== LIST DOT COLOR CHANGE ===== */

        .leader-list {
            list-style: none;
            padding: 0;
        }

        .leader-list li {

            position: relative;
            padding-left: 22px;
            margin-bottom: 12px;

            color: #4B5563;
            font-size: 16px;

        }

        .leader-list li::before {

            content: "";

            position: absolute;
            left: 0;
            top: 9px;

            width: 8px;
            height: 8px;

            border-radius: 50%;

            background: #C04F15;

        }


        /* ===== CARD BASE ===== */

        .leader-card {
            position: relative;
            max-width: 440px;
        }

        .leader-frame {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
        }

        .leader-frame:before {
            content: "";
            position: absolute;
            top: -10px;
            left: -10px;
            width: 140px;
            height: 140px;
            border-top: 20px solid #C04F15;
            border-left: 20px solid #C04F15;
        }

        .leader-frame:after {
            content: "";
            position: absolute;
            bottom: -10px;
            right: -10px;
            width: 140px;
            height: 140px;
            border-bottom: 20px solid #C04F15;
            border-right: 20px solid #C04F15;
        }

        .leader-img {
            width: 100%;
            border-radius: 22px;
            transition: .7s cubic-bezier(.22, 1, .36, 1);
        }

        .leader-card:hover .leader-img {
            transform: scale(1.05);
        }


        /* ===== HOVER CARD ===== */

        .leader-hover-card {

            position: absolute;
            bottom: -20px;
            right: -80px;

            width: 280px;

            background: white;

            padding: 22px;

            border-radius: 16px;

            box-shadow: 0 25px 60px rgba(0, 0, 0, .18);

            opacity: 0;
            transform: translateY(40px);

            transition: .7s cubic-bezier(.22, 1, .36, 1);

        }

        .leader-card:hover .leader-hover-card {

            opacity: 1;
            transform: translateY(0);

        }


        /* ===== TEXT ===== */

        .leader-hover-card h4 {
            font-weight: 700;
            font-size: 18px;
            color: #C04F15;
        }

        .role {
            color: #6B7280;
        }

        .divider {
            width: 50px;
            height: 3px;
            background: #4B2E83;
            border-radius: 2px;
            margin: 10px 0;
        }

        .exp {
            font-size: 16px;
            /* size increase */
            font-weight: 700;
            /* bold */
            color: #0f172a;
            /* corporate dark color */
            line-height: 1.5;
        }



        /* ===== SOCIAL ===== */

        .socials {
            display: flex;
            margin-top: 12px;
        }

        .linkedin {

            width: 56px;
            height: 56px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #0A66C2;
            color: white;
            font-size: 24px;
            transition: .4s;

        }

        .linkedin:hover {
            transform: translateY(-4px) scale(1.1);
        }


        /* ===== CONTENT ===== */

        .leader-name {
            font-size: 34px;
            font-weight: 700;
            color: #0B3041;
        }

        .leader-role {
            font-size: 18px;
            color: #6B7280;
        }

        .leader-divider {
            width: 60px;
            height: 3px;
            background: #4B2E83;
            border-radius: 2px;
            margin: 14px 0 20px;
        }


        /* MOBILE */

        @media(max-width:1024px) {

            .leader-hover-card {
                right: 10px;
                bottom: -20px;
            }

        }

        @media(max-width:768px) {

            .leader-hover-card {
                position: relative;
                right: auto;
                bottom: auto;
                opacity: 1;
                transform: none;
                margin-top: 16px;
                width: 100%;
            }

        }
    </style>


@endsection
