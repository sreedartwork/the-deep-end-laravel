<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'The Deep End')</title>
 <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Styles below are integrated from The Deep End project for the hero section -->

<!-- Deep End's bootstrap.min.css, main.css, js/all.js (FA5 kit), and
     magnific-popup.css were intentionally not migrated - this project
     already loads Bootstrap and Font Awesome 4.7 below, and the hero's
     own styles were merged directly into app.css. See the project
     journal for details. -->
<link href="https://fonts.googleapis.com/css?family=Bahiana|Bungee|Carrois+Gothic+SC|Montserrat|Roboto&display=swap" rel="stylesheet">

<!-- Styles above are integrated from The Deep End project for the hero section -->

        <!-- Fonts -->
        <link rel="stylesheet" href="/css/app.css">
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"
    integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <section id="app-layout">
        <section id="content-section">

<!-- Deep End top bar: replaces the old side-menu's social icons and
     address/phone, which are now redundant with the navbar below for
     site navigation. -->
<div id="top-icons">
  <div class="d-flex justify-content-between align-items-center flex-wrap">
    <div class="top-icons-social">
      <a href="#" class="primary-color mr-3" aria-label="Facebook">
        <i class="fa fa-facebook fa-lg" aria-hidden="true"></i>
      </a>

      <a href="#" class="primary-color mr-3" aria-label="Twitter">
        <i class="fa fa-twitter fa-lg" aria-hidden="true"></i>
      </a>

      <a href="#" class="primary-color" aria-label="Instagram">
        <i class="fa fa-instagram fa-lg" aria-hidden="true"></i>
      </a>
    </div>

    <div class="top-icons-contact primary-color">
      <span>1203 Collins Ave, Miami Beach, FL 33139</span>
    </div>
  </div>
</div>

<!-- Deep End navbar: animated hamburger toggler + Bootstrap collapse.
     Lives in the shared layout so it appears on every page; the hero
     banner below is homepage-only content and lives in home.blade.php. -->
<nav class="navbar navbar-expand-lg">
  <a href="/" class="navbar-brand text-uppercase">
    The Deep End
</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#myNavbar" aria-controls="myNavbar" aria-expanded="false" aria-label="Toggle navigation">
    <div class="toggler-btn">
      <div class="bar bar1"></div>
      <div class="bar bar2"></div>
      <div class="bar bar3"></div>
    </div>
  </button>
  <div class="collapse navbar-collapse" id="myNavbar">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item"><a href="/menu" class="nav-link text-capitalize">food</a></li>
      <li class="nav-item"><a href="/about" class="nav-link text-capitalize">about us</a></li>
      <li class="nav-item"><a href="/reservations" class="nav-link text-capitalize">reservations</a></li>
      <li class="nav-item"><a href="/offers" class="nav-link text-capitalize">offers</a></li>
      <li class="nav-item"><a href="/contact" class="nav-link text-capitalize">contact</a></li>
    </ul>
  </div>
</nav>
<!-- End Deep End navbar -->


         @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif
            @yield('content')
        </section>
        </section>
    </section>
    <script>
document.addEventListener('DOMContentLoaded', function () {

    // ======================================================
    // Menu Category Slider
    //
    // Runs only when all slider elements exist. This prevents
    // the slider from stopping unrelated site-wide scripts.
    // ======================================================

    const slider = document.querySelector('.food-slider');
    const slidingSystem = document.querySelector('.sliding-system');
    const slides = document.querySelectorAll('.sliding-system .slide');
    const leftButton = document.querySelector('.left-btn');
    const rightButton = document.querySelector('.right-btn');

    if (
        slider &&
        slidingSystem &&
        slides.length &&
        leftButton &&
        rightButton
    ) {
        let currentOffset = 0;

        slidingSystem.style.transition = 'transform 0.4s ease';

        function getSlideDistance() {
            return slides[0].getBoundingClientRect().width;
        }

        function getMaximumOffset() {
            return Math.max(
                0,
                slidingSystem.scrollWidth - slider.clientWidth
            );
        }

        function updateSlider() {
            slidingSystem.style.transform =
                `translateX(-${currentOffset}px)`;
        }

        rightButton.addEventListener('click', function () {
            const slideDistance = getSlideDistance();
            const maximumOffset = getMaximumOffset();

            currentOffset = Math.min(
                currentOffset + slideDistance,
                maximumOffset
            );

            updateSlider();
        });

        leftButton.addEventListener('click', function () {
            const slideDistance = getSlideDistance();

            currentOffset = Math.max(
                currentOffset - slideDistance,
                0
            );

            updateSlider();
        });

        window.addEventListener('resize', function () {
            currentOffset = Math.min(
                currentOffset,
                getMaximumOffset()
            );

            updateSlider();
        });
    }

    // ======================================================
    // Mobile Navbar Toggler
    // Animates the hamburger icon when the menu is opened.
    // ======================================================

    const navToggler = document.querySelector('.navbar-toggler');

    if (navToggler) {
        navToggler.addEventListener('click', function () {
            navToggler.classList.toggle('change');
        });
    }

    // ======================================================
    // Back-To-Top Button
    //
    // Appears after the visitor scrolls down and smoothly
    // returns the page to the top when clicked.
    // ======================================================

    const backToTopButton = document.querySelector('#back-to-top');

    if (backToTopButton) {
        function toggleBackToTopButton() {
            backToTopButton.classList.toggle(
                'show',
                window.scrollY > 300
            );
        }

        window.addEventListener('scroll', toggleBackToTopButton);

        backToTopButton.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        toggleBackToTopButton();
    }
});
</script>

<!-- jQuery from The Deep End; required by the ripple plugin -->
<script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>

<!-- The Deep End ripple plugin; must load after jQuery -->
<script src="{{ asset('js/jquery.ripples-min.js') }}"></script>

<!-- Laravel compiled JavaScript -->
<script src="{{ asset('js/app.js') }}"></script>

<script>
    $(document).ready(function () {
        if ($('#header').length && typeof $.fn.ripples === 'function') {
            $('#header').ripples({
                resolution: 256,
                dropRadius: 20,
                perturbance: 0.04
            });

            
        } else {
            console.error('Ripple failed: #header, jQuery, or the ripple plugin is missing.');
        }
    });
</script>
    {{--
        Back-To-Top Button

        Appears after the visitor scrolls down the page and returns
        them smoothly to the top when clicked.
    --}}
    <button
        type="button"
        id="back-to-top"
        class="back-to-top"
        aria-label="Return to the top of the page"
    >
        <i class="fa fa-arrow-up" aria-hidden="true"></i>
    </button>
    @include('includes.footer')
    </body>
</html>
