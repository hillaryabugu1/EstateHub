<x-app-layout>

    <div class="admin-rejected-page">
        <div class="admin-rejected-container">

            <div class="admin-rejected-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>Rejected Properties</h1>
                    <p>Review properties that did not pass the approval process.</p>
                </div>

                <a href="{{ route('admin.properties.index') }}" class="rejected-back-btn">
                    ← All Properties
                </a>
            </div>

            @if(session('success'))
                <div class="admin-rejected-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="admin-rejected-card">

                <div class="admin-rejected-card-heading">
                    <div>
                        <h2>Rejected Listings</h2>
                        <p>Properties that were rejected during review.</p>
                    </div>

                    <span class="rejected-count">
                        {{ $properties->total() }} Rejected
                    </span>
                </div>

                @forelse($properties as $property)

                    <div class="rejected-property-item">

                        <div class="rejected-property-main">

                            <div class="rejected-property-image">
                                @if($property->thumbnail)
                                    <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                         alt="{{ $property->title }}">
                                @else
                                    <span>⌂</span>
                                @endif
                            </div>

                            <div class="rejected-property-information">

                                <span class="rejected-property-label">
                                    REJECTED LISTING
                                </span>

                                <h3>{{ $property->title }}</h3>

                                <p class="rejected-property-owner">
                                    Submitted by:
                                    {{ $property->user->name ?? 'Unknown User' }}
                                </p>

                                <div class="rejected-property-meta">
                                    <span>
                                        📍 {{ $property->city }}, {{ $property->state }}
                                    </span>

                                    <span>
                                        {{ $property->property_type }}
                                    </span>

                                    <span>
                                        {{ ucfirst($property->listing_type) }}
                                    </span>
                                </div>

                                <span class="rejected-property-price">
                                    ₦{{ number_format((float) $property->price, 2) }}
                                </span>

                                <span class="rejected-status-badge">
                                    Rejected
                                </span>

                                <div class="rejection-reason-box">
                                    <h4>Reason for Rejection</h4>

                                    <p>
                                        {{ $property->rejection_reason ?: 'No rejection reason provided.' }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="rejected-property-actions">

                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                               class="rejected-edit-btn">
                                Edit Property
                            </a>

                            <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this property?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="rejected-delete-btn">
                                    Delete Property
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    <div class="admin-rejected-empty">
                        <span>✓</span>
                        <h3>No Rejected Properties</h3>
                        <p>There are currently no rejected property listings.</p>

                        <a href="{{ route('admin.properties.index') }}">
                            View All Properties
                        </a>
                    </div>

                @endforelse

                @if($properties->hasPages())
                    <div class="admin-rejected-pagination">
                        {{ $properties->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</x-app-layout>