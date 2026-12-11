<x-app-layout>

    <div class="admin-users-page">
        <div class="admin-users-container">

            {{-- Page Heading --}}
            <div class="admin-users-heading">
                <div>
                    <span>ESTATEHUB MANAGEMENT</span>
                    <h1>Registered Users</h1>
                    <p>View and monitor all registered user accounts.</p>
                </div>

                <div class="admin-users-total">
                    <small>TOTAL REGISTERED USERS</small>
                    <strong>{{ number_format($users->total()) }}</strong>
                </div>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="admin-users-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            {{-- Users Table --}}
            <div class="admin-users-card">

                <div class="admin-users-card-header">
                    <div>
                        <h2>All Registered Users</h2>
                        <p>Manage and view user account information.</p>
                    </div>
                </div>

                @if($users->count() > 0)

                    <div class="admin-users-table-wrapper">

                        <table class="admin-users-table">

                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Username</th>
                                    <th>Account Status</th>
                                    <th>Balance</th>
                                    <th>Registered</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($users as $user)

                                    <tr>

                                        {{-- User --}}
                                        <td>
                                            <div class="admin-user-profile">
                                                <div class="admin-user-avatar">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <strong>{{ $user->name }}</strong>
                                                    <small>{{ $user->email }}</small>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Username --}}
                                        <td>
                                            <span class="admin-username">
                                                {{ $user->username ?? 'N/A' }}
                                            </span>
                                        </td>

                                        {{-- Status --}}
                                        <td>
                                            <span class="admin-user-status
                                                {{ $user->status === 'active' ? 'user-active' : 'user-inactive' }}">
                                                <span></span>
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>

                                        {{-- Balance --}}
                                        <td>
                                            <strong class="admin-user-balance">
                                                ₦{{ number_format((float) $user->balance, 2) }}
                                            </strong>
                                        </td>

                                        {{-- Registration Date --}}
                                        <td>
                                            <span class="admin-user-date">
                                                {{ $user->created_at->format('d M Y') }}
                                            </span>
                                        </td>

                                        {{-- Action --}}
                                        <td>
                                            <a href="{{ route('admin.users.show', $user->id) }}"
                                               class="admin-user-view-btn">
                                                View Details →
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="admin-users-pagination">
                        {{ $users->links() }}
                    </div>

                @else

                    <div class="admin-users-empty">
                        <span>♙</span>
                        <h3>No Registered Users</h3>
                        <p>Registered users will appear here.</p>
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>