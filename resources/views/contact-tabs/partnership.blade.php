<section class="py-24 partnership-section">

<div class="max-w-7xl mx-auto px-6">

<div class="grid lg:grid-cols-2 gap-16 items-center">

<!-- LEFT CONTENT -->
<div class="partnership-left" data-aos="fade-right">

<h2 class="partnership-title">
Partnerships
</h2>

<p class="partnership-text">
Avantage collaborates with CPA firms, accounting practices, and advisory businesses
across geographies to support delivery, scalability, and operational efficiency.
</p>

<p class="partnership-text">
If you are exploring a delivery, white-label, or strategic partnership,
we’d be glad to discuss alignment.
</p>

<h4 class="partnership-email-title">
Email for partnerships
</h4>

<a href="mailto:partners@avantage-partners.com" class="partnership-email">
partners@avantage-partners.com
</a>

</div>

<!-- RIGHT IMAGE -->
<div class="partnership-right" data-aos="fade-left">

<div class="partnership-image-wrap">
<img src="{{ asset('assets/images/business.png') }}" class="partnership-image">
</div>

</div>

</div>

</div>

</section>


<style>

/* ================= SECTION BG ================= */
.partnership-section{
background:#f3f4f6;
}

/* ================= TITLE ================= */
.partnership-title{
font-size:56px;
font-weight:700;
color:#000;
margin-bottom:24px;
letter-spacing:-.5px;
}

/* ================= TEXT ================= */
.partnership-text{
font-size:18px;
color:#374151;
line-height:1.8;
margin-bottom:18px;
max-width:560px;
}

/* ================= EMAIL ================= */
.partnership-email-title{
font-size:24px;
font-weight:600;
margin-top:30px;
margin-bottom:12px;
}

.partnership-email{
font-size:22px;
color:#c2410c;
text-decoration:underline;
transition:.3s;
}

.partnership-email:hover{
color:#ea580c;
}

/* ================= IMAGE ================= */
.partnership-image-wrap{
display:flex;
justify-content:center;
align-items:center;
transition:.6s cubic-bezier(.16,1,.3,1);
}

.partnership-image{
width:100%;
max-width:420px;
transition:.6s cubic-bezier(.16,1,.3,1);
}

/* IMAGE HOVER */
.partnership-image-wrap:hover .partnership-image{
transform:translateY(-8px) scale(1.04);
}

/* ================= RESPONSIVE ================= */

@media(max-width:1024px){

.partnership-title{
font-size:44px;
}

.partnership-text{
font-size:17px;
}

}

@media(max-width:768px){

.partnership-section{
padding-top:60px;
padding-bottom:60px;
}

.partnership-title{
font-size:36px;
}

.partnership-text{
font-size:16px;
}

.partnership-image{
max-width:300px;
margin-top:30px;
}

}

</style>
