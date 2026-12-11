<x-app-layout>

    <div class="property-details-page">

        <div class="property-details-container">

            {{-- Back Button --}}
            <a href="{{ route('properties.index') }}" class="property-back-link">
                <span>←</span> Back to Properties
            </a>

            {{-- Property Heading --}}
            <div class="property-details-heading">

                <div>
                    <span class="property-details-type">
                        {{ $property->property_type }}
                    </span>

                    <h1>{{ $property->title }}</h1>

                    <p class="property-details-location">
                        📍 {{ $property->location }}
                        @if($property->city)
                            , {{ $property->city }}
                        @endif
                        @if($property->state)
                            , {{ $property->state }}
                        @endif
                    </p>
                </div>

                <div class="property-details-price">
                    <span>Property Price</span>
                    <strong>₦{{ number_format($property->price, 2) }}</strong>
                    @if($property->listing_type)
                        <small>{{ $property->listing_type }}</small>
                    @endif
                </div>

            </div>


            {{-- Main Property Image --}}
            <div class="property-main-image">

                @if($property->thumbnail)

                    <a href="{{ asset('storage/' . $property->thumbnail) }}"
                       target="_blank">

                        <img
                            src="{{ asset('storage/' . $property->thumbnail) }}"
                            alt="{{ $property->title }}"
                        >

                    </a>

                @else

                    <div class="property-no-image">
                        <span>🏠</span>
                        <p>No Property Image Available</p>
                    </div>

                @endif

            </div>


            {{-- Property Gallery --}}
            @if($property->images->count() > 0)

                <div class="property-gallery-section">

                    <div class="property-section-heading">
                        <div>
                            <h2>Property Gallery</h2>
                            <p>Explore more pictures of this property.</p>
                        </div>

                        <span>{{ $property->images->count() }} Photos</span>
                    </div>

                    <div class="property-gallery-grid">

                        @foreach($property->images as $image)

                            <a href="{{ asset('storage/' . $image->image_path) }}"
                               target="_blank"
                               class="property-gallery-image">

                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $property->title }}"
                                >

                            </a>

                        @endforeach

                    </div>

                </div>

            @endif


            {{-- Property Information --}}
            <div class="property-information-layout">

                <div class="property-information-main">

                    {{-- Features --}}
                    <div class="property-information-card">

                        <div class="property-section-heading">
                            <div>
                                <h2>Property Overview</h2>
                                <p>Important features and specifications.</p>
                            </div>
                        </div>

                        <div class="property-features-grid">

                            <div class="property-feature-item">
                                <span>🛏️</span>
                                <div>
                                    <small>Bedrooms</small>
                                    <strong>{{ $property->bedrooms ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <div class="property-feature-item">
                                <span>🚿</span>
                                <div>
                                    <small>Bathrooms</small>
                                    <strong>{{ $property->bathrooms ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <div class="property-feature-item">
                                <span>🚽</span>
                                <div>
                                    <small>Toilets</small>
                                    <strong>{{ $property->toilets ?? 'N/A' }}</strong>
                                </div>
                            </div>

                            <div class="property-feature-item">
                                <span>📐</span>
                                <div>
                                    <small>Land Size</small>
                                    <strong>
                                        @if($property->land_size)
                                            {{ $property->land_size }}
                                            {{ $property->land_size_unit }}
                                        @else
                                            N/A
                                        @endif
                                    </strong>
                                </div>
                            </div>

                        </div>

                    </div>


                    {{-- Description --}}
                    <div class="property-information-card">

                        <div class="property-section-heading">
                            <div>
                                <h2>About This Property</h2>
                                <p>Detailed information provided by the owner.</p>
                            </div>
                        </div>

                        <div class="property-description">
                            {{ $property->description }}
                        </div>

                    </div>


                    {{-- Location --}}
                    <div class="property-information-card">

                        <div class="property-section-heading">
                            <div>
                                <h2>Property Location</h2>
                                <p>Where this property is located.</p>
                            </div>
                        </div>

                        <div class="property-location-box">
                            <span>📍</span>

                            <div>
                                <strong>{{ $property->location }}</strong>

                                <p>
                                    @if($property->city)
                                        {{ $property->city }}
                                    @endif

                                    @if($property->state)
                                        , {{ $property->state }}
                                    @endif
                                </p>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- Contact Sidebar --}}
                <aside class="property-contact-sidebar">

                    <div class="property-contact-card">

                        <span class="property-contact-label">
                            INTERESTED IN THIS PROPERTY?
                        </span>

                        <h2>Make Your Move Today</h2>

                        <p>
                            Contact the property owner directly to ask questions,
                            request more information or arrange an inspection.
                        </p>

                        <div class="property-contact-divider"></div>

                        <small>PROPERTY PRICE</small>

                        <strong class="property-contact-price">
                            ₦{{ number_format($property->price, 2) }}
                        </strong>

                        <a href="tel:{{ $property->phone_number }}"
                           class="property-contact-button">
                            Contact Owner
                        </a>

                        <div class="property-phone-number">
                            📞 {{ $property->phone_number }}
                        </div>

                        <div class="property-contact-note">
                            <span>✓</span>
                            Contact the owner for further details.
                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </div>

</x-app-layout>