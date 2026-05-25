@extends('layouts.mainLayout')

@section('title', 'Data Siswa Nonaktif')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-history me-2"></i>Data Siswa Nonaktif
                </h1>
                <p class="text-muted">Daftar siswa yang telah dinonaktifkan</p>
            </div>
            <a href="{{ route('admin.siswa') }}" class="btn btn-primary">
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
                    <i class="fas fa-user-graduate me-2"></i>Siswa Nonaktif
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
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Email</th>
                                    <th>Status Fingerprint</th>
                                    <th>Dinonaktifkan Pada</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($user as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $data->NIS }}</strong></td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $data->email }}</td>
                                        <td>
                                            @if ($data->is_enrolled)
                                                <span class="badge bg-success">Terenroll</span>
                                            @else
                                                <span class="badge bg-secondary">Belum Terenroll</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                @if ($data->deleted_at)
                                                    {{ $data->deleted_at->format('d/m/Y') }}<br>
                                                    <span class="text-muted">{{ $data->deleted_at->format('H:i') }}</span>
                                                @else
                                                    <span class="text-warning">-</span>
                                                @endif
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            {{-- Tombol dengan Modal --}}
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#restoreSiswa{{ $data->id }}">
                                                <i class="fas fa-undo me-1"></i> Aktifkan
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            {{-- Include Modal di Bagian Bawah --}}
                            @foreach ($user as $data)
                                @include('admin.modal.siswa_restore')
                            @endforeach
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-user-graduate fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada data siswa nonaktif</h5>
                        <p class="text-muted">Semua siswa dalam status aktif</p>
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
