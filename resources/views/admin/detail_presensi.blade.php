@extends('layouts.mainLayout')

@section('title', 'Admin - Presensi')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Halaman Presensi</h1>

        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow mb-4 fade-in">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-calendar-day me-2"></i>Aktivitas Absensi Hari Ini
                        </h6>
                        <div>
                            {{-- <a href="{{ route('admin.detail_presensi.history') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-history me-2"></i>Lihat Histori
                            </a> --}}

                            @if (auth()->user()->role !== 'guru')
                                <a href="{{ route('admin.detail_presensi.auto', auth()->id()) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-2"></i>Generate Presensi Hari Ini
                                </a>
                            @endif


                        </div>
                    </div>

                    <div class="card-body">
                        {{-- Alert Messages --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show">
                                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Info Hari Ini --}}
                        <div class="alert alert-info mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="alert-heading">
                                        <i class="fas fa-info-circle me-2"></i>Data Presensi Hari Ini
                                    </h5>
                                    <p class="mb-0">Menampilkan data presensi untuk tanggal:
                                        <strong>{{ $tanggal_presensi }}</strong>
                                    </p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="badge bg-primary fs-6">
                                        Total Siswa: {{ $detail_presensi->count() }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">

                            <form method="GET"
                                action="{{ route(auth()->user()->role == 'guru' ? 'guru.detail_presensi.index' : 'admin.detail_presensi.index') }}"
                                class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Status Data</strong></label>
                                    <div class="form-control bg-light">
                                        @if (isset($hariLibur) && $hariLibur)
                                            <strong>Hari ini libur: {{ $hariLibur->keterangan }}</strong>
                                            <br>
                                            <small>tidak ada presensi pada hari libur.</small>
                                        @elseif ($detail_presensi->count() > 0)
                                            <i class="fas fa-check-circle text-success me-2"></i>Data tersedia
                                        @else
                                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Belum ada data
                                            presensi hari ini
                                        @endif
                                    </div>
                                </div>

                                {{-- Filter Kelas --}}
                                <div class="col-md-6">
                                    <label for="kelasFilter" class="form-label"><strong>Filter Berdasarkan
                                            Kelas</strong></label>
                                    <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">-- Semua Kelas --</option>
                                        @foreach ($kelas as $k)
                                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="input-group">
                                    <input type="text" id="searchAbsen" class="form-control form-control-sm"
                                        placeholder="Cari user...">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </form>
                        </div>


                        {{-- Tabel Presensi --}}
                        <div class="table-responsive">
                            <table class="custom-table" id="presensiTable" width="100%" cellspacing="0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="25%">Nama Siswa</th>
                                        <th width="15%">Kelas</th>
                                        <th width="10%">Status</th>
                                        <th width="10%">Jam Masuk</th>
                                        <th width="10%">Jam Pulang</th>
                                        <th width="15%">Dispensasi</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    @if (isset($detail_presensi) && $detail_presensi->count() > 0)
                                        @foreach ($detail_presensi as $data)
                                            <tr class="kelas-row" data-kelas-id="{{ $data->kelas_id }}">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $data->user->nama }}</strong>
                                                </td>
                                                <td>
                                                    <span class="">
                                                        {{ $data->user->kelas->nama_kelas ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $badgeClass =
                                                            [
                                                                'hadir' => 'success',
                                                                'izin' => 'warning',
                                                                'sakit' => 'info',
                                                                'alpha' => 'danger',
                                                            ][$data->status] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge bg-{{ $badgeClass }}">
                                                        {{ ucfirst($data->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($data->jam_masuk)
                                                        <span class="text-success">
                                                            <i
                                                                class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($data->jam_pulang)
                                                        <span class="text-primary">
                                                            <i
                                                                class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($data->jam_pulang)->format('H:i') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $data->dispensasi ?? '-' }}</td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editPresensiModal{{ $data->id }}"
                                                        title="Edit Status dan Dispensasi">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr id="noDataRow">
                                            <td colspan="8" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-calendar-times fa-2x mb-3"></i>
                                                    <br>
                                                    <strong>Belum ada data presensi untuk hari ini.</strong>
                                                    <br>
                                                    <small>Silakan generate presensi hari ini terlebih dahulu.</small>
                                                    <br>

                                                    <a href="{{ route(auth()->user()->role == 'guru' ? 'guru.detail_presensi.auto' : 'admin.detail_presensi.auto') }}"
                                                        class="btn btn-primary btn-sm mt-2">
                                                        <i class="fas fa-plus me-2"></i>Generate Sekarang
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Include Modal Edit --}}
    @if (isset($detail_presensi) && $detail_presensi->count() > 0)
        @foreach ($detail_presensi as $data)
            @include('admin.modal.detail_presensi_edit', ['data' => $data])
        @endforeach
    @endif

    {{-- Script pencarian --}}
    <script>
        document.getElementById("searchAbsen").addEventListener("keyup", function() {
            const input = this.value.toLowerCase();
            const rows = document.querySelectorAll("#presensiTable tbody tr");

            rows.forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();

                if (nama.includes(input)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    </script>
@endsection
