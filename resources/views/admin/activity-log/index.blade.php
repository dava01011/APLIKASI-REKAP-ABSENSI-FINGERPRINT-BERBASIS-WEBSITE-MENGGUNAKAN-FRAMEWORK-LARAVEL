@extends('layouts.mainLayout')

@section('title', 'Activity Log')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="content-section fade-in mb-3">
            <div class="section-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i> Activity Log
                    </h4>
                    <small class="text-muted">Riwayat aktivitas sistem</small>
                </div>

                <div class="d-flex gap-2">
                    {{-- <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#clearOldModal">
                        <i class="fas fa-trash me-1"></i> Clear Old
                    </button> --}}
                    {{-- <a href="{{ route('admin.activity-log.export', request()->query()) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-download me-1"></i> Export
                    </a> --}}
                </div>
            </div>
        </div>

        <!-- Statistics Cards - Compact Version -->
        <div class="row mb-3">
            <div class="col-6 col-md-3 mb-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Hari Ini</p>
                                <h5 class="mb-0 text-primary">{{ $stats['today'] }}</h5>
                            </div>
                            <div class="bg-primary bg-opacity-10 rounded p-2">
                                <i class="fas fa-calendar-day text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Minggu Ini</p>
                                <h5 class="mb-0 text-success">{{ $stats['this_week'] }}</h5>
                            </div>
                            <div class="bg-success bg-opacity-10 rounded p-2">
                                <i class="fas fa-calendar-week text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Bulan Ini</p>
                                <h5 class="mb-0 text-info">{{ $stats['this_month'] }}</h5>
                            </div>
                            <div class="bg-info bg-opacity-10 rounded p-2">
                                <i class="fas fa-calendar-alt text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total</p>
                                <h5 class="mb-0 text-secondary">{{ $stats['total'] }}</h5>
                            </div>
                            <div class="bg-secondary bg-opacity-10 rounded p-2">
                                <i class="fas fa-database text-secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Top Users - Side by Side -->
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-pie text-warning me-1"></i> Aktivitas Berdasarkan Tipe
                        </h6>
                    </div>
                    <div class="card-body p-2">
                        <canvas id="activityByTypeChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-2">
                        <h6 class="mb-0">
                            <i class="fas fa-users text-info me-1"></i> Top 5 Users Paling Aktif
                        </h6>
                    </div>
                    <div class="card-body p-2">
                        @foreach ($topUsers as $user)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-primary text-white me-2">
                                        {{ substr($user['user'], 0, 1) }}
                                    </div>
                                    <div>
                                        <strong class="small">{{ $user['user'] }}</strong>
                                    </div>
                                </div>
                                <span class="badge bg-primary">{{ $user['total'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters - Compact Version -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-2">
                <h6 class="mb-0">
                    <i class="fas fa-filter text-success me-1"></i> Filter Data
                </h6>
            </div>
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.activity-log.index') }}" id="filterForm">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small">Search</label>
                            <input type="text" name="search" class="form-control form-control-sm"
                                placeholder="Cari deskripsi..." value="{{ $search }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Log Type</label>
                            <select name="log_name" class="form-select form-select-sm">
                                <option value="">Semua</option>
                                @foreach ($logNames as $name)
                                    <option value="{{ $name }}" {{ $logName == $name ? 'selected' : '' }}>
                                        {{ strtoupper($name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control form-control-sm"
                                value="{{ $dateFrom }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control form-control-sm"
                                value="{{ $dateTo }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Per Page</label>
                            <select name="per_page" class="form-select form-select-sm">
                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                <option value="200" {{ $perPage == 200 ? 'selected' : '' }}>200</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small">&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

                @if ($search || $logName || $dateFrom || $dateTo)
                    <div class="mt-2">
                        <a href="{{ route('admin.activity-log.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Activity Table - Compact Version -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list text-primary me-1"></i> Daftar Aktivitas
                </h6>
                <span class="badge bg-secondary small">Total: {{ $activities->total() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="120" class="small">Waktu</th>
                                <th width="80" class="small">Type</th>
                                <th width="120" class="small">User</th>
                                <th class="small">Description</th>
                                <th width="60" class="text-center small">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            {{ $activity->created_at->format('d/m/Y') }}<br>
                                            <strong class="small">{{ $activity->created_at->format('H:i') }}</strong>
                                        </small>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $activity->log_name == 'auth'
                                                ? 'info'
                                                : ($activity->log_name == 'fingerprint'
                                                    ? 'warning'
                                                    : ($activity->log_name == 'presensi'
                                                        ? 'success'
                                                        : ($activity->log_name == 'siswa'
                                                            ? 'primary'
                                                            : ($activity->log_name == 'user'
                                                                ? 'secondary'
                                                                : 'dark')))) }} small">
                                            {{ strtoupper($activity->log_name) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($activity->causer)
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle-sm bg-primary text-white me-2 small">
                                                    {{ substr($activity->causer->nama, 0, 1) }}
                                                </div>
                                                <div>
                                                    <strong class="small">{{ $activity->causer->nama }}</strong><br>
                                                    <small class="text-muted">{{ $activity->causer->role }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="fas fa-robot"></i> System
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="activity-description small">
                                            {{ $activity->description }}

                                            @if ($activity->properties && count($activity->properties) > 0)
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i>
                                                    Has {{ count($activity->properties) }} properties
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.activity-log.show', $activity->id) }}"
                                            class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="text-muted small">Tidak ada data activity log</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-2">
                <!-- Improved Pagination -->
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Menampilkan {{ $activities->firstItem() ?? 0 }} - {{ $activities->lastItem() ?? 0 }} dari
                        {{ $activities->total() }} data
                    </div>
                    <div>
                        {{ $activities->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Clear Old Logs -->
    <div class="modal fade" id="clearOldModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.activity-log.clear-old') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-trash text-danger"></i> Clear Old Logs
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Hapus log yang lebih lama dari:</p>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Hari</label>
                            <select name="days" class="form-select">
                                <option value="30">30 hari</option>
                                <option value="60">60 hari</option>
                                <option value="90" selected>90 hari</option>
                                <option value="180">180 hari</option>
                                <option value="365">1 tahun</option>
                            </select>
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Perhatian!</strong> Aksi ini tidak bisa dibatalkan.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Delete (Hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

@endsection

@push('styles')
    <style>
        .avatar-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .avatar-circle-sm {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }

        .activity-description {
            max-width: 400px;
            white-space: normal;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-1px);
        }

        .table th,
        .table td {
            padding: 0.5rem;
        }

        /* Improved pagination styling */
        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart.js - Activity by Type
        const ctx = document.getElementById('activityByTypeChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: [
                        @foreach ($activityByType as $type)
                            '{{ strtoupper($type->log_name) }}',
                        @endforeach
                    ],
                    datasets: [{
                        data: [
                            @foreach ($activityByType as $type)
                                {{ $type->total }},
                            @endforeach
                        ],
                        backgroundColor: [
                            '#0d6efd', // primary
                            '#198754', // success
                            '#ffc107', // warning
                            '#0dcaf0', // info
                            '#6c757d', // secondary
                            '#dc3545' // danger
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                font: {
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        }

        // Delete Activity
        function deleteActivity(id) {
            if (confirm('Yakin ingin menghapus log ini?')) {
                const form = document.getElementById('deleteForm');
                form.action = `/admin/activity-log/${id}`;
                form.submit();
            }
        }
    </script>
@endpush
