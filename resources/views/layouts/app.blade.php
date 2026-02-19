<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="CPA Partnership with Avantage Partners for global accounting and finance outsourcing support.">


    <title>@yield('title', 'Avantage Partners')</title>


    <!-- ================= FAVICON ================= -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">


    {{-- Vite CSS JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    {{-- AOS CSS --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">


    <!-- ================= GOOGLE FONTS ================= -->

    <!-- Montserrat (Headings) -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Inter (Paragraph / Body) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <!-- ================= GLOBAL TYPOGRAPHY ================= -->

    <style>

        /* Body font → Inter */

        body {
            font-family: 'Inter', sans-serif;
        }


        /* Headings → Montserrat */

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            letter-spacing: -0.01em;
        }


        /* Paragraph → Inter explicitly */

        p {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            line-height: 1.7;
        }

    </style>


</head>



<body class="antialiased">


    {{-- HEADER --}}
    @include('components.header')



    {{-- PAGE CONTENT --}}
    <main>

        @yield('content')

    </main>



    {{-- FOOTER --}}
    @include('components.footer')



    {{-- AOS JS --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>

        AOS.init({
            duration: 1000,
            once: true
        });

    </script>



    {{-- TAB SCRIPT --}}
    <script>

        const tabs = document.querySelectorAll(".tab-btn");
        const contents = document.querySelectorAll(".tab-content");
        const slider = document.querySelector(".tab-slider");

        tabs.forEach((tab, index) => {

            tab.addEventListener("click", () => {

                tabs.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");

                contents.forEach(c => c.classList.remove("active"));
                document.getElementById(tab.dataset.tab).classList.add("active");

                slider.style.transform = `translateX(${index * 100}%)`;

                document.getElementById("tabContentArea").scrollIntoView({
                    behavior: "smooth"
                });

            });

        });

    </script>



</body>

</html>
