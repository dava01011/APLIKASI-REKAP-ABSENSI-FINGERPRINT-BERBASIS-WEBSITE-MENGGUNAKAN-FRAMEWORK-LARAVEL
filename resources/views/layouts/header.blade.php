 <header class="app-header">
    <div class="header-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        {{-- <div class="page-title">
            <h1>
                @if (auth()->user()->role === 'admin')
                    @yield('page-title', 'Dashboard Admin')
                @else
                    @yield('page-title', 'Dashboard Guru')
                @endif
            </h1>
        </div> --}}
    </div>

    <div class="header-actions">
        <!-- Pengaturan -->
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.pengaturan.index') }}"
                class="btn btn-circle btn-sm nav-link me-3 {{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}">
                <i class="fa fa-cog fa-2x me-3"></i>
            </a>
        @endif



        <!-- User Profile -->
        <div class="user-profile">
            <img src="{{ asset('img/USER.png') }}" alt="User Avatar" class="user-avatar" />

            <div class="user-info">
                <div class="user-name">{{ Auth::user()->nama ?? 'User' }}</div>
                <div class="user-role">
                    @if (auth()->user()->role === 'admin')
                        Administrator
                    @else
                        Guru
                    @endif
                </div>
            </div>
        </div>
    </div>
</header> 
