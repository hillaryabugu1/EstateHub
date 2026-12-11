<x-app-layout>

    @php
        $userProperties = Auth::user()->properties();

        $totalProperties = (clone $userProperties)->count();
        $pendingProperties = (clone $userProperties)->where('status', 'pending')->count();
        $approvedProperties = (clone $userProperties)->where('status', 'approved')->count();
        $rejectedProperties = (clone $userProperties)->where('status', 'rejected')->count();

        $recentProperties = Auth::user()->properties()->latest()->take(5)->get();
    @endphp

    <div class="estate-dashboard">

        <div class="estate-dashboard-container">

            {{-- Welcome Section --}}
            <section class="dashboard-welcome">

                <div class="dashboard-welcome-content">
                    <span class="dashboard-eyebrow">ESTATEHUB USER PORTAL</span>

                    <h1>
                        Welcome back, {{ Auth::user()->name }}!
                    </h1>

                    <p>
                        Manage your property listings, track approval progress
                        and connect with potential buyers and tenants.
                    </p>

                    <a href="{{ route('properties.create') }}" class="dashboard-primary-btn">
                        + Add New Property
                    </a>
                </div>

                <div class="dashboard-welcome-decoration">
                    <span>EH</span>
                </div>

            </section>


            {{-- Dashboard Statistics --}}
            <section class="dashboard-section">

                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">OVERVIEW</span>
                        <h2>Your Property Statistics</h2>
                        <p>Here's a summary of your property activities.</p>
                    </div>
                </div>

                <div class="dashboard-stats-grid">

                    <div class="dashboard-stat-card">
                        <div class="dashboard-stat-icon stat-icon-navy">⌂</div>

                        <div>
                            <p>Total Properties</p>
                            <h3>{{ $totalProperties }}</h3>
                            <span>All your listings</span>
                        </div>
                    </div>

                    <div class="dashboard-stat-card">
                        <div class="dashboard-stat-icon stat-icon-orange">◷</div>

                        <div>
                            <p>Pending Approval</p>
                            <h3>{{ $pendingProperties }}</h3>
                            <span>Awaiting admin review</span>
                        </div>
                    </div>

                    <div class="dashboard-stat-card">
                        <div class="dashboard-stat-icon stat-icon-green">✓</div>

                        <div>
                            <p>Approved Properties</p>
                            <h3>{{ $approvedProperties }}</h3>
                            <span>Visible to the public</span>
                        </div>
                    </div>

                    <div class="dashboard-stat-card">
                        <div class="dashboard-stat-icon stat-icon-red">!</div>

                        <div>
                            <p>Rejected Properties</p>
                            <h3>{{ $rejectedProperties }}</h3>
                            <span>Require your attention</span>
                        </div>
                    </div>

                </div>

            </section>


            {{-- Quick Actions --}}
            <section class="dashboard-section">

                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">SHORTCUTS</span>
                        <h2>Quick Actions</h2>
                        <p>Access important features of your account.</p>
                    </div>
                </div>

                <div class="dashboard-actions-grid">

                    <a href="{{ route('properties.create') }}" class="dashboard-action-card">
                        <div class="dashboard-action-icon">＋</div>

                        <div>
                            <h3>Submit Property</h3>
                            <p>Add a new property to EstateHub.</p>
                        </div>

                        <span class="dashboard-action-arrow">→</span>
                    </a>


                    <a href="{{ route('properties.my-properties') }}" class="dashboard-action-card">
                        <div class="dashboard-action-icon">⌂</div>

                        <div>
                            <h3>My Properties</h3>
                            <p>View and manage your listings.</p>
                        </div>

                        <span class="dashboard-action-arrow">→</span>
                    </a>


                    <a href="{{ route('properties.index') }}" class="dashboard-action-card">
                        <div class="dashboard-action-icon">⌕</div>

                        <div>
                            <h3>Explore Properties</h3>
                            <p>Discover available properties.</p>
                        </div>

                        <span class="dashboard-action-arrow">→</span>
                    </a>

                </div>

            </section>


            {{-- Recent Properties --}}
            <section class="dashboard-section">

                <div class="dashboard-recent-card">

                    <div class="dashboard-recent-header">
                        <div>
                            <span class="dashboard-eyebrow">YOUR ACTIVITY</span>
                            <h2>Recent Properties</h2>
                            <p>Your latest submitted property listings.</p>
                        </div>

                        <a href="{{ route('properties.my-properties') }}" class="dashboard-view-all">
                            View All Properties →
                        </a>
                    </div>


                    @forelse($recentProperties as $property)

                        <div class="dashboard-property-row">

                            <div class="dashboard-property-info">
                                <div class="dashboard-property-icon">⌂</div>

                                <div>
                                    <h3>{{ $property->title }}</h3>

                                    <p>{{ $property->location }}</p>

                                    <strong>
                                        ₦{{ number_format($property->price, 2) }}
                                    </strong>
                                </div>
                            </div>


                            <div class="dashboard-property-status">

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

                            </div>

                        </div>

                    @empty

                        <div class="dashboard-empty-state">
                            <div class="dashboard-empty-icon">⌂</div>

                            <h3>No Properties Yet</h3>

                            <p>
                                You haven't submitted any properties.
                                Start by adding your first property listing.
                            </p>

                            <a href="{{ route('properties.create') }}" class="dashboard-primary-btn">
                                Submit Your First Property
                            </a>
                        </div>

                    @endforelse

                </div>

            </section>


            {{-- Bottom Information --}}
            <div class="dashboard-bottom-note">
                <div>
                    <strong>Need to list another property?</strong>
                    <p>Grow your visibility by adding another property to EstateHub.</p>
                </div>

                <a href="{{ route('properties.create') }}">
                    Get Started →
                </a>
            </div>

        </div>

    </div>

</x-app-layout>