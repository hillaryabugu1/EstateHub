<x-app-layout>

    <div class="super-form-page">
        <div class="super-form-container">

            <div class="super-form-heading">
                <div>
                    <span>ADMINISTRATION</span>
                    <h1>Create Administrator</h1>
                    <p>Add a new administrator to the EstateHub platform.</p>
                </div>

                <a href="{{ route('superadmin.admins.index') }}" class="super-back-btn">
                    ← Back to Admins
                </a>
            </div>

            <div class="super-form-card">

                <div class="super-form-card-heading">
                    <div class="super-form-heading-icon">♙</div>
                    <div>
                        <h2>Administrator Information</h2>
                        <p>Enter the administrator's account details below.</p>
                    </div>
                </div>

                <form action="{{ route('superadmin.admins.store') }}" method="POST">
                    @csrf

                    <div class="super-form-grid">

                        <div class="super-field">
                            <label for="name">Full Name <span>*</span></label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Enter full name" required>
                            @error('name')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="email">Email Address <span>*</span></label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="example@email.com" required>
                            @error('email')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                   value="{{ old('username') }}"
                                   placeholder="Choose a username">
                            @error('username')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="Enter phone number">
                            @error('phone')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="password">Password <span>*</span></label>
                            <input type="password" id="password" name="password"
                                   placeholder="Create a password" required>
                            @error('password')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="super-field">
                            <label for="password_confirmation">Confirm Password <span>*</span></label>
                            <input type="password" id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Confirm password" required>
                        </div>

                    </div>

                    <div class="super-form-notice">
                        <strong>Important:</strong>
                        The new account will receive administrator privileges.
                        Only create accounts for trusted personnel.
                    </div>

                    <div class="super-form-actions">
                        <a href="{{ route('superadmin.admins.index') }}" class="super-cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" class="super-submit-btn">
                            Create Administrator →
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

</x-app-layout>