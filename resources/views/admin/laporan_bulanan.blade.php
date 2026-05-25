@extends('layouts.mainLayout')

@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Laporan Presensi Bulanan</h1>

        <div class="card shadow fade-in mb-4">

            {{-- HEADER --}}
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Data Presensi Bulan {{ $bulan }}
                </h6>

                <form method="get"
                    action="{{ route(auth()->user()->role == 'guru' ? 'guru.laporan.bulanan' : 'laporan.bulanan') }}" class="d-flex align-items-center gap-2 flex-wrap">


                    {{-- Pilih Bulan --}}
                    <input type="month" name="bulan" value="{{ $bulan }}" class="form-control form-control-sm"
                        onchange="this.form.submit()">

                    {{-- Pilih Kelas --}}
                    <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Button PDF --}}
                    <a href="{{ route(auth()->user()->role == 'guru' ? 'guru.laporan.bulanan.pdf' : 'admin.laporan.bulanan.pdf', ['bulan' => $bulan, 'kelas_id' => $kelasId]) }}"
                        target="_blank" class="btn btn-danger btn-sm d-flex align-items-center">
                        <i class="fas fa-file-pdf me-1"></i> Print PDF
                    </a>
                </form>
            </div>

            {{-- BODY --}}
            <div class="card-body">

                <div class="table-responsive">
                    <table class="custom-table align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Hadir</th>
                                <th>Izin</th>
                                <th>Sakit</th>
                                <th>Alpha</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($laporan as $i => $dataGroup)
                                @php
                                    $user = $dataGroup->first()->user;
                                    $hadir = $dataGroup->where('status', 'hadir')->count();
                                    $izin = $dataGroup->where('status', 'izin')->count();
                                    $sakit = $dataGroup->where('status', 'sakit')->count();
                                    $alpha = $dataGroup->where('status', 'alpha')->count();
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $user->NIS ?? '-' }}</td>
                                    <td>{{ $user->nama ?? '-' }}</td>
                                    <td>{{ $user->kelas->nama_kelas ?? '-' }}</td>

                                    {{-- Count & Badge --}}
                                    <td class="text-center"><span class="badge bg-success">{{ $hadir }}</span></td>
                                    <td class="text-center"><span class="badge bg-info">{{ $izin }}</span></td>
                                    <td class="text-center"><span class="badge bg-warning">{{ $sakit }}</span></td>
                                    <td class="text-center"><span class="badge bg-danger">{{ $alpha }}</span></td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        Tidak ada data untuk bulan ini.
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
