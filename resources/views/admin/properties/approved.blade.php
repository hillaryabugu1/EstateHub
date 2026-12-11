<x-app-layout>

    <div class="admin-approved-page">
        <div class="admin-approved-container">

            <div class="admin-approved-heading">
                <div>
                    <span>ESTATEHUB ADMINISTRATION</span>
                    <h1>Approved Properties</h1>
                    <p>Manage properties that have successfully passed administrative review.</p>
                </div>

                <a href="{{ route('admin.properties.index') }}" class="approved-back-btn">
                    ← All Properties
                </a>
            </div>

            @if(session('success'))
                <div class="admin-approved-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="admin-approved-card">

                <div class="admin-approved-card-heading">
                    <div>
                        <h2>Published Properties</h2>
                        <p>These listings have been approved and are available on the platform.</p>
                    </div>

                    <span class="approved-count">
                        {{ $properties->total() }} Approved
                    </span>
                </div>

                @forelse($properties as $property)

                    <div class="approved-property-item">

                        <div class="approved-property-main">

                            <div class="approved-property-image">
                                @if($property->thumbnail)
                                    <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                         alt="{{ $property->title }}">
                                @else
                                    <span>⌂</span>
                                @endif
                            </div>

                            <div class="approved-property-information">

                                <span class="approved-property-label">
                                    ✓ APPROVED LISTING
                                </span>

                                <h3>{{ $property->title }}</h3>

                                <p class="approved-property-owner">
                                    Owner: {{ $property->user->name ?? 'Unknown' }}
                                </p>

                                <div class="approved-property-meta">
                                    <span>📍 {{ $property->city }}, {{ $property->state }}</span>
                                    <span>⌂ {{ ucfirst(str_replace('_', ' ', $property->property_type)) }}</span>
                                    <span>↗ {{ ucfirst($property->listing_type) }}</span>
                                </div>

                                <strong class="approved-property-price">
                                    ₦{{ number_format((float) $property->price, 2) }}
                                </strong>

                                <span class="approved-status-badge">
                                    Approved
                                </span>

                            </div>

                        </div>

                        <div class="approved-property-actions">

                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                               class="approved-edit-btn">
                                Edit Property →
                            </a>

                            <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this property? This action cannot be undone.')"
                                        class="approved-delete-btn">
                                    ✕ Delete Property
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    <div class="admin-approved-empty">
                        <span>✓</span>
                        <h3>No Approved Properties</h3>
                        <p>No properties have been approved yet.</p>

                        <a href="{{ route('admin.properties.pending') }}">
                            Review Pending Properties
                        </a>
                    </div>

                @endforelse

                @if($properties->hasPages())
                    <div class="admin-approved-pagination">
                        {{ $properties->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</x-app-layout>