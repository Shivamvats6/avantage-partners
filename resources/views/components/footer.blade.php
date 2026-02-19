<footer class="footer-bg text-white pt-20 pb-10 relative overflow-hidden">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- ================= COL 1 ================= -->
            <div data-aos="fade-up">

                <img src="{{ asset('assets/images/white-logo.png') }}"
                     class="h-16 mb-6 footer-logo">

                <!-- ONE LINE -->
                <p class="text-gray-300 mb-4 footer-line">
                    Finance & Accounting Outsourcing | <br> Strategic Finance | Analytics
                </p>

                <!-- ONE LINE -->
                <p class="text-gray-400 mb-6 footer-line">
                    Delivering institutional-grade finance <br> operations for global businesses.
                </p>

                <div class="flex gap-4 text-2xl footer-social">


                    <a href="#" class="footer-icon">
                        <i class="ri-linkedin-box-fill"></i>
                    </a>

                </div>

            </div>


            <!-- ================= COL 2 QUICK LINKS ================= -->
            <div data-aos="fade-up" data-aos-delay="100">

                <h4 class="footer-title text-xl mb-6">Quick links</h4>

                <ul class="space-y-3">

                    <li><a href="{{ url('/') }}" class="footer-link">Home</a></li>

                    <li><a href="{{ url('/about-us') }}" class="footer-link">About Avantage</a></li>

                    <li><a href="{{ url('/services') }}" class="footer-link">Services</a></li>

                    <li><a href="{{ url('/operation') }}" class="footer-link">Operations</a></li>

                    <li><a href="{{ url('/industry') }}" class="footer-link">Industry Solutions</a></li>

                    <li><a href="{{ url('/cpa-partnership') }}" class="footer-link">CPA Partnership</a></li>

                     <li><a href="{{ route('faqs') }}" class="footer-link">FAQs</a></li>

                    <li><a href="{{ url('/contact') }}" class="footer-link">Let's Connect</a></li>

                </ul>

            </div>


            <!-- ================= COL 3 ================= -->
            <div data-aos="fade-up" data-aos-delay="200">

                <h4 class="footer-title text-xl mb-6">Legal & Governance</h4>

                <ul class="space-y-3 mb-8">

                    <li><a href="{{ url('/privacy-policy') }}" class="footer-link">Privacy Policy</a></li>

                    <li><a href="#" class="footer-link">Cookies Policy</a></li>

                    <li><a href="#" class="footer-link">Terms of Use</a></li>

                </ul>

                <h4 class="footer-title text-xl mb-4">
                    Partnerships & Careers
                </h4>

                <p class="footer-email">
                    partners@avantage-partners.com
                </p>

                <p class="footer-email">
                    careers@avantage-partners.com
                </p>

            </div>


            <!-- ================= COL 4 ================= -->
            <div data-aos="fade-up" data-aos-delay="300">

                <h4 class="footer-title text-xl mb-6">Contact us</h4>

                <p class="text-gray-300 mb-4">
                    India – Global Delivery Centre <br>
                    Delhi NCR, India
                </p>

                <p class="footer-contact mb-2">
                    <i class="ri-phone-line mr-2"></i>
                    +91 9773872707
                </p>

                <!-- ONE LINE -->
                <p class="footer-contact footer-line">
                    <i class="ri-mail-line mr-2"></i>
                    contact.us@avantage-partners.com
                </p>

            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="text-center text-gray-400 mt-16 text-sm footer-copy">
            © Avantage Partners Private Limited. All rights reserved 2026
        </div>

    </div>



<style>

/* ================= BACKGROUND FIX ================= */

.footer-bg{
    background-image: url('{{ asset("assets/images/footer-bg.png") }}');
    background-position: center;

    background-size: cover; /* FULL IMAGE SHOW */
    background-color: #020c22; /* fallback color */
}


/* ================= TEXT SINGLE LINE ================= */

.footer-line{
    white-space: nowrap;
}


/* ================= LINKS ================= */

.footer-link{
    color:#cbd5e1;
    transition:.3s cubic-bezier(.16,1,.3,1);
}

.footer-link:hover{
    color:#3C8778;
    padding-left:6px;
}


/* ================= EMAIL ================= */

.footer-email{
    color:#cbd5e1;
    font-size:14px;
}


/* ================= CONTACT ================= */

.footer-contact{
    color:#cbd5e1;
}


/* ================= SOCIAL ================= */

.footer-icon{
    transition:.3s;
    font-size:52px;
    color:#0077B5;
}

.footer-icon:hover{
    transform:translateY(-4px);
}


/* ================= COPYRIGHT ================= */

.footer-copy{
    border-top:1px solid rgba(255,255,255,.08);
    padding-top:20px;
}


/* ================= MOBILE FIX ================= */

@media(max-width:768px){

.footer-line{
    white-space: normal; /* allow wrap on mobile */
}

.footer-bg{
    background-size: cover;
}

}

</style>



<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
once:true,
duration:900,
easing:'ease-out-cubic'
});
</script>


</footer>
