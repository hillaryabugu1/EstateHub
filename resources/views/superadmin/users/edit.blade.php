<x-app-layout>

    <div class="super-form-page">
        <div class="super-form-container">

            <div class="super-form-heading">
                <div>
                    <span>USER MANAGEMENT</span>
                    <h1>Edit User Account</h1>
                    <p>Update the user's personal information and account status.</p>
                </div>

                <a href="{{ route('superadmin.users.index') }}" class="super-back-btn">
                    ← Back to Users
                </a>
            </div>

            <div class="super-form-card">

                <div class="super-form-card-heading">
                    <div class="super-form-heading-icon">♙</div>
                    <div>
                        <h2>Account Information</h2>
                        <p>Editing account belonging to {{ $user->name }}.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('superadmin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="super-form-grid">

                        <div class="super-field">
                            <label for="name">Full Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="@error('name') is-invalid @enderror"
                            >
                            @error('name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="email">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="@error('email') is-invalid @enderror"
                            >
                            @error('email')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="username">Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="{{ old('username', $user->username) }}"
                                class="@error('username') is-invalid @enderror"
                            >
                            @error('username')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="phone">Phone Number</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                class="@error('phone') is-invalid @enderror"
                            >
                            @error('phone')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="status">Account Status</label>

                            <select
                                id="status"
                                name="status"
                                required
                                class="@error('status') is-invalid @enderror"
                            >
                                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="super-form-notice">
                        <strong>Account Management:</strong>
                        Changes saved here will update this user's account information.
                    </div>

                    <div class="super-form-actions">
                        <button type="submit" class="super-submit-btn">
                            Save User Changes →
                        </button>

                        <a href="{{ route('superadmin.users.index') }}" class="super-cancel-btn">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>