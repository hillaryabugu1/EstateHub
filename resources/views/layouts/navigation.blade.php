<nav class="site-navbar">

    <div class="nav-container">

        <a href="{{ route('properties.index') }}" class="site-brand">
            <span class="brand-icon">E</span>
            <span>ESTATE<span class="brand-highlight">HUB</span></span>
        </a>

        <!-- Desktop Navigation -->
        <div class="desktop-nav">

            <a href="{{ route('properties.index') }}" class="nav-item">
                Home
            </a>

            @auth
                @if(Auth::user()->role === 'user')

                    <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                    <a href="{{ route('properties.my-properties') }}" class="nav-item">My Properties</a>
                    <a href="{{ route('properties.create') }}" class="nav-item">Submit Property</a>

                @elseif(Auth::user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}" class="nav-item">Dashboard</a>
                    <a href="{{ route('admin.properties.index') }}" class="nav-item">Properties</a>
                    <a href="{{ route('admin.users') }}" class="nav-item">Users</a>

                @elseif(Auth::user()->role === 'super_admin')

                    <a href="{{ route('superadmin.dashboard') }}" class="nav-item">Dashboard</a>
                    <a href="{{ route('superadmin.admins.index') }}" class="nav-item">Admins</a>
                    <a href="{{ route('superadmin.users.index') }}" class="nav-item">Users</a>
                    <a href="{{ route('superadmin.properties.index') }}" class="nav-item">Properties</a>

                @endif
            @endauth

        </div>

        <!-- Account Section -->
        <div class="nav-account">

            @auth

                <div class="account-dropdown" x-data="{ accountOpen: false }">

                    <button @click="accountOpen = !accountOpen" class="account-button">

                        <span class="account-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>

                        <span class="account-name">
                            {{ Auth::user()->name }}
                        </span>

                        <span>⌄</span>
                    </button>

                    <div x-show="accountOpen"
                         @click.outside="accountOpen = false"
                         x-transition
                         class="account-menu"
                         style="display: none;">

                        <div class="account-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->email }}</small>
                            <small>{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</small>
                        </div>

                        <a href="{{ route('profile.edit') }}">My Profile</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-button">Sign Out</button>
                        </form>

                    </div>
                </div>

            @else

                <a href="{{ route('login') }}" class="nav-login">Sign In</a>
                <a href="{{ route('register') }}" class="nav-register">Get Started</a>

            @endauth

        </div>

        <!-- Mobile Menu Button -->
        <button
            type="button"
            class="mobile-menu-button"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="estateMobileMenu"
            onclick="
                var menu = document.getElementById('estateMobileMenu');
                var isOpen = menu.classList.toggle('is-open');
                this.setAttribute('aria-expanded', isOpen);
            "
        >
            <svg width="25" height="25" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

    </div>

    <!-- Mobile Navigation -->
    <div id="estateMobileMenu" class="mobile-navigation">

        <a href="{{ route('properties.index') }}">Home</a>

        @auth

            @if(Auth::user()->role === 'user')

                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('properties.my-properties') }}">My Properties</a>
                <a href="{{ route('properties.create') }}">Submit Property</a>

            @elseif(Auth::user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.properties.index') }}">Properties</a>
                <a href="{{ route('admin.users') }}">Users</a>

            @elseif(Auth::user()->role === 'super_admin')

                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <a href="{{ route('superadmin.admins.index') }}">Admins</a>
                <a href="{{ route('superadmin.users.index') }}">Users</a>
                <a href="{{ route('superadmin.properties.index') }}">Properties</a>

            @endif

            <a href="{{ route('profile.edit') }}">My Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign Out</button>
            </form>

        @else

            <a href="{{ route('login') }}">Sign In</a>
            <a href="{{ route('register') }}">Get Started</a>

        @endauth

    </div>

</nav>