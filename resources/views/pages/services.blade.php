@extends('layouts.app')

@section('title','Services - Avantage Partners')

@section('content')

<!-- ================= SERVICES BANNER ================= -->
<section class="relative w-full h-[320px] md:h-[420px] overflow-hidden">

    <!-- BG IMAGE RIGHT SIDE -->
    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/avantage-partners-banner.png') }}"
             alt="Our Finance Services"
             class="w-full h-full object-cover object-center ">
    </div>


    <!-- CONTENT -->
    <div class="relative z-10 h-full flex items-center">

        <div class="max-w-7xl mx-auto px-6 w-full">

            <div class="max-w-xl">

                <!-- HEADING -->
                <h1 class="text-white font-heading text-4xl md:text-6xl font-bold mb-6"
                    data-aos="fade-up">

                    Services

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
                        Services
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= OUR SERVICES SECTION ================= -->
<section class="py-20 bg-white overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-14 items-center">

            <!-- LEFT IMAGE -->
            <div data-aos="fade-right" data-aos-duration="1200">
                <img src="{{ asset('assets/images/our-services.png') }}"
                     alt="Our Services Avantage Partners"
                     class="rounded-2xl shadow-lg w-full transition duration-700 hover:scale-[1.03]">
            </div>

            <!-- RIGHT CONTENT -->
            <div data-aos="fade-left" data-aos-duration="1200">

                <h2 class="text-3xl md:text-4xl font-bold mb-5">
                    Our Services
                </h2>

                <p class="text-lg text-gray-700 mb-4">
                    End-to-end Finance & Accounting services designed to deliver control,
                    compliance, and clarity at scale.
                </p>

                <p class="text-gray-600 leading-relaxed">
                    Avantage Partners delivers comprehensive Finance & Accounting services covering
                    transactional execution, reporting, compliance, analytics, and strategic finance support.
                    Our services are structured to integrate seamlessly with client operations, supported
                    by documented processes, secure infrastructure, and senior-led governance.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= CORE ACCOUNTING SECTION ================= -->
<section class="py-20 bg-[#F7F9FB] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-14 items-center">

            <!-- LEFT CONTENT -->
            <div data-aos="fade-right" data-aos-duration="1200">

                <h2 class="text-3xl md:text-4xl font-bold mb-6">
                    Core Accounting & Bookkeeping
                </h2>

                <p class="text-gray-700 mb-6 text-lg">
                    We manage day-to-day accounting operations with a strong focus on accuracy,
                    compliance, and process discipline.
                </p>

                <h4 class="font-semibold mb-3 text-lg">
                    Services include:
                </h4>

                <ul class="space-y-2 text-gray-600 mb-6">
                    <li>• Bookkeeping and general ledger maintenance</li>
                    <li>• Accounts Payable (Invoice-to-Pay)</li>
                    <li>• Accounts Receivable (Order-to-Cash)</li>
                    <li>• Inter-company accounting and reconciliations</li>
                    <li>• Fixed asset register and depreciation accounting</li>
                    <li>• Inventory accounting</li>
                    <li>• Treasury and cash management</li>
                    <li>• Payroll processing support</li>
                </ul>

                <h4 class="font-semibold mb-2 text-lg">
                    Outcome:
                </h4>

                <p class="text-gray-600">
                    Reliable books, clean reconciliations, and predictable month-end closes.
                </p>

            </div>

            <!-- RIGHT IMAGE -->
            <div data-aos="fade-left" data-aos-duration="1200">
                <img src="{{ asset('assets/images/bookkeeping.png') }}"
                     alt="Core Accounting Bookkeeping Services"
                     class="rounded-2xl shadow-lg w-full transition duration-700 hover:scale-[1.03]">
            </div>

        </div>

    </div>

</section>

<!-- ================= FINANCIAL REPORTING SECTION ================= -->
<section class="py-20 bg-white overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- IMAGE -->
            <div data-aos="fade-right" data-aos-duration="1200">
                <div class="relative group">

                    <img src="{{ asset('assets/images/financial.png') }}"
                         alt="Financial Reporting"
                         class="rounded-3xl w-full shadow-xl transition duration-700 group-hover:scale-[1.03]">

                    <!-- Bottom Gradient Effect -->
                    <div class="absolute inset-0 rounded-3xl bg-gradient-to-t from-[#0B3041]/40 to-transparent"></div>

                </div>
            </div>

            <!-- CONTENT -->
            <div data-aos="fade-left" data-aos-duration="1200">

                <h2 class="font-heading text-3xl md:text-5xl font-bold mb-6">
                    Financial Reporting & Compliance
                </h2>

                <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                    We support structured, audit-ready reporting aligned with statutory and management requirements.
                </p>

                <h4 class="font-semibold text-lg mb-4">Services include:</h4>

                <ul class="space-y-3 text-gray-600">
                    <li>• Month-end and year-end closing support</li>
                    <li>• Preparation of statutory financial statements (P&L, Balance Sheet, Cash Flow)</li>
                    <li>• Monthly and quarterly management reporting packs</li>
                    <li>• Audit coordination and audit support</li>
                    <li>• Balance sheet schedules and working papers</li>
                </ul>

                <h4 class="font-semibold text-lg mt-6 mb-2">Outcome:</h4>

                <p class="text-gray-600">
                    Accurate, timely, and auditable financial reporting.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- ================= TAXATION SUPPORT SECTION ================= -->
<section class="py-20 bg-[#F8FAFB] overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- CONTENT -->
            <div data-aos="fade-right" data-aos-duration="1200">

                <h2 class="font-heading text-3xl md:text-5xl font-bold mb-6">
                    Taxation Support
                </h2>

                <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                    Avantage provides back-end support for direct and indirect tax-related activities,
                    working closely with clients and CPA firms.
                </p>

                <h4 class="font-semibold text-lg mb-4">Services include:</h4>

                <ul class="space-y-3 text-gray-600">
                    <li>• Direct and indirect tax preparation support</li>
                    <li>• GST, VAT, Sales Tax, and BAS support</li>
                    <li>• Year-end tax working paper preparation</li>
                    <li>• Tax filing support to US CPAs and accounting firms</li>
                </ul>

                <p class="text-gray-600 mt-6">
                    Avantage supports tax execution and preparation. Final review and filing remain
                    the responsibility of licensed practitioners / CPA firm, where applicable.
                </p>

                <h4 class="font-semibold text-lg mt-6 mb-2">Outcome:</h4>

                <p class="text-gray-600">
                    Efficient tax support without compromising compliance or accountability.
                </p>

            </div>

            <!-- IMAGE -->
            <div data-aos="fade-left" data-aos-duration="1200">
                <div class="relative group">

                    <img src="{{ asset('assets/images/taxation.png') }}"
                         alt="Taxation Support"
                         class="transition duration-700 group-hover:scale-[1.03]">



                </div>
            </div>

        </div>

    </div>

</section>

@endsection
