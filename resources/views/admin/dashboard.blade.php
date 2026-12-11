<x-app-layout>

    <div class="admin-dashboard-page">
        <div class="admin-dashboard-container">

            @php
                $totalUsers = \App\Models\User::where('role', 'user')->count();
                $totalProperties = \App\Models\Property::count();
                $pendingProperties = \App\Models\Property::where('status', 'pending')->count();
                $approvedProperties = \App\Models\Property::where('status', 'approved')->count();
                $rejectedProperties = \App\Models\Property::where('status', 'rejected')->count();

                $recentProperties = \App\Models\Property::with('user')
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            {{-- Page Heading --}}
            <div class="admin-dashboard-heading">
                <div>
                    <span class="admin-dashboard-eyebrow">ESTATEHUB MANAGEMENT</span>
                    <h1>Admin Dashboard</h1>
                    <p>Monitor users, manage listings and oversee platform activities.</p>
                </div>

                <div class="admin-dashboard-date">
                    {{ now()->format('l, d F Y') }}
                </div>
            </div>

            {{-- Welcome Banner --}}
            <div class="admin-welcome-banner">
                <div>
                    <span>ADMINISTRATOR PANEL</span>
                    <h2>Welcome, Administrator!</h2>
                    <p>
                        Your central workspace for managing property listings,
                        reviewing submissions and monitoring EstateHub.
                    </p>
                </div>

                <div class="admin-welcome-icon">⌂</div>
            </div>

            {{-- Statistics --}}
            <div class="admin-statistics-grid">

                <div class="admin-stat-card">
                    <div class="admin-stat-icon users-icon">♙</div>
                    <p>Registered Users</p>
                    <h3>{{ number_format($totalUsers) }}</h3>
                    <span>Platform users</span>
                </div>

                <div class="admin-stat-card">
                    <div class="admin-stat-icon properties-icon">⌂</div>
                    <p>Total Properties</p>
                    <h3>{{ number_format($totalProperties) }}</h3>
                    <span>All submissions</span>
                </div>

                <div class="admin-stat-card">
                    <div class="admin-stat-icon pending-icon">◷</div>
                    <p>Pending Review</p>
                    <h3>{{ number_format($pendingProperties) }}</h3>
                    <span>Awaiting approval</span>
                </div>

                <div class="admin-stat-card">
                    <div class="admin-stat-icon approved-icon">✓</div>
                    <p>Approved</p>
                    <h3>{{ number_format($approvedProperties) }}</h3>
                    <span>Published listings</span>
                </div>

                <div class="admin-stat-card">
                    <div class="admin-stat-icon rejected-icon">×</div>
                    <p>Rejected</p>
                    <h3>{{ number_format($rejectedProperties) }}</h3>
                    <span>Rejected submissions</span>
                </div>

            </div>

            {{-- Quick Management --}}
            <div class="admin-section-card">

                <div class="admin-section-heading">
                    <div>
                        <h2>Quick Management</h2>
                        <p>Access your most important management tools.</p>
                    </div>
                </div>

                <div class="admin-management-grid">

                    <a href="{{ route('admin.users') }}" class="admin-management-item">
                        <div class="admin-management-icon">♙</div>
                        <div>
                            <h3>Manage Users</h3>
                            <p>View registered users and their account details.</p>
                        </div>
                        <span>→</span>
                    </a>

                    <a href="{{ route('admin.properties.index') }}" class="admin-management-item">
                        <div class="admin-management-icon">⌂</div>
                        <div>
                            <h3>Manage Properties</h3>
                            <p>Review, edit, approve and manage property listings.</p>
                        </div>
                        <span>→</span>
                    </a>

                    <a href="{{ route('admin.properties.pending') }}" class="admin-management-item">
                        <div class="admin-management-icon">◷</div>
                        <div>
                            <h3>Pending Approvals</h3>
                            <p>Review property submissions awaiting approval.</p>
                        </div>
                        <span>→</span>
                    </a>

                </div>
            </div>

            {{-- Recent Submissions --}}
            <div class="admin-section-card admin-recent-card">

                <div class="admin-section-heading">
                    <div>
                        <h2>Recent Property Submissions</h2>
                        <p>The latest properties submitted to EstateHub.</p>
                    </div>

                    <a href="{{ route('admin.properties.index') }}">
                        View All →
                    </a>
                </div>

                @forelse($recentProperties as $property)

                    <div class="admin-recent-property">

                        <div class="admin-recent-property-info">
                            <div class="admin-recent-property-icon">⌂</div>

                            <div>
                                <h3>{{ $property->title }}</h3>

                                <p>
                                    Submitted by:
                                    {{ $property->user->name ?? 'Unknown User' }}
                                </p>

                                <strong>
                                    ₦{{ number_format($property->price, 2) }}
                                </strong>
                            </div>
                        </div>

                        <div>
                            @if($property->status === 'approved')
                                <span class="admin-status-badge status-approved">
                                    Approved
                                </span>
                            @elseif($property->status === 'pending')
                                <span class="admin-status-badge status-pending">
                                    Pending
                                </span>
                            @else
                                <span class="admin-status-badge status-rejected">
                                    Rejected
                                </span>
                            @endif
                        </div>

                    </div>

                @empty

                    <div class="admin-empty-state">
                        <span>⌂</span>
                        <h3>No Property Submissions Yet</h3>
                        <p>New property submissions will appear here.</p>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>