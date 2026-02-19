@extends('layouts.app')

@section('content')
    <!-- ================= CONTACT BANNER ================= -->
    <section class="contact-banner relative overflow-hidden">

        <div class="max-w-7xl mx-20">



            <!-- LEFT CONTENT -->
            <div data-aos="fade-right" class="max-w-xl">

                <p class="contact-small mb-4">
                    Let’s Connect
                </p>

                <h1 class="contact-title mb-4">
                    Connect. Partner. <br>
                    Grow with us
                </h1>

                <!-- BREADCRUMB -->
                <div class="inline-flex items-center gap-3
                        border border-white/30 text-gray-200
                        rounded-lg px-4 py-2 text-sm
                        backdrop-blur-sm"
                    data-aos="fade-up" data-aos-delay="200">

                    <a href="/" class="hover:text-white transition">
                        Home
                    </a>

                    <span>›</span>

                    <span class="text-gray-200">
                        Contact Us
                    </span>

                </div>

            </div>





        </div>

    </section>



    <style>
        /* BANNER BG IMAGE */
        .contact-banner {
            background-image: url('{{ asset('assets/images/avantage-partners-banner.png') }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 420px;
            display: flex;
            align-items: center;
        }

        /* TEXT */
        .contact-small {
            color: rgba(255, 255, 255, 0.85);
            font-size: 18px;
            font-weight: 500;
        }

        .contact-title {
            color: #ffffff;
            font-size: 46px;
            font-weight: 600;
            line-height: 1.2;
        }

        /* HOME BUTTON */
        .home-btn {
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            font-size: 14px;
            transition: all .35s ease;
        }



        /* MOBILE */
        @media (max-width: 1024px) {
            .contact-title {
                font-size: 38px;
            }
        }

        @media (max-width: 768px) {

            .contact-banner {
                min-height: 320px;
                background-size: cover;
                padding: 60px 0;
            }

            .contact-title {
                font-size: 30px;
            }

        }
    </style>

    <!-- ================= CONTACT TABS SECTION ================= -->
<section class="relative -mt-16 z-20">

    <div class="max-w-6xl mx-auto px-4">

        <div class="tabs-wrapper shadow-xl rounded-xl overflow-hidden">

            <div class="grid md:grid-cols-3">

                <!-- TAB 1 -->
                <button class="tab-btn" data-tab="location" data-aos="fade-up">

                    <div class="tab-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <span>CONNECT WITH US</span>

                </button>


                <!-- TAB 2 -->
                <button class="tab-btn" data-tab="partnership" data-aos="fade-up" data-aos-delay="100">

                    <div class="tab-icon">
                        <i class="fa-solid fa-handshake"></i>
                    </div>

                    <span>PARTNERSHIPS – BUSINESS DEVELOPMENT</span>

                </button>


                <!-- TAB 3 -->
                <button class="tab-btn" data-tab="career" data-aos="fade-up" data-aos-delay="200">

                    <div class="tab-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>

                    <span>CAREER</span>

                </button>

            </div>

        </div>

    </div>

</section>

<style>
    .tabs-wrapper{
    background: white;
}

/* TAB BUTTON */
.tab-btn{
    padding: 28px 20px;
    text-align: center;
    background: #eef0f4;
    transition: all .45s cubic-bezier(.16,1,.3,1);
    position: relative;
}




.tab-btn span{
    font-size: 14px;
    letter-spacing: .5px;
    font-weight: 500;
    color: #1e293b;
}

/* ICON */
.tab-icon{
    font-size: 34px;
    margin-bottom: 12px;
    color: #0f172a;
    transition: all .5s cubic-bezier(.16,1,.3,1);
}

/* ACTIVE TAB */
.tab-btn.active{
    background: white;
}

.tab-btn.active::after{
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    width: 100%;
    background: #1e293b;
}

/* HOVER EFFECT */
.tab-btn:hover{
    background: #f5f6f9;
}

.tab-btn:hover .tab-icon{
    transform: translateY(-6px) scale(1.05);
}

/* MOBILE */
@media (max-width: 768px){

    .tab-btn{
        padding: 22px 14px;
    }

    .tab-icon{
        font-size: 28px;
    }

    .tab-btn span{
        font-size: 13px;
    }

}

</style>

<script>

document.querySelectorAll(".tab-btn").forEach(btn => {

    btn.addEventListener("click", function(){

        document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
        this.classList.add("active");

        document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

        document.getElementById(this.dataset.tab).classList.add("active");

    });

});

</script>


<!-- ================= TAB CONTENT AREA ================= -->

<div class="tab-content-wrapper pt-16">

    <!-- LOCATION TAB -->
    <div class="tab-content active" id="location">
        @include('contact-tabs.location')
    </div>

    <!-- PARTNERSHIP TAB -->
    <div class="tab-content" id="partnership">
        @include('contact-tabs.partnership')
    </div>

    <!-- CAREER TAB -->
    <div class="tab-content" id="career">
        @include('contact-tabs.career')
    </div>

</div>

@endsection
