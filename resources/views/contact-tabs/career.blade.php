<section class="py-24 career-section">

<div class="max-w-7xl mx-auto px-6">

<div class="grid lg:grid-cols-2 gap-16 items-center">

<!-- LEFT CONTENT -->
<div class="career-left" data-aos="fade-right">

<h2 class="career-title">
Careers at Avantage
</h2>

<p class="career-text">
We are building a long-term, high-quality finance and accounting delivery organization.
We value ownership, integrity, and continuous learning.
</p>

<p class="career-text">
If you are interested in professional growth within a structured,
process-driven environment, write to us with your profile.
</p>

<h4 class="career-email-title">
Email for careers
</h4>

<a href="mailto:careers@avantage-partners.com" class="career-email">
careers@avantage-partners.com
</a>

<p class="career-bottom-text">
Avantage believes in long-term relationships built on trust, clarity, and execution.
</p>

</div>

<!-- RIGHT IMAGE -->
<div class="career-right" data-aos="fade-left">

<div class="career-image-wrap">
<img src="{{ asset('assets/images/career.png') }}" class="career-image">
</div>

</div>

</div>

</div>

</section>


<style>

/* ================= SECTION BG ================= */
.career-section{
background:#f3f4f6;
}

/* ================= TITLE ================= */
.career-title{
font-size:56px;
font-weight:700;
color:#000;
margin-bottom:24px;
letter-spacing:-.5px;
}

/* ================= TEXT ================= */
.career-text{
font-size:18px;
color:#374151;
line-height:1.8;
margin-bottom:18px;
max-width:560px;
}

/* ================= EMAIL ================= */
.career-email-title{
font-size:24px;
font-weight:600;
margin-top:30px;
margin-bottom:12px;
}

.career-email{
font-size:22px;
color:#c2410c;
text-decoration:underline;
transition:.3s;
}

.career-email:hover{
color:#ea580c;
}

/* ================= BOTTOM TEXT ================= */
.career-bottom-text{
margin-top:22px;
font-size:17px;
color:#374151;
max-width:560px;
}

/* ================= IMAGE ================= */
.career-image-wrap{
display:flex;
justify-content:center;
align-items:center;
transition:.6s cubic-bezier(.16,1,.3,1);
}

.career-image{
width:100%;
max-width:440px;
transition:.6s cubic-bezier(.16,1,.3,1);
}

/* IMAGE HOVER */
.career-image-wrap:hover .career-image{
transform:translateY(-10px) scale(1.05);
}

/* ================= RESPONSIVE ================= */

@media(max-width:1024px){

.career-title{
font-size:44px;
}

.career-text{
font-size:17px;
}

}

@media(max-width:768px){

.career-section{
padding-top:60px;
padding-bottom:60px;
}

.career-title{
font-size:34px;
}

.career-text{
font-size:16px;
}

.career-image{
max-width:300px;
margin-top:30px;
}

}

</style>
