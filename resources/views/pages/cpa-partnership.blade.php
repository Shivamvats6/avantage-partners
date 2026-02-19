@extends('layouts.app')

@section('title', 'CPA Partnership - Avantage Partners')

@section('content')

    <!-- ================= CPA BANNER ================= -->
    <section class="relative h-[320px] md:h-[420px] flex items-center overflow-hidden">

        <!-- BG IMAGE -->
        <img src="{{ asset('assets/images/cpa-banner.png') }}" class="absolute w-full h-full object-cover">

        <!-- DARK OVERLAY -->
        <div class="absolute inset-0 bg-[#0B3041]/70"></div>

        <!-- CONTENT -->
        <div class="relative max-w-7xl mx-auto px-6 w-full">

            <div class="max-w-2xl text-white">

                <!-- TITLE -->
                <h1 class="text-4xl md:text-6xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">

                    CPA Partnership

                </h1>

                <!-- BREADCRUMB -->
                <div class="inline-flex items-center gap-3
                        border border-white/30
                        rounded-lg px-4 py-2 text-sm
                        backdrop-blur-sm"
                    data-aos="fade-up" data-aos-delay="200">

                    <a href="/" class="hover:text-[#3C8778] transition">
                        Home
                    </a>

                    <span>›</span>

                    <span class="text-gray-200">
                        CPA Partnership
                    </span>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= CPA EXECUTION PARTNERSHIP ================= -->
    <section class="py-20 md:py-28 bg-[#F4F6F8] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-start">

                <!-- LEFT SIDE -->
                <div data-aos="fade-right" data-aos-duration="1000">

                    <h2 class="text-3xl md:text-4xl font-bold text-black mb-8 leading-tight">
                        CPA Execution Partnership
                    </h2>

                    <p class="text-lg md:text-xl text-gray-600 leading-relaxed font-medium">
                        Reliable offshore execution support for CPA and accounting firms
                        without compromising quality, confidentiality, or client relationships.
                    </p>

                </div>

                <!-- RIGHT SIDE -->
                <div class="space-y-6" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">

                    <p class="text-gray-600 text-lg leading-relaxed">
                        Avantage Partners works as a trusted offshore delivery partner to CPA
                        and accounting firms across the USA, UK, Canada, and Australia.
                    </p>

                    <p class="text-gray-600 text-lg leading-relaxed">
                        We support firms with scalable execution capacity across accounting,
                        year-end, audit preparation, and tax support, allowing partners to grow
                        without adding permanent overhead or operational risk.
                    </p>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= CPA PARTNERSHIP CARDS ================= -->
    <section class="py-1 bg-[#F4F6F8] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-14">

                <!-- ========= LEFT CARD ========= -->
                <div class="cpa-card group" data-aos="fade-up" data-aos-duration="1200">

                    <div class="cpa-img-wrap">

                        <img src="{{ asset('assets/images/who.png') }}" class="cpa-img">

                        <!-- HEADING OVERLAY -->
                        <div class="cpa-heading-overlay">
                            <h3>Who This Partnership Is Designed For</h3>
                        </div>

                        <div class="cpa-overlay"></div>

                    </div>

                    <!-- CONTENT BELOW IMAGE -->
                    <div class="cpa-content below-content">

                        <div class="cpa-accent"></div>

                        <h3 class="cpa-title">
                            Who This Partnership Is Designed For
                        </h3>

                        <p class="cpa-desc">
                            Our CPA partnership model is suited for firms that:
                        </p>

                        <ul class="cpa-list premium-dots">
                            <li>Face capacity constraints during peak periods</li>
                            <li>Want to scale service delivery without increasing fixed costs</li>
                            <li>Require reliable offshore execution under firm-specific processes</li>
                            <li>Need discreet, white-labelled delivery support</li>
                            <li>Want predictable quality without constant supervision</li>
                        </ul>

                    </div>

                </div>


                <!-- ========= RIGHT CARD ========= -->
                <div class="cpa-card group" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="400">

                   <div class="cpa-img-wrap">

                        <img src="{{ asset('assets/images/firm.png') }}" class="cpa-img">

                        <!-- HEADING OVERLAY -->
                        <div class="cpa-heading-overlay">
                            <h3>What We Do for CPA Firms</h3>
                        </div>

                        <div class="cpa-overlay"></div>

                    </div>
                    <div class="cpa-content below-content">

                        <div class="cpa-accent"></div>

                        <h3 class="cpa-title">
                            What We Do for CPA Firms
                        </h3>

                        <p class="cpa-desc">
                            Avantage supports CPA and accounting firms across core execution areas,
                            working strictly under firm guidance and standards.
                        </p>

                        <p class="font-semibold mt-4 mb-2">Services include:</p>

                        <ul class="cpa-list premium-dots">
                            <li>Bookkeeping and general ledger support</li>
                            <li>Month-end and year-end close assistance</li>
                            <li>Audit preparation and working paper support</li>
                            <li>Tax return preparation support</li>
                            <li>Reconciliations and documentation</li>
                        </ul>

                        <p class="cpa-note">
                            All work is executed as per firm-defined workflows and quality benchmarks.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>




    <style>
        /* CARD */
        .cpa-card {
            transition: .6s cubic-bezier(.22, 1, .36, 1);
        }

        /* IMAGE */
        .cpa-img-wrap {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .cpa-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            transition: 1s cubic-bezier(.22, 1, .36, 1);
        }

        .cpa-card:hover .cpa-img {
            transform: scale(1.06);
        }

        /* HEADING OVER IMAGE */
        .cpa-heading-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            padding: 30px;

            color: white;
            font-size: 28px;
            font-weight: 800;

            z-index: 3;

            transition: .6s cubic-bezier(.22, 1, .36, 1);
        }

        .cpa-heading-overlay h3 {
            max-width: 80%;
        }

        /* HIDE ON HOVER */
        .cpa-card:hover .cpa-heading-overlay {
            opacity: 0;
            transform: translateY(-30px);
        }


        /* OVERLAY */
        .cpa-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: rgba(11, 48, 65, .6);
        }

        .cpa-overlay.dark {
            background: rgba(0, 0, 0, .55);
        }

        /* ===== BELOW CONTENT ===== */
        .below-content {

            background: white;
            padding: 35px;
            border-radius: 16px;

            margin-top: 0;

            max-height: 0;
            overflow: hidden;

            opacity: 0;
            transform: translateY(-20px);

            transition:
                max-height .8s cubic-bezier(.22, 1, .36, 1),
                opacity .5s ease,
                transform .6s cubic-bezier(.22, 1, .36, 1),
                margin-top .4s ease;

            box-shadow: 0 25px 70px rgba(0, 0, 0, .12);
        }

        /* SHOW ON HOVER */
        .cpa-card:hover .below-content {

            max-height: 600px;
            opacity: 1;
            transform: translateY(0);
            margin-top: 20px;

        }

        /* ACCENT */
        .cpa-accent {
            position: absolute;
            left: 0;
            top: 0;
            width: 6px;
            height: 100%;
            background: #0B3041;
        }

        /* TEXT */
        .cpa-title {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .cpa-desc {
            color: #6B7280;
            margin-bottom: 16px;
        }

        .cpa-note {
            margin-top: 14px;
            font-size: 14px;
            color: #6B7280;
        }

        /* PREMIUM DOTS */
        .premium-dots {
            list-style: none;
            padding: 0;
        }

        .premium-dots li {
            position: relative;
            padding-left: 26px;
            margin-bottom: 12px;
        }

        .premium-dots li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 9px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #C04F15;
        }

        .premium-dots li::after {
            content: "";
            position: absolute;
            left: -4px;
            top: 5px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(192, 79, 21, .15);
        }

        /* MOBILE */
        @media(max-width:768px) {

            .below-content {
                max-height: none;
                opacity: 1;
                transform: none;
                margin-top: 16px;
            }

        }

        .cpa-heading-overlay{
    backdrop-filter: blur(2px);
}

    </style>
