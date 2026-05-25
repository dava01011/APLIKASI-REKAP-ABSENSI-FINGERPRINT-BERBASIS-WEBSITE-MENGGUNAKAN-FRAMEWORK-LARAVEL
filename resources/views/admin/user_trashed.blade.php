@extends('layouts.mainLayout')

@section('title', 'Data User Nonaktif')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-history me-2"></i>Data User Nonaktif
                </h1>
                <p class="text-muted">Daftar user (admin/guru) yang telah dinonaktifkan</p>
            </div>
            <a href="{{ route('admin.user') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Data Aktif
            </a>
        </div>

        <!-- Alert Info -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="fas fa-user-slash me-2"></i>User Nonaktif
                    <span class="badge bg-dark ms-2">{{ $user->count() }}</span>
                </h6>
            </div>
            <div class="card-body">
                @if ($user->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Dinonaktifkan Pada</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->email }}</td>
                                        <td>
                                            <span class="badge bg-{{ $data->role == 'admin' ? 'primary' : 'success' }}">
                                                {{ $data->role }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>
                                                {{-- ✅ PASTIKAN CEK NULL --}}
                                                @if ($data->deleted_at)
                                                    {{ $data->deleted_at->format('d/m/Y') }}<br>
                                                    <span class="text-muted">{{ $data->deleted_at->format('H:i') }}</span>
                                                @else
                                                    <span class="text-warning">Data aktif</span>
                                                @endif
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <!-- Tombol trigger modal -->
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#restoreUser{{ $data->id }}">
                                                <i class="fas fa-undo me-1"></i> Aktifkan
                                            </button>
                                        </td>
                                    </tr>
                                    @include('admin.modal.user_restore')
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-user-check fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada data user nonaktif</h5>
                        <p class="text-muted">Semua user dalam status aktif</p>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <style>
        .avatar-circle-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            background: #fff3cd;
            color: #856404;
        }
    </style>
@endsection
