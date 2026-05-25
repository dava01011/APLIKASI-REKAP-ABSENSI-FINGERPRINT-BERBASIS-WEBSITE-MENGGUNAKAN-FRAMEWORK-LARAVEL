@extends('layouts.mainLayout')

@section('title', 'Activity Log Detail')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">
                            <i class="fas fa-file-alt text-primary"></i> Activity Log Detail
                        </h2>
                        <p class="text-muted mb-0">Detail informasi aktivitas</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.activity-log.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-danger" onclick="deleteActivity({{ $activity->id }})">
                            <i class="fas fa-trash"></i> Hapus Log
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Information -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i> Informasi Utama
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="200"><strong>ID</strong></td>
                                <td>: {{ $activity->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Log Name (Type)</strong></td>
                                <td>
                                    : <span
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
                                                            : 'dark')))) }}">
                                        {{ strtoupper($activity->log_name) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Description</strong></td>
                                <td>: {{ $activity->description }}</td>
                            </tr>
                            <tr>
                                <td><strong>Event</strong></td>
                                <td>: <span class="badge bg-secondary">{{ $activity->event ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Created At</strong></td>
                                <td>: {{ $activity->created_at->format('d F Y, H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Time Ago</strong></td>
                                <td>: {{ $activity->created_at->diffForHumans() }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Properties (Data) -->
                @if ($activity->properties && count($activity->properties) > 0)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-database"></i> Properties (Data)
                            </h5>
                        </div>
                        <div class="card-body">
                            <pre class="bg-light p-3 rounded"><code>{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</code></pre>

                            <!-- Formatted Properties -->
                            @if (isset($activity->properties['old']) && isset($activity->properties['new']))
                                <h6 class="mt-4 mb-3">Perbandingan Data:</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header bg-warning text-dark">
                                                <strong>Data Lama (Old)</strong>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-sm">
                                                    @foreach ($activity->properties['old'] as $key => $value)
                                                        <tr>
                                                            <td><strong>{{ ucfirst($key) }}</strong></td>
                                                            <td>{{ $value }}</td>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header bg-success text-white">
                                                <strong>Data Baru (New)</strong>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-sm">
                                                    @foreach ($activity->properties['new'] as $key => $value)
                                                        <tr>
                                                            <td><strong>{{ ucfirst($key) }}</strong></td>
                                                            <td>{{ $value }}</td>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Causer (Who did it) -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user"></i> Causer (Pelaku)
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        @if ($activity->causer)
                            <div class="avatar-circle-lg bg-primary text-white mx-auto mb-3">
                                {{ substr($activity->causer->nama, 0, 2) }}
                            </div>
                            <h5>{{ $activity->causer->nama }}</h5>
                            <p class="text-muted mb-2">{{ $activity->causer->email }}</p>
                            <span class="badge bg-primary">{{ strtoupper($activity->causer->role) }}</span>
                            <hr>
                            <small class="text-muted">
                                <strong>User ID:</strong> {{ $activity->causer->id }}
                            </small>
                        @else
                            <div class="avatar-circle-lg bg-secondary text-white mx-auto mb-3">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h5>System</h5>
                            <p class="text-muted">Automated Action</p>
                        @endif
                    </div>
                </div>

                <!-- Subject (What was affected) -->
                @if ($activity->subject)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-bullseye"></i> Subject (Target)
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Type</strong></td>
                                    <td>{{ class_basename($activity->subject_type) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ID</strong></td>
                                    <td>{{ $activity->subject_id }}</td>
                                </tr>
                                @if ($activity->subject instanceof \App\Models\User)
                                    <tr>
                                        <td><strong>Nama</strong></td>
                                        <td>{{ $activity->subject->nama }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email</strong></td>
                                        <td>{{ $activity->subject->email }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Technical Info -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-cog"></i> Technical Info
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td><strong>Batch UUID</strong></td>
                                <td><small class="text-muted">{{ $activity->batch_uuid ?? '-' }}</small></td>
                            </tr>
                            <tr>
                                <td><strong>Event</strong></td>
                                <td>{{ $activity->event ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created</strong></td>
                                <td>{{ $activity->created_at }}</td>
                            </tr>
                            <tr>
                                <td><strong>Updated</strong></td>
                                <td>{{ $activity->updated_at }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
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
        .avatar-circle-lg {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 32px;
        }

        pre code {
            font-size: 12px;
            color: #333;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function deleteActivity(id) {
            if (confirm('Yakin ingin menghapus log ini?')) {
                const form = document.getElementById('deleteForm');
                form.action = `/admin/activity-log/${id}`;
                form.submit();
            }
        }
    </script>
@endpush
