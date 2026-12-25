<x-layout title="Contact page">



    <!-- Page Header Start -->
    <header class="container-fluid page-header contact-page-header py-5 mb-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="contact-hero-content">
                <span class="contact-hero-kicker"><i class="fas fa-seedling" aria-hidden="true"></i> Field notes
                    welcome</span>
                <h1 class="display-1 text-white animated slideInDown">Let’s grow a connection.</h1>
                <p class="contact-hero-copy">Questions about what’s in season, a visit to the farm, or growing together?
                    We’re all ears.</p>
                <a class="contact-hero-cta" href="#contact-note">Leave us a note <i class="fas fa-arrow-down"
                        aria-hidden="true"></i></a>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb text-uppercase mb-0">
                        <li class="breadcrumb-item"><a class="text-white" href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item text-primary active" aria-current="page">Contact</li>
                    </ol>
                </nav>
            </div>
            <div class="contact-hero-seal" aria-hidden="true">
                <i class="fas fa-leaf"></i>
                <span>Rooted<br>in good things</span>
            </div>
        </div>
    </header>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <main class="container-xxl contact-experience py-5">
        <div class="container">
            <header class="contact-section-heading text-center mx-auto mb-5">
                <span class="contact-eyebrow"><i class="fas fa-sun" aria-hidden="true"></i> Choose your path</span>
                <h2>Every good thing starts with a hello.</h2>
                <p>Whatever brings you here, there’s a good place to begin.</p>
            </header>
            <div class="row g-4 contact-paths">
                <div class="col-lg-4">
                    <a class="contact-path-card contact-path-harvest" href="#contact-note">
                        <span class="contact-path-top"><span>01 / THE HARVEST</span><i class="fas fa-carrot"
                                aria-hidden="true"></i></span>
                        <h3>Find your next favorite</h3>
                        <p>Ask what’s fresh, what’s coming into season, or where to find it.</p>
                        <span class="contact-path-link">Ask about produce <i class="fas fa-arrow-right"
                                aria-hidden="true"></i></span>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a class="contact-path-card contact-path-visit" href="#contact-note">
                        <span class="contact-path-top"><span>02 / THE FIELD</span><i class="fas fa-map-signs"
                                aria-hidden="true"></i></span>
                        <h3>Come a little closer</h3>
                        <p>Interested in a farm visit or learning more about how we grow?</p>
                        <span class="contact-path-link">Plan a visit <i class="fas fa-arrow-right"
                                aria-hidden="true"></i></span>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a class="contact-path-card contact-path-grow" href="#contact-note">
                        <span class="contact-path-top"><span>03 / GROW TOGETHER</span><i class="fas fa-handshake"
                                aria-hidden="true"></i></span>
                        <h3>Let’s grow something</h3>
                        <p>Have an idea for a local partnership, wholesale, or community project?</p>
                        <span class="contact-path-link">Start a conversation <i class="fas fa-arrow-right"
                                aria-hidden="true"></i></span>
                    </a>
                </div>
            </div>

            <section class="contact-note-layout row g-0 mt-5" id="contact-note" aria-labelledby="contact-form-title">
                <aside class="col-lg-5 contact-note-aside">
                    <span class="contact-note-kicker"><i class="fas fa-leaf" aria-hidden="true"></i> A note to the
                        farm</span>
                    <h2>Tell us what’s on your mind.</h2>
                    <p>Choose a topic and leave us a few details. We’ll know where to start.</p>
                    <div class="contact-note-steps">
                        <div><span>01</span>
                            <p>Share what brings you here</p>
                        </div>
                        <div><span>02</span>
                            <p>Give us a little context</p>
                        </div>
                        <div><span>03</span>
                            <p>We’ll take it from there</p>
                        </div>
                    </div>
                    <p class="contact-form-status">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        Your message will be securely recorded and our team will get back to you.
                    </p>
                </aside>
                <div class="col-lg-7 contact-form-paper">
                    <div class="contact-form-heading">
                        <span class="contact-form-label">Your field note</span>
                        <h2 id="contact-form-title">Write to us</h2>
                        <p>A few details help us send your question in the right direction.</p>
                    </div>


                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">

                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}

                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>

                        </div>
                    @endif

                    <form class="contact-form" action="{{ route('enquiry.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            {{-- Name --}}
                            <div class="col-md-6">
                                <label class="contact-field-label" for="contact-name">Your name*</label>
                                <input type="text" class="form-control contact-field" id="contact-name" name="name"
                                    value="{{ old('name') }}" placeholder="How should we address you?" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="contact-field-label" for="contact-email">Email address*</label>
                                <input type="email" class="form-control contact-field" id="contact-email" name="email"
                                    value="{{ old('email') }}" placeholder="you@example.com" required>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="col-12">
                                <label class="contact-field-label" for="contact-phone">Phone number*</label>
                                <input type="tel" class="form-control contact-field" id="contact-phone" name="phone"
                                    value="{{ old('phone') }}" placeholder="Your contact number" required>
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Subject / Topic --}}
                            <div class="col-12">
                                <label class="contact-field-label" for="contact-topic">
                                    What brings you our way?*
                                </label>

                                <select class="form-select contact-field" id="contact-topic" name="subject" required>
                                    <option value="" disabled {{ old('subject') ? '' : 'selected' }}>
                                        Choose a subject
                                    </option>

                                    <option value="Seasonal produce" {{ old('subject') == 'Seasonal produce' ? 'selected' : '' }}>
                                        Seasonal produce
                                    </option>

                                    <option value="A farm visit" {{ old('subject') == 'A farm visit' ? 'selected' : '' }}>
                                        A farm visit
                                    </option>

                                    <option value="Wholesale or partnership" {{ old('subject') == 'Wholesale or partnership' ? 'selected' : '' }}>
                                        Wholesale or partnership
                                    </option>

                                    <option value="Something else" {{ old('subject') == 'Something else' ? 'selected' : '' }}>
                                        Something else
                                    </option>
                                </select>

                                @error('subject')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Message --}}
                            <div class="col-12">
                                <label class="contact-field-label" for="contact-message">Your message*</label>

                                <textarea class="form-control contact-field contact-message" id="contact-message"
                                    name="message" rows="5" placeholder="Tell us a little more..."
                                    required>{{ old('message') }}</textarea>

                                @error('message')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="col-12">
                                <button class="btn contact-send-button w-100 py-3" type="submit">
                                    Send Enquiry
                                    <i class="fas fa-paper-plane ms-2" aria-hidden="true"></i>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
    <!-- Contact End -->


</x-layout>