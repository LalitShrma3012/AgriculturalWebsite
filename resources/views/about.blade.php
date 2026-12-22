<x-layout title="About Us">

    <!-- Page Header Start -->
    <div class="container-fluid page-header about-page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="about-header-content">
                <p class="about-header-kicker mb-3">A little about our roots</p>
                <h1 class="display-1 text-white animated slideInDown">Rooted in care. Growing with purpose.</h1>
                <p class="about-header-intro mb-4">The people, practices, and passion behind Root &amp; Harvest.</p>
            </div>
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb text-uppercase mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img mx-auto align-self-center" style="max-width: 420px; height: 400px; min-height: 0;">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-2.jpg') }}" alt="Hands holding rich, freshly prepared soil">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-1.jpg') }}" alt="Water nourishing green crops in a field">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <h4 class="section-title">Who We Are</h4>
                    <h1 class="display-5 mb-4">A closer connection to the food we grow.</h1>
                    <p>At Root &amp; Harvest, we believe good food begins long before it reaches the table. It starts with healthy soil, changing seasons, and the hands that nurture each crop.</p>
                    <p class="mb-4">Our story is about bringing people closer to where their food comes from—celebrating thoughtful growing, fresh harvests, and the communities that help them flourish. With every season, we hope to make that connection a little more meaningful.</p>
                    <div class="d-flex align-items-center mb-5">
                        <div class="d-flex flex-shrink-0 align-items-center justify-content-center border border-5 border-primary" style="width: 120px; height: 120px;">
                            <i class="fas fa-seedling text-primary fs-1" aria-hidden="true"></i>
                        </div>
                        <div class="ps-4">
                            <h3>Rooted in nature</h3>
                            <p class="mb-0">Growing with purpose</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5" href="{{ url('/product') }}">Explore Our Products</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Feature Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h4 class="section-title">What Guides Us</h4>
                    <h1 class="display-5 mb-4">Growing good food starts with what matters most.</h1>
                    <p class="mb-4">At Root &amp; Harvest, we believe every nourishing harvest begins with care—for the soil, the seasons, and the people who bring food to the table.</p>
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-seedling text-primary fs-3 flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <div class="ms-4">
                                    <h3>Care for the soil</h3>
                                    <p class="mb-0">Healthy ground is where thriving crops begin. We celebrate thoughtful growing that respects the land and its rhythms.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-leaf text-primary fs-3 flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <div class="ms-4">
                                    <h3>Harvest at nature's pace</h3>
                                    <p class="mb-0">Seasonal growing keeps us connected to the cycle of the land and the natural goodness of fresh produce.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-handshake text-primary fs-3 flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <div class="ms-4">
                                    <h3>Rooted in community</h3>
                                    <p class="mb-0">Behind every harvest are growers and neighbors whose knowledge and care help communities flourish.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="feature-img">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-2.jpg') }}" alt="Hands holding rich, freshly prepared soil">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-1.jpg') }}" alt="Water nourishing green crops in a field">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature End -->


    <!-- Field Journal Team Start -->
    <section class="container-xxl harvest-team harvest-team-about py-5" aria-labelledby="about-harvest-team-title">
        <div class="container">
            <header class="harvest-team-heading harvest-team-heading-about text-center mx-auto mb-5">
                <span class="harvest-team-kicker"><i class="fas fa-book-open" aria-hidden="true"></i> A field journal</span>
                <h2 class="display-5 mb-3" id="about-harvest-team-title">Four stages. A shared harvest.</h2>
                <p class="mb-0">The work behind a harvest is a chain of small, considered acts. Each role brings a different kind of care to the journey from soil to table.</p>
            </header>
            <div class="harvest-journal">
                <article class="harvest-journal-entry">
                    <div class="harvest-journal-image"><img src="{{ asset('frontend/img/team-1.jpg') }}" alt="Image of harvesting"></div>
                    <div class="harvest-journal-copy">
                        <span class="harvest-stage">Nurture the soil</span>
                        <h3>Farm Steward</h3>
                        <p class="harvest-focus-label">What this role tends</p>
                        <p>Healthy growing starts below the surface. This role represents the care for soil and field that gives every crop a place to thrive.</p>
                        <p class="harvest-why"><i class="fas fa-seedling" aria-hidden="true"></i><strong>Why it matters:</strong> resilient fields begin with living ground.</p>
                    </div>
                </article>
                <article class="harvest-journal-entry">
                    <div class="harvest-journal-image"><img src="{{ asset('frontend/img/team-2.jpg') }}" alt=""></div>
                    <div class="harvest-journal-copy">
                        <span class="harvest-stage">Guide the growth</span>
                        <h3>Crop Grower</h3>
                        <p class="harvest-focus-label">What this role tends</p>
                        <p>From first shoots through each stage of growth, this role follows the pace of the season and the needs of the crop.</p>
                        <p class="harvest-why"><i class="fas fa-leaf" aria-hidden="true"></i><strong>Why it matters:</strong> thoughtful care helps every plant reach its potential.</p>
                    </div>
                </article>
                <article class="harvest-journal-entry">
                    <div class="harvest-journal-image"><img src="{{ asset('frontend/img/team-3.jpg') }}" alt="Something went wrong, Image can't be serve!"></div>
                    <div class="harvest-journal-copy">
                        <span class="harvest-stage">Gather with care</span>
                        <h3>Harvest Lead</h3>
                        <p class="harvest-focus-label">What this role tends</p>
                        <p>Knowing when and how to gather a crop protects the care that went into growing it.</p>
                        <p class="harvest-why"><i class="fas fa-sun" aria-hidden="true"></i><strong>Why it matters:</strong> gentle, well-timed harvesting honors the work of the season.</p>
                    </div>
                </article>
                <article class="harvest-journal-entry">
                    <div class="harvest-journal-image"><img src="{{ asset('frontend/img/team-4.jpg') }}" alt=""></div>
                    <div class="harvest-journal-copy">
                        <span class="harvest-stage">Share the good</span>
                        <h3>Community Connector</h3>
                        <p class="harvest-focus-label">What this role tends</p>
                        <p>This role connects the work in the field with the people who bring good food to their tables.</p>
                        <p class="harvest-why"><i class="fas fa-heart" aria-hidden="true"></i><strong>Why it matters:</strong> shared food can bring neighbors closer to the land and one another.</p>
                    </div>
                </article>
            </div>
            <div class="harvest-team-about-cta text-center">
                <p class="mb-3">A good harvest is never a solo effort.</p>
                <a class="btn harvest-team-button py-3 px-4" href="{{ url('/contact') }}">Start a conversation <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
    <!-- Field Journal Team End -->
</x-layout>
