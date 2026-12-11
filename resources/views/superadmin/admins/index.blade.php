<x-app-layout>

    <div class="super-list-page">
        <div class="super-list-container">

            <div class="super-list-heading">
                <div>
                    <span>ADMINISTRATION</span>
                    <h1>Manage Administrators</h1>
                    <p>View, create, update and manage EstateHub administrators.</p>
                </div>

                <a href="{{ route('superadmin.admins.create') }}" class="super-add-btn">
                    + Add Administrator
                </a>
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
                        <h2>Administrator Directory</h2>
                        <p>All registered platform administrators.</p>
                    </div>

                    <span class="super-list-count">
                        {{ $admins->total() }} Administrators
                    </span>
                </div>

                <div class="super-table-wrapper">
                    <table class="super-data-table">
                        <thead>
                            <tr>
                                <th>Administrator</th>
                                <th>Username</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($admins as $admin)
                                <tr>
                                    <td>
                                        <div class="super-person-cell">
                                            <div class="super-person-avatar">
                                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ $admin->name }}</strong>
                                                <small>{{ $admin->email }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $admin->username ?? 'N/A' }}</td>

                                    <td>{{ $admin->phone ?? 'N/A' }}</td>

                                    <td>
                                        <span class="super-status-badge
                                            {{ $admin->status === 'active' ? 'status-active' : ($admin->status === 'suspended' ? 'status-suspended' : 'status-inactive') }}">
                                            {{ ucfirst($admin->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="super-action-buttons">

                                            <a href="{{ route('superadmin.admins.edit', $admin) }}"
                                               class="super-edit-btn">
                                                Edit
                                            </a>

                                            <form action="{{ route('superadmin.admins.destroy', $admin) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this administrator?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="super-delete-btn">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="super-empty-state">
                                            <div>♙</div>
                                            <h3>No Administrators Found</h3>
                                            <p>You haven't added any administrators yet.</p>

                                            <a href="{{ route('superadmin.admins.create') }}"
                                               class="super-add-btn">
                                                + Add First Administrator
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($admins->hasPages())
                    <div class="super-pagination">
                        {{ $admins->links() }}
                    </div>
                @endif

            </div>

            <a href="{{ route('superadmin.dashboard') }}" class="super-dashboard-back">
                ← Back to Dashboard
            </a>

        </div>
    </div>

</x-app-layout>