<x-app-layout>

    <div class="super-list-page">
        <div class="super-list-container">

            <div class="super-list-heading">
                <div>
                    <span>USER MANAGEMENT</span>
                    <h1>Registered Users</h1>
                    <p>View user accounts and manage their platform access.</p>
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

            <div class="super-list-card">

                <div class="super-list-card-heading">
                    <div>
                        <h2>All Registered Users</h2>
                        <p>Manage and review user accounts on EstateHub.</p>
                    </div>

                    <span class="super-list-count">
                        {{ $users->total() }} Users
                    </span>
                </div>

                <div class="super-table-wrapper">
                    <table class="super-data-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email Address</th>
                                <th>Username</th>
                                <th>Account Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        <div class="super-person-cell">
                                            <div class="super-person-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ $user->name }}</strong>
                                                <small>Registered User</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $user->email }}</td>

                                    <td>{{ $user->username ?? 'N/A' }}</td>

                                    <td>
                                        <span class="super-status-badge
                                            {{ $user->status === 'active' ? 'status-active' : ($user->status === 'inactive' ? 'status-inactive' : 'status-suspended') }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="super-action-buttons">
                                            <a href="{{ route('superadmin.users.show', $user) }}"
                                               class="super-edit-btn">
                                                View
                                            </a>

                                            <a href="{{ route('superadmin.users.edit', $user) }}"
                                               class="super-delete-btn">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="super-empty-state">
                                            <div>♙</div>
                                            <h3>No Registered Users</h3>
                                            <p>There are currently no registered users on the platform.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="super-pagination">
                        {{ $users->links() }}
                    </div>
                @endif

            </div>

            <a href="{{ route('superadmin.dashboard') }}" class="super-dashboard-back">
                ← Back to Dashboard
            </a>

        </div>
    </div>

</x-app-layout>