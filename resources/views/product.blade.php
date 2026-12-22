<x-layout title="Product Page"> 


    <!-- Page Header Start -->
    <header class="container-fluid page-header product-page-header py-5 mb-5 wow fadeIn" 
            data-wow-delay="0.1s" 
            style="background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), url('{{ asset('frontend/img/carousel-image-3.jpg') }}') center center / cover no-repeat;">
        <div class="container py-5">
            <div class="product-header-content">
                <span class="product-eyebrow">Rooted in the season</span>
                <h1 class="display-1 text-white animated slideInDown">From our fields,<br>with care.</h1>
                <p class="product-header-copy">A closer look at the colors, flavors, and good things that grow from the earth.</p>
                <div class="product-header-actions">
                    <a class="btn product-hero-button py-3 px-4" href="#product-catalog">Explore the harvest <i class="fas fa-arrow-down ms-2" aria-hidden="true"></i></a>
                    <a class="product-hero-link" href="{{ url('/contact') }}">Talk with us <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                </div>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb text-uppercase mb-0">
                        <li class="breadcrumb-item"><a class="text-white" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
        </div>
    </header>
    <!-- Page Header End -->


    <main>
        <section class="container-xxl product-intro py-5" aria-labelledby="product-intro-title">
            <div class="container">
                <div class="row align-items-end g-4 mb-5">
                    <div class="col-lg-7">
                        <span class="product-eyebrow product-eyebrow-dark">A little closer to the source</span>
                        <h2 class="display-5 mb-0" id="product-intro-title">Good food begins with good ground.</h2>
                    </div>
                    <div class="col-lg-5">
                        <p class="product-intro-copy mb-0">Every harvest has its own character. Explore the produce that inspires us, and get in touch to learn more about what is growing through the seasons.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4">
                        <article class="product-highlight h-100">
                            <span class="product-highlight-icon"><i class="fas fa-seedling" aria-hidden="true"></i></span>
                            <div>
                                <h3>Grown with intention</h3>
                                <p class="mb-0">A thoughtful approach to the land, from the first planting to the final picking.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="product-highlight h-100">
                            <span class="product-highlight-icon"><i class="fas fa-sun" aria-hidden="true"></i></span>
                            <div>
                                <h3>Led by the seasons</h3>
                                <p class="mb-0">The fields set the rhythm, bringing a fresh story to the table as the year unfolds.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <article class="product-highlight h-100">
                            <span class="product-highlight-icon"><i class="fas fa-heart" aria-hidden="true"></i></span>
                            <div>
                                <h3>Made for sharing</h3>
                                <p class="mb-0">Simple, vibrant ingredients that bring people together around good food.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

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
                                <img src="{{ asset('frontend/img/product-vegetables.jpg') }}" alt="Sun-ripened tomatoes growing on the vine">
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
                                <img src="{{ asset('frontend/img/product-fruits.jpg') }}" alt="A grower gathering ripe strawberries in a field">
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
                                <img src="{{ asset('frontend/img/product-greens-herbs.jpg') }}" alt="A grower tending rows of green plants in the field">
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
                                <img src="{{ asset('frontend/img/product-grains-pulses.jpg') }}" alt="Fresh blueberries with a natural bloom">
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
                                <img src="{{ asset('frontend/img/product-seeds-seedlings.jpg') }}" alt="Yellow fruit ripening on branches in an orchard">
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
                                <img src="{{ asset('frontend/img/product-seasonal-harvest.jpg') }}" alt="Fresh strawberries gathered in harvest crates">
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

        <section class="container-xxl product-spotlight py-5" aria-labelledby="product-spotlight-title">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="product-spotlight-image">
                            <img src="{{ asset('frontend/img/product-fruits.jpg') }}" alt="A grower picking strawberries among green field rows">
                            <span class="product-spotlight-stamp"><i class="fas fa-leaf" aria-hidden="true"></i><span>Season<br>by season</span></span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <span class="product-eyebrow product-eyebrow-dark">Seasonal spotlight</span>
                        <h2 class="display-5 mb-3" id="product-spotlight-title">Every harvest has its moment.</h2>
                        <p class="product-spotlight-copy mb-4">We celebrate produce when it is at its best—grown with care, gathered thoughtfully, and enjoyed close to the season. Ask us what is inspiring us in the fields right now.</p>
                        <a class="btn product-contact-button py-3 px-4" href="{{ url('/contact') }}">Let us talk harvest <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-fluid product-contact-band py-5">
            <div class="container py-4 text-center">
                <span class="product-eyebrow">Rooted in good things</span>
                <h2 class="display-5 text-white mb-3">Curious about what grows here?</h2>
                <p class="product-contact-copy mx-auto mb-4">We'd love to share more about our approach and the harvests that inspire us.</p>
                <a class="btn product-contact-button product-contact-button-light py-3 px-4" href="{{ url('/contact') }}">Get in touch <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
            </div>
        </section>

    </main>
</x-layout>