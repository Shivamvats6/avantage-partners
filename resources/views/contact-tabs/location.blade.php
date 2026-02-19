<section class="py-20 contact-form-section">

    <div class="max-w-6xl mx-auto px-6">

        <div class="form-main-wrapper rounded-3xl overflow-hidden shadow-2xl">

            <!-- LEFT FULL IMAGE PANEL -->
            <div class="form-left-panel" data-aos="fade-right"></div>

            <!-- RIGHT FORM PANEL -->
            <div class="form-right" data-aos="fade-left">

                <h2 class="form-title mb-3">
                    Lets <span>Connect!</span>
                </h2>

                <p class="text-gray-600 mb-8">
                    Whether you are exploring finance outsourcing or evaluating a delivery partnership,
                    we’d be happy to connect.
                </p>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf

                    <div class="floating-group">
                        <input type="text" name="full_name" placeholder=" " required>
                        <label>Full Name *</label>
                    </div>

                    <div class="floating-group">
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email ID *</label>
                    </div>

                    <div class="floating-group">
                        <input type="text" name="phone" placeholder=" " required>
                        <label>Phone No *</label>
                    </div>

                    <div class="floating-group">
                        <textarea name="message" rows="4" placeholder=" " required></textarea>
                        <label>What problem do you want us to solve? *</label>
                    </div>

                    <button class="submit-btn mt-6">Send Now</button>

                </form>

            </div>

        </div>

    </div>
</section>


<style>
    /* ================= MAIN GRID ================= */
    .form-main-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 520px;
        transition: .5s ease;
    }

    .form-main-wrapper:hover {
        transform: translateY(-6px);
    }

    /* ================= LEFT IMAGE PANEL ================= */
    .form-left-panel {
        background-image: url('{{ asset('assets/images/contact-form.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 520px;
    }

    /* ================= RIGHT FORM PANEL ================= */
    .form-right {
        background: #eef1f7;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* ================= TITLE ================= */
    .form-title {
        font-size: 42px;
        font-weight: 500;
        color: #111827;
        letter-spacing: -.5px;
    }

    .form-title span {
        font-weight: 700;
    }

    /* ================= FLOATING INPUT ================= */
    .floating-group {
        position: relative;
        margin-bottom: 22px;
    }

    .floating-group input,
    .floating-group textarea {
        width: 100%;
        padding: 16px;
        border-radius: 12px;
        border: 1px solid #d1d5db;
        background: white;
        outline: none;
        transition: .3s;
        font-size: 15px;
    }

    .floating-group input:focus,
    .floating-group textarea:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, .08);
    }

    /* LABEL */
    .floating-group label {
        position: absolute;
        left: 14px;
        top: 16px;
        background: white;
        padding: 0 6px;
        font-size: 14px;
        color: #6b7280;
        transition: .3s ease;
        pointer-events: none;
    }

    .floating-group input:focus+label,
    .floating-group textarea:focus+label,
    .floating-group input:not(:placeholder-shown)+label,
    .floating-group textarea:not(:placeholder-shown)+label {
        top: -9px;
        font-size: 12px;
        color: #0f172a;
    }

    /* ================= BUTTON ================= */
    .submit-btn {
        background: transparent;
        border: 2px solid #0f172a;
        color: #0f172a;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: .45s cubic-bezier(.16, 1, .3, 1);
    }

    .submit-btn:hover {
        background: #0f172a;
        color: white;
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:1024px) {

        .form-main-wrapper {
            grid-template-columns: 1fr;
        }

        .form-left-panel {
            display: none;
        }

        .form-right {
            padding: 40px 28px;
        }

        .form-title {
            font-size: 36px;
        }

    }

    @media(max-width:768px) {

        .form-title {
            font-size: 30px;
        }

    }
</style>


<section class="py-16 bg-[#f6f7f9]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- INDIA -->
            <div class="location-card location-bg location-india active">

                <div class="location-overlay"></div>

                <div class="location-inner">

                    <i class="fa-solid fa-landmark location-icon india-icon"></i>

                    <h4>India – Global Delivery Centre</h4>

                    <p>
                        Avantage Partners Private Limited <br>
                        Delhi NCR, India
                    </p>

                </div>

            </div>


            <!-- USA -->
            <div class="location-card location-bg location-us">

                <div class="location-overlay"></div>

                <div class="location-inner">

                    <i class="fa-solid fa-flag-usa location-icon usa-icon"></i>

                    <h4>United States</h4>

                    <p>
                        Client engagements supported across the US <br>
                        (Office Address to be added)
                    </p>

                </div>

            </div>


            <!-- UK -->
            <div class="location-card location-bg location-uk">

                <div class="location-overlay"></div>

                <div class="location-inner">

                    <i class="fa-solid fa-building-columns location-icon uk-icon"></i>

                    <h4>United Kingdom</h4>

                    <p>
                        Client engagements supported across the UK <br>
                        (Office Address to be added)
                    </p>

                </div>

            </div>


            <!-- EMAIL -->
            <div class="location-card location-bg location-mail">

                <div class="location-overlay"></div>
                <div class="location-inner">
                    <i class="fa-solid fa-envelope location-icon mail-icon "></i>

                    <h4>Email Us</h4>

                    <p>
                        partners@avantage-partners.com
                    </p>

                </div>
            </div>

            <!-- PHONE -->
            <div class="location-card location-bg location-phone">

                <div class="location-overlay"></div>
                <div class="location-inner">
                    <i class="fa-solid fa-phone location-icon phone-icon"></i>

                    <h4>Call Us</h4>

                    <p>
                        +91 9773872707
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<style>
    /* KEEP THIS - SCRIPT DEPENDS ON IT */
    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }


    /* CARD BASE */

    .location-card {

        position: relative;

        padding: 32px;

        border-radius: 18px;

        text-align: center;

        transition: .4s;

        overflow: hidden;

        min-height: 240px;

        display: flex;
        align-items: center;
        justify-content: center;

    }


    /* BACKGROUND IMAGE */

    .location-bg {

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        color: white;

    }


    /* IMAGES */

    .location-india {
        background-image: url('{{ asset('assets/images/red-fort.jpg') }}');
    }

    .location-us {
        background-image: url('{{ asset('assets/images/us-flag.jpg') }}');
    }

    .location-uk {
        background-image: url('{{ asset('assets/images/uk-flag.jpg') }}');
    }

    .location-mail {
        background-image: url('{{ asset('assets/images/email.jpg') }}');
    }

    .location-phone {
        background-image: url('{{ asset('assets/images/phone.jpg') }}');
    }

    /* OVERLAY */

    .location-overlay {

        position: absolute;

        top: 0;
        left: 0;

        width: 100%;
        height: 100%;

        background: rgba(5, 29, 64, 0.75);

        z-index: 0;

    }


    /* CONTENT */

    .location-inner {

        position: relative;
        z-index: 2;

    }


    /* ICON */

    .location-icon {

        font-size: 42px;

        background: white;
        color: #051D40;

        width: 70px;
        height: 70px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        margin: auto;
        margin-bottom: 16px;

    }


    /* SIMPLE CARD */

    .location-simple {

        background: white;

        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);

    }

    .location-icon-simple {

        font-size: 42px;
        color: #051D40;
        margin-bottom: 16px;

    }


    /* TEXT */

    .location-card p {

        font-size: 15px;

        line-height: 1.6;

    }

    .location-simple p {

        color: #64748b;

    }


    /* HOVER */

    .location-card:hover {

        transform: translateY(-8px);

        box-shadow: 0 20px 40px rgba(0, 0, 0, .2);

    }
</style>
