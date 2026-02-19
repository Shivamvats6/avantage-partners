@extends('layouts.app')

@section('content')
    <!-- ================= BANNER ================= -->
<section class="relative w-full h-[320px] md:h-[420px] overflow-hidden">

    <!-- BG IMAGE RIGHT SIDE -->
    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/avantage-partners-banner.png') }}"
             alt="Our Finance Operation"
             class="w-full h-full object-cover object-center ">
    </div>


    <!-- CONTENT -->
    <div class="relative z-10 h-full flex items-center">

        <div class="max-w-7xl mx-auto px-6 w-full">

            <div class="max-w-xl">

                <!-- HEADING -->
                <h1 class="text-white font-heading text-4xl md:text-6xl font-bold mb-6"
                    data-aos="fade-up">

                    Operation

                </h1>

                <!-- BREADCRUMB -->
                <div class="inline-flex items-center gap-3
                            border border-white/40
                            text-white text-sm
                            px-5 py-2 rounded-md backdrop-blur-md"
                     data-aos="fade-up"
                     data-aos-delay="200">

                    <a href="/" class="hover:text-[#3C8778] transition">
                        Home
                    </a>

                    <span>›</span>

                    <span class="text-white/80">
                        Operation
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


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

    <!-- ================= OPERATING MODEL INTRO ================= -->

    <section class="operating-intro">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="operating-title split-text" data-aos="fade-up">
                Our Operating Model
            </h2>

            <p class="operating-subtitle" data-aos="fade-up" data-aos-delay="200">
                A secure, governed, and scalable operating model designed for dependable finance delivery.
            </p>

            <p class="operating-desc" data-aos="fade-up" data-aos-delay="400">
                Avantage Partners operates through a structured delivery model built to ensure consistency,
                control, and accountability across all client engagements. Our operating framework focuses on
                predictable execution, strong governance, and data security, enabling clients to offshore finance
                processes without losing visibility or control.
            </p>

        </div>

    </section>


    <!-- ================= DELIVERY STRUCTURE ================= -->

    <section class="delivery-section">

        <div class="max-w-7xl sm:ms-auto px-6 py-0">

            <div class="delivery-grid">

                <!-- LEFT SIDE EMPTY (IMAGE BG) -->
                <div></div>

                <!-- RIGHT CONTENT -->
                <div class="delivery-content py-8" data-aos="fade-left">

                    <h2 class="delivery-title split-text">
                        Delivery Structure
                    </h2>

                    <p class="delivery-text">
                        Each client engagement is supported through a dedicated delivery structure designed to
                        balance efficiency with continuity.
                    </p>


                    <h4 class="delivery-subheading">
                        Key elements:
                    </h4>

                    <ul class="delivery-list">

                        <li>Dedicated client delivery teams (pods) with defined roles</li>

                        <li>Built-in redundancy to ensure uninterrupted service</li>

                        <li>Clear responsibility and ownership at each level</li>

                        <li>Leadership oversight across delivery and quality</li>

                    </ul>


                    <h4 class="delivery-subheading mt-6">
                        Outcome:
                    </h4>

                    <p class="delivery-text">
                        Continuity of service without dependency on individuals.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <style>
        /* ================= DELIVERY SECTION ================= */

        .delivery-section {

            background-image:
                linear-gradient(to right,
                    rgba(5, 29, 64, 0.05) 0%,
                    rgba(5, 29, 64, 0.40) 40%,
                    rgba(5, 29, 64, 0.75) 65%,
                    rgba(5, 29, 64, 0.95) 100%),
                url('{{ asset('assets/images/deliver.png') }}');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            padding: 120px 0;
            margin-top: -1px !important;

            display: flex;
            align-items: center;
            min-height: 550px;
        }





        /* GRID */

        .delivery-grid {

            display: grid;

            grid-template-columns: 1fr;

            align-items: center;

        }


        /* CONTENT */

        .delivery-content {

            color: white;

            max-width: 520px;

            margin-left: auto;

        }


        /* TITLE */

        .delivery-title {

            font-size: 40px;

            font-weight: 700;

            color: #f97316;

            margin-bottom: 20px;

        }


        /* TEXT */

        .delivery-text {

            font-size: 18px;

            line-height: 1.8;

            margin-bottom: 18px;

            color: #e5e7eb;

        }


        /* SUBHEADING */

        .delivery-subheading {

            font-size: 18px;

            font-weight: 600;

            margin-bottom: 10px;

        }


        /* DOT LIST */

        .delivery-list {

            list-style: none;

            padding: 0;

        }

        .delivery-list li {

            position: relative;

            padding-left: 22px;

            margin-bottom: 10px;

            color: #e5e7eb;

        }

        /* DOT */

        .delivery-list li::before {

            content: "";

            width: 6px;
            height: 6px;

            background: #f97316;

            border-radius: 50%;

            position: absolute;

            left: 0;
            top: 10px;

        }



        /* ================= SPLIT TEXT ================= */

        .split-text span {

            opacity: 0;

            transform: translateY(20px);

            display: inline-block;

            animation: letterFade .5s forwards;

        }

        @keyframes letterFade {

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }


        /* ================= RESPONSIVE ================= */

        @media(max-width:992px) {

            .delivery-grid {

                grid-template-columns: 1fr;

            }

            .delivery-content {

                margin: 0;

            }

            .operating-title {

                font-size: 32px;

            }

            .delivery-title {

                font-size: 30px;

            }

        }

        /* ================= OPERATING INTRO ================= */

        .operating-intro {

            padding: 100px 0;

            background: #f8fafc;

        }

        .operating-title {

            font-size: 42px;
            font-weight: 700;

            margin-bottom: 20px;

        }

        .operating-subtitle {

            font-size: 22px;

            color: #374151;

            margin-bottom: 20px;

        }

        .operating-desc {

            color: #6b7280;

            line-height: 1.8;

            font-size: 16px;

        }
    </style>


    <!-- ================= GOVERNANCE & OVERSIGHT SECTION ================= -->

    <section class="governance-section">

        <div class="max-w-7xl mx-auto px-6">

            <div class="governance-grid">

                <!-- LEFT CONTENT -->
                <div class="governance-content" data-aos="fade-right">

                    <h2 class="governance-title">
                        Governance & Oversight
                    </h2>

                    <p class="governance-subtitle">
                        Strong governance is central to Avantage’s operating philosophy.
                    </p>

                    <h4 class="governance-subheading">
                        Governance framework includes:
                    </h4>

                    <ul class="governance-list">

                        <li>Defined review and approval mechanisms</li>

                        <li>Regular performance and quality reviews</li>

                        <li>Clear escalation channels</li>

                        <li>Leadership involvement in oversight and resolution</li>

                    </ul>

                    <p class="governance-footer">
                        This ensures transparency, accountability, and alignment with client expectations.
                    </p>

                </div>


                <!-- RIGHT IMAGE -->
                <div class="governance-image-wrap" data-aos="fade-left">

                    <img src="{{ asset('assets/images/oversight.png') }}" class="governance-image">

                </div>

            </div>

        </div>

    </section>



    <!-- ================= SECURITY & DATA PROTECTION SECTION ================= -->

    <section class="protection-section">

        <div class="max-w-7xl mx-auto px-6">

            <div class="protection-content" data-aos="fade-up">

                <h2 class="protection-title">
                    Security & Data Protection
                </h2>

                <p class="protection-subtitle">

                    Data security and confidentiality are non-negotiable.

                    Avantage operates from a controlled delivery environment with measures designed
                    to protect client data and financial information.

                </p>


                <h4 class="protection-subheading">
                    Key controls include:
                </h4>


                <ul class="protection-list">

                    <li>Role-based system access</li>

                    <li>Controlled physical access to delivery areas</li>

                    <li>Process-driven data handling protocols</li>

                    <li>Monitoring and audit trails aligned with client requirements</li>

                </ul>


                <p class="protection-footer">

                    Security controls are reviewed periodically and aligned with client expectations
                    and contractual obligations.

                </p>

            </div>

        </div>

    </section>



    <!-- ================= CSS ================= -->

    <style>
        /* ================= GOVERNANCE SECTION ================= */

        .governance-section {

            padding: 120px 0;

            background: #ffffff;

        }


        .governance-grid {

            display: grid;

            grid-template-columns: 1.1fr 0.9fr;

            gap: 80px;

            align-items: center;

        }


        /* TITLE */

        .governance-title {

            font-size: 46px;

            font-weight: 700;

            color: #111827;

            margin-bottom: 20px;

        }


        /* SUBTITLE */

        .governance-subtitle {

            font-size: 20px;

            color: #6b7280;

            margin-bottom: 20px;

            max-width: 600px;

        }


        /* SUBHEADING */

        .governance-subheading {

            font-size: 20px;

            font-weight: 600;

            margin-bottom: 12px;

            color: #111827;

        }


        /* LIST BASE */
        .governance-list {

            list-style: none;
            padding-left: 0;
            margin-bottom: 20px;

        }

        /* LIST ITEM */
        .governance-list li {

            position: relative;

            padding-left: 22px;

            margin-bottom: 12px;

            color: #374151;

            font-size: 16px;

        }

        /* PREMIUM ORANGE DOT */
        .governance-list li::before {

            content: "";

            position: absolute;

            left: 0;

            top: 8px;

            width: 8px;

            height: 8px;

            background: #f97316;

            border-radius: 50%;

            /* premium glow */
            box-shadow: 0 0 8px rgba(249, 115, 22, 0.6);

        }



        /* FOOTER */

        .governance-footer {

            color: #6b7280;

            font-size: 16px;

        }


        /* IMAGE */

        .governance-image {

            width: 100%;

            border-radius: 18px;

            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);

            transition: .4s;

        }

        .governance-image:hover {

            transform: scale(1.03);

        }


        /* ================= PROTECTION SECTION ================= */

        .protection-section {

            padding: 140px 0;

            background-image: url('{{ asset('assets/images/protection.png') }}');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            color: white;

        }


        /* CONTENT WIDTH */

        .protection-content {

            max-width: 600px;

            margin-left: auto;

        }


        /* TITLE */

        .protection-title {

            font-size: 46px;

            font-weight: 700;

            color: #f97316;

            margin-bottom: 20px;

        }


        /* SUBTITLE */

        .protection-subtitle {

            font-size: 20px;

            line-height: 1.7;

            margin-bottom: 25px;

            color: #e5e7eb;

        }


        /* SUBHEADING */

        .protection-subheading {

            font-size: 20px;

            font-weight: 600;

            margin-bottom: 12px;

            color: #ffffff;

        }


        /* LIST BASE */

        .protection-list {

            list-style: none;

            padding-left: 0;

            margin-bottom: 20px;

        }


        /* LIST ITEM */

        .protection-list li {

            position: relative;

            padding-left: 22px;

            margin-bottom: 12px;

            color: #e5e7eb;

            font-size: 16px;

            line-height: 1.6;

        }


        /* PREMIUM ORANGE DOT */

        .protection-list li::before {

            content: "";

            position: absolute;

            left: 0;

            top: 8px;

            width: 8px;

            height: 8px;

            background: #f97316;

            border-radius: 50%;

            /* glow effect for dark background */

            box-shadow: 0 0 10px rgba(249, 115, 22, 0.8);

            transition: .3s;

        }


        /* OPTIONAL HOVER EFFECT */

        .protection-list li:hover::before {

            transform: scale(1.4);

            box-shadow: 0 0 14px rgba(249, 115, 22, 1);

        }



        /* FOOTER */

        .protection-footer {

            color: #d1d5db;

        }


        /* ================= RESPONSIVE ================= */

        @media(max-width:992px) {

            .governance-grid {

                grid-template-columns: 1fr;

                gap: 40px;

            }

            .protection-content {

                margin: auto;

            }

            .governance-title,
            .protection-title {

                font-size: 34px;

            }

        }


        @media(max-width:768px) {

            .governance-section,
            .protection-section {

                padding: 80px 0;

            }

            .governance-title,
            .protection-title {

                font-size: 28px;

            }

            .governance-subtitle,
            .protection-subtitle {

                font-size: 17px;

            }

        }
    </style>



    <!-- ================= AOS INIT ================= -->

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        AOS.init({

            duration: 1000,
            once: true,
            offset: 100

        });
    </script>

    <!-- ================= PROCESS & PERFORMANCE SECTION ================= -->

    <!-- ================= PROCESS SECTION ================= -->

    <section class="process-section">

        <div class="process-container">

            <div class="process-grid">

                <div>

                    <!-- CARD 1 -->
                    <div class="process-card" data-aos="fade-right">

                        <h3 class="process-title">
                            Process Discipline & <br>Documentation
                        </h3>

                        <div class="process-body">

                            <p class="process-desc">
                                All client processes are supported through documented SOPs and checklists.
                            </p>

                            <h4 class="process-subheading">
                                This ensures:
                            </h4>

                            <ul class="process-list">
                                <li>Consistent execution</li>
                                <li>Faster onboarding of resources</li>
                                <li>Reduced operational risk</li>
                                <li>Business continuity despite team changes</li>
                            </ul>

                            <p class="process-footer">
                                Documentation is treated as a living artefact and updated as processes evolve.
                            </p>

                        </div>

                        <!-- IMAGE -->
                        <img src="{{ asset('assets/images/discipline.png') }}" class="process-image">

                        <!-- BUTTON -->
                        <div class="process-btn-wrapper">

                            <button class="process-btn" onclick="toggleCard(this)">

                                <i class="fa-solid fa-arrow-down"></i>

                            </button>

                        </div>
                    </div>

                </div>


                <div>
                    <!-- CARD 2 -->
                    <div class="process-card" data-aos="fade-left">

                        <h3 class="process-title">
                            Performance Tracking & <br>Quality Control
                        </h3>

                        <div class="process-body">

                            <p class="process-desc">
                                Delivery performance is monitored through defined metrics and quality checks.
                            </p>

                            <h4 class="process-subheading">
                                Performance management includes:
                            </h4>

                            <ul class="process-list">
                                <li>SLA and turnaround time tracking</li>
                                <li>Accuracy and exception monitoring</li>
                                <li>Periodic quality reviews</li>
                                <li>Root-cause analysis and corrective actions</li>
                            </ul>

                            <p class="process-footer">
                                The objective is continuous improvement rather than reactive issue management.
                            </p>

                        </div>

                        <!-- IMAGE -->
                        <img src="{{ asset('assets/images/discipline.png') }}" class="process-image">

                        <!-- BUTTON -->
                        <div class="process-btn-wrapper">

                            <button class="process-btn" onclick="toggleCard(this)">

                                <i class="fa-solid fa-arrow-down"></i>

                            </button>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </section>



    <style>
        /* SECTION */

        .process-section {
            padding: 100px 0;
            background: #fff;
        }

        .process-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 24px;
        }


        /* GRID */

        .process-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }


        /* CARD */

        .process-card {
            border: 1px solid #f97316;
            border-radius: 16px;
            padding: 35px 35px 80px 35px;
            position: relative;
            background: #fff;
            transition: all 0.4s ease;
        }

        .process-card:hover {
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
        }


        /* TITLE */

        .process-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }


        /* BODY */

        .process-body {
            max-height: 0;
            overflow: hidden;
            transition: all 0.5s ease;
            padding-right: 180px;
        }

        .process-card.active .process-body {
            max-height: 500px;
            margin-top: 20px;
        }


        /* TEXT */

        .process-desc {
            font-size: 17px;
            margin-bottom: 15px;
            color: #374151;
        }

        .process-subheading {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .process-footer {
            margin-top: 15px;
            color: #6b7280;
        }


        /* LIST */

        .process-list {
            list-style: none;
            padding: 0;
        }

        .process-list li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 8px;
        }

        .process-list li::before {
            content: "";
            width: 8px;
            height: 8px;
            background: #f97316;
            border-radius: 50%;
            position: absolute;
            left: 0;
            top: 8px;
        }


        /* IMAGE */

        .process-image {
            width: 160px;
            position: absolute;
            right: 20px;
            bottom: 70px;
        }


        /* BUTTON WRAPPER */

        .process-btn-wrapper {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
        }


        /* BUTTON */

        .process-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            background: #f97316;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;

            /* floating animation */
            animation: floatBtn 2s ease-in-out infinite;
        }


        /* BUTTON HOVER */

        .process-btn:hover {
            background: #051D40;
        }


        /* FLOAT ANIMATION */

        @keyframes floatBtn {

            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }

            100% {
                transform: translateY(0);
            }

        }


        /* RESPONSIVE */

        @media(max-width:992px) {

            .process-grid {
                grid-template-columns: 1fr;
            }

            .process-body {
                padding-right: 0;
            }

            .process-image {
                position: relative;
                margin-top: 20px;
                right: auto;
                bottom: auto;
            }

            .process-btn-wrapper {
                position: relative;
                bottom: auto;
                margin-top: 20px;
                transform: none;
                left: auto;
            }

        }
    </style>



    <script>
        /* ENTERPRISE ACCORDION */

        function toggleCard(button) {

            const card = button.closest(".process-card");

            const allCards = document.querySelectorAll(".process-card");

            allCards.forEach(c => {
                if (c !== card) {
                    c.classList.remove("active");
                }
            });

            card.classList.toggle("active");

        }
    </script>



    <!-- ================= COLLABORATION SECTION ================= -->

    <section class="collab-section">

        <div class="collab-container">

            <div class="collab-content" data-aos="fade-right">

                <h2 class="collab-title">
                    Collaboration & Communication
                </h2>

                <p class="collab-subtitle">
                    Clear communication structures are established for every engagement
                </p>

                <h4 class="collab-heading">
                    Performance management includes:
                </h4>

                <ul class="collab-list">

                    <li>Defined points of contact</li>

                    <li>Regular status and review calls</li>

                    <li>Structured escalation mechanisms</li>

                    <li>Transparent issue tracking</li>

                </ul>

                <p class="collab-footer">
                    This ensures alignment across onshore and offshore teams.
                </p>

            </div>

        </div>

    </section>


    <!-- ================= OPERATING MODEL SUMMARY ================= -->

    <section class="model-summary-section">

        <div class="max-w-5xl mx-auto px-6 text-center">

            <h2 class="model-summary-title" data-aos="fade-up">
                Operating Model Summary
            </h2>

            <p class="model-summary-subtitle" data-aos="fade-up" data-aos-delay="200">
                Avantage’s operating model is designed to deliver predictability, control, and confidence at scale.
            </p>

            <p class="model-summary-desc" data-aos="fade-up" data-aos-delay="400">
                By combining disciplined processes, secure infrastructure, and leadership oversight, we enable
                clients to offshore finance operations without compromising governance or data security.
            </p>

        </div>

    </section>


    <style>
        /* ================= COLLAB SECTION ================= */

        .collab-section {

            background-image: url('{{ asset('assets/images/collab.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            padding: 120px 0;

            display: flex;
            align-items: center;

            min-height: 520px;

        }

        .collab-container {

            max-width: 1200px;
            margin: auto;
            padding: 0 24px;

            width: 100%;

        }

        .collab-content {

            max-width: 720px;
            /* increased to prevent wrapping */

        }


        /* TITLE */

        .collab-title {

            color: #f97316;

            font-size: 44px;
            font-weight: 700;

            margin-bottom: 14px;

            line-height: 1.2;

            white-space: nowrap;
            /* force single line desktop */

        }


        /* SUBTITLE */

        .collab-subtitle {

            color: #ffffff;

            font-size: 22px;

            margin-bottom: 22px;

            line-height: 1.4;

            white-space: nowrap;
            /* force single line desktop */

        }


        /* HEADING */

        .collab-heading {

            color: #ffffff;

            font-size: 18px;
            font-weight: 600;

            margin-bottom: 14px;

        }


        /* LIST */

        .collab-list {

            list-style: none;
            padding: 0;
            margin-bottom: 20px;

        }

        .collab-list li {

            position: relative;

            padding-left: 22px;

            margin-bottom: 10px;

            color: #e5e7eb;

            font-size: 16px;

        }


        /* ORANGE DOT */

        .collab-list li::before {

            content: "";

            position: absolute;

            left: 0;
            top: 9px;

            width: 8px;
            height: 8px;

            background: #f97316;

            border-radius: 50%;

        }


        /* FOOTER */

        .collab-footer {

            color: #e5e7eb;

            font-size: 16px;

            margin-top: 16px;

        }



        /* ================= MODEL SUMMARY ================= */

        .model-summary-section {

            background: #f8fafc;

            padding: 100px 0;

        }


        /* TITLE */

        .model-summary-title {

            font-size: 42px;
            font-weight: 700;

            margin-bottom: 18px;

            color: #0f172a;

        }


        /* SUBTITLE */

        .model-summary-subtitle {

            font-size: 20px;

            color: #374151;

            margin-bottom: 16px;

        }


        /* DESC */

        .model-summary-desc {

            font-size: 17px;

            color: #6b7280;

            max-width: 750px;
            margin: auto;

            line-height: 1.7;

        }



        /* ================= RESPONSIVE ================= */

        @media(max-width:992px) {

            .collab-title {

                font-size: 34px;
                white-space: normal;
                /* allow wrap on tablet */

            }

            .collab-subtitle {

                font-size: 18px;
                white-space: normal;

            }

            .model-summary-title {

                font-size: 30px;

            }

        }


        @media(max-width:768px) {

            .collab-section {

                padding: 80px 0;
                min-height: auto;

            }

            .collab-title {

                font-size: 26px;
                white-space: normal;

            }

            .collab-subtitle {

                font-size: 16px;
                white-space: normal;

            }

            .model-summary-section {
                background: #f8fafc;
                padding: 80px 0 40px 0;
                /* top right bottom left */
            }


        }
    </style>

    <!-- ================= EXPLORE CPA CTA SECTION ================= -->
    <section class="relative py-2 px-4">
        <div class="max-w-7xl mx-auto"> <!-- CTA BOX -->
            <div class="explore-cta relative overflow-hidden rounded-[28px] px-8 py-2 text-center" data-aos="zoom-in">
                <!-- CONTENT -->
                <div class="max-w-3xl mx-auto"> <!-- TITLE -->
                    <h2 class="explore-title mb-4"> Discuss Our Operating Model </h2>
                    <!-- TEXT -->
                    <p class="explore-desc mb-10"> If you would like a detailed walkthrough of our operating framework and
                        controls, we’d be happy to discuss your requirements. </p>
                    <!-- BUTTON -->
                    <a href="{{ route('contact') }}" class="explore-btn mb-4 inline-block">Request an Operations
                        Walkthrough
                    </a>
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
