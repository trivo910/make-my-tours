<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="description" content="Learn about Make My Tours &amp; Travels, Mumbai's trusted AC bus, non-AC bus, and tempo traveller rental service since 2008.">
    <title>About – Make My Tours &amp; Travels</title>
    @include('components.open-graph', [
        'socialTitle' => 'About Make My Tours & Travels – Trusted Travel in Mumbai Since 2008',
        'socialDescription' => "Learn about Make My Tours & Travels, Mumbai's trusted AC bus, non-AC bus, and tempo traveller rental service since 2008.",
        'socialImage' => asset('images/bd-explorations-1.webp'),
        'socialImageAlt' => 'Passengers boarding a Make My Tours bus beside the Gateway of India in Mumbai',
    ])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Heebo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/about.css') }}">
    @include('components.tagmanager')
    @vite('resources/js/app.js')
</head>
<body>
    @include('components.header')

    <main>
        <section class="about-banner" aria-labelledby="about-page-title">
            <div class="about-banner-inner">
                <h1 id="about-page-title">About</h1>
            </div>
        </section>

        <section class="about-story" aria-labelledby="about-story-title">
            <div class="about-story-inner">
                <div class="about-story-copy">
                    <h2 id="about-story-title">Make My Tours &amp; Travels – Trusted AC Bus, Non-AC Bus &amp; Tempo Traveller Rental in Mumbai</h2>
                    <p>Since 2008, Make My Tours &amp; Travels has been a trusted name in Mumbai for comfortable, reliable, and affordable travel services. Whether you’re planning a family outing, corporate event, school trip, wedding function, pilgrimage, sightseeing tour, or an outstation journey, we provide well-maintained AC Buses, Non-AC Buses, and Tempo Travellers to make every trip safe, convenient, and enjoyable.</p>
                    <p>Based in Mumbai, we proudly serve customers across Mumbai, Thane, and nearby areas with a fleet of clean, regularly maintained vehicles that are inspected before every trip. Passenger comfort, vehicle cleanliness, and on-time service are our top priorities, ensuring you enjoy a smooth and worry-free travel experience every time.</p>
                    <p>Our experienced and courteous drivers are familiar with local and outstation routes, helping every journey remain safe and stress-free. Whether you need a spacious AC Bus for large groups, a comfortable Non-AC Bus for budget-friendly travel, or a Tempo Traveller for family and small group trips, Make My Tours &amp; Travels offers flexible rental options at competitive prices to suit every travel requirement.</p>
                </div>
                <img class="about-story-image" src="{{ asset('images/bd-explorations-1.webp') }}" alt="Passengers boarding a Make My Tours bus beside the Gateway of India in Mumbai">
            </div>
        </section>

        <section class="about-trust" aria-labelledby="about-trust-title">
            <div class="about-trust-inner">
                <div class="about-trust-gallery" aria-label="Travel with Make My Tours &amp; Travels">
                    <img class="about-trust-photo about-trust-photo-main" src="{{ asset('images/Mumbai Waterfront Tour Fleet.webp') }}" alt="Make My Tours &amp; Travels bus beside Mumbai's waterfront" loading="lazy" decoding="async">
                    <img class="about-trust-photo about-trust-photo-coach" src="{{ asset('images/luxury-ac-coach.webp') }}" alt="Touring coach on the road" loading="lazy" decoding="async">
                    <img class="about-trust-photo about-trust-photo-passengers" src="{{ asset('images/young-couple-traveling-on-a-bus-e1656574261102.webp') }}" alt="Passengers travelling together by bus" loading="lazy" decoding="async">
                    <img class="about-trust-photo about-trust-photo-journey" src="{{ asset('images/traveling-by-bus-e1656575483798.webp') }}" alt="Passenger boarding a coach for a journey" loading="lazy" decoding="async">
                </div>

                <div class="about-trust-content">
                    <h2 id="about-trust-title">Your Trusted Travel Partner for Every Journey</h2>
                    <p class="about-trust-intro">Since 2008, Make My Tours &amp; Travels has been providing reliable and comfortable travel solutions in Mumbai. From family outings and corporate travel to weddings, school trips and group tours, we make every journey convenient and memorable.</p>

                    <div class="about-trust-features">
                        <article class="about-trust-feature">
                            <span class="about-trust-feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M3 13.5h18l-1.6-5.3a2 2 0 0 0-1.9-1.4H6.5a2 2 0 0 0-1.9 1.4L3 13.5Z" />
                                    <path d="M3 13.5v4h18v-4M6.5 17.5v2M17.5 17.5v2M7 10h10M6.5 14.5h.01M17.5 14.5h.01" />
                                </svg>
                            </span>
                            <div>
                                <h3>Comfortable &amp; Well-Maintained Vehicles</h3>
                                <p>Choose from our range of AC buses, Non-AC buses and Tempo Travellers for comfortable group travel.</p>
                            </div>
                        </article>

                        <article class="about-trust-feature">
                            <span class="about-trust-feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="m12 3 7 3v5.5c0 4.2-2.9 7.8-7 9.5-4.1-1.7-7-5.3-7-9.5V6l7-3Z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                            <div>
                                <h3>Reliable &amp; Professional Service</h3>
                                <p>Enjoy dependable travel arrangements with experienced drivers and a focus on passenger comfort.</p>
                            </div>
                        </article>

                        <article class="about-trust-feature">
                            <span class="about-trust-feature-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 19h16M6 16l4-4 3 2 5-6" />
                                    <path d="M14 8h4v4M7 5h.01M12 5h.01M17 5h.01" />
                                </svg>
                            </span>
                            <div>
                                <h3>Travel Across Mumbai &amp; Beyond</h3>
                                <p>Flexible vehicle rental solutions for local journeys, outstation trips, events and group travel.</p>
                            </div>
                        </article>
                    </div>

                    <a class="about-trust-cta" href="{{ url('/bus-hire') }}">Explore Our Services <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section class="about-mobility" aria-labelledby="about-mobility-title">
            <div class="about-mobility-inner">
                <div class="about-mobility-top">
                    <h2 id="about-mobility-title">Comfortable Bus Rental Services in Mumbai for Every Journey</h2>

                    <aside class="about-mobility-features" aria-labelledby="about-mobility-features-title">
                        <h3 id="about-mobility-features-title">Our Travel Features</h3>
                        <ul>
                            <li>
                                <strong>AC &amp; Non-AC Bus Options</strong>
                                <p>Choose suitable vehicles for your group travel requirements.</p>
                            </li>
                            <li>
                                <strong>Comfortable Group Travel</strong>
                                <p>Travel conveniently with vehicle options for families, groups and organisations.</p>
                            </li>
                            <li>
                                <strong>Experienced Drivers</strong>
                                <p>Our travel services focus on dependable journeys and professional driving.</p>
                            </li>
                            <li>
                                <strong>Local &amp; Outstation Trips</strong>
                                <p>Vehicle rental solutions for Mumbai travel, nearby destinations and outstation journeys.</p>
                            </li>
                        </ul>
                    </aside>

                    <p class="about-mobility-description">Make My Tours &amp; Travels offers reliable AC bus, Non-AC bus and Tempo Traveller rental services in Mumbai for comfortable and convenient group transportation. Whether you are planning a family trip, corporate outing, wedding function, school excursion, pilgrimage, sightseeing tour or outstation journey, we provide flexible travel solutions to suit your requirements.</p>

                    <div class="about-mobility-actions">
                        <a class="about-mobility-button" href="{{ url('/bus-hire') }}">Explore Our Fleet <span aria-hidden="true">→</span></a>
                        <a class="about-mobility-button about-mobility-button-secondary" href="{{ route('contact.create') }}">Contact Us</a>
                    </div>
                </div>

                <div class="about-mobility-bottom">
                    <img class="about-mobility-image" src="{{ asset('images/luxury-ac-coach.webp') }}" alt="Luxury tourist bus for bus rental services in Mumbai by Make My Tours &amp; Travels" loading="lazy" decoding="async">
                    <div class="about-mobility-note">
                        <p class="about-mobility-kicker">Travel together, comfortably</p>
                        <h3>A better way to travel as a group</h3>
                        <p>From city sightseeing to longer routes, choose a comfortable coach for a smooth journey with your group.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-why" aria-labelledby="about-why-title">
            <div class="about-why-inner">
                <header class="about-why-header">
                    <p class="about-why-eyebrow">Why travel with us</p>
                    <h2 id="about-why-title">Why Choose Make My Tours &amp; Travels?</h2>
                    <p class="about-why-intro">Discover convenient and comfortable group travel solutions with Make My Tours &amp; Travels. From family outings and corporate travel to weddings, school trips and outstation journeys, we offer vehicle rental options to suit different travel requirements.</p>
                </header>

                <div class="about-why-features">
                    <article class="about-why-feature">
                        <span class="about-why-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" focusable="false">
                                <path d="M7 28v-8a4 4 0 0 1 4-4h26a4 4 0 0 1 4 4v8" />
                                <path d="M7 27h34v9H7zM11 36v4m26-4v4M15 16l2-6h14l2 6" />
                                <path d="M13 31h.01M35 31h.01" />
                            </svg>
                        </span>
                        <h3>Flexible Vehicle Options</h3>
                        <p>Choose from AC buses, Non-AC buses and Tempo Travellers to find suitable transportation for your group size and travel requirements.</p>
                    </article>

                    <article class="about-why-feature">
                        <span class="about-why-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" focusable="false">
                                <path d="M37 20c0 10-13 22-13 22S11 30 11 20a13 13 0 1 1 26 0Z" />
                                <circle cx="24" cy="20" r="4.5" />
                                <path d="M8 11 5 8m35 3 3-3M24 5V2" />
                            </svg>
                        </span>
                        <h3>Local &amp; Outstation Travel</h3>
                        <p>Plan convenient journeys across Mumbai, nearby destinations and outstation locations with vehicle rental solutions for different occasions.</p>
                    </article>

                    <article class="about-why-feature">
                        <span class="about-why-icon" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none" focusable="false">
                                <path d="M8 26v-4a16 16 0 0 1 32 0v4" />
                                <path d="M8 24H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h5V24H8Zm32 0h2a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3h-5V24h3Z" />
                                <path d="M37 37c-2 4-6 6-12 6h-3" />
                                <circle cx="19" cy="43" r="2" />
                            </svg>
                        </span>
                        <h3>Convenient Booking Support</h3>
                        <p>Get assistance in selecting suitable vehicle options for family trips, corporate outings, weddings, school excursions and group travel.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')
</body>
</html>
