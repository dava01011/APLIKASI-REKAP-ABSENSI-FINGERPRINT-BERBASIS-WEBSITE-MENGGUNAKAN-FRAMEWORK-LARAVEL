@extends('layouts.mainLayout')

@section('content')
<div class="container">
    <h3>Laporan Presensi Bulanan ({{ $bulan }})</h3>

    <div class="row">
        <div class="col-lg-12">
            <div class="content-section fade-in">
                <div class="section-header d-flex justify-content-between align-items-center mb-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i> Data User
                    </h6>

                    <form method="get" action="{{ route('laporan.bulanan') }}" class="row g-2">
                        <div class="col-auto">
                            <input type="month" name="bulan" value="{{ $bulan }}" class="form-control" onchange="this.form.submit()">
                        </div>
                        <div class="col-auto">
                            <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                                <option value="">-- Semua Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('laporan.bulanan.pdf', ['bulan' => $bulan, 'kelas_id' => $kelasId]) }}" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fas fa-file-pdf"></i> Print PDF
                            </a>
                        </div>
                        {{-- kalau mau, button cari bisa dihapus --}}
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>No</th>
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
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->nama }}</td>
                                    <td>{{ $user->kelas->nama_kelas ?? '-' }}</td>
                                    <td>{{ $hadir }}</td>
                                    <td>{{ $izin }}</td>
                                    <td>{{ $sakit }}</td>
                                    <td>{{ $alpha }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
