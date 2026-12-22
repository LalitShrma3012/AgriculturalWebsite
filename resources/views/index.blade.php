<x-layout title="Home Page">

    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative" data-dot="<img src='{{ asset('frontend/img/carousel-image-1-320.webp') }}' alt=''>">
                <img class="img-fluid" src="{{ asset('frontend/img/carousel-image-1-1920.webp') }}" srcset="{{ asset('frontend/img/carousel-image-1-960.webp') }} 960w, {{ asset('frontend/img/carousel-image-1-1920.webp') }} 1920w, {{ asset('frontend/img/carousel-image-1-2560.webp') }} 2560w" sizes="100vw" width="1920" height="1080" fetchpriority="high" loading="eager" alt="">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-1 text-white animated slideInDown">“Nurture the earth, and it will nourish us.”</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-3">Rooted in nature, grown with care, and harvested fresh for your table.</p>
                                <a href="{{ url('/product') }}" class="btn btn-primary py-3 px-5 animated slideInLeft">Explore Products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative" data-dot="<img src='{{ asset('frontend/img/carousel-image-2-320.webp') }}' alt=''>">
                <img class="img-fluid" src="{{ asset('frontend/img/carousel-image-2-1920.webp') }}" srcset="{{ asset('frontend/img/carousel-image-2-960.webp') }} 960w, {{ asset('frontend/img/carousel-image-2-1920.webp') }} 1920w, {{ asset('frontend/img/carousel-image-2-2560.webp') }} 2560w" sizes="100vw" width="1920" height="1281" loading="lazy" decoding="async" alt="">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-1 text-white animated slideInDown">“Nurture the earth, and it will nourish us.”</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-3">Rooted in nature, grown with care, and harvested fresh for your table.</p>
                                <a href="{{ url('/product') }}"  class="btn btn-primary py-3 px-5 animated slideInLeft">Explore Products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative" data-dot="<img src='{{ asset('frontend/img/carousel-image-3-320.webp') }}' alt=''>">
                <img class="img-fluid" src="{{ asset('frontend/img/carousel-image-3-1920.webp') }}" srcset="{{ asset('frontend/img/carousel-image-3-960.webp') }} 960w, {{ asset('frontend/img/carousel-image-3-1920.webp') }} 1920w, {{ asset('frontend/img/carousel-image-3-2560.webp') }} 2560w" sizes="100vw" width="1920" height="1282" loading="lazy" decoding="async" alt="">
                <div class="owl-carousel-inner">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-1 text-white animated slideInDown">“Nurture the earth, and it will nourish us.”</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-3">Rooted in nature, grown with care, and harvested fresh for your table.</p>
                                <a href="{{ url('/product') }}" class="btn btn-primary py-3 px-5 animated slideInLeft">Explore Products</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Facts Start -->
    <section class="farm-facts py-5" aria-labelledby="farm-facts-title">
        <div class="container py-3 py-lg-4">
            <div class="farm-facts-heading text-center mx-auto mb-5">
                <p class="farm-facts-eyebrow mb-2">Our roots</p>
                <h2 class="display-5 mb-3" id="farm-facts-title">Good food starts with good ground</h2>
                <p class="mb-0">Every harvest begins with care for the land, the crop, and the community.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <article class="farm-fact-card farm-fact-card--soil h-100 p-4 p-lg-5 text-center">
                        <div class="farm-fact-icon mb-4" aria-hidden="true">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3 class="mb-3">Soil-first growing</h3>
                        <p class="mb-0">Healthy soil is the foundation of resilient farms and nourishing harvests.</p>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <article class="farm-fact-card farm-fact-card--harvest h-100 p-4 p-lg-5 text-center">
                        <div class="farm-fact-icon mb-4" aria-hidden="true">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3 class="mb-3">Fresh from the field</h3>
                        <p class="mb-0">Picked with care and brought to your table at its natural best.</p>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <article class="farm-fact-card farm-fact-card--community h-100 p-4 p-lg-5 text-center">
                        <div class="farm-fact-icon mb-4" aria-hidden="true">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="mb-3">Rooted in community</h3>
                        <p class="mb-0">Good food grows stronger when the people behind it grow together.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- Facts End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-2.jpg') }}" loading="eager" decoding="async" alt="Hands holding rich, freshly prepared soil">
                        <img class="img-fluid" src="{{ asset('frontend/img/about-1.jpg') }}" loading="eager" decoding="async" alt="Water nourishing green crops in a field">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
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
                    <a class="btn btn-primary py-3 px-5" href="{{ url('/product') }}" style="background-color:blue;">Explore Our Products</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Product Catalog Start -->
    <section class="container-xxl product-catalog py-5" id="product-catalog" aria-labelledby="product-catalog-title">
        <div class="container">
            <div class="product-section-heading row align-items-end g-4 mb-5">
                <div class="col-lg-7">
                    <span class="product-eyebrow product-eyebrow-dark">A taste of the harvest</span>
                    <h2 class="display-5 mb-0" id="product-catalog-title">A harvest in six colors.</h2>
                </div>
                <div class="col-lg-5">
                    <p class="mb-0">Explore the produce that inspires us, from field-grown favorites to seasonal fruit. Every crop has a story worth sharing.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-vegetables.jpg') }}" loading="eager" decoding="async" alt="Sun-ripened tomatoes growing on the vine">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">From the garden</span>
                            <h3>Vine &amp; garden vegetables</h3>
                            <p>Colorful, versatile produce for bright salads, slow-cooked sauces, and everyday meals.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-fruits.jpg') }}" loading="eager" decoding="async" alt="A grower gathering ripe strawberries in a field">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">Picked with care</span>
                            <h3>Field-grown fruits</h3>
                            <p>Fruit at its most inviting: bright in color, full of flavor, and lovely on its own.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-greens-herbs.jpg') }}" loading="eager" decoding="async" alt="A grower tending rows of green plants in the field">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">Fresh from the field</span>
                            <h3>Field-grown produce</h3>
                            <p>Thoughtful growing and hands-on care shape every crop from the field to the table.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-grains-pulses.jpg') }}" loading="eager" decoding="async" alt="Fresh blueberries with a natural bloom">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">Small &amp; vibrant</span>
                            <h3>Berries &amp; small fruit</h3>
                            <p>Little bursts of color that are just as lovely in a breakfast bowl as by the handful.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-seeds-seedlings.jpg') }}" loading="eager" decoding="async" alt="Yellow fruit ripening on branches in an orchard">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">A little sunshine</span>
                            <h3>Orchard fruits</h3>
                            <p>Orchard-grown fruit brings a sunny, naturally sweet note to snacks and shared meals.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4 col-md-6">
                    <article class="product-card h-100">
                        <div class="product-card-image">
                            <img src="{{ asset('frontend/img/product-seasonal-harvest.jpg') }}" loading="eager" decoding="async" alt="Fresh strawberries gathered in harvest crates">
                        </div>
                        <div class="product-card-body">
                            <span class="product-card-label">Here for a season</span>
                            <h3>Seasonal picks</h3>
                            <p>What's ready changes with the year. Follow the season for its freshest inspiration.</p>
                            <a class="product-card-link" href="{{ url('/contact') }}">Ask us about the harvest <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Catalog End -->


    <!-- Hands Behind the Harvest Start -->
    <section class="container-xxl harvest-team harvest-team-home py-5" aria-labelledby="home-harvest-team-title">
        <div class="container">
            <header class="harvest-team-heading row align-items-end g-4 mb-5">
                <div class="col-lg-7">
                    <span class="harvest-team-kicker"><i class="fas fa-leaf" aria-hidden="true"></i> People &amp; purpose</span>
                    <h2 class="display-5 mb-0" id="home-harvest-team-title">The hands behind every harvest.</h2>
                </div>
                <div class="col-lg-5">
                    <p class="mb-0">From tending the ground to sharing its abundance, every harvest is a journey shaped by care.</p>
                </div>
            </header>
            <ol class="harvest-journey">
                <li class="harvest-journey-item">
                    <span class="harvest-path-node" aria-hidden="true"><i class="fas fa-seedling"></i></span>
                    <article class="harvest-team-card">
                        <div class="harvest-team-image"><img src="{{ asset('frontend/img/team-1.jpg') }}" loading="eager" decoding="async" alt=""></div>
                        <div class="harvest-team-card-body">
                            <span class="harvest-stage">Nurture the soil</span>
                            <h3>Farm Steward</h3>
                            <p>Healthy ground gives each growing season its strongest beginning.</p>
                        </div>
                    </article>
                </li>
                <li class="harvest-journey-item">
                    <span class="harvest-path-node" aria-hidden="true"><i class="fas fa-leaf"></i></span>
                    <article class="harvest-team-card">
                        <div class="harvest-team-image"><img src="{{ asset('frontend/img/team-2.jpg') }}" loading="eager" decoding="async" alt=""></div>
                        <div class="harvest-team-card-body">
                            <span class="harvest-stage">Guide the growth</span>
                            <h3>Crop Grower</h3>
                            <p>Each crop follows its own rhythm, guided by the changing season.</p>
                        </div>
                    </article>
                </li>
                <li class="harvest-journey-item">
                    <span class="harvest-path-node" aria-hidden="true"><i class="fas fa-sun"></i></span>
                    <article class="harvest-team-card">
                        <div class="harvest-team-image"><img src="{{ asset('frontend/img/team-3.jpg') }}" loading="eager" decoding="async" alt=""></div>
                        <div class="harvest-team-card-body">
                            <span class="harvest-stage">Gather with care</span>
                            <h3>Harvest Lead</h3>
                            <p>Good timing and a gentle touch carry care from field to harvest.</p>
                        </div>
                    </article>
                </li>
                <li class="harvest-journey-item">
                    <span class="harvest-path-node" aria-hidden="true"><i class="fas fa-heart"></i></span>
                    <article class="harvest-team-card">
                        <div class="harvest-team-image"><img src="{{ asset('frontend/img/team-4.jpg') }}" loading="eager" decoding="async" alt=""></div>
                        <div class="harvest-team-card-body">
                            <span class="harvest-stage">Share the good</span>
                            <h3>Community Connector</h3>
                            <p>Food brings people closer to the land and to one another.</p>
                        </div>
                    </article>
                </li>
            </ol>
            <div class="harvest-team-home-link">
                <span>Every good harvest starts with people who care.</span>
                <a href="{{ url('/about') }}">Follow the journey <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
    <!-- Hands Behind the Harvest End -->


    <!-- Appointment Start -->
    <section class="container-xxl appointment-section py-5" aria-labelledby="appointment-title">
        <div class="container">
            <div class="row g-0 appointment-layout">
                <div class="col-lg-5 appointment-story wow fadeInUp" data-wow-delay="0.1s">
                    <span class="appointment-kicker"><i class="fas fa-seedling" aria-hidden="true"></i> A fresh conversation</span>
                    <h2 id="appointment-title">Let’s plan something good together.</h2>
                    <p class="appointment-story-copy">Looking for seasonal produce, planning a farm visit, or hoping to work with us? Tell us a little about it and we’ll be in touch.</p>
                    <div class="appointment-contact-list">
                        <div class="appointment-contact">
                            <span class="appointment-contact-icon"><i class="fas fa-phone-alt" aria-hidden="true"></i></span>
                            <div>
                                <span>Call our team</span>
                                <strong>+012 345 6789</strong>
                            </div>
                        </div>
                        <div class="appointment-contact">
                            <span class="appointment-contact-icon"><i class="fas fa-envelope-open-text" aria-hidden="true"></i></span>
                            <div>
                                <span>Write to us</span>
                                <strong>info@example.com</strong>
                            </div>
                        </div>
                    </div>
                    <p class="appointment-note"><i class="fas fa-leaf" aria-hidden="true"></i> Grown with care. Shared with purpose.</p>
                </div>
                <div class="col-lg-7 appointment-form-panel wow fadeInUp" data-wow-delay="0.3s">
                    <div class="appointment-form-heading">
                        <span>Your next step</span>
                        <h3>Tell us what you have in mind</h3>
                        <p>Share a few details so we can make this conversation useful.</p>
                    </div>
                    <div class="row g-3 appointment-form-grid">
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-name">Your name</label>
                            <input id="appointment-name" type="text" class="form-control appointment-control" placeholder="e.g. Alex Green">
                        </div>
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-email">Email address</label>
                            <input id="appointment-email" type="email" class="form-control appointment-control" placeholder="you@example.com">
                        </div>
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-phone">Phone number</label>
                            <input id="appointment-phone" type="tel" class="form-control appointment-control" placeholder="Your best contact number">
                        </div>
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-interest">I’m interested in</label>
                            <select id="appointment-interest" class="form-select appointment-control">
                                <option value="" selected disabled>Choose an option</option>
                                <option value="seasonal-produce">Seasonal produce</option>
                                <option value="farm-visit">A farm visit</option>
                                <option value="partnership">Wholesale or partnership</option>
                                <option value="other">Something else</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-date-input">Preferred date</label>
                            <div class="date" id="date" data-target-input="nearest">
                                <input id="appointment-date-input" type="text" class="form-control appointment-control datetimepicker-input" placeholder="Choose a date" data-target="#date" data-toggle="datetimepicker">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 appointment-field">
                            <label for="appointment-time-input">Preferred time</label>
                            <div class="time" id="time" data-target-input="nearest">
                                <input id="appointment-time-input" type="text" class="form-control appointment-control datetimepicker-input" placeholder="Choose a time" data-target="#time" data-toggle="datetimepicker">
                            </div>
                        </div>
                        <div class="col-12 appointment-field">
                            <label for="appointment-message">Anything else we should know?</label>
                            <textarea id="appointment-message" class="form-control appointment-control appointment-message" rows="4" placeholder="Tell us a little more..."></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn appointment-submit w-100 py-3" type="submit">Book Appointment <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Appointment End -->


    <!-- Testimonial Start -->
    <section class="container-xxl testimonial-section py-5" aria-labelledby="testimonial-title">
        <div class="container">
            <div class="testimonial-heading text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s">
                <h4 class="section-title testimonial-kicker">Testimonial</h4>
                <h1 class="display-5 mb-4" id="testimonial-title">Thousands Of Customers Who Trust Us And Our Services</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="testimonial-item text-center" data-dot="<img class='img-fluid' src='{{ asset('frontend/img/testimonial-1.jpg') }}' alt=''>">
                    <p class="fs-5">Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea clita.</p>
                    <h3>Client Name</h3>
                    <span class="text-primary">Profession</span>
                </div>
                <div class="testimonial-item text-center" data-dot="<img class='img-fluid' src= '{{ asset('frontend/img/testimonial-2.jpg') }}'  alt=''>">
                    <p class="fs-5">Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea clita.</p>
                    <h3>Client Name</h3>
                    <span class="text-primary">Profession</span>
                </div>
                <div class="testimonial-item text-center" data-dot="<img class='img-fluid' src='{{ asset('frontend/img/testimonial-3.jpg') }}' alt='something went wrong, unable to load'>">
                    <p class="fs-5">Clita clita tempor justo dolor ipsum amet kasd amet duo justo duo duo labore sed sed. Magna ut diam sit et amet stet eos sed clita erat magna elitr erat sit sit erat at rebum justo sea clita.</p>
                    <h3>Client Name</h3>
                    <span class="text-primary">Profession</span>
                </div>
            </div>      
        </div>
    </section>
    <!-- Testimonial End -->

</x-layout>
    
