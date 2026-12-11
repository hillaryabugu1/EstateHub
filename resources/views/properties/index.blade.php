<x-app-layout>

    <div class="estate-home">

        {{-- HERO SECTION --}}
        <section class="home-hero">
            <div class="home-hero-overlay"></div>

            <div class="home-hero-content">
                <span class="home-eyebrow">
                    WELCOME TO ESTATEHUB
                </span>

                <h1>
                    Find a Place You'll<br>
                    <span>Love to Call Home.</span>
                </h1>

                <p>
                    Discover exceptional properties for sale and rent.
                    Your journey to finding the perfect property starts here.
                </p>

                <div class="home-hero-actions">
                    <a href="#properties" class="home-btn home-btn-gold">
                        Explore Properties
                    </a>

                    @auth
                        @if(auth()->user()->role === 'user')
                            <a href="{{ route('properties.create') }}"
                               class="home-btn home-btn-outline">
                                List Your Property
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                           class="home-btn home-btn-outline">
                            Get Started
                        </a>
                    @endauth
                </div>

                <div class="home-hero-trust">
                    <span>✓ Verified Listings</span>
                    <span>✓ Easy Property Management</span>
                    <span>✓ Trusted Platform</span>
                </div>
            </div>
        </section>


        {{-- INTRODUCTION --}}
        <section class="home-intro">
            <div class="home-container">

                <div class="home-intro-grid">

                    <div>
                        <span class="home-section-label">
                            YOUR PROPERTY PARTNER
                        </span>

                        <h2>
                            Making Property Discovery
                            <span>Simple and Reliable.</span>
                        </h2>
                    </div>

                    <p>
                        EstateHub connects property seekers with available
                        properties. Whether you're looking for a new home,
                        an investment opportunity or a place to rent,
                        we're here to make your search easier.
                    </p>

                </div>

                <div class="home-feature-grid">

                    <div class="home-feature">
                        <div class="home-feature-icon">⌂</div>
                        <h3>Find Properties</h3>
                        <p>Explore available properties in different locations.</p>
                    </div>

                    <div class="home-feature">
                        <div class="home-feature-icon">✓</div>
                        <h3>Approved Listings</h3>
                        <p>Browse listings reviewed and approved by our team.</p>
                    </div>

                    <div class="home-feature">
                        <div class="home-feature-icon">♧</div>
                        <h3>List Your Property</h3>
                        <p>Submit your property and manage your listings.</p>
                    </div>

                </div>

            </div>
        </section>


        {{-- PROPERTY LISTINGS --}}
        <section class="home-properties" id="properties">

            <div class="home-container">

                <div class="home-section-heading">

                    <div>
                        <span class="home-section-label">
                            FIND YOUR NEXT PROPERTY
                        </span>

                        <h2>Explore Available Properties</h2>

                        <p>
                            Discover properties carefully reviewed and
                            approved for listing on EstateHub.
                        </p>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'user')
                            <a href="{{ route('properties.create') }}"
                               class="home-btn home-btn-primary">
                                + Add Property
                            </a>
                        @endif
                    @endauth

                </div>


                @if(session('success'))
                    <div class="alert-custom alert-success mb-6">
                        {{ session('success') }}
                    </div>
                @endif


                @if($properties->count() > 0)

                    <div class="home-property-grid">

                        @foreach($properties as $property)

                            <article class="home-property-card">

                                <div class="home-property-image">

                                    @if($property->thumbnail)
                                        <img
                                            src="{{ asset('storage/' . $property->thumbnail) }}"
                                            alt="{{ $property->title }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="home-no-image">
                                            <span>⌂</span>
                                            <p>No Property Image</p>
                                        </div>
                                    @endif

                                    <span class="home-status">
                                        Approved
                                    </span>

                                    @if($property->listing_type)
                                        <span class="home-listing-type">
                                            {{ ucfirst(str_replace('_', ' ', $property->listing_type)) }}
                                        </span>
                                    @endif

                                </div>


                                <div class="home-property-content">

                                    <span class="home-property-type">
                                        {{ ucfirst(str_replace('_', ' ', $property->property_type)) }}
                                    </span>

                                    <h3>{{ $property->title }}</h3>

                                    <p class="home-property-location">
                                        <span>📍</span>

                                        {{ $property->location }}

                                        @if($property->city)
                                            , {{ $property->city }}
                                        @endif

                                        @if($property->state)
                                            , {{ $property->state }}
                                        @endif
                                    </p>


                                    <div class="home-property-price">
                                        ₦{{ number_format((float) $property->price, 2) }}
                                    </div>


                                    <div class="home-property-details">

                                        <span>
                                            <strong>{{ $property->bedrooms ?? 0 }}</strong>
                                            Bedrooms
                                        </span>

                                        <span>
                                            <strong>{{ $property->bathrooms ?? 0 }}</strong>
                                            Bathrooms
                                        </span>

                                        <span>
                                            <strong>{{ $property->toilets ?? 0 }}</strong>
                                            Toilets
                                        </span>

                                    </div>


                                    <a href="{{ route('properties.show', $property) }}"
                                       class="home-property-button">
                                        View Property
                                        <span>→</span>
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>


                    <div class="home-pagination">
                        {{ $properties->links() }}
                    </div>

                @else

                    <div class="home-empty-state">

                        <div class="home-empty-icon">⌂</div>

                        <h3>No Properties Available Yet</h3>

                        <p>
                            There are currently no approved properties
                            available. Please check back later.
                        </p>

                        @auth
                            @if(auth()->user()->role === 'user')
                                <a href="{{ route('properties.create') }}"
                                   class="home-btn home-btn-primary">
                                    Submit a Property
                                </a>
                            @endif
                        @endauth

                    </div>

                @endif

            </div>

        </section>


        {{-- CALL TO ACTION --}}
        <section class="home-cta">

            <div class="home-container home-cta-content">

                <div>
                    <span class="home-section-label">
                        START YOUR JOURNEY
                    </span>

                    <h2>Have a Property to Sell or Rent?</h2>

                    <p>
                        Join EstateHub and showcase your property
                        to people searching for their next home.
                    </p>
                </div>

                @auth
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('properties.create') }}"
                           class="home-btn home-btn-gold">
                            List Your Property →
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                       class="home-btn home-btn-gold">
                        Create an Account →
                    </a>
                @endauth

            </div>

        </section>


        {{-- FOOTER --}}
        <footer class="home-footer">

            <div class="home-container">

                <div class="home-footer-grid">

                    <div>
                        <h2>ESTATE<span>HUB</span></h2>

                        <p>
                            Your trusted destination for discovering
                            properties and managing property listings.
                        </p>
                    </div>

                    <div>
                        <h3>Quick Links</h3>

                        <a href="{{ route('properties.index') }}">Home</a>
                        <a href="#properties">Explore Properties</a>

                        @guest
                            <a href="{{ route('login') }}">Login</a>
                            <a href="{{ route('register') }}">Register</a>
                        @endguest
                    </div>

                    <div>
                        <h3>Account</h3>

                        @auth
                            <a href="{{ route('dashboard') }}">Dashboard</a>

                            @if(auth()->user()->role === 'user')
                                <a href="{{ route('properties.my-properties') }}">
                                    My Properties
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}">Sign In</a>
                            <a href="{{ route('register') }}">Create Account</a>
                        @endauth
                    </div>

                </div>

                <div class="home-footer-bottom">
                    <p>
                        © {{ date('Y') }} EstateHub.
                        All rights reserved.
                    </p>

                    <p>Find Your Place. Build Your Future.</p>
                </div>

            </div>

        </footer>

    </div>

</x-app-layout>