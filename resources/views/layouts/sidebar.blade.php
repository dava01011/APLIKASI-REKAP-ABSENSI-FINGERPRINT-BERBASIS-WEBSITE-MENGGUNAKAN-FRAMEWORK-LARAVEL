<aside class="app-sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-fingerprint"></i>
            AbsensiKu
        </a>
    </div>

    <ul class="sidebar-nav">
        <li class="nav-title">Main Menu</li>
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/user" class="nav-link {{ Request::is('admin/user') ? 'active' : ''}}">
                <i class="fas fa-users"></i>
                <span>Data User</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.detail_presensi.index') }}" class="nav-link {{ request()->routeIs('admin/detail_presensi.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i>
                <span>Presensi</span>
                {{-- <span class="badge">12</span> --}}
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.dispensasi.index') }}" class="nav-link {{ request()->routeIs('admin.dispensasi.*') ? 'active' : '' }}">
                <i class="fas fa-sticky-note"></i>
                <span>Dispensasi</span>
            </a>
        </li>

        <li class="nav-title">Reports</li>
        <li class="nav-item">
            <a href="{{ route('laporan.harian') }}" class="nav-link {{ request()->routeIs('admin/laporan/harian') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan Harian</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('laporan.bulanan') }}" class="nav-link {{ request()->routeIs('admin/laporan/bulanan') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Laporan Bulanan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.export.index') }}" class="nav-link {{ request()->routeIs('admin.export.*') ? 'active' : '' }}">
                <i class="fas fa-file-export"></i>
                <span>Ekspor Data</span>
            </a>
        </li>

        <li class="nav-title">Settings</li>
        <li class="nav-item">
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>
        {{-- <li class="nav-item">
            <a href="{{ route('admin.management.index') }}" class="nav-link {{ request()->routeIs('admin.management.*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i>
                <span>Admin</span>
            </a>
        </li> --}}
        <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>
