<x-app-layout>

    <div class="admin-user-details-page">
        <div class="admin-user-details-container">

            <div class="admin-user-details-heading">
                <div>
                    <span>ESTATEHUB ADMINISTRATION</span>
                    <h1>User Account Details</h1>
                    <p>View the complete account information of this registered user.</p>
                </div>

                <a href="{{ route('admin.users') }}" class="user-details-back">
                    ← Back to Users
                </a>
            </div>

            <div class="user-details-profile-card">
                <div class="user-details-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="user-details-profile-info">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>

                    <div class="user-details-profile-badges">
                        <span class="user-details-role">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                        </span>

                        <span class="user-details-status
                            {{ $user->status === 'active' ? 'details-active' : 'details-inactive' }}">
                            {{ ucfirst($user->status) }} Account
                        </span>
                    </div>
                </div>
            </div>

            <div class="user-details-information-card">

                <div class="user-details-card-heading">
                    <div>
                        <span>ACCOUNT OVERVIEW</span>
                        <h3>Personal Information</h3>
                    </div>
                </div>

                <div class="user-details-grid">

                    <div class="user-details-item">
                        <span>Full Name</span>
                        <strong>{{ $user->name }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Username</span>
                        <strong>{{ $user->username ?? 'Not provided' }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Email Address</span>
                        <strong>{{ $user->email }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Phone Number</span>
                        <strong>{{ $user->phone ?? 'Not provided' }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Account Role</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Account Status</span>
                        <strong class="{{ $user->status === 'active' ? 'details-text-active' : 'details-text-inactive' }}">
                            {{ ucfirst($user->status) }}
                        </strong>
                    </div>

                    <div class="user-details-item">
                        <span>Account Balance</span>
                        <strong class="user-details-money">
                            ₦{{ number_format((float) $user->balance, 2) }}
                        </strong>
                    </div>

                    <div class="user-details-item">
                        <span>Registration Date</span>
                        <strong>{{ $user->created_at->format('d M Y, h:i A') }}</strong>
                    </div>

                    <div class="user-details-item">
                        <span>Email Verification</span>
                        <strong class="{{ $user->email_verified_at ? 'details-text-active' : 'details-text-inactive' }}">
                            {{ $user->email_verified_at ? 'Verified' : 'Not verified' }}
                        </strong>
                    </div>

                    <div class="user-details-item">
                        <span>Last Login</span>
                        <strong>
                            {{ $user->last_login_at
                                ? $user->last_login_at->format('d M Y, h:i A')
                                : 'No login recorded' }}
                        </strong>
                    </div>

                </div>

                <div class="user-details-footer">
                    <a href="{{ route('admin.users') }}" class="user-details-footer-btn">
                        ← Return to User Management
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>