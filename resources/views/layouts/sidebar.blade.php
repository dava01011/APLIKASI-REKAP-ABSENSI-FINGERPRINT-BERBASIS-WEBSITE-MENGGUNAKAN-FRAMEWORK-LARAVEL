<aside class="app-sidebar" id="sidebar">
    <div class="sidebar-header d-flex justify-content-center align-items-center pe-3">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}"
            class="sidebar-brand">
            <img src="{{ asset('img/LOGO_ABFi.png') }}" alt="Logo" style="height:30px; width:auto;">
        </a>
    </div>

    <ul class="sidebar-nav">
        <li class="nav-title">Main Menu</li>

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Menu hanya untuk Admin -->
        @if (auth()->user()->role === 'admin')
            <li class="nav-item">
                <a href="{{ route('admin.user') }}"
                    class="nav-link {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Data User</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.kelas') }}"
                    class="nav-link {{ request()->routeIs('admin.kelas*') ? 'active' : '' }}">
                    <i class="fas fa-school"></i>
                    <span>Data Kelas</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.siswa') }}"
                    class="nav-link {{ request()->routeIs('admin.siswa*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>
            </li>
        @endif

        <!-- Presensi untuk Admin dan Guru -->
        <li class="nav-item">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.detail_presensi.index') : route('guru.detail_presensi.index') }}"
                class="nav-link {{ request()->routeIs('admin.detail_presensi.*') || request()->routeIs('guru.detail_presensi.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i>
                <span>Presensi</span>
            </a>
        </li>

        <li class="nav-title">Reports</li>

        <!-- Laporan untuk Admin dan Guru -->
        <li class="nav-item">
            <a href="{{ auth()->user()->role === 'admin' ? route('laporan.harian') : route('guru.laporan.harian') }}"
                class="nav-link {{ request()->routeIs('laporan.harian') || request()->routeIs('guru.laporan.harian') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan Harian</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ auth()->user()->role === 'admin' ? route('laporan.bulanan') : route('guru.laporan.bulanan') }}"
                class="nav-link {{ request()->routeIs('laporan.bulanan') || request()->routeIs('guru.laporan.bulanan') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Laporan Bulanan</span>
            </a>
        </li>

        <li class="nav-title">Settings</li>

        <!-- Pengaturan hanya untuk Admin -->
        {{-- @if (auth()->user()->role === 'admin')
<li class="nav-item">
    <a href="{{ route('admin.pengaturan.index') }}"
       class="nav-link {{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}">
        <i class="fas fa-cog"></i>
        <span>Pengaturan</span>
    </a>
</li>
@endif --}}


        <!-- Activity Log hanya untuk Admin -->
        @if (auth()->user()->role === 'admin')
            <li class="nav-item">
                <a href="{{ route('admin.activity-log.index') }}"
                    class="nav-link {{ request()->routeIs('admin.activity-log*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Log Activity</span>
                </a>
            </li>
        @endif

        <!-- Logout -->
        <li class="nav-item nav-logout">
            <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>
