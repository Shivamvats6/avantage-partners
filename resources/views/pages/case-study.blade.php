@extends('layouts.app')

@section('content')

<!-- ================= FAQ BANNER ================= -->
<section class="faq-banner relative flex items-center">

    <!-- LEFT DARK PANEL -->
    <div class="absolute inset-y-0 left-0 w-full md:w-[35%]
                bg-[#051D40]/90 backdrop-blur-sm">
    </div>

    <!-- CONTENT -->
    <div class="max-w-7xl mx-auto px-6 w-full">

        <div class="faq-banner-content" data-aos="fade-right" data-aos-duration="1200">

            <!-- TITLE -->
            <h1 class="faq-title split-text">
                Case Studies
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
                    Case Studies
                </span>

            </div>

        </div>

    </div>

</section>


<!-- ================= STYLES ================= -->
<style>

/* ================= BANNER ================= */

.faq-banner{

    background-image:url('{{ asset("assets/images/case-study-banner.png") }}');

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
