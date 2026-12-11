<x-app-layout>

    <div class="admin-pending-page">
        <div class="admin-pending-container">

            <div class="admin-pending-heading">
                <div>
                    <span>ESTATEHUB ADMINISTRATION</span>
                    <h1>Pending Properties</h1>
                    <p>Review property submissions and decide which listings can be published.</p>
                </div>

                <a href="{{ route('admin.properties.index') }}" class="pending-back-btn">
                    ← All Properties
                </a>
            </div>

            @if(session('success'))
                <div class="admin-pending-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="admin-pending-card">

                <div class="admin-pending-card-heading">
                    <div>
                        <h2>Properties Awaiting Approval</h2>
                        <p>Carefully review each submission before taking action.</p>
                    </div>

                    <span class="pending-count">
                        {{ $properties->total() }} Pending
                    </span>
                </div>

                @forelse($properties as $property)

                    <div class="pending-property-item">

                        <div class="pending-property-main">

                            <div class="pending-property-image">
                                @if($property->thumbnail)
                                    <img src="{{ asset('storage/' . $property->thumbnail) }}"
                                         alt="{{ $property->title }}">
                                @else
                                    <span>⌂</span>
                                @endif
                            </div>

                            <div class="pending-property-information">

                                <span class="pending-property-label">
                                    AWAITING REVIEW
                                </span>

                                <h3>{{ $property->title }}</h3>

                                <p class="pending-property-owner">
                                    Submitted by: {{ $property->user->name ?? 'Unknown' }}
                                </p>

                                <div class="pending-property-meta">
                                    <span>📍 {{ $property->city }}, {{ $property->state }}</span>
                                    <span>⌂ {{ ucfirst(str_replace('_', ' ', $property->property_type)) }}</span>
                                    <span>↗ {{ ucfirst($property->listing_type) }}</span>
                                </div>

                                <strong class="pending-property-price">
                                    ₦{{ number_format((float) $property->price, 2) }}
                                </strong>

                                <span class="pending-approval-badge">
                                    Pending Approval
                                </span>

                            </div>

                        </div>

                        <div class="pending-property-actions">

                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                               class="pending-review-btn">
                                Review Property →
                            </a>

                            <form action="{{ route('admin.properties.approve', $property->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to approve this property?')"
                                        class="pending-approve-btn">
                                    ✓ Approve Property
                                </button>
                            </form>

                            <form action="{{ route('admin.properties.reject', $property->id) }}"
                                  method="POST"
                                  class="pending-reject-form">

                                @csrf

                                <label for="rejection_reason_{{ $property->id }}">
                                    Rejection Reason
                                </label>

                                <textarea
                                    id="rejection_reason_{{ $property->id }}"
                                    name="rejection_reason"
                                    required
                                    placeholder="Explain why this property is being rejected..."
                                    rows="3"></textarea>

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to reject this property?')"
                                        class="pending-reject-btn">
                                    ✕ Reject Property
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <div class="admin-pending-empty">
                        <span>✓</span>
                        <h3>No Pending Properties</h3>
                        <p>There are currently no properties waiting for approval.</p>

                        <a href="{{ route('admin.properties.index') }}">
                            View All Properties
                        </a>
                    </div>

                @endforelse

                @if($properties->hasPages())
                    <div class="admin-pending-pagination">
                        {{ $properties->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</x-app-layout>