<!-- ================= HEADER ================= -->
<header id="mainHeader"
class="fixed top-0 left-0 w-full z-50
bg-white/95 backdrop-blur-md
transition-all duration-300 shadow-sm">

<div class="max-w-7xl mx-auto px-6">

<div class="flex items-center justify-between h-[80px]">

<!-- LOGO -->
<a href="/">
<img src="{{ asset('assets/images/main-logo.png') }}"
class="h-14">
</a>


<!-- DESKTOP MENU -->
<nav class="hidden lg:flex items-center gap-8">


<a href="{{ route('about') }}"class="nav-link">About Us</a>
<a href="{{ route('services') }}" class="nav-link">Services</a>
<a href="{{ route('operation') }}" class="nav-link">Operations</a>
<a href="{{ route('industry') }}" class="nav-link">Industry Solutions</a>
<a href="{{ route('cpa.partnership') }}" class="nav-link">CPA Partnership</a>

</nav>


<!-- RIGHT -->
<div class="flex items-center gap-4">

<a href="{{ route('contact') }}"
class="book-btn-premium hidden lg:flex">

Book an appointment
<i class="fa-solid fa-arrow-right arrow"></i>

</a>

<button id="mobileMenuBtn"
class="lg:hidden text-2xl text-[#051D40]">

<i class="fa-solid fa-bars"></i>

</button>

</div>

</div>

</div>

</header>


<!-- HEADER SPACER -->
<div class="h-[80px]"></div>


<!-- ================= MOBILE MENU ================= -->

<div id="mobileMenu"
class="fixed top-[80px] left-0 w-full bg-white shadow-lg
transform -translate-y-full opacity-0
transition-all duration-300 z-40">

<div class="p-6 flex flex-col gap-3">

<a href="{{ route('about') }}" class="mobile-link">About Us</a>

<a href="{{ route('team') }}" class="mobile-link mobile-sub">
Team
</a>

<a href="{{ route('case study') }}" class="mobile-link mobile-sub">
Case Studies
</a>

<a href="{{ route('services') }}" class="mobile-link">Service</a>

<a href="{{ route('operation') }}" class="mobile-link">Operations</a>

<a href="{{ route('industry') }}" class="mobile-link">
Industry Solutions
</a>


<a href="{{ route('cpa.partnership') }}" class="mobile-link">
CPA Partnership
</a>

<a href="{{ route('contact') }}"
class="mobile-btn">

Book an appointment

</a>

</div>

</div>



<style>

/* NAV LINK */

.nav-link{

color:#051D40;
font-weight:500;
position:relative;
padding-bottom:6px;

}

.nav-link::after{

content:"";
position:absolute;
left:50%;
bottom:0;
width:0%;
height:2px;
background:#3C8778;
transition:.4s;
transform:translateX(-50%);

}

.nav-link:hover{

color:#3C8778;

}

.nav-link:hover::after{

width:100%;

}


/* DROPDOWN */

.dropdown-menu{

position:absolute;
top:65px;
left:50%;
transform:translateX(-50%) translateY(10px);

background:white;
border-radius:14px;
box-shadow:0 20px 60px rgba(0,0,0,.15);

padding:10px 0;
min-width:220px;

opacity:0;
visibility:hidden;
transition:.3s;

}

.group:hover .dropdown-menu{

opacity:1;
visibility:visible;
transform:translateX(-50%) translateY(0);

}


/* POINTER */

.dropdown-pointer{

position:absolute;
top:-6px;
left:50%;
transform:translateX(-50%) rotate(45deg);

width:14px;
height:14px;
background:white;

}


/* DROPDOWN ITEMS */

.dropdown-item{

display:flex;
align-items:center;
gap:10px;

padding:12px 20px;

color:#051D40;
transition:.3s;

}

.dropdown-item:hover{

background:#f1f5f9;
color:#3C8778;

}


/* BUTTON */

.book-btn-premium{

display:flex;
align-items:center;
gap:8px;

background:#051D40;
color:white;

padding:12px 26px;
border-radius:40px;

transition:.3s;

}

.book-btn-premium:hover{

background:#3C8778;
transform:translateY(-2px) scale(1.05);

}


/* MOBILE MENU */

.mobile-link{

padding:14px 0;
border-bottom:1px solid #eee;
color:#051D40;

}

.mobile-sub{

padding-left:20px;
font-size:14px;
color:#64748b;

}

.mobile-btn{

background:#051D40;
color:white;
text-align:center;
padding:12px;
border-radius:30px;
margin-top:10px;

}


/* OPEN STATE */

.mobile-open{

transform:translateY(0);
opacity:1;

}

</style>



<script>

/* MOBILE MENU */

const btn=document.getElementById("mobileMenuBtn");
const menu=document.getElementById("mobileMenu");

let open=false;

btn.addEventListener("click",()=>{

if(open){

menu.classList.remove("mobile-open");

btn.innerHTML='<i class="fa-solid fa-bars"></i>';

}else{

menu.classList.add("mobile-open");

btn.innerHTML='<i class="fa-solid fa-xmark"></i>';

}

open=!open;

});


/* SCROLL SHADOW */

window.addEventListener("scroll",()=>{

const header=document.getElementById("mainHeader");

if(window.scrollY>50){

header.classList.add("shadow-lg");

}else{

header.classList.remove("shadow-lg");

}

});

</script>
