@extends('layouts.mainLayout')

@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Laporan Presensi Harian</h1>

        <div class="card shadow fade-in mb-4">

            {{-- CARD HEADER --}}
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-check me-2"></i>
                    Data Presensi ({{ $tanggal }})
                </h6>

                <form method="get" action="{{ route(auth()->user()->role == 'guru' ? 'guru.laporan.harian' : 'laporan.harian') }}" >

                    {{-- Tanggal --}}
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm"
                        onchange="this.form.submit()">

                    {{-- Filter Kelas --}}
                    <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Print --}}
                    <a href="{{ route(auth()->user()->role == 'guru' ? 'guru.laporan.harian.pdf' : 'admin.laporan.harian.pdf', ['tanggal' => $tanggal, 'kelas_id' => request('kelas_id')]) }}"
                        target="_blank" class="btn btn-danger btn-sm d-flex align-items-center">
                        <i class="fas fa-file-pdf me-1"></i> Print PDF
                    </a>

                </form>
            </div>

            {{-- CARD BODY --}}
            <div class="card-body">

                <div class="table-responsive">
                    <table class="custom-table align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Dispensasi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($laporan as $i => $data)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ $data->user->NIS ?? '-'}}</td>
                                    <td>{{ $data->user->nama ?? '-'}}</td>
                                    <td>{{ $data->user->kelas->nama_kelas ?? '-' }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge
                                        @if ($data->status == 'hadir') bg-success
                                        @elseif($data->status == 'izin') bg-info
                                        @elseif($data->status == 'sakit') bg-warning
                                        @else bg-danger @endif">
                                            {{ ucfirst($data->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ $data->jam_masuk ?? '-' }}</td>
                                    <td class="text-center">{{ $data->jam_pulang ?? '-' }}</td>
                                    <td class="text-center">{{ $data->dispensasi ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        Tidak ada data presensi untuk tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
