@extends('layouts.mainLayout')

@section('content')
<div class="container">
    <h3 class="mb-4">Laporan Presensi Harian ({{ $tanggal }})</h3>

    <div class="row">
        <div class="col-lg-12">
            <div class="content-section fade-in">

                <div class="section-header d-flex justify-content-between align-items-center mb-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i> Data User
                    </h6>

                    <form method="get" action="{{ route('laporan.harian') }}" class="d-flex align-items-center gap-2">
                        <input
                            type="date"
                            name="tanggal"
                            value="{{ $tanggal }}"
                            class="form-control form-control-sm"
                            onchange="this.form.submit()"
                        >
                        <select
                            name="kelas_id"
                            class="form-select form-select-sm"
                            onchange="this.form.submit()"
                        >
                            <option value="">-- Semua Kelas --</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <div class="col-auto">
                        <a
                            href="{{ route('laporan.harian.pdf', ['tanggal' => $tanggal, 'kelas_id' => request('kelas_id')]) }}"
                            target="_blank"
                            class="btn btn-danger btn-sm"
                        >
                            <i class="fas fa-file-pdf"></i> Print PDF
                        </a>
                    </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="width: 50px;">No</th>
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
                                    <td>{{ $data->user->nama }}</td>
                                    <td>{{ $data->user->kelas->nama_kelas ?? '-' }}</td>
                                    <td class="text-center">{{ ucfirst($data->status) }}</td>
                                    <td class="text-center">{{ $data->presensi->jam_masuk ?? '-' }}</td>
                                    <td class="text-center">{{ $data->presensi->jam_pulang ?? '-' }}</td>
                                    <td class="text-center">{{ $data->dispensasi ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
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
</div>
@endsection
