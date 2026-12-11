<x-app-layout>

    <div class="super-list-page">
        <div class="super-list-container">

            <div class="super-list-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>All Properties</h1>
                    <p>View, monitor and manage every property submitted to EstateHub.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="super-alert super-alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="super-alert super-alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="super-property-nav">

                <a href="{{ route('superadmin.properties.index') }}" class="active">
                    All Properties
                </a>

                <a href="{{ route('superadmin.properties.pending') }}">
                    Pending
                </a>

                <a href="{{ route('superadmin.properties.approved') }}">
                    Approved
                </a>

                <a href="{{ route('superadmin.properties.rejected') }}">
                    Rejected
                </a>

            </div>

            <div class="super-list-card">

                <div class="super-list-card-heading">
                    <div>
                        <h2>Property Listings</h2>
                        <p>All properties registered on the platform.</p>
                    </div>

                    <span class="super-list-count">
                        {{ $properties->total() }} Properties
                    </span>
                </div>

                <div class="super-table-wrapper">

                    <table class="super-data-table">

                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Owner</th>
                                <th>Price</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($properties as $property)

                                <tr>

                                    <td>
                                        <div class="super-property-cell">
                                            @if($property->thumbnail)
                                                <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                                     alt="{{ $property->title }}">
                                            @else
                                                <div class="super-property-placeholder">⌂</div>
                                            @endif

                                            <div>
                                                <strong>{{ $property->title }}</strong>
                                                <small>{{ ucfirst(str_replace('_', ' ', $property->property_type)) }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $property->user->name ?? 'Unknown' }}</td>

                                    <td class="super-property-price">
                                        ₦{{ number_format((float) $property->price, 2) }}
                                    </td>

                                    <td>
                                        {{ $property->city }}, {{ $property->state }}
                                    </td>

                                    <td>
                                        <span class="super-status-badge
                                            {{ $property->status === 'approved' ? 'status-active' : ($property->status === 'rejected' ? 'status-suspended' : 'status-pending') }}">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="super-action-buttons">

                                            <a href="{{ route('superadmin.properties.edit', $property) }}"
                                               class="super-edit-btn">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('superadmin.properties.destroy', $property) }}"
                                                  onsubmit="return confirm('Delete this property permanently?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="super-delete-btn">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">
                                        <div class="super-empty-state">
                                            <div>⌂</div>
                                            <h3>No Properties Found</h3>
                                            <p>There are currently no property listings on the platform.</p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($properties->hasPages())
                    <div class="super-pagination">
                        {{ $properties->links() }}
                    </div>
                @endif

            </div>

            <a href="{{ route('superadmin.dashboard') }}" class="super-dashboard-back">
                ← Back to Dashboard
            </a>

        </div>
    </div>

</x-app-layout>