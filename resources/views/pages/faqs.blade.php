@extends('layouts.app')

@section('content')

<!-- ================= FAQ BANNER ================= -->
<section class="faq-banner relative flex items-center">


    <!-- CONTENT -->
    <div class="max-w-7xl mx-auto px-6 w-full">

        <div class="faq-banner-content" data-aos="fade-right" data-aos-duration="1200">

            <!-- TITLE -->
            <h1 class="faq-title split-text">
                FAQ’s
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
                    FAQ
                </span>

            </div>

        </div>

    </div>

</section>


<!-- ================= STYLES ================= -->
<style>

/* ================= BANNER ================= */

.faq-banner{

    background-image:url('{{ asset("assets/images/avantage-partners-banner.png") }}');

    background-size:cover;
    background-position:center right;
    background-repeat:no-repeat;

    min-height:420px;

}

/* CONTENT POSITION */

.faq-banner-content{

    max-width:500px;

}

/* TITLE */

.faq-title{

    font-size:52px;
    font-weight:700;

    color:white;

    margin-bottom:18px;

    letter-spacing:-0.5px;

}

/* BREADCRUMB BOX */

.faq-breadcrumb-wrapper{

    display:inline-flex;
    align-items:center;
    gap:10px;

    border:1px solid rgba(255,255,255,0.5);

    padding:8px 18px;

    border-radius:6px;

    backdrop-filter:blur(4px);

    transition:.3s;

}

/* LINK */

.faq-breadcrumb-link{

    color:white;
    font-size:14px;
    text-decoration:none;

    transition:.3s;

}

.faq-breadcrumb-link:hover{

    color:#3C8778;

}

/* CURRENT */

.faq-breadcrumb-current{

    color:white;
    font-size:14px;

}

/* SEPARATOR */

.faq-breadcrumb-separator{

    color:white;
    opacity:.8;

}


/* ================= SPLIT TEXT ANIMATION ================= */

.split-text span{

    opacity:0;
    transform:translateY(20px);

    display:inline-block;

    animation:letterFade .6s forwards;

}

@keyframes letterFade{

    to{
        opacity:1;
        transform:translateY(0);
    }

}


/* ================= RESPONSIVE ================= */

@media(max-width:1024px){

    .faq-title{
        font-size:42px;
    }

}

@media(max-width:768px){

    .faq-banner{

        min-height:320px;

        background-position:center;

    }

    .faq-title{
        font-size:34px;
    }

}

</style>


<!-- ================= LETTER ANIMATION SCRIPT ================= -->

<script>

document.querySelectorAll(".split-text").forEach(el => {

    let text = el.innerText;

    el.innerHTML = "";

    text.split("").forEach((char,i)=>{

        let span=document.createElement("span");

        span.innerText=char;

        span.style.animationDelay=(i*0.05)+"s";

        el.appendChild(span);

    });

});

</script>

<!-- ================= FAQ SECTION ================= -->

<section class="faq-section">

    <div class="max-w-7xl mx-auto px-6">

        <!-- TITLE -->
        <h2 class="faq-main-title split-text text-center mb-16">
            Frequently asked questions
        </h2>


        <div class="faq-grid">

            <!-- LEFT FAQ -->
            <div class="faq-left">

                <h3 class="faq-category">
                    Common
                </h3>


                <!-- FAQ ITEM -->
                <div class="faq-item active">

                    <button class="faq-question">

                        Why should we outsource our finance and accounting processes?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        Outsourcing your accounting function gives you access to global best practices, strong controls, and analytics-driven insights. It helps significantly reduce operational costs, eliminates hiring and compliance burdens, and allows your leadership team to focus on core business growth and strategic decision-making.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">
                        What services do Avantage Partners provide?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </button>

                    <div class="faq-answer">

                        Avantage Partners provides comprehensive finance and accounting services including bookkeeping, financial reporting, payroll processing, accounts payable and receivable, analytics, and strategic finance support tailored to your business needs.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        How does the Avantage offshore model work?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        Our offshore model integrates dedicated finance professionals into your workflow. We operate on secure cloud platforms, follow your internal processes, and deliver services under your supervision ensuring complete transparency and control.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        Which industries does Avantage work in?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        We support a wide range of industries including technology, healthcare, manufacturing, professional services, startups, and CPA firms with customized accounting and finance solutions.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        Who are the Avantage founders and what expertise do they bring?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        Avantage was founded by experienced finance professionals with deep expertise in global accounting, offshore delivery, financial strategy, and operational scaling.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        Will outsourcing mean losing control or creating compliance risks?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        No. Our processes are fully transparent and compliant with global standards. You retain full ownership and control over all financial operations and decisions.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        How do you decide on staffing? Can we do partial outsourcing?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        Yes. We offer flexible staffing models allowing full-time, part-time, or project-based support depending on your business needs.

                    </div>

                </div>


                <!-- FAQ ITEM -->
                <div class="faq-item">

                    <button class="faq-question">

                        What makes Avantage different from other providers?

                        <span class="faq-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="faq-answer">

                        Our focus on quality, transparency, dedicated teams, scalable solutions, and strong governance frameworks makes us a trusted partner for CPA firms and global businesses.

                    </div>

                </div>


            </div>


            <!-- RIGHT IMAGE -->
            <div class="faq-right" data-aos="fade-left">

                <img src="{{ asset('assets/images/faqs.jpg') }}"
                     class="faq-image">

            </div>


        </div>

    </div>

</section>



<!-- ================= CSS ================= -->

<style>

.faq-section{

padding:100px 0;

background:#f8fafc;

}

/* TITLE */

.faq-main-title{

font-size:40px;
font-weight:700;

}

/* GRID */

.faq-grid{

display:grid;

grid-template-columns:1.2fr 0.8fr;

gap:60px;

align-items:start;

}

/* CATEGORY */

.faq-category{

font-size:22px;
font-weight:600;

margin-bottom:20px;

}


/* ITEM */

.faq-item{

border-bottom:1px solid #e5e7eb;

padding:18px 0;

transition:.3s;

}

/* QUESTION */

.faq-question{

width:100%;

display:flex;

justify-content:space-between;

align-items:center;

font-size:17px;
font-weight:500;

background:none;
border:none;

cursor:pointer;

transition:.3s;

}

.faq-question:hover{

color:#3C8778;

}

/* ANSWER */

.faq-answer{

max-height:0;

overflow:hidden;

color:#6b7280;

font-size:15px;

line-height:1.7;

transition:.5s ease;

}

/* ACTIVE */

.faq-item.active .faq-answer{

max-height:300px;

margin-top:10px;

}

/* ARROW */

.faq-arrow{

transition:.4s;

}

.faq-item.active .faq-arrow{

transform:rotate(180deg);

color:#3C8778;

}


/* IMAGE */

.faq-image{

width:100%;

border-radius:14px;

box-shadow:0 20px 40px rgba(0,0,0,0.1);

}


/* RESPONSIVE */

@media(max-width:992px){

.faq-grid{

grid-template-columns:1fr;

}

.faq-right{

order:-1;

margin-bottom:30px;

}

}

</style>



<!-- ================= JS ================= -->

<script>

document.querySelectorAll(".faq-question").forEach(button => {

button.addEventListener("click", ()=>{

const item = button.parentElement;

document.querySelectorAll(".faq-item").forEach(el=>{

if(el !== item){

el.classList.remove("active");

}

});

item.classList.toggle("active");

});

});

</script>


<!-- ================= EXECUTION FAQ SECTION ================= -->

<section class="execution-section">

    <div class="max-w-7xl mx-auto px-6">

        <div class="execution-grid">


            <!-- LEFT IMAGE -->
            <div class="execution-image-wrap" data-aos="fade-right">

                <img src="{{ asset('assets/images/execution.jpg') }}"
                     class="execution-image">

            </div>



            <!-- RIGHT FAQ -->
            <div class="execution-faq" data-aos="fade-left">

                <h2 class="execution-title mb-6">
                    Execution
                </h2>


                <!-- FAQ ITEM -->
                <div class="execution-item active">

                    <button class="execution-question">

                        Will transition to Avantage disrupt our existing operations?

                        <span class="execution-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="execution-answer">

                        No. Our transition process is carefully planned to ensure zero disruption. We follow a structured onboarding framework, conduct parallel runs, and ensure full alignment before taking over operations.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="execution-item">

                    <button class="execution-question">

                        What is the purpose of the initial discovery call?

                        <span class="execution-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="execution-answer">

                        The discovery call helps us understand your business structure, workflows, challenges, and expectations so we can design a tailored delivery model.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="execution-item">

                    <button class="execution-question">

                        Who will be working on our account?

                        <span class="execution-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="execution-answer">

                        You will have a dedicated team including accountants, reviewers, and a project manager who will ensure accuracy and timely delivery.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="execution-item">

                    <button class="execution-question">

                        How do you keep our data secure and ensure confidentiality?

                        <span class="execution-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="execution-answer">

                        We use secure cloud systems, strict access controls, NDAs, and industry best practices to ensure complete data protection.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="execution-item">

                    <button class="execution-question">

                        Can you help clean up past backlogs or fix messy books?

                        <span class="execution-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="execution-answer">

                        Yes. Our team specializes in clean-up projects and can restore financial accuracy quickly and efficiently.

                    </div>

                </div>


            </div>


        </div>

    </div>

</section>



<!-- ================= CSS ================= -->

<style>

.execution-section{

padding:100px 0;

background:#f8fafc;

}

/* GRID */

.execution-grid{

display:grid;

grid-template-columns:0.9fr 1.1fr;

gap:70px;

align-items:start;

}


/* IMAGE */

.execution-image{

width:100%;
height: 500px;

border-radius:18px;

box-shadow:0 20px 50px rgba(0,0,0,0.12);

transition:.6s cubic-bezier(.16,1,.3,1);

}

.execution-image:hover{

transform:scale(1.04);

}


/* TITLE */

.execution-title{

font-size:34px;

font-weight:700;

border-bottom:1px solid #e5e7eb;

padding-bottom:12px;

}


/* ITEM */

.execution-item{

border-bottom:1px solid #e5e7eb;

padding:18px 0;

transition:.3s;

}


/* QUESTION */

.execution-question{

width:100%;

display:flex;

justify-content:space-between;

align-items:center;

font-size:17px;

font-weight:500;

cursor:pointer;

background:none;

border:none;

transition:.3s;

}

.execution-question:hover{

color:#3C8778;

}


/* ANSWER */

.execution-answer{

max-height:0;

overflow:hidden;

color:#6b7280;

font-size:15px;

line-height:1.7;

transition:.5s ease;

}


/* ACTIVE */

.execution-item.active .execution-answer{

max-height:300px;

margin-top:10px;

}


/* ARROW */

.execution-arrow{

transition:.4s;

}

.execution-item.active .execution-arrow{

transform:rotate(180deg);

color:#3C8778;

}



/* RESPONSIVE */

@media(max-width:992px){

.execution-grid{

grid-template-columns:1fr;

}

.execution-image-wrap{

order:-1;

}

.execution-title{

font-size:28px;

}

}

</style>



<!-- ================= JS ================= -->

<script>

document.querySelectorAll(".execution-question").forEach(button => {

button.addEventListener("click", ()=>{

const item = button.parentElement;

document.querySelectorAll(".execution-item").forEach(el=>{

if(el !== item){

el.classList.remove("active");

}

});

item.classList.toggle("active");

});

});

</script>


<!-- ================= COMMERCIALS & PRICING FAQ ================= -->

<section class="pricing-section">

    <div class="max-w-7xl mx-auto px-6">

        <div class="pricing-grid">


            <!-- LEFT FAQ -->
            <div class="pricing-faq" data-aos="fade-right">

                <h2 class="pricing-title mb-6">
                    Commercials & Pricing
                </h2>


                <!-- ITEM -->
                <div class="pricing-item active">

                    <button class="pricing-question">

                        What kind of companies work best with Avantage?

                        <span class="pricing-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="pricing-answer">

                        While we also support larger companies, we are ideal for small and mid-sized businesses (usually $1–2 million+ in revenue) who need a professional finance team without the cost and hassle of hiring locally.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="pricing-item">

                    <button class="pricing-question">

                        How are your pricing contracts structured?

                        <span class="pricing-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="pricing-answer">

                        Our pricing is flexible and transparent. We offer fixed monthly pricing, hourly billing, or customized plans depending on your business needs and service scope.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="pricing-item">

                    <button class="pricing-question">

                        Are there any long-term contracts required?

                        <span class="pricing-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="pricing-answer">

                        No. We offer flexible engagement terms. Our goal is to build long-term partnerships based on value and trust.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="pricing-item">

                    <button class="pricing-question">

                        Can pricing scale as our business grows?

                        <span class="pricing-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="pricing-answer">

                        Yes. Our delivery model is designed to scale seamlessly with your business growth and changing requirements.

                    </div>

                </div>



                <!-- ITEM -->
                <div class="pricing-item">

                    <button class="pricing-question">

                        Do you offer customized pricing?

                        <span class="pricing-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>

                    </button>

                    <div class="pricing-answer">

                        Absolutely. We create tailored pricing based on workload, complexity, and required expertise.

                    </div>

                </div>



            </div>



            <!-- RIGHT IMAGE -->
            <div class="pricing-image-wrap" data-aos="fade-left">

                <img src="{{ asset('assets/images/pricing.png') }}"
                     class="pricing-image">

            </div>


        </div>

    </div>

</section>



<!-- ================= CSS ================= -->

<style>

.pricing-section{

padding:100px 0;

background:#f8fafc;

}

/* GRID */

.pricing-grid{

display:grid;

grid-template-columns:1.1fr 0.9fr;

gap:70px;

align-items:start;

}


/* TITLE */

.pricing-title{

font-size:34px;

font-weight:700;

border-bottom:1px solid #e5e7eb;

padding-bottom:12px;

}


/* ITEM */

.pricing-item{

border-bottom:1px solid #e5e7eb;

padding:18px 0;

transition:.3s;

}


/* QUESTION */

.pricing-question{

width:100%;

display:flex;

justify-content:space-between;

align-items:center;

font-size:17px;

font-weight:500;

cursor:pointer;

background:none;

border:none;

transition:.3s;

}

.pricing-question:hover{

color:#3C8778;

}


/* ANSWER */

.pricing-answer{

max-height:0;

overflow:hidden;

color:#6b7280;

font-size:15px;

line-height:1.7;

transition:.5s ease;

}


/* ACTIVE */

.pricing-item.active .pricing-answer{

max-height:300px;

margin-top:10px;

}


/* ARROW */

.pricing-arrow{

transition:.4s;

}

.pricing-item.active .pricing-arrow{

transform:rotate(180deg);

color:#3C8778;

}


/* IMAGE */

.pricing-image{

width:100%;

border-radius:18px;

box-shadow:0 20px 50px rgba(0,0,0,0.12);

transition:.6s cubic-bezier(.16,1,.3,1);

}

.pricing-image:hover{

transform:scale(1.04);

}


/* RESPONSIVE */

@media(max-width:992px){

.pricing-grid{

grid-template-columns:1fr;

}

.pricing-image-wrap{

order:-1;

margin-bottom:30px;

}

.pricing-title{

font-size:28px;

}

}

</style>



<!-- ================= JS ================= -->

<script>

document.querySelectorAll(".pricing-question").forEach(button => {

button.addEventListener("click", ()=>{

const item = button.parentElement;

document.querySelectorAll(".pricing-item").forEach(el=>{

if(el !== item){

el.classList.remove("active");

}

});

item.classList.toggle("active");

});

});

</script>

@endsection
