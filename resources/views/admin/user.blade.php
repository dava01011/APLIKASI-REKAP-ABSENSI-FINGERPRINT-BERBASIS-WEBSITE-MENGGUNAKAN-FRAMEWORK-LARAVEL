@extends('layouts.mainLayout')

@section('title', 'Admin - User')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Data User</h1>


    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <div class="row">
        <div class="col-lg-12">
            <div class="content-section fade-in">
                <div class="section-header d-flex justify-content-between align-items-center mb-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i>Data User
                    </h6>
                    <div class="d-flex align-items-center gap-5">
                        <!-- Search bar -->
                        <div class="input-group">
                            <input type="text" id="searchUser" class="form-control form-control-sm"
                                placeholder="Cari user...">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>

                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahuser">
                            <i class="fas fa-plus me-2"></i>Tambah Data
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="custom-table" id="userTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($user as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->nama }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->role }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#ubahuser{{ $data->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapususer{{ $data->id }}">
                                            <i class="fas fa-trash"></i> Nonaktifkan
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tombol lihat data nonaktif --}}
                <div class="mt-3">
                    <a href="{{ route('admin.user.trashed') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-history me-1"></i> Lihat Data Nonaktif
                        @php
                            $trashedCount = \App\Models\User::onlyTrashed()->where('role', 'siswa')->count();
                        @endphp
                        @if ($trashedCount > 0)
                            <span class="badge bg-warning text-dark ms-1">{{ $trashedCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Semua modal taruh di luar container utama --}}
    @foreach ($user as $data)
        @include('admin.modal.user_edit')
        @include('admin.modal.user_delete')
    @endforeach

    @include('admin.modal.user_add')
    {{-- @include('admin.modal.user_restore') --}}

    {{-- Script pencarian --}}
    <script>
        document.getElementById("searchUser").addEventListener("keyup", function() {
            const input = this.value.toLowerCase();
            const rows = document.querySelectorAll("#userTable tbody tr");

            rows.forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const role = row.cells[3].textContent.toLowerCase();

                if (nama.includes(input) || email.includes(input) || role.includes(input)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    </script>
@endsection