<!-- ================= ENGAGEMENT MODEL SECTION ================= -->
<section class="relative py-20 bg-[#f3f4f6] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <!-- Heading -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 tracking-tight">
                Engagement Model
            </h2>

            <p class="mt-5 text-lg text-gray-600">
                Our CPA partnerships are structured to be simple, flexible, and scalable.
            </p>
        </div>

        <!-- Content Grid -->
        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- LEFT IMAGE -->
            <div class="relative group" data-aos="fade-right">

                <div class="engagement-image-wrapper rounded-3xl overflow-hidden">
                    <img src="{{ asset('assets/images/engagement.png') }}"
                         alt="Engagement Model"
                         class="w-full h-auto transition duration-700 ease-out group-hover:scale-105">
                </div>

            </div>

            <!-- RIGHT CONTENT -->
            <div data-aos="fade-left">

                <h3 class="text-2xl font-semibold text-gray-900 mb-6">
                    Engagement features:
                </h3>

                <!-- Feature List -->
                <ul class="space-y-4">

                    <li class="engagement-list">
                        Dedicated offshore resources or pods
                    </li>

                    <li class="engagement-list">
                        White-labelled delivery under CPA firm branding
                    </li>

                    <li class="engagement-list">
                        Remote working on client-approved cloud platforms
                    </li>

                    <li class="engagement-list">
                        Flexible capacity scaling based on workload
                    </li>

                    <li class="engagement-list">
                        Clearly defined roles, responsibilities, and review checkpoints
                    </li>

                </ul>

                <!-- Bottom Note -->
                <p class="mt-8 text-gray-700 font-medium engagement-note">
                    The CPA firm retains full client ownership and final sign-off authority.
                </p>

            </div>

        </div>
    </div>

