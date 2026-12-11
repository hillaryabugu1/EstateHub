<x-app-layout>

    <div class="super-form-page">
        <div class="super-form-container">

            <div class="super-form-heading">
                <div>
                    <span>USER MANAGEMENT</span>
                    <h1>User Profile</h1>
                    <p>View account information and activity details.</p>
                </div>

                <a href="{{ route('superadmin.users.index') }}" class="super-back-btn">
                    ← Back to Users
                </a>
            </div>

            <div class="super-user-profile-card">

                <div class="super-user-profile-header">
                    <div class="super-user-large-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="super-user-profile-title">
                        <h2>{{ $user->name }}</h2>
                        <p>{{ $user->email }}</p>

                        <span class="super-status-badge
                            {{ $user->status === 'active' ? 'status-active' : ($user->status === 'inactive' ? 'status-inactive' : 'status-suspended') }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                </div>

                <div class="super-user-details-section">
                    <div class="super-user-section-heading">
                        <h3>Personal Information</h3>
                        <p>Basic details associated with this account.</p>
                    </div>

                    <div class="super-user-details-grid">

                        <div class="super-user-detail-item">
                            <span>Full Name</span>
                            <strong>{{ $user->name }}</strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Email Address</span>
                            <strong>{{ $user->email }}</strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Username</span>
                            <strong>{{ $user->username ?? 'N/A' }}</strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Phone Number</span>
                            <strong>{{ $user->phone ?? 'N/A' }}</strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Account Status</span>
                            <strong>{{ ucfirst($user->status) }}</strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Account Balance</span>
                            <strong class="super-user-balance">
                                ₦{{ number_format((float) $user->balance, 2) }}
                            </strong>
                        </div>

                    </div>
                </div>

                <div class="super-user-details-section">
                    <div class="super-user-section-heading">
                        <h3>Account Activity</h3>
                        <p>Registration, login and verification information.</p>
                    </div>

                    <div class="super-user-details-grid">

                        <div class="super-user-detail-item">
                            <span>Date Registered</span>
                            <strong>
                                {{ $user->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Last Login</span>
                            <strong>
                                {{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never logged in' }}
                            </strong>
                        </div>

                        <div class="super-user-detail-item">
                            <span>Email Verification</span>

                            <strong class="{{ $user->email_verified_at ? 'text-success' : 'text-warning' }}">
                                {{ $user->email_verified_at ? '✓ Verified' : 'Not verified' }}
                            </strong>
                        </div>

                    </div>
                </div>

                <div class="super-user-profile-actions">
                    <a href="{{ route('superadmin.users.edit', $user) }}"
                       class="super-submit-btn">
                        Edit User Account →
                    </a>

                    <a href="{{ route('superadmin.users.index') }}"
                       class="super-cancel-btn">
                        Back to Users
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>