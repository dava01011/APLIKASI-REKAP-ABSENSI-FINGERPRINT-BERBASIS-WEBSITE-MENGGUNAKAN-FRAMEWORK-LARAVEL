@extends('layouts.mainLayout')

@section('title', $user->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Guru')

@section('content')
    <div class="container-fluid px-4">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark">
                    <i class="fas fa-chart-line me-2" style="color: #6366f1;"></i>
                    {{ $user->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Guru' }}
                </h1>
                <p class="text-muted mb-0 small">
                    <i class="far fa-calendar-alt me-1"></i>
                    {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    <span class="ms-3">
                        <i class="far fa-clock me-1"></i>
                        <span id="currentTime"></span>
                    </span>
                </p>
            </div>
            @if (!$presensiDibuat && $user->role === 'admin')
                <a href="/admin/detail_presensi" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-1"></i> Buat Presensi
                </a>
            @endif
        </div>

        {{-- Alert Warning --}}
        @if (!$presensiDibuat && $user->role === 'admin')
            <div class="alert alert-warning-soft alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-3 fs-5"></i>
                    <div>
                        <strong>Perhatian!</strong> Presensi hari ini belum dibuat.
                        <span class="d-none d-md-inline">Silakan buat presensi untuk memulai pencatatan kehadiran.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ========== ROW 1: STATISTIK UTAMA ========== --}}
        <div class="row g-3 mb-4">
            {{-- Total Siswa --}}
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="stat-card stat-card-blue">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <div class="stat-label mb-2"
                                style="font-size: 0.75rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                Total Siswa</div>
                            <h2 class="mb-2 fw-bold stat-value" style="font-size: 2rem; color: #111827;">{{ $totalSiswa }}
                            </h2>
                            @if ($user->role === 'admin')
                                <div class="stat-detail" style="font-size: 0.813rem; color: #6b7280;">
                                    <i class="fas fa-check-circle me-1" style="font-size: 0.75rem;"></i>
                                    <span>{{ $siswaEnrolled }}/{{ $totalSiswa }} Enrolled</span>
                                </div>
                            @endif
                        </div>
                        <div
                            style="width: 56px; height: 56px; background: #eff6ff; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-users" style="font-size: 1.5rem; color: #3b82f6;"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hadir Hari Ini --}}
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="stat-card stat-card-green">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <div class="stat-label mb-2"
                                style="font-size: 0.75rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                Hadir Hari Ini</div>
                            <h2 class="mb-2 fw-bold stat-value" style="font-size: 2rem; color: #111827;">{{ $hadirHariIni }}
                            </h2>
                            <div class="stat-detail" style="font-size: 0.813rem; color: #6b7280;">
                                <i class="fas fa-clock me-1" style="font-size: 0.75rem;"></i>
                                <span>{{ $terlambatHariIni }} Terlambat</span>
                            </div>
                        </div>
                        <div
                            style="width: 56px; height: 56px; background: #ecfdf5; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-user-check" style="font-size: 1.5rem; color: #10b981;"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tidak Hadir --}}
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="stat-card stat-card-red">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <div class="stat-label mb-2"
                                style="font-size: 0.75rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                Tidak Hadir</div>
                            <h2 class="mb-2 fw-bold stat-value" style="font-size: 2rem; color: #111827;">
                                {{ $tidakHadirHariIni }}</h2>
                            <div class="stat-detail" style="font-size: 0.813rem; color: #6b7280;">
                                <i class="fas fa-notes-medical me-1" style="font-size: 0.75rem;"></i>
                                <span>{{ $izinHariIni }} Izin/Sakit</span>
                            </div>
                        </div>
                        <div
                            style="width: 56px; height: 56px; background: #fef2f2; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-user-times" style="font-size: 1.5rem; color: #ef4444;"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sensor Used (Hanya untuk admin) --}}
            @if ($user->role === 'admin')
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="stat-card stat-card-purple">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="stat-label mb-2"
                                    style="font-size: 0.75rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Sensor Used</div>
                                <h2 class="mb-2 fw-bold stat-value" style="font-size: 2rem; color: #111827;">
                                    {{ $sensorStatus['percentage'] }}%</h2>
                                <div class="stat-detail" style="font-size: 0.813rem; color: #6b7280;">
                                    <i class="fas fa-database me-1" style="font-size: 0.75rem;"></i>
                                    <span>{{ $sensorStatus['total_templates'] }}/{{ $sensorStatus['capacity'] }}</span>
                                </div>
                            </div>
                            <div
                                style="width: 56px; height: 56px; background: #f5f3ff; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-fingerprint" style="font-size: 1.5rem; color: #8b5cf6;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ========== ROW 2: CHART & KELAS ========== --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">
                                <i class="fas fa-chart-bar me-2" style="color: #6366f1;"></i>
                                Statistik 7 Hari Terakhir
                            </h6>
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-soft-primary active chart-toggle" data-type="bar"
                                    onclick="showWeeklyChart('bar')">
                                    <i class="fas fa-chart-bar"></i>
                                </button>
                                <button class="btn btn-soft-primary chart-toggle" data-type="line"
                                    onclick="showWeeklyChart('line')">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="weeklyChart" height="85"></canvas>
                    </div>
                </div>
            </div>

<div class="col-xl-4">
    <div class="card h-100">
        <div class="card-header">
            <h6 class="mb-0 fw-semibold">
                <i class="fas fa-school me-2" style="color: #10b981;"></i>
                Kehadiran Per Kelas
            </h6>
        </div>
        <div class="card-body p-0">
            <div style="max-height: 420px; overflow-y: auto;">
                @forelse($kelasStats as $kelas)
                    <div class="kelas-row">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-dark small">{{ $kelas->nama_kelas }}</span>
                            <span class="badge {{ $kelas->persentase == 0 ? 'badge-soft-secondary' : 'badge-soft-success' }}">
                                {{ $kelas->persentase }}%
                            </span>
                        </div>
                        <div class="progress progress-soft mb-1" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: {{ $kelas->persentase }}%"
                                role="progressbar"></div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-users fa-xs me-1"></i>
                            {{ $kelas->hadir }}/{{ $kelas->total_siswa }} siswa hadir
                        </small>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                        <p class="mb-0 small">Belum ada data kehadiran</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

        {{-- ========== ROW 3: QUICK STATS ========== --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="quick-card quick-card-blue">
                    <div class="quick-icon mb-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="mb-1 fw-bold">{{ $quickStats['total_presensi_bulan_ini'] }}</h3>
                    <small class="d-block text-muted">Presensi Bulan Ini</small>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="quick-card quick-card-green">
                    <div class="quick-icon mb-3">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h3 class="mb-1 fw-bold">{{ $quickStats['rata_rata_kehadiran'] }}%</h3>
                    <small class="d-block text-muted">Rata-rata Kehadiran</small>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="quick-card quick-card-orange">
                    <div class="quick-icon mb-3">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <h3 class="mb-1 fw-bold">{{ $quickStats['total_scan_hari_ini'] }}</h3>
                    <small class="d-block text-muted">Scan Hari Ini</small>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="quick-card quick-card-red">
                    <div class="quick-icon mb-3">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <h3 class="mb-1 fw-bold">{{ $terlambatHariIni }}</h3>
                    <small class="d-block text-muted">Terlambat Hari Ini</small>
                </div>
            </div>
        </div>

        {{-- ========== ROW 4: TABLES ========== --}}
        <div class="row g-3 mb-4">
            <!-- Siswa Hadir -->
            <div class="col-xl-4 col-md-12">
                <div class="card" h-100>
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">
                            <i class="fas fa-user-check me-2" style="color: #10b981;"></i>
                            Siswa Hadir
                        </h6>
                        @if ($user->role === 'admin')
                            <a href="/admin/detail_presensi" class="btn btn-sm btn-soft-primary">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 350px;">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @forelse($siswaHadirHariIni->take(8) as $detail)
                                        <tr>
                                            <td class="py-3 px-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle bg-soft-success me-3">
                                                        {{ substr($detail->user->nama, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark mb-1 small">
                                                            {{ $detail->user->nama }}</div>
                                                        <small class="text-muted">
                                                            <i class="fas fa-graduation-cap fa-xs me-1"></i>
                                                            {{ $detail->user->kelas->nama_kelas ?? '-' }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 text-end">
                                                @php
                                                    $isLate = $detail->jam_masuk > '07:30:00';
                                                @endphp
                                                <span
                                                    class="badge {{ $isLate ? 'badge-soft-warning' : 'badge-soft-success' }}">
                                                    <i class="fas fa-clock fa-xs me-1"></i>
                                                    {{ \Carbon\Carbon::parse($detail->jam_masuk)->format('H:i') }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center py-5">
                                                <i class="fas fa-user-slash fa-3x text-muted opacity-25 mb-3"></i>
                                                <p class="text-muted mb-0 small">Belum ada siswa hadir</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Siswa Belum Enrolled (Hanya untuk admin) -->
            @if ($user->role === 'admin')
                <div class="col-xl-4 col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">
                                <i class="fas fa-fingerprint me-2" style="color: #f59e0b;"></i>
                                Belum Enrolled
                            </h6>
                            <span class="badge badge-soft-warning">{{ $siswaBelumEnrolled }}</span>
                        </div>
                        <div class="card-body">
                            @if ($siswaBelumEnrolled > 0)
                                <div class="alert alert-warning-soft mb-3 d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <small>{{ $siswaBelumEnrolled }} siswa belum melakukan enrollment fingerprint</small>
                                </div>

                                <div class="enrollment-list mb-3">
                                    @foreach ($siswaBelumEnrolledDetail->take(6) as $siswa)
                                        <div class="d-flex align-items-center py-2 border-bottom">
                                            <div class="avatar-circle bg-soft-warning me-3">
                                                {{ substr($siswa->nama, 0, 1) }}
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold text-dark small">{{ $siswa->nama }}</div>
                                                <small class="text-muted">
                                                    <i class="fas fa-graduation-cap fa-xs me-1"></i>
                                                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($siswaBelumEnrolled > 6)
                                    <p class="text-center text-muted mb-3 small">
                                        <i class="fas fa-ellipsis-h me-1"></i>
                                        +{{ $siswaBelumEnrolled - 6 }} siswa lainnya
                                    </p>
                                @endif

                                <a href="/admin/siswa" class="btn btn-warning w-100">
                                    <i class="fas fa-fingerprint me-2"></i>Kelola Enrollment
                                </a>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-check-circle fa-4x mb-3" style="color: #10b981; opacity: 0.3;"></i>
                                    <h6 class="mb-1">Semua Siswa Sudah Enrolled</h6>
                                    <p class="mb-0 small text-muted">Tidak ada siswa yang perlu di-enroll</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Activity Log (Hanya untuk admin) -->
            @if ($user->role === 'admin')
                <div class="col-xl-4 col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">
                                <i class="fas fa-history me-2" style="color: #6366f1;"></i>
                                Activity Log
                            </h6>
                            <a href="/admin/activity-log" class="btn btn-sm btn-soft-primary">
                                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @php
                                $recentActivities = \Spatie\Activitylog\Models\Activity::with('causer')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(6)
                                    ->get();
                            @endphp

                            <div style="max-height: 350px; overflow-y: auto;">
                                @forelse($recentActivities as $activity)
                                    <div class="activity-item">
                                        <div
                                            class="activity-icon bg-soft-{{ $activity->log_name == 'auth'
                                                ? 'blue'
                                                : ($activity->log_name == 'fingerprint'
                                                    ? 'orange'
                                                    : ($activity->log_name == 'presensi'
                                                        ? 'green'
                                                        : 'purple')) }}">
                                            <i class="fas fa-{{ $activity->log_name == 'auth'
                                                ? 'sign-in-alt'
                                                : ($activity->log_name == 'fingerprint'
                                                    ? 'fingerprint'
                                                    : ($activity->log_name == 'presensi'
                                                        ? 'calendar-check'
                                                        : 'user')) }}"
                                                style="color: {{ $activity->log_name == 'auth'
                                                    ? '#6366f1'
                                                    : ($activity->log_name == 'fingerprint'
                                                        ? '#f59e0b'
                                                        : ($activity->log_name == 'presensi'
                                                            ? '#10b981'
                                                            : '#8b5cf6')) }}"></i>
                                        </div>
                                        <div class="activity-content">
                                            <div class="fw-semibold text-dark small mb-1">
                                                {{ $activity->causer->nama ?? 'System' }}</div>
                                            <p class="mb-1 text-muted small">{{ $activity->description }}</p>
                                            <small class="text-muted d-block">
                                                <i class="far fa-clock fa-xs me-1"></i>
                                                {{ $activity->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-history fa-3x text-muted opacity-25 mb-3"></i>
                                        <p class="text-muted mb-0 small">Belum ada aktivitas</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ========== ROW 5: TOP SISWA & HARI LIBUR ========== --}}
        <div class="row g-3 mb-4">
            <!-- Top Siswa Rajin -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0 fw-semibold">
                            <i class="fas fa-trophy me-2" style="color: #f59e0b;"></i>
                            Top 5 Siswa Rajin Bulan Ini
                        </h6>
                    </div>
                    <div class="card-body">
                        @forelse($siswaRajin as $index => $siswa)
                            <div class="ranking-item">
                                <div class="rank-badge rank-{{ $index + 1 }}">
                                    @if ($index < 3)
                                        <i class="fas fa-trophy"></i>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </div>
                                <div class="avatar-circle bg-soft-blue me-3">
                                    {{ substr($siswa->user->nama, 0, 1) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark">{{ $siswa->user->nama }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-graduation-cap fa-xs me-1"></i>
                                        {{ $siswa->user->kelas->nama_kelas ?? '-' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge badge-soft-success">
                                        <i class="fas fa-check-circle fa-xs me-1"></i>
                                        {{ $siswa->total_hadir }}x
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-trophy fa-3x text-muted opacity-25 mb-3"></i>
                                <p class="text-muted mb-0 small">Belum ada data siswa rajin</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Hari Libur -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold">
                            <i class="fas fa-calendar-day me-2" style="color: #ef4444;"></i>
                            Hari Libur Mendatang
                        </h6>
                        @if ($user->role === 'admin')
                            <a href="/admin/pengaturan" class="btn btn-sm btn-soft-secondary">
                                <i class="fas fa-cog"></i>
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        @if ($nextHoliday)
                            <div class="holiday-highlight mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="holiday-icon me-3">
                                        <i class="fas fa-umbrella-beach"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">{{ $nextHoliday->keterangan }}</h6>
                                        <small class="d-block mb-2 text-muted">
                                            <i class="far fa-calendar fa-xs me-1"></i>
                                            {{ \Carbon\Carbon::parse($nextHoliday->tanggal_libur)->locale('id')->isoFormat('D MMMM YYYY') }}
                                        </small>
                                        <span class="badge badge-soft-red">
                                            <i class="fas fa-clock fa-xs me-1"></i>
                                            {{ $nextHoliday->days_left }} hari lagi
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="holiday-list">
                                @php
                                    $upcomingHolidays = $hariLibur
                                        ->where('tanggal_libur', '>', \Carbon\Carbon::today())
                                        ->take(4);
                                @endphp

                                @foreach ($upcomingHolidays as $libur)
                                    <div class="holiday-item">
                                        <div class="holiday-date">
                                            <span
                                                class="day">{{ \Carbon\Carbon::parse($libur->tanggal_libur)->format('d') }}</span>
                                            <span
                                                class="month">{{ \Carbon\Carbon::parse($libur->tanggal_libur)->format('M') }}</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold text-dark small">{{ $libur->keterangan }}</div>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($libur->tanggal_libur)->locale('id')->isoFormat('dddd') }}
                                            </small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-check fa-4x text-muted opacity-25 mb-3"></i>
                                <h6 class="mb-1">Tidak Ada Libur Mendatang</h6>
                                <p class="mb-0 small text-muted">Semua hari adalah hari sekolah</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ========== CLEAN STYLES ========== --}}
    <style>
        /* Badge tambahan */
.badge-soft-secondary {
    background: var(--gray-100);
    color: var(--gray-500);
    border: 1px solid var(--gray-200);
    font-size: 0.75rem;
    font-weight: 500;
}
        /* Kehadiran Per Kelas - redesign */
.kelas-row {
    padding: 10px 1.25rem;
    border-bottom: 1px solid var(--gray-100);
}
.kelas-row:last-child {
    border-bottom: none;
}

.badge-pct {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 2px 10px;
    border-radius: 999px;
    white-space: nowrap;
}
.badge-pct-green {
    background: var(--color-green-light);
    color: #065f46;
    border: 1px solid #d1fae5;
}
.badge-pct-zero {
    background: var(--gray-100);
    color: var(--gray-500);
    border: 1px solid var(--gray-200);
}
        /* ========== COLOR PALETTE (Soft & Clean) ========== */
        :root {
            --color-blue: #6366f1;
            --color-blue-light: #eef2ff;
            --color-green: #10b981;
            --color-green-light: #ecfdf5;
            --color-red: #ef4444;
            --color-red-light: #fef2f2;
            --color-orange: #f59e0b;
            --color-orange-light: #fef3c7;
            --color-purple: #8b5cf6;
            --color-purple-light: #f5f3ff;

            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        /* ========== GLOBAL ========== */
        body {
            background: var(--gray-50);
            color: var(--gray-900);
        }

        /* ========== BUTTONS ========== */
        .btn-primary {
            background: var(--color-blue);
            border-color: var(--color-blue);
            color: white;
        }

        .btn-primary:hover {
            background: #4f46e5;
            border-color: #4f46e5;
        }

        .btn-warning {
            background: var(--color-orange);
            border-color: var(--color-orange);
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
            border-color: #d97706;
        }

        .btn-soft-primary {
            background: var(--color-blue-light);
            border-color: var(--color-blue-light);
            color: var(--color-blue);
        }

        .btn-soft-primary:hover,
        .btn-soft-primary.active {
            background: var(--color-blue);
            border-color: var(--color-blue);
            color: white;
        }

        .btn-soft-secondary {
            background: var(--gray-100);
            border-color: var(--gray-100);
            color: var(--gray-600);
        }

        .btn-soft-secondary:hover {
            background: var(--gray-200);
            border-color: var(--gray-200);
        }

        /* ========== ALERTS ========== */
        .alert-warning-soft {
            background: var(--color-orange-light);
            border: 1px solid #fde68a;
            color: #92400e;
        }

        /* ========== STAT CARDS ========== */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .stat-card-blue {
            border-left: 4px solid var(--color-blue);
        }

        .stat-card-green {
            border-left: 4px solid var(--color-green);
        }

        .stat-card-red {
            border-left: 4px solid var(--color-red);
        }

        .stat-card-purple {
            border-left: 4px solid var(--color-purple);
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        .stat-value {
            font-size: 2rem;
            color: var(--gray-900);
            line-height: 1;
        }

        .stat-detail {
            font-size: 0.813rem;
            color: var(--gray-500);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            opacity: 0.15;
        }

        .stat-card-blue .stat-icon {
            color: var(--color-blue);
        }

        .stat-card-green .stat-icon {
            color: var(--color-green);
        }

        .stat-card-red .stat-icon {
            color: var(--color-red);
        }

        .stat-card-purple .stat-icon {
            color: var(--color-purple);
        }

        /* ========== QUICK CARDS ========== */
        .quick-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .quick-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .quick-card-blue {
            border-top: 3px solid var(--color-blue);
        }

        .quick-card-green {
            border-top: 3px solid var(--color-green);
        }

        .quick-card-red {
            border-top: 3px solid var(--color-red);
        }

        .quick-card-orange {
            border-top: 3px solid var(--color-orange);
        }

        .quick-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .quick-card-blue .quick-icon {
            background: var(--color-blue-light);
            color: var(--color-blue);
        }

        .quick-card-green .quick-icon {
            background: var(--color-green-light);
            color: var(--color-green);
        }

        .quick-card-red .quick-icon {
            background: var(--color-red-light);
            color: var(--color-red);
        }

        .quick-card-orange .quick-icon {
            background: var(--color-orange-light);
            color: var(--color-orange);
        }

        .quick-card h3 {
            font-size: 1.75rem;
            color: var(--gray-900);
        }

        .quick-card small {
            color: var(--gray-600);
        }

        /* ========== CARDS ========== */
        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 1rem 1.25rem;
            border-radius: 12px 12px 0 0 !important;
        }

        .card-body {
            padding: 1.25rem;
        }

        /* ========== BADGES ========== */
        .badge-soft-success {
            background: var(--color-green-light);
            color: var(--color-green);
            border: 1px solid #d1fae5;
        }

        .badge-soft-warning {
            background: var(--color-orange-light);
            color: var(--color-orange);
            border: 1px solid #fde68a;
        }

        .badge-soft-red {
            background: var(--color-red-light);
            color: var(--color-red);
            border: 1px solid #fecaca;
        }

        /* ========== PROGRESS ========== */
        .progress {
            height: 8px;
            background: var(--gray-100);
            border-radius: 10px;
        }

        .progress-soft {
            background: var(--gray-100);
        }

        .progress-bar {
            border-radius: 10px;
            transition: width 1s ease;
        }

        .bg-success {
            background: var(--color-green) !important;
        }

        /* ========== AVATARS ========== */
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        .bg-soft-success {
            background: var(--color-green-light);
            color: var(--color-green);
        }

        .bg-soft-warning {
            background: var(--color-orange-light);
            color: var(--color-orange);
        }

        .bg-soft-blue {
            background: var(--color-blue-light);
            color: var(--color-blue);
        }

        /* ========== ACTIVITY ITEMS ========== */
        .activity-item {
            display: flex;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--gray-100);
            transition: background 0.2s ease;
        }

        .activity-item:hover {
            background: var(--gray-50);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 0.938rem;
            flex-shrink: 0;
        }

        .bg-soft-blue {
            background: var(--color-blue-light);
        }

        .bg-soft-orange {
            background: var(--color-orange-light);
        }

        .bg-soft-green {
            background: var(--color-green-light);
        }

        .bg-soft-purple {
            background: var(--color-purple-light);
        }

        .activity-content {
            flex-grow: 1;
        }

        /* ========== RANKING ITEMS ========== */
        .ranking-item {
            display: flex;
            align-items: center;
            padding: 0.875rem 0;
            border-bottom: 1px solid var(--gray-100);
            transition: all 0.2s ease;
        }

        .ranking-item:hover {
            transform: translateX(5px);
        }

        .ranking-item:last-child {
            border-bottom: none;
        }

        .rank-badge {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: 700;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .rank-1 {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }

        .rank-2 {
            background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        }

        .rank-3 {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
        }

        .rank-4,
        .rank-5 {
            background: var(--gray-300);
            color: var(--gray-600);
        }

        /* ========== HOLIDAY SECTION ========== */
        .holiday-highlight {
            background: linear-gradient(135deg, var(--color-blue-light) 0%, #ddd6fe 100%);
            border-radius: 10px;
            padding: 1.25rem;
            border: 1px solid #c7d2fe;
        }

        .holiday-icon {
            width: 56px;
            height: 56px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--color-blue);
            flex-shrink: 0;
        }

        .holiday-list {
            max-height: 220px;
            overflow-y: auto;
        }

        .holiday-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-100);
            transition: all 0.2s ease;
        }

        .holiday-item:hover {
            transform: translateX(5px);
        }

        .holiday-item:last-child {
            border-bottom: none;
        }

        .holiday-date {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--color-blue-light) 0%, #ddd6fe 100%);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
            border: 1px solid #c7d2fe;
        }

        .holiday-date .day {
            font-size: 1.125rem;
            font-weight: 700;
            line-height: 1;
            color: var(--color-blue);
        }

        .holiday-date .month {
            font-size: 0.688rem;
            text-transform: uppercase;
            font-weight: 600;
            color: var(--color-blue);
            opacity: 0.7;
        }

        /* ========== TABLE ========== */
        .table {
            margin-bottom: 0;
        }

        .table-hover tbody tr {
            transition: background 0.2s ease;
        }

        .table-hover tbody tr:hover {
            background: var(--gray-50);
        }

        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray-400);
        }

        /* ========== UTILITIES ========== */
        .fw-semibold {
            font-weight: 600;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .stat-value {
                font-size: 1.5rem;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }

            .quick-card h3 {
                font-size: 1.5rem;
            }
        }
    </style>

    {{-- ========== SCRIPTS ========== --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // ========== CURRENT TIME ==========
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('currentTime').textContent = timeString;
        }

        setInterval(updateTime, 1000);
        updateTime();

        // ========== CHART CONFIGURATION ==========
        const weeklyData = @json($statistikMingguan);
        let weeklyChartInstance = null;

        function showWeeklyChart(type) {
            const ctx = document.getElementById('weeklyChart').getContext('2d');

            // Update button states
            document.querySelectorAll('.chart-toggle').forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-type') === type) {
                    btn.classList.add('active');
                }
            });

            // Destroy existing chart
            if (weeklyChartInstance) {
                weeklyChartInstance.destroy();
            }

            // Create gradient
            const gradient1 = ctx.createLinearGradient(0, 0, 0, 300);
            gradient1.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
            gradient1.addColorStop(1, 'rgba(16, 185, 129, 0.01)');

            const gradient2 = ctx.createLinearGradient(0, 0, 0, 300);
            gradient2.addColorStop(0, 'rgba(239, 68, 68, 0.2)');
            gradient2.addColorStop(1, 'rgba(239, 68, 68, 0.01)');

            // Create new chart
            weeklyChartInstance = new Chart(ctx, {
                type: type,
                data: {
                    labels: weeklyData.map(d => d.hari),
                    datasets: [{
                        label: 'Hadir',
                        data: weeklyData.map(d => d.hadir),
                        backgroundColor: type === 'bar' ? 'rgba(16, 185, 129, 0.8)' : gradient1,
                        borderColor: '#10b981',
                        borderWidth: 2,
                        fill: type === 'line',
                        tension: 0.4,
                        pointRadius: type === 'line' ? 4 : 0,
                        pointHoverRadius: type === 'line' ? 6 : 0,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }, {
                        label: 'Alpha',
                        data: weeklyData.map(d => d.alpha),
                        backgroundColor: type === 'bar' ? 'rgba(239, 68, 68, 0.8)' : gradient2,
                        borderColor: '#ef4444',
                        borderWidth: 2,
                        fill: type === 'line',
                        tension: 0.4,
                        pointRadius: type === 'line' ? 4 : 0,
                        pointHoverRadius: type === 'line' ? 6 : 0,
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                font: {
                                    size: 12,
                                    weight: '600',
                                    family: "'Inter', -apple-system, sans-serif"
                                },
                                padding: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                boxHeight: 8,
                                color: '#4b5563'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.95)',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: {
                                size: 13,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 12
                            },
                            displayColors: true,
                            boxWidth: 10,
                            boxHeight: 10,
                            usePointStyle: true,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.parsed.y + ' siswa';
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 5,
                                font: {
                                    size: 11,
                                    family: "'Inter', -apple-system, sans-serif"
                                },
                                color: '#6b7280'
                            },
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 11,
                                    weight: '500',
                                    family: "'Inter', -apple-system, sans-serif"
                                },
                                color: '#6b7280'
                            },
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        }

        // ========== INITIALIZE ==========
        document.addEventListener('DOMContentLoaded', function() {
            showWeeklyChart('bar');

            // Auto-dismiss alerts
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
@endsection