</section>


<!-- ================= INLINE CSS ================= -->
<style>

/* Image Premium Wrapper */
.engagement-image-wrapper{
    transition: all .6s cubic-bezier(.16,1,.3,1);
}
.engagement-image-wrapper:hover{
    transform: translateY(-6px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.12);
}

/* Dot Bullet SaaS Style */
.engagement-list{
    position: relative;
    padding-left: 28px;
    color: #4b5563;
    font-size: 16px;
    line-height: 1.7;
    transition: all .35s ease;
}

/* Dot */
.engagement-list::before{
    content: "";
    position: absolute;
    left: 0;
    top: 11px;
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: #111827;
    transition: all .35s ease;
}

/* Hover Effect */
.engagement-list:hover{
    color: #111827;
    transform: translateX(4px);
}
.engagement-list:hover::before{
    transform: scale(1.3);
}

/* Bottom Note Hover */
.engagement-note{
    transition: all .35s ease;
}
.engagement-note:hover{
    transform: translateX(4px);
    color: #111827;
}

/* Mobile Optimization */
@media (max-width: 768px){

    .engagement-list{
        font-size: 15px;
    }

}

</style>
<!-- ================= GOVERNANCE + SECURITY SECTION ================= -->
<section class="relative py-20 bg-[#f5f6f8] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <!-- GRID -->
        <div class="grid md:grid-cols-2 gap-8">

            <!-- ================= CARD 1 ================= -->
            <div class="gs-card group" data-aos="fade-up">

                <!-- ICON -->
                <img src="{{ asset('assets/images/quality.png') }}"
                     class="gs-icon mb-6"
                     alt="Quality Icon">

                <!-- TITLE -->
                <h3 class="gs-title word-reveal">
                    Governance & Quality Control
                </h3>

                <!-- DESC -->
                <p class="gs-desc word-reveal delay-1">
                    Quality and governance are central to our CPA delivery model.
                </p>

                <h4 class="gs-subtitle word-reveal delay-2">
                    Governance framework includes:
                </h4>

                <!-- LIST -->
                <ul class="gs-list">
                    <li class="gs-list-item word-reveal delay-3">Defined review and approval workflows</li>
                    <li class="gs-list-item word-reveal delay-4">Multi-level quality checks before submission</li>
                    <li class="gs-list-item word-reveal delay-5">Leadership oversight for delivery and escalation</li>
                    <li class="gs-list-item word-reveal delay-6">Issue tracking and root-cause analysis</li>
                </ul>

                <p class="gs-note word-reveal delay-7">
                    This ensures consistent quality and adherence to firm expectations.
                </p>

            </div>


            <!-- ================= CARD 2 ================= -->
            <div class="gs-card group" data-aos="fade-up" data-aos-delay="150">

                <!-- ICON -->
                <img src="{{ asset('assets/images/security.png') }}"
                     class="gs-icon mb-6"
                     alt="Security Icon">

                <!-- TITLE -->
                <h3 class="gs-title word-reveal">
                    Security & Confidentiality
                </h3>

                <!-- DESC -->
                <p class="gs-desc word-reveal delay-1">
                    Avantage operates from a controlled delivery environment designed for handling sensitive financial and client data.
                </p>

                <h4 class="gs-subtitle word-reveal delay-2">
                    Key safeguards include:
                </h4>

                <!-- LIST -->
                <ul class="gs-list">
                    <li class="gs-list-item word-reveal delay-3">Role-based access controls</li>
                    <li class="gs-list-item word-reveal delay-4">Secure system access aligned with firm requirements</li>
                    <li class="gs-list-item word-reveal delay-5">Confidentiality and data-handling protocols</li>
                    <li class="gs-list-item word-reveal delay-6">Restricted physical access to delivery areas</li>
                </ul>

                <p class="gs-note word-reveal delay-7">
                    Security practices are aligned with contractual commitments and client expectations.
                </p>

            </div>

        </div>
    </div>

</section>


<!-- ================= INLINE CSS ================= -->
<style>

/* CARD */
.gs-card{
    background: #ffffff;
    border-radius: 28px;
    padding: 42px;
    transition: all .6s cubic-bezier(.16,1,.3,1);
    box-shadow: 0 10px 25px rgba(0,0,0,.05);
}
.gs-card:hover{
    background: #eef0f3;
    transform: translateY(-8px);
    box-shadow: 0 35px 70px rgba(0,0,0,.12);
}

/* ICON */
.gs-icon{
    width: 72px;
    transition: all .6s cubic-bezier(.16,1,.3,1);
}
.gs-card:hover .gs-icon{
    transform: scale(1.12);
}

/* TITLE */
.gs-title{
    font-size: 32px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 18px;
}

/* DESC */
.gs-desc{
    color: #4b5563;
    font-size: 17px;
    line-height: 1.7;
    margin-bottom: 22px;
}

/* SUBTITLE */
.gs-subtitle{
    font-weight: 600;
    color: #111827;
    margin-bottom: 16px;
}

/* LIST */
.gs-list{
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

/* DOT LIST */
.gs-list-item{
    position: relative;
    padding-left: 22px;
    color: #4b5563;
    transition: all .35s ease;
}
.gs-list-item::before{
    content: "";
    position: absolute;
    left: 0;
    top: 9px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #0f172a;
    transition: all .35s ease;
}
.gs-list-item:hover{
    color: #0f172a;
    transform: translateX(4px);
}
.gs-list-item:hover::before{
    transform: scale(1.3);
}

/* NOTE */
.gs-note{
    color: #374151;
    font-weight: 500;
}

/* WORD REVEAL SCROLL EFFECT */
.word-reveal{
    opacity: 0;
    transform: translateY(20px);
    transition: all .7s cubic-bezier(.16,1,.3,1);
}
.gs-card.aos-animate .word-reveal{
    opacity: 1;
    transform: translateY(0);
}

/* DELAYS */
.delay-1{ transition-delay: .08s }
.delay-2{ transition-delay: .16s }
.delay-3{ transition-delay: .24s }
.delay-4{ transition-delay: .32s }
.delay-5{ transition-delay: .40s }
.delay-6{ transition-delay: .48s }
.delay-7{ transition-delay: .56s }

/* MOBILE */
@media (max-width: 768px){
    .gs-card{
        padding: 28px;
    }
    .gs-title{
        font-size: 26px;
    }
    .gs-icon{
        width: 60px;
    }
}


</style>
<!-- ================= WHY CPA FIRMS SECTION ================= -->
<section class="relative why-firms-section overflow-hidden" >

    <!-- BG IMAGE -->
    <div class="why-firms-bg" data-aos="fade-right"></div>

    <!-- OVERLAY -->
    <div class="why-firms-overlay"></div>

    <!-- CONTENT -->
    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-24">

        <div class="grid lg:grid-cols-2 items-center gap-10">

            <!-- LEFT EMPTY SPACE (Image Visible Area) -->
            <div></div>

            <!-- RIGHT CONTENT -->
            <div class="text-white" data-aos="fade-left">

                <!-- HEADING -->
                <h2 class="why-firms-title mb-8">
                    Why CPA Firms <br>
                    Choose <span class="text-orange-500">Avantage</span>
                </h2>

                <!-- POINTS GRID -->
                <div class="grid sm:grid-cols-2 gap-y-6 gap-x-10">

                    <div class="why-point">
                        <span class="why-check">✓</span>
                        Predictable execution without capacity risk
                    </div>

                    <div class="why-point">
                        <span class="why-check">✓</span>
                        Reduced dependency on local hiring
                    </div>

                    <div class="why-point">
                        <span class="why-check">✓</span>
                        Consistent delivery quality under firm supervision
                    </div>

                    <div class="why-point">
                        <span class="why-check">✓</span>
                        Scalable support during peak periods
                    </div>

                    <div class="why-point sm:col-span-2">
                        <span class="why-check">✓</span>
                        Senior-led oversight and accountability
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= INLINE CSS ================= -->
<style>

/* SECTION HEIGHT */
.why-firms-section{
    min-height: 520px;
}

/* BG IMAGE */
.why-firms-bg{
    position: absolute;
    inset: 0;
    background-image: url('{{ asset("assets/images/firms-1.png") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* GRADIENT OVERLAY */
.why-firms-overlay{
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(10,20,35,0.15) 0%,
        rgba(10,20,35,0.55) 45%,
        rgba(8,28,48,0.85) 70%,
        rgba(5,25,45,0.95) 100%
    );
}

/* TITLE */
.why-firms-title{
    font-size: 48px;
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: -0.5px;
}

/* POINT STYLE */
.why-point{
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 16px;
    color: rgba(255,255,255,0.9);
    transition: all .35s ease;
}

/* CHECK ICON */
.why-check{
    width: 26px;
    height: 26px;
    background: white;
    color: #0f172a;
    font-size: 14px;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 2px;
    flex-shrink: 0;
    transition: all .4s cubic-bezier(.16,1,.3,1);
}

/* HOVER EFFECT */
.why-point:hover{
    transform: translateX(6px);
    color: white;
}
.why-point:hover .why-check{
    transform: scale(1.15);
}

/* MOBILE */
@media (max-width: 1024px){

    .why-firms-title{
        font-size: 36px;
    }

}

@media (max-width: 768px){

    .why-firms-section{
        min-height: auto;
    }

    .why-firms-title{
        font-size: 30px;
    }

}

</style>
<!-- ================= ONBOARDING CPA SECTION ================= -->
<section class="relative py-20 bg-[#f4f5f7] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- LEFT CONTENT -->
            <div data-aos="fade-right">

                <!-- HEADING -->
                <h2 class="onboard-title mb-6">
                    Onboarding for CPA Partnerships
                </h2>

                <!-- SUB TEXT -->
                <p class="onboard-sub mb-6">
                    CPA onboarding follows a structured and collaborative approach:
                </p>

                <!-- LIST -->
                <ul class="onboard-list">

                    <li class="onboard-item">
                        Scope and service alignment
                    </li>

                    <li class="onboard-item">
                        Workflow and documentation review
                    </li>

                    <li class="onboard-item">
                        Knowledge transfer and training
                    </li>

                    <li class="onboard-item">
                        Pilot execution
                    </li>

                    <li class="onboard-item">
                        Go-live and stabilisation
                    </li>

                </ul>

                <!-- NOTE -->
                <p class="onboard-note mt-6">
                    The objective is seamless integration into existing firm operations
                </p>

            </div>


            <!-- RIGHT IMAGE -->
            <div class="relative group" data-aos="fade-left">

                <div class="onboard-image-wrapper rounded-3xl overflow-hidden">
                    <img src="{{ asset('assets/images/Illustration.png') }}"
                         alt="Onboarding Illustration"
                         class="w-full h-auto transition duration-700 ease-out group-hover:scale-105">
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= INLINE CSS ================= -->
<style>

/* TITLE */
.onboard-title{
    font-size: 42px;
    font-weight: 600;
    color: #111827;
    line-height: 1.2;
}

/* SUB TEXT */
.onboard-sub{
    font-size: 18px;
    color: #4b5563;
}

/* LIST */
.onboard-list{
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* LIST ITEM */
.onboard-item{
    position: relative;
    padding-left: 26px;
    font-size: 16px;
    color: #4b5563;
    transition: all .35s ease;
}

/* DOT */
.onboard-item::before{
    content: "";
    position: absolute;
    left: 0;
    top: 10px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #111827;
    transition: all .35s ease;
}

/* HOVER */
.onboard-item:hover{
    color: #111827;
    transform: translateX(4px);
}
.onboard-item:hover::before{
    transform: scale(1.3);
}

/* NOTE */
.onboard-note{
    font-size: 16px;
    color: #374151;
    font-weight: 500;
}

/* IMAGE WRAPPER */
.onboard-image-wrapper{
    transition: all .6s cubic-bezier(.16,1,.3,1);
}
.onboard-image-wrapper:hover{
    transform: translateY(-6px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.12);
}

/* MOBILE */
@media (max-width: 1024px){

    .onboard-title{
        font-size: 34px;
    }

}

@media (max-width: 768px){

    .onboard-title{
        font-size: 28px;
    }

    .onboard-sub{
        font-size: 16px;
    }

}

</style>
<!-- ================= EXPLORE CPA CTA SECTION ================= -->
<section class="relative py-16 px-4">

    <div class="max-w-7xl mx-auto">

        <!-- CTA BOX -->
        <div class="explore-cta relative overflow-hidden rounded-[28px] px-8 py-16 text-center"
             data-aos="zoom-in">

            <!-- CONTENT -->
            <div class="max-w-3xl mx-auto">

                <!-- TITLE -->
                <h2 class="explore-title mb-6">
                    Explore a CPA Partnership
                </h2>

                <!-- TEXT -->
                <p class="explore-desc mb-10">
                    If you are evaluating offshore execution support or looking to scale your firm’s delivery capacity,
                    we’d be happy to discuss a partnership model aligned to your needs.
                </p>

                <!-- BUTTON -->
                <a href="{{route('team')}}"
                   class="explore-btn mb-4 inline-block">
                    Partnership Inquiry
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= INLINE CSS ================= -->
<style>

/* BG IMAGE ONLY */
.explore-cta{
    background-image: url('{{ asset("assets/images/explore.png") }}');
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
}



/* TITLE */
.explore-title{
    font-size: 44px;
    font-weight: 600;
    color: #ffffff;
    letter-spacing: -0.4px;
}

/* DESC */
.explore-desc{
    font-size: 18px;
    color: rgba(255,255,255,0.85);
    line-height: 1.7;
}

/* BUTTON */
.explore-btn{
    display: inline-block;
    padding:14px 32px;
    border-radius: 12px;
    border: 1.5px solid rgba(255,255,255,0.8);
    color: #ffffff;
    font-weight: 500;
    transition: all .45s cubic-bezier(.16,1,.3,1);
    backdrop-filter: blur(4px);
}

/* BUTTON HOVER */
.explore-btn:hover{
    background: #f97316; /* Brand Orange Feel */
    border-color: #f97316;
    transform: translateY(-4px) scale(1.05);

}

/* MOBILE */
@media (max-width: 1024px){
    .explore-title{
        font-size: 36px;
    }
}

@media (max-width: 768px){

    .explore-cta{
        padding: 60px 24px;
    }

    .explore-title{
        font-size: 28px;
    }

    .explore-desc{
        font-size: 16px;
    }

    .explore-btn{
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
