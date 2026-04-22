<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Interior</title>
    <!-- Stylesheets -->
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- Tambahkan ini di <head> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tambahkan di layout Blade -->






    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

</head>

<style>
    /* Navbar fixed di atas dan styling dasar */
    .main-header {
        position: fixed;
        top: 0;
        width: 100%;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        z-index: 999;
    }

    /* Flexbox untuk susunan logo dan menu */
    .navbar-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 35px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Logo ukuran sedang */
    .logo img {
        height: 40px;
    }

    /* Menu Tengah */
    .nav-menu ul {
        list-style: none;
        display: flex;
        gap: 30px;
        margin: 0;
        padding: 0;
    }

    .nav-menu ul li a {
        text-decoration: none;
        color: #333;
        font-weight: 500;
        font-size: 16px;
        transition: color 0.3s;
    }

    .nav-menu ul li a:hover {
        color: #6B7A44;
        /* warna highlight */
    }

    /* Tambahan untuk tidak ketimpa konten */
    body {
        padding-top: 80px;
    }

    
</style>

<body>

    <div class="page-wrapper">

        @include('front-end.layouts.navbar')

        <div class="main-content">
            <!-- Content -->
            @yield('content')
        </div>

        @include('front-end.layouts.footer')







    </div>
    <!-- End PageWrapper -->

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search"><span class="fa fa-arrow-up"></span></button>
        <form method="post" action="blog.html">
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit"><i class="fa fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->

    <!-- Scroll To Top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-arrow-up"></span></div>

    <script src="js/jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/magnific-popup.min.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/appear.js"></script>
    <script src="js/parallax.min.js"></script>
    <script src="js/tilt.jquery.min.js"></script>
    <script src="js/jquery.paroller.min.js"></script>
    <script src="js/owl.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/swiper.min.js"></script>
    <script src="js/touchspin.js"></script>
    <script src="js/odometer.js"></script>
    <script src="js/mixitup.js"></script>
    <script src="js/backToTop.js"></script>
    <script src="js/jquery.marquee.min.js"></script>
    <script src="js/nav-tool.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/script.js"></script>

    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            initComparisons();
        });

        function initComparisons() {
            const overlay = document.querySelector(".img-comp-overlay");
            const slider = document.querySelector(".img-comp-slider");
            const container = document.querySelector(".img-comp-container");

            let clicked = false;

            const slide = (x) => {
                const rect = container.getBoundingClientRect();
                let pos = x - rect.left;
                if (pos < 0) pos = 0;
                if (pos > rect.width) pos = rect.width;
                overlay.style.width = pos + "px";
                slider.style.left = pos + "px";
            };

            slider.addEventListener("mousedown", () => clicked = true);
            window.addEventListener("mouseup", () => clicked = false);
            window.addEventListener("mousemove", (e) => {
                if (!clicked) return;
                slide(e.pageX);
            });

            // Mobile support
            slider.addEventListener("touchstart", () => clicked = true);
            window.addEventListener("touchend", () => clicked = false);
            window.addEventListener("touchmove", (e) => {
                if (!clicked) return;
                slide(e.touches[0].pageX);
            });

            // Set initial position
            slide(container.offsetWidth / 2);
        }
    </script>

</body>

</html>
