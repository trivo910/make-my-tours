<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="description" content="Hire AC and Non-AC buses, Tempo Travellers and Urbania in Mumbai. Plan Mumbai Darshan, group tours, airport transfers or outstation travel with Make My Tours &amp; Travels.">
    <title>Bus &amp; Tempo Traveller Hire in Mumbai | Make My Tours &amp; Travels</title>
    @include('components.open-graph', [
        'socialTitle' => 'Bus & Tempo Traveller Hire in Mumbai | Make My Tours & Travels',
        'socialDescription' => 'Hire AC and Non-AC buses, Tempo Travellers and Urbania in Mumbai. Plan Mumbai Darshan, group tours, airport transfers or outstation travel.',
        'socialImage' => asset('images/Mumbai Waterfront Tour Fleet.webp'),
        'socialImageAlt' => 'Make My Tours & Travels coach at the Mumbai waterfront',
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Heebo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/booking.css') }}">
    @include('components.tagmanager')
    @include('components.googletaging')
    @vite('resources/js/app.js')
</head>
<body>
    <main>
        <section class="hero" id="home">
            @include('components.header')
            <div class="hero-inner container">
                <div class="hero-copy">
                    <h1>Make My Tours &amp; Travels<span class="hero-title-break"> &ndash; Your Trusted Travel Partner Since 2008</span></h1>
                    <p class="hero-description">Make My Tours &amp; Travels offers reliable bus rental and travel services in Mumbai for family outings, corporate trips, weddings, school excursions, sightseeing tours and outstation journeys. Choose from our range of AC buses, Non-AC buses and Tempo Travellers for comfortable group travel across Mumbai and beyond.</p>
                    <div class="hero-actions">
                        <a class="button button-orange" href="#booking">Get Started</a>
                        <a class="play-link" href="#services"><span class="play-icon" aria-hidden="true">→</span> Explore Services</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="booking-section" id="booking" aria-label="Plan your journey">
            <form id="booking-form" class="booking-card" action="{{ route('booking-enquiries.store') }}" method="post" data-booking-form>
                @csrf
                @if (session('booking_success'))
                    <div class="booking-feedback booking-feedback-success" data-booking-success role="status" tabindex="-1">
                        <span class="booking-feedback-icon" aria-hidden="true">✓</span>
                        <div><strong>Enquiry received</strong><p data-booking-success-message>{{ session('booking_success') }}</p></div>
                    </div>
                @else
                    <div class="booking-feedback booking-feedback-success" data-booking-success role="status" tabindex="-1" hidden>
                        <span class="booking-feedback-icon" aria-hidden="true">✓</span>
                        <div><strong>Enquiry received</strong><p data-booking-success-message></p></div>
                    </div>
                @endif
                <div class="booking-feedback booking-feedback-error" data-booking-error role="alert" tabindex="-1" @if(!$errors->any()) hidden @endif>
                    <strong>{{ $errors->any() ? 'Please check the highlighted fields.' : 'We could not send your enquiry.' }}</strong>
                    <p data-booking-error-message>{{ $errors->any() ? 'Some details need your attention before we can send your request.' : '' }}</p>
                </div>
                <label>
                    <span>From <i aria-hidden="true">*</i></span>
                    <select id="booking-from" name="from_location" aria-label="Departure destination" required @error('from_location') aria-invalid="true" aria-describedby="booking-from-error" @enderror>
                        <option value="">Select Destination</option>
                        @foreach(config('booking.locations') as $location)
                            <option value="{{ $location }}" @selected(old('from_location') === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                    <small class="booking-field-error" id="booking-from-error" data-booking-error-for="from_location" @if(!$errors->has('from_location')) hidden @endif>{{ $errors->first('from_location') }}</small>
                </label>
                <label>
                    <span>To <i aria-hidden="true">*</i></span>
                    <select id="booking-to" name="to_location" aria-label="Arrival destination" required @error('to_location') aria-invalid="true" aria-describedby="booking-to-error" @enderror>
                        <option value="">Select Destination</option>
                        @foreach(config('booking.locations') as $location)
                            <option value="{{ $location }}" @selected(old('to_location') === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                    <small class="booking-field-error" id="booking-to-error" data-booking-error-for="to_location" @if(!$errors->has('to_location')) hidden @endif>{{ $errors->first('to_location') }}</small>
                </label>
                <label>
                    <span>When <i aria-hidden="true">*</i></span>
                    <input id="booking-date" type="date" name="travel_date" aria-label="Travel date" min="{{ now()->toDateString() }}" value="{{ old('travel_date') }}" required @error('travel_date') aria-invalid="true" aria-describedby="booking-date-error" @enderror>
                    <small class="booking-field-error" id="booking-date-error" data-booking-error-for="travel_date" @if(!$errors->has('travel_date')) hidden @endif>{{ $errors->first('travel_date') }}</small>
                </label>
                <label>
                    <span>Time <i aria-hidden="true">*</i></span>
                    <select id="booking-time" name="time_slot" aria-label="Departure time" required @error('time_slot') aria-invalid="true" aria-describedby="booking-time-error" @enderror>
                        <option value="">Select Time</option>
                        @foreach(['Morning', 'Afternoon', 'Evening'] as $timeSlot)
                            <option value="{{ $timeSlot }}" @selected(old('time_slot') === $timeSlot)>{{ $timeSlot }}</option>
                        @endforeach
                    </select>
                    <small class="booking-field-error" id="booking-time-error" data-booking-error-for="time_slot" @if(!$errors->has('time_slot')) hidden @endif>{{ $errors->first('time_slot') }}</small>
                </label>
                <label>
                    <span>Seats <i aria-hidden="true">*</i></span>
                    <input id="booking-seats" type="number" min="1" max="60" name="seats" value="{{ old('seats') }}" placeholder="Select Seat" aria-label="Number of seats" required @error('seats') aria-invalid="true" aria-describedby="booking-seats-error" @enderror>
                    <small class="booking-field-error" id="booking-seats-error" data-booking-error-for="seats" @if(!$errors->has('seats')) hidden @endif>{{ $errors->first('seats') }}</small>
                </label>
                <label>
                    <span>Name <i aria-hidden="true">*</i></span>
                    <input id="booking-name" type="text" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" placeholder="Your name" required @error('name') aria-invalid="true" aria-describedby="booking-name-error" @enderror>
                    <small class="booking-field-error" id="booking-name-error" data-booking-error-for="name" @if(!$errors->has('name')) hidden @endif>{{ $errors->first('name') }}</small>
                </label>
                <label>
                    <span>Phone <i aria-hidden="true">*</i></span>
                    <input id="booking-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="32" autocomplete="tel" placeholder="+91 98765 43210" required @error('phone') aria-invalid="true" aria-describedby="booking-phone-error" @enderror>
                    <small class="booking-field-error" id="booking-phone-error" data-booking-error-for="phone" @if(!$errors->has('phone')) hidden @endif>{{ $errors->first('phone') }}</small>
                </label>
                <label>
                    <span>Email <small>(optional)</small></span>
                    <input id="booking-email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" placeholder="you@example.com" @error('email') aria-invalid="true" aria-describedby="booking-email-error" @enderror>
                    <small class="booking-field-error" id="booking-email-error" data-booking-error-for="email" @if(!$errors->has('email')) hidden @endif>{{ $errors->first('email') }}</small>
                </label>
                <input type="hidden" name="vehicle_type" value="{{ old('vehicle_type', request()->query('vehicle_type', '')) }}" data-booking-vehicle-type>
                <div class="booking-honeypot" aria-hidden="true">
                    <label for="booking-website">Leave this field empty</label>
                    <input id="booking-website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>
                <button class="button button-orange booking-submit" type="submit" data-booking-submit>
                    <span data-booking-submit-label>Send Enquiry</span>
                    <span class="booking-submit-loading" data-booking-submit-loading hidden><span class="booking-spinner" aria-hidden="true"></span>Sending...</span>
                </button>
            </form>
        </section>

        <section class="about-section section-space container" id="about">
            <div class="about-copy">
                <p class="section-kicker">About Make My Tours &amp; Travels</p>
                <h2>Group Travel Made Easier in <span>Mumbai</span></h2>
                <p>Make My Tours &amp; Travels helps individuals, families and groups plan local journeys and outstation trips from Mumbai. Choose from AC and Non-AC bus hire, Tempo Traveller hire and Urbania rental for travel shaped around your route and group.</p>
                <p>From Mumbai Darshan and family tours to corporate travel, wedding guest transport, school trips and airport transfers, share your itinerary with our team to discuss a suitable vehicle and travel plan.</p>
                <a class="button button-orange button-small" href="{{ url('/about') }}">Learn About Our Company</a>
            </div>
            <div class="about-gallery">
                <img class="about-main-image" src="{{ asset('images/Mumbai Waterfront Tour Fleet.webp') }}" alt="Make My Tours &amp; Travels coach on a Mumbai road">
                <img class="about-inset-image" src="{{ asset('images/mb-explorations-2.webp') }}" alt="Passenger looking out from a bus while travelling in Mumbai">
                <div class="experience-badge">
                    <span class="badge-icon" aria-hidden="true">◎</span>
                    <span><strong>Mumbai</strong><small>Travel services</small></span>
                </div>
            </div>
        </section>

        <section class="why-section" id="why-us">
            <div class="why-photo" role="img" aria-label="A family ready to travel with Make My Tours"></div>
            <div class="why-panel">
                <div class="why-content">
                    <p class="section-kicker">Why Choose Us</p>
                    <h2>Travel Options for Your Group and Route</h2>
                    <p>Compare bus, Tempo Traveller and Urbania hire for local travel in Mumbai or journeys beyond the city. Share your trip details and our team can help you enquire about a suitable option.</p>
                    <div class="stats-grid">
                        <div class="stat"><span aria-hidden="true">♧</span><strong>Bus hire</strong><small>AC and Non-AC options</small></div>
                        <div class="stat"><span aria-hidden="true">▣</span><strong>Group travel</strong><small>Family, school and corporate trips</small></div>
                        <div class="stat"><span aria-hidden="true">♙</span><strong>Local journeys</strong><small>Mumbai Darshan and airport transfers</small></div>
                        <div class="stat"><span aria-hidden="true">♧</span><strong>Outstation</strong><small>Travel from Mumbai to your destination</small></div>
                    </div>
                </div>
            </div>
            <aside class="photo-callout">
                <h3>Planning a Group Journey?</h3>
                <p>Tell us where you are going, when you plan to travel and how many people are in your group.</p>
                <a href="#booking">Send a Travel Enquiry <span aria-hidden="true">→</span></a>
            </aside>
        </section>

        <section class="services-section section-space container" id="services">
            <div class="section-heading centered">
                <p class="section-kicker">Our Services</p>
                <h2>Travel Services in <span>Mumbai</span></h2>
                <p>Choose a vehicle for city travel, a special occasion or an outstation journey. Contact us with your route and group details to make an enquiry.</p>
            </div>
            <div class="services-grid">
                <article class="service-card">
                    <span class="service-icon" aria-hidden="true">♧</span>
                    <h3>AC &amp; Non-AC Bus Hire</h3>
                    <p>Arrange bus hire in Mumbai for group outings, events, school trips and outstation travel.</p>
                    <a href="{{ url('/bus-hire') }}">Explore Bus Hire <span aria-hidden="true">→</span></a>
                </article>
                <article class="service-card featured">
                    <span class="service-icon" aria-hidden="true">▱</span>
                    <h3>Tempo Traveller Hire</h3>
                    <p>Explore Tempo Traveller options for family tours, weddings, group outings and outstation journeys.</p>
                    <a href="{{ url('/tempo-traveller-hire') }}">Explore Tempo Travellers <span aria-hidden="true">→</span></a>
                </article>
                <article class="service-card">
                    <span class="service-icon" aria-hidden="true">♧</span>
                    <h3>Urbania Hire</h3>
                    <p>Ask about Urbania hire in Mumbai for your planned group journey.</p>
                    <a href="{{ url('/urbania') }}">Explore Urbania Hire <span aria-hidden="true">→</span></a>
                </article>
                <article class="service-card">
                    <span class="service-icon" aria-hidden="true">✈</span>
                    <h3>Mumbai Darshan &amp; Family Tours</h3>
                    <p>Plan a Mumbai sightseeing day or a family trip with a vehicle suited to your itinerary.</p>
                    <a href="#booking">Enquire About a Tour <span aria-hidden="true">→</span></a>
                </article>
                <article class="service-card">
                    <span class="service-icon" aria-hidden="true">▤</span>
                    <h3>Corporate &amp; Wedding Travel</h3>
                    <p>Coordinate group transport for corporate travel, events and wedding guests.</p>
                    <a href="#booking">Enquire About Group Travel <span aria-hidden="true">→</span></a>
                </article>
                <article class="service-card">
                    <span class="service-icon" aria-hidden="true">♧</span>
                    <h3>Airport &amp; Outstation Travel</h3>
                    <p>Request a vehicle for an airport transfer or an outstation trip starting in Mumbai.</p>
                    <a href="#booking">Plan Your Journey <span aria-hidden="true">→</span></a>
                </article>
            </div>
        </section>

        <section class="journey-banner" id="journey">
            <div class="journey-inner container">
                <div class="journey-art">
                    <img src="{{ asset('images/Friendly Travel Support Team.webp') }}" alt="Make My Tours &amp; Travels team member ready to help with a travel enquiry">
                </div>
                <div class="journey-copy">
                    <p class="section-kicker">Plan Your Journey</p>
                    <h2>Find a Vehicle for Your Next Trip</h2>
                    <p>Planning family travel, corporate transport, Mumbai Darshan or an outstation trip? Send your route, date and group size to enquire about bus, Tempo Traveller or Urbania hire.</p>
                    <a class="button button-orange button-small" href="#booking">Start a Booking Enquiry</a>
                </div>
            </div>
        </section>

        <section class="fleet-section section-space container" id="fleet">
            <div class="fleet-heading">
                <div class="section-heading">
                    <p class="section-kicker">Our Bus</p>
                    <h2>Our <span>Bus</span> Collection</h2>
                </div>
                <p>Choose from our well-maintained fleet of comfortable buses and Tempo Travellers, ideal for family outings, corporate travel, school trips, weddings, sightseeing tours and outstation journeys across Mumbai and beyond.</p>
                <a class="button button-orange button-small" href="#services">All Vehicles</a>
            </div>
            <div class="fleet-grid">
                <article class="vehicle-card">
                    <img src="{{ asset('images/luxury-ac-coach.webp') }}" alt="AC tourist coach for AC bus hire in Mumbai">
                    <div class="vehicle-details">
                        <h3>AC Bus</h3>
                        <ul class="vehicle-specs" aria-label="AC Bus specifications">
                            <li>50 Seat</li>
                            <li>2 Driver Staff</li>
                            <li>Manual</li>
                            <li>Fully Insured</li>
                        </ul>
                        <div class="vehicle-actions"><a class="button button-orange button-small" href="#booking" data-vehicle-type="AC Bus">Book Now</a><a href="{{ url('/bus-hire') }}">View Details <span aria-hidden="true">➜</span></a></div>
                    </div>
                </article>
                <article class="vehicle-card">
                    <img src="{{ asset('images/non-ac-bus.webp') }}" alt="Non-AC bus for group travel in Mumbai">
                    <div class="vehicle-details">
                        <h3>Non-AC Bus</h3>
                        <ul class="vehicle-specs" aria-label="Non-AC Bus specifications">
                            <li>42 Seat</li>
                            <li>2 Driver Staff</li>
                            <li>Manual</li>
                            <li>Fully Insured</li>
                        </ul>
                        <div class="vehicle-actions"><a class="button button-orange button-small" href="#booking" data-vehicle-type="Non-AC Bus">Book Now</a><a href="{{ url('/bus-hire') }}">View Details <span aria-hidden="true">➜</span></a></div>
                    </div>
                </article>
                <article class="vehicle-card">
                    <img src="{{ asset('images/mini-but.webp') }}" alt="Tempo Traveller for group travel in Mumbai">
                    <div class="vehicle-details">
                        <h3>Tempo</h3>
                        <ul class="vehicle-specs" aria-label="Tempo specifications">
                            <li>12 Seat</li>
                            <li>1 Driver Staff</li>
                            <li>Manual</li>
                            <li>Fully Insured</li>
                        </ul>
                        <div class="vehicle-actions"><a class="button button-orange button-small" href="#booking" data-vehicle-type="Tempo Traveller">Book Now</a><a href="{{ url('/tempo-traveller-hire') }}">View Details <span aria-hidden="true">➜</span></a></div>
                    </div>
                </article>
            </div>
        </section>

        <section class="testimonials-section" id="testimonials">
            <div class="testimonial-heading">
                <p class="section-kicker">Travel with Make My Tours &amp; Travels</p>
                <h2>Journeys Planned Around <span>Your Group</span></h2>
                <p>From local sightseeing to travel beyond Mumbai, choose a service and share your trip details to start an enquiry.</p>
            </div>
            <div class="testimonial-grid container">
                <article class="testimonial-card">
                    <h3>Mumbai Darshan</h3>
                    <p>Plan a city sightseeing trip with a bus or group vehicle that suits your itinerary.</p>
                </article>
                <article class="testimonial-card">
                    <h3>Family &amp; Group Tours</h3>
                    <p>Ask about vehicle hire for family holidays, school outings and group journeys.</p>
                </article>
                <article class="testimonial-card">
                    <h3>Corporate &amp; Event Travel</h3>
                    <p>Coordinate transport enquiries for corporate schedules, weddings and other events.</p>
                </article>
            </div>
        </section>

    </main>

    @include('components.footer')
</body>
</html>
