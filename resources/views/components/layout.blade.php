<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'My Website' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Teko:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Icon Libraries -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Third-party CSS -->
    <link href="{{ asset('frontend/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Custom CSS (keep this last) -->
    <link rel="stylesheet" href = "{{ asset('frontend/css/style.css') }}">
</head>
<body>
    <!-- Topbar and Header -->
     <div class="container-fluid farm-topbar p-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center py-3 me-3">
                    <a class="farm-topbar-link px-2" href="tel:+0123456789"><i class="fa fa-phone-alt farm-topbar-icon me-2"></i>+012 345 6789</a>
                    <a class="farm-topbar-link px-2" href="mailto:info@example.com"><i class="fa fa-envelope-open farm-topbar-icon me-2"></i>info@example.com</a>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center py-3 me-2">
                    <a class="farm-topbar-link farm-topbar-legal px-2" href="">Terms</a>
                    <a class="farm-topbar-link farm-topbar-legal px-2" href="">Privacy</a>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn btn-sm-square farm-social-link me-1" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-sm-square farm-social-link me-1" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-sm-square farm-social-link me-1" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-sm-square farm-social-link me-0" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg farm-navbar sticky-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <a href="{{ url('/') }}" class="navbar-brand ms-4 ms-lg-0" aria-label="Root &amp; Harvest home">
            <span class="farm-brand-mark"><img src="{{ asset('frontend/img/root-and-harvest-mark.svg') }}" alt="" aria-hidden="true"></span>
            <span class="farm-brand-name">Root &amp; Harvest</span>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/')?'active':'' }}" 
                    aria-current="{{ request()->is('/')? 'page':'false' }}">Home</a>
                <a href="{{ url('/about') }}" class="nav-item nav-link {{ request()->is('about')?'active':'' }}">About</a>
                <a href="{{ url('/product') }}" class="nav-item nav-link {{ request()->is('product')?'active':'' }}">Product</a>
                <a href="{{ url('/contact') }}" class="nav-item nav-link {{ request()->is('contact')?'active':'' }}">Contact</a>
            </div>
            <a href="{{ url('/product') }}" class="btn farm-nav-cta py-2 px-4 d-none d-lg-flex align-items-center" style="background-color: #4000ff;">Explore products <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    </nav>


    <main>
        {{ $slot }}
    </main>

    <!--  Footer -->
    <!-- Footer Start -->
    <footer class="container-fluid farm-footer footer mt-5 pt-5 px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <a href="{{ url('/') }}" class="farm-footer-brand mb-3" aria-label="Root &amp; Harvest home">
                        <span class="farm-brand-mark"><img src="{{ asset('frontend/img/root-and-harvest-mark.svg') }}" alt="" aria-hidden="true"></span>
                        <span>Root &amp; Harvest</span>
                    </a>
                    <p class="farm-footer-copy mb-4">Rooted in nature, celebrating fresh harvests, and bringing people closer to the food they share.</p>
                    <p class="farm-footer-note mb-0"><i class="fas fa-sun me-2" aria-hidden="true"></i>Growing with care, season by season.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h3 class="mb-4">Explore</h3>
                    <a class="farm-footer-link" href="{{ url('/') }}">Home</a>
                    <a class="farm-footer-link" href="{{ url('/about') }}">Our Story</a>
                    <a class="farm-footer-link" href="{{ url('/product') }}">Products</a>
                    <a class="farm-footer-link" href="{{ url('/contact') }}">Contact</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h3 class="mb-4">Rooted in good values</h3>
                    <p class="farm-footer-value mb-3"><i class="fas fa-seedling" aria-hidden="true"></i>Soil-first growing</p>
                    <p class="farm-footer-value mb-3"><i class="fas fa-leaf" aria-hidden="true"></i>Fresh from the field</p>
                    <p class="farm-footer-value mb-0"><i class="fas fa-handshake" aria-hidden="true"></i>Rooted in community</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h3 class="mb-4">Let's connect</h3>
                    <p class="farm-footer-connect mb-4">Want to learn more about Root &amp; Harvest? We would love to hear from you.</p>
                    <a class="btn farm-footer-cta py-2 px-4" href="{{ url('/contact') }}">Get in touch <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright farm-footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="{{ url('/') }}">Root &amp; Harvest</a>. All rights reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        Designed by <a href="https://htmlcodex.com">HTML Codex</a>
                        <br> Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('frontend/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>


    <script src="{{ asset('frontend/js/main.js') }}"></script>

</body>
</html>