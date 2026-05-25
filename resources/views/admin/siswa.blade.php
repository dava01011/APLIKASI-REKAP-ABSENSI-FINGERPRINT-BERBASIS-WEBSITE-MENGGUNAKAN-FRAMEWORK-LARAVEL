@extends('layouts.mainLayout')

@section('title', 'Admin - Siswa')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Data Siswa</h1>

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

                <div class="card shadow mb-4 fade-in">

                    {{-- Card Header --}}
                    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-graduate me-2"></i>Data Siswa
                        </h6>

                        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">

                            {{-- Search --}}
                            <div class="input-group input-group-sm" style="width: 200px;">
                                <input type="text" id="searchSiswa" class="form-control" placeholder="Cari siswa...">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>

                            {{-- Tombol Tambah --}}
                            <button class="btn btn-primary btn-sm d-flex align-items-center" data-bs-toggle="modal"
                                data-bs-target="#tambahsiswa">
                                <i class="fas fa-plus me-2"></i>Tambah Data
                            </button>
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="custom-table" id="siswaTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Email</th>
                                        <th>ID Fingerprint</th>
                                        <th>Status Enroll</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->NIS }}</td>
                                            <td>{{ $data->nama }}</td>
                                            <td>{{ $data->kelas->nama_kelas ?? '-' }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td>{{ $data->fingerprint_id ?? '-' }}</td>
                                            <td class="text-center">
                                                @if ($data->is_enrolled)
                                                    <span class="badge bg-success">Sudah Enroll</span>
                                                @else
                                                    <span class="badge bg-danger">Belum Enroll</span>
                                                @endif
                                            </td>
                                            <td class="text-center">

                                                {{-- Edit --}}
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#ubahsiswa{{ $data->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                {{-- Hapus --}}
                                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                    data-bs-target="#hapussiswa{{ $data->id }}">
                                                    <i class="fas fa-trash"></i> Nonaktifkan
                                                </button>

                                                {{-- Enroll --}}
                                                @if (!$data->is_enrolled)
                                                    <button class="btn btn-sm btn-outline-warning"
                                                        onclick="showEnrollModal({{ $data->id }}, '{{ $data->nama }}')">
                                                        <i class="fas fa-fingerprint"></i> Enroll
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline-success" disabled>
                                                        <i class="fas fa-check"></i> Enrolled
                                                    </button>
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- ✅ TAMBAH: Tombol lihat data nonaktif --}}
                        <div class="mt-3">
                            <a href="{{ route('admin.siswa.trashed') }}" class="btn btn-outline-secondary btn-sm">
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
        </div>

        {{-- Modal Section --}}
        @foreach ($user as $data)
            @include('admin.modal.siswa_edit')
            {{-- Pastikan modal delete menggunakan file terpisah --}}
            @include('admin.modal.siswa_delete')
        @endforeach

        @include('admin.modal.siswa_add')
        @include('admin.modal.konfirmasi_enroll')

    </div>

    {{-- Search Script --}}
    <script>
        document.getElementById("searchSiswa").addEventListener("keyup", function() {
            const input = this.value.toLowerCase();
            const rows = document.querySelectorAll("#siswaTable tbody tr");

            rows.forEach(row => {
                const NIS = row.cells[1].textContent.toLowerCase();
                const nama = row.cells[2].textContent.toLowerCase();
                const email = row.cells[4].textContent.toLowerCase();

                row.style.display = (NIS.includes(input) || nama.includes(input) || email.includes(input)) ?
                    "" : "none";
            });
        });
    </script>

@endsection
