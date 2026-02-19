@extends('layouts.app')

@section('title', 'Privacy Policy - Avantage Partners')

@section('content')


<!-- ================= HERO ================= -->

<section class="privacy-hero">

    <!-- OVERLAY -->
    <div class="privacy-overlay"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <div class="privacy-hero-content" data-aos="fade-up">

            <h1 class="privacy-title">
                Privacy Policy
            </h1>

            <p class="privacy-subtitle">
                Your privacy is important to us. This policy explains how Avantage Partners
                collects, uses, and protects your information.
            </p>

        </div>

    </div>

</section>



<!-- ================= CONTENT ================= -->

<section class="privacy-section">

<div class="w-full mx-auto px-6">

<div class="privacy-card" data-aos="fade-up">



<!-- INTRO -->

<p class="privacy-text">

This Privacy Policy describes how Avantage Partners Private Limited ("Avantage Partners",
"we", "our", or "us") collects, uses, and protects your information when you visit our
website or engage with our services.

</p>



<!-- SECTION 1 -->

<h2 class="privacy-heading">
1. Information We Collect
</h2>

<p class="privacy-text">
We may collect personal and business information including:
</p>

<ul class="privacy-list">

<li>Name, email address, and contact details</li>

<li>Company information and business requirements</li>

<li>Communication details submitted through contact forms</li>

<li>Technical data such as IP address, browser type, and usage data</li>

</ul>



<!-- SECTION 2 -->

<h2 class="privacy-heading">
2. How We Use Your Information
</h2>

<p class="privacy-text">
We use the information to:
</p>

<ul class="privacy-list">

<li>Respond to your inquiries and service requests</li>

<li>Provide and improve our services</li>

<li>Communicate important updates</li>

<li>Maintain security and prevent fraud</li>

<li>Comply with legal and regulatory requirements</li>

</ul>



<!-- SECTION 3 -->

<h2 class="privacy-heading">
3. Data Protection and Security
</h2>

<p class="privacy-text">
We implement appropriate technical and organisational safeguards to protect your data
from unauthorised access, disclosure, or misuse.
</p>



<!-- SECTION 4 -->

<h2 class="privacy-heading">
4. Sharing of Information
</h2>

<p class="privacy-text">
We do not sell, rent, or trade your personal information. Information may be shared only:
</p>

<ul class="privacy-list">

<li>When required by law or regulatory authorities</li>

<li>With authorised service providers supporting business operations</li>

<li>With your consent</li>

</ul>



<!-- SECTION 5 -->

<h2 class="privacy-heading">
5. Cookies and Tracking
</h2>

<p class="privacy-text">
Our website may use cookies to enhance user experience and analyse website traffic.
You can control cookies through your browser settings.
</p>



<!-- SECTION 6 -->

<h2 class="privacy-heading">
6. Your Rights
</h2>

<p class="privacy-text">
You may request access, correction, or deletion of your personal information by contacting us.
</p>



<!-- SECTION 7 -->

<h2 class="privacy-heading">
7. Updates to this Policy
</h2>

<p class="privacy-text">
This Privacy Policy may be updated periodically. Changes will be posted on this page.
</p>



<!-- SECTION 8 -->

<h2 class="privacy-heading">
8. Contact Us
</h2>

<p class="privacy-text">
If you have questions regarding this Privacy Policy, contact:
</p>

<div class="privacy-contact">

<p><strong>Avantage Partners Private Limited</strong></p>

<p>Delhi NCR, India</p>

<p>Email: contact.us@avantage-partners.com</p>

<p>Phone: +91 9773872707</p>

</div>



<p class="privacy-date">
Last updated: March 2026
</p>


</div>

</div>

</section>



<!-- ================= CSS ================= -->

<style>


/* HERO WITH IMAGE */

.privacy-hero{

position:relative;

background-image:url('{{ asset("assets/images/avantage-partners-banner.png") }}');

background-size:cover;
background-position:center;
background-repeat:no-repeat;

padding:140px 0;

color:white;

}


/* OVERLAY */

.privacy-overlay{

position:absolute;
top:0;
left:0;

width:100%;
height:100%;



z-index:1;

}


/* TITLE */

.privacy-title{

font-size:52px;
font-weight:700;

margin-bottom:12px;

}


/* SUBTITLE */

.privacy-subtitle{

font-size:20px;
opacity:.9;

max-width:700px;

}


/* SECTION */

.privacy-section{

background:#f8fafc;

padding:80px 0;

}


/* CARD FULL WIDTH */

.privacy-card{

background:white;

padding:60px;

border-radius:16px;

box-shadow:0 20px 60px rgba(0,0,0,.08);

width:100%;

}


/* HEADINGS */

.privacy-heading{

font-size:24px;

font-weight:600;

color:#051D40;

margin-top:36px;

margin-bottom:12px;

}


/* TEXT */

.privacy-text{

color:#475569;

line-height:1.9;

font-size:16px;

}


/* LIST */

.privacy-list{

padding-left:20px;

margin-top:12px;

}


.privacy-list li{

margin-bottom:10px;

color:#475569;

}


.privacy-list li::marker{

color:#f97316;

}


/* CONTACT */

.privacy-contact{

background:#f1f5f9;

padding:24px;

border-radius:12px;

margin-top:16px;

}


/* DATE */

.privacy-date{

margin-top:30px;

font-size:14px;

color:#64748b;

}


/* MOBILE */

@media(max-width:768px){

.privacy-title{

font-size:34px;

}

.privacy-card{

padding:30px;

}

}


</style>


@endsection
