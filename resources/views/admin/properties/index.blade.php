<x-app-layout>

    <div class="admin-properties-page">
        <div class="admin-properties-container">

            <div class="admin-properties-heading">
                <div>
                    <span>ESTATEHUB ADMINISTRATION</span>
                    <h1>Property Management</h1>
                    <p>Monitor, review and manage all property listings on the platform.</p>
                </div>
            </div>

            <div class="admin-property-stat-grid">

                <a href="{{ route('admin.properties.pending') }}"
                   class="admin-property-stat pending-stat">
                    <div class="admin-property-stat-icon">◷</div>
                    <div>
                        <span>PENDING PROPERTIES</span>
                        <strong>{{ $pendingCount }}</strong>
                        <small>Awaiting review</small>
                    </div>
                    <b>→</b>
                </a>

                <a href="{{ route('admin.properties.approved') }}"
                   class="admin-property-stat approved-stat">
                    <div class="admin-property-stat-icon">✓</div>
                    <div>
                        <span>APPROVED PROPERTIES</span>
                        <strong>{{ $approvedCount }}</strong>
                        <small>Published listings</small>
                    </div>
                    <b>→</b>
                </a>

                <a href="{{ route('admin.properties.rejected') }}"
                   class="admin-property-stat rejected-stat">
                    <div class="admin-property-stat-icon">×</div>
                    <div>
                        <span>REJECTED PROPERTIES</span>
                        <strong>{{ $rejectedCount }}</strong>
                        <small>Declined listings</small>
                    </div>
                    <b>→</b>
                </a>

            </div>

            <div class="admin-properties-table-card">

                <div class="admin-properties-table-heading">
                    <div>
                        <h2>All Properties</h2>
                        <p>View and manage every property submitted by registered users.</p>
                    </div>

                    <span class="admin-properties-total">
                        {{ $properties->total() }} Listings
                    </span>
                </div>

                @if($properties->count() > 0)

                    <div class="admin-properties-table-wrapper">
                        <table class="admin-properties-table">

                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Owner</th>
                                    <th>Price</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($properties as $property)

                                    <tr>
                                        <td>
                                            <div class="admin-property-title">
                                                <div class="admin-property-thumbnail">
                                                    @if($property->thumbnail)
                                                        <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                                             alt="{{ $property->title }}">
                                                    @else
                                                        <span>⌂</span>
                                                    @endif
                                                </div>

                                                <div>
                                                    <strong>{{ $property->title }}</strong>
                                                    <small>{{ ucfirst(str_replace('_', ' ', $property->property_type)) }}</small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <strong class="admin-property-owner">
                                                {{ $property->user->name ?? 'Unknown' }}
                                            </strong>
                                        </td>

                                        <td>
                                            <strong class="admin-property-price">
                                                ₦{{ number_format((float) $property->price, 2) }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="admin-property-location">
                                                {{ $property->city }}, {{ $property->state }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="admin-property-status
                                                {{ $property->status === 'approved' ? 'property-approved' : '' }}
                                                {{ $property->status === 'pending' ? 'property-pending' : '' }}
                                                {{ $property->status === 'rejected' ? 'property-rejected' : '' }}
                                                {{ !in_array($property->status, ['approved', 'pending', 'rejected']) ? 'property-other-status' : '' }}">
                                                {{ ucfirst($property->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                                               class="admin-property-manage-btn">
                                                Manage →
                                            </a>
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="admin-properties-pagination">
                        {{ $properties->links() }}
                    </div>

                @else

                    <div class="admin-properties-empty">
                        <span>⌂</span>
                        <h3>No Properties Yet</h3>
                        <p>No properties have been submitted to the platform.</p>
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>