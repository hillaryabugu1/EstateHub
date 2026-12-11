<x-app-layout>

    <div class="super-form-page">
        <div class="super-form-container">

            <div class="super-form-heading">
                <div>
                    <span>ADMINISTRATION</span>
                    <h1>Edit Administrator</h1>
                    <p>Update administrator information and account permissions.</p>
                </div>

                <a href="{{ route('superadmin.admins.index') }}" class="super-back-btn">
                    ← Back to Admins
                </a>
            </div>

            <div class="super-form-card">

                <div class="super-form-card-heading">
                    <div class="super-form-heading-icon">♙</div>
                    <div>
                        <h2>Administrator Account</h2>
                        <p>Editing account for {{ $admin->name }}.</p>
                    </div>
                </div>

                <form action="{{ route('superadmin.admins.update', $admin) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="super-form-grid">

                        <div class="super-field">
                            <label for="name">Full Name <span>*</span></label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $admin->name) }}"
                                   placeholder="Enter full name" required>
                            @error('name')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="email">Email Address <span>*</span></label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $admin->email) }}"
                                   placeholder="Enter email address" required>
                            @error('email')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                   value="{{ old('username', $admin->username) }}"
                                   placeholder="Enter username">
                            @error('username')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone"
                                   value="{{ old('phone', $admin->phone) }}"
                                   placeholder="Enter phone number">
                            @error('phone')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="status">Account Status <span>*</span></label>
                            <select id="status" name="status" required>
                                <option value="active" {{ old('status', $admin->status) === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="inactive" {{ old('status', $admin->status) === 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                                <option value="suspended" {{ old('status', $admin->status) === 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>
                            </select>
                            @error('status')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="super-form-notice">
                        <strong>Account Security:</strong>
                        Changing an administrator's status may affect their ability to access the EstateHub administration dashboard.
                    </div>

                    <div class="super-form-actions">
                        <a href="{{ route('superadmin.admins.index') }}" class="super-cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" class="super-submit-btn">
                            Update Administrator →
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>