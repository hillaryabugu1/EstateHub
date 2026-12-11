<x-app-layout>

    <div class="super-list-page">
        <div class="super-list-container">

            <div class="super-list-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>Rejected Properties</h1>
                    <p>Review rejected submissions and their reasons for rejection.</p>
                </div>
            </div>

            <div class="super-property-nav">
                <a href="{{ route('superadmin.properties.index') }}">All Properties</a>
                <a href="{{ route('superadmin.properties.pending') }}">Pending</a>
                <a href="{{ route('superadmin.properties.approved') }}">Approved</a>
                <a href="{{ route('superadmin.properties.rejected') }}" class="active">Rejected</a>
            </div>

            <div class="super-list-card">

                <div class="super-list-card-heading">
                    <div>
                        <h2>Rejected Listings</h2>
                        <p>Properties that did not meet the approval requirements.</p>
                    </div>

                    <span class="super-list-count">
                        {{ $properties->total() }} Rejected
                    </span>
                </div>

                <div class="super-table-wrapper">
                    <table class="super-data-table">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Owner</th>
                                <th>Price</th>
                                <th>Rejection Reason</th>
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
                                        <div class="super-rejection-reason">
                                            {{ $property->rejection_reason ?? 'No reason provided' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="super-action-buttons">
                                            <a href="{{ route('superadmin.properties.edit', $property) }}"
                                               class="super-edit-btn">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('superadmin.properties.destroy', $property) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this property?')">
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
                                    <td colspan="5">
                                        <div class="super-empty-state">
                                            <div>!</div>
                                            <h3>No Rejected Properties</h3>
                                            <p>There are currently no rejected property submissions.</p>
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

            <a href="{{ route('superadmin.properties.index') }}" class="super-dashboard-back">
                ← All Properties
            </a>

        </div>
    </div>

</x-app-layout>