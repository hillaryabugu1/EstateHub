<x-app-layout>

    <div class="estate-dashboard">
        <div class="estate-dashboard-container">

            {{-- Page Heading --}}
            <div class="my-properties-heading">
                <div>
                    <span class="dashboard-eyebrow">ESTATEHUB USER PORTAL</span>
                    <h1>My Properties</h1>
                    <p>Manage, monitor and update all your property listings.</p>
                </div>

                <a href="{{ route('properties.create') }}" class="dashboard-primary-btn">
                    + Submit New Property
                </a>
            </div>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="my-properties-success">
                    <span class="success-check">✓</span>

                    <div>
                        <h3>Successful!</h3>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif


            {{-- Property Summary --}}
            <div class="my-properties-summary">
                <div>
                    <span>Total Listings</span>
                    <strong>{{ $properties->total() }}</strong>
                </div>

                <div>
                    <span>Current Page</span>
                    <strong>{{ $properties->count() }}</strong>
                </div>
            </div>


            {{-- Properties Table --}}
            <div class="my-properties-card">

                <div class="my-properties-card-header">
                    <div>
                        <span class="dashboard-eyebrow">PROPERTY MANAGEMENT</span>
                        <h2>Your Listings</h2>
                        <p>View and manage properties you have submitted.</p>
                    </div>
                </div>


                <div class="my-properties-table-wrapper">

                    <table class="my-properties-table">

                        <thead>
                            <tr>
                                <th>PROPERTY</th>
                                <th>PRICE</th>
                                <th>LOCATION</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($properties as $property)

                                <tr>

                                    <td>
                                        <div class="my-property-name">
                                            <div class="my-property-icon">⌂</div>

                                            <div>
                                                <strong>{{ $property->title }}</strong>
                                                <small>{{ ucfirst($property->property_type ?? 'Property') }}</small>
                                            </div>
                                        </div>
                                    </td>


                                    <td>
                                        <strong class="my-property-price">
                                            ₦{{ number_format($property->price, 2) }}
                                        </strong>
                                    </td>


                                    <td>
                                        <span class="my-property-location">
                                            {{ $property->location }}
                                            @if($property->city)
                                                , {{ $property->city }}
                                            @endif
                                        </span>
                                    </td>


                                    <td>
                                        @if($property->status === 'approved')
                                            <span class="dashboard-status status-approved">
                                                Approved
                                            </span>

                                        @elseif($property->status === 'pending')
                                            <span class="dashboard-status status-pending">
                                                Pending
                                            </span>

                                        @elseif($property->status === 'rejected')
                                            <span class="dashboard-status status-rejected">
                                                Rejected
                                            </span>

                                        @else
                                            <span class="dashboard-status">
                                                {{ ucfirst($property->status) }}
                                            </span>
                                        @endif
                                    </td>


                                    <td>
                                        <div class="my-property-actions">

                                            <a href="{{ route('properties.show', $property) }}"
                                               class="property-action-view">
                                                View
                                            </a>

                                            <a href="{{ route('properties.edit', $property) }}"
                                               class="property-action-edit">
                                                Edit
                                            </a>

                                            <form action="{{ route('properties.destroy', $property) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this property?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="property-action-delete">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">

                                        <div class="my-properties-empty">
                                            <div class="dashboard-empty-icon">⌂</div>

                                            <h3>No Properties Found</h3>

                                            <p>
                                                You haven't submitted any properties yet.
                                                Start by adding your first property.
                                            </p>

                                            <a href="{{ route('properties.create') }}"
                                               class="dashboard-primary-btn">
                                                Submit Your First Property
                                            </a>
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if($properties->hasPages())
                    <div class="my-properties-pagination">
                        {{ $properties->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</x-app-layout>