<x-app-layout>

    <div class="super-list-page">
        <div class="super-list-container">

            <div class="super-list-heading">
                <div>
                    <span>PROPERTY MANAGEMENT</span>
                    <h1>Pending Properties</h1>
                    <p>Review property submissions and decide which listings should be published.</p>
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
                <a href="{{ route('superadmin.properties.index') }}">All Properties</a>
                <a href="{{ route('superadmin.properties.pending') }}" class="active">Pending</a>
                <a href="{{ route('superadmin.properties.approved') }}">Approved</a>
                <a href="{{ route('superadmin.properties.rejected') }}">Rejected</a>
            </div>

            <div class="super-list-card">

                <div class="super-list-card-heading">
                    <div>
                        <h2>Awaiting Approval</h2>
                        <p>These properties require your review.</p>
                    </div>

                    <span class="super-list-count">
                        {{ $properties->total() }} Pending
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
                                <th>Review Actions</th>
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

                                    <td>{{ $property->city }}, {{ $property->state }}</td>

                                    <td>
                                        <div class="super-review-actions">

                                            <a href="{{ route('superadmin.properties.edit', $property) }}"
                                               class="super-edit-btn">
                                                Edit Property
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('superadmin.properties.approve', $property) }}"
                                                  onsubmit="return confirm('Approve this property?')">
                                                @csrf

                                                <button type="submit" class="super-approve-btn">
                                                    ✓ Approve
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('superadmin.properties.reject', $property) }}"
                                                  class="super-reject-form"
                                                  onsubmit="return confirm('Reject this property?')">
                                                @csrf

                                                <textarea name="rejection_reason"
                                                          required
                                                          placeholder="Enter reason for rejection"></textarea>

                                                <button type="submit" class="super-reject-btn">
                                                    Reject Property
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="super-empty-state">
                                            <div>✓</div>
                                            <h3>All Caught Up!</h3>
                                            <p>There are currently no properties waiting for approval.</p>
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