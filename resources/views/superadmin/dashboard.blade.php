<x-app-layout>

    <div class="super-dashboard-page">
        <div class="super-dashboard-container">

            {{-- Welcome Banner --}}
            <div class="super-welcome-banner">
                <div class="super-welcome-content">
                    <span class="super-eyebrow">ESTATEHUB CONTROL CENTRE</span>

                    <h1>Welcome, Super Admin!</h1>

                    <p>
                        You have complete control over EstateHub.
                        Manage administrators, users, properties and monitor platform activities.
                    </p>

                    <div class="super-welcome-tag">
                        <span></span> SUPER ADMIN ACCESS
                    </div>
                </div>

                <div class="super-welcome-symbol">⌂</div>
            </div>

            {{-- Statistics --}}
            <div class="super-section-heading">
                <div>
                    <span>PLATFORM OVERVIEW</span>
                    <h2>System Statistics</h2>
                    <p>A quick overview of your platform's performance.</p>
                </div>
            </div>

            <div class="super-stats-grid">

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Total Users</span>
                        <div class="super-stat-icon">♙</div>
                    </div>
                    <h3>{{ $totalUsers }}</h3>
                    <p>Registered platform users</p>
                    <div class="super-stat-line"></div>
                </div>

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Total Admins</span>
                        <div class="super-stat-icon">♙</div>
                    </div>
                    <h3>{{ $totalAdmins }}</h3>
                    <p>Platform administrators</p>
                    <div class="super-stat-line"></div>
                </div>

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Total Properties</span>
                        <div class="super-stat-icon">⌂</div>
                    </div>
                    <h3>{{ $totalProperties }}</h3>
                    <p>All submitted listings</p>
                    <div class="super-stat-line"></div>
                </div>

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Pending Properties</span>
                        <div class="super-stat-icon">◷</div>
                    </div>
                    <h3>{{ $pendingProperties }}</h3>
                    <p>Awaiting approval</p>
                    <div class="super-stat-line"></div>
                </div>

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Approved Properties</span>
                        <div class="super-stat-icon">✓</div>
                    </div>
                    <h3>{{ $approvedProperties }}</h3>
                    <p>Published listings</p>
                    <div class="super-stat-line"></div>
                </div>

                <div class="super-stat-card">
                    <div class="super-stat-top">
                        <span>Rejected Properties</span>
                        <div class="super-stat-icon">×</div>
                    </div>
                    <h3>{{ $rejectedProperties }}</h3>
                    <p>Rejected submissions</p>
                    <div class="super-stat-line"></div>
                </div>

            </div>

            {{-- Management Section --}}
            <div class="super-management-section">

                <div class="super-section-heading">
                    <div>
                        <span>ADMINISTRATION</span>
                        <h2>Platform Management</h2>
                        <p>Manage every major section of your real estate platform.</p>
                    </div>
                </div>

                <div class="super-management-grid">

                    <a href="{{ route('superadmin.admins.index') }}"
                       class="super-management-card">

                        <div class="super-management-icon">♙</div>

                        <span class="super-management-label">ADMINISTRATION</span>

                        <h3>Manage Admins</h3>

                        <p>
                            Create, edit and manage platform administrators
                            and their responsibilities.
                        </p>

                        <div class="super-management-link">
                            Open Management <span>→</span>
                        </div>

                    </a>

                    <a href="{{ route('superadmin.users.index') }}"
                       class="super-management-card">

                        <div class="super-management-icon">♧</div>

                        <span class="super-management-label">USER CONTROL</span>

                        <h3>Manage Users</h3>

                        <p>
                            View registered users, update accounts
                            and manage platform memberships.
                        </p>

                        <div class="super-management-link">
                            Open Management <span>→</span>
                        </div>

                    </a>

                    <a href="{{ route('superadmin.properties.index') }}"
                       class="super-management-card">

                        <div class="super-management-icon">⌂</div>

                        <span class="super-management-label">PROPERTY CONTROL</span>

                        <h3>Manage Properties</h3>

                        <p>
                            Review, approve, reject, edit and manage
                            all property listings.
                        </p>

                        <div class="super-management-link">
                            Open Management <span>→</span>
                        </div>

                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>