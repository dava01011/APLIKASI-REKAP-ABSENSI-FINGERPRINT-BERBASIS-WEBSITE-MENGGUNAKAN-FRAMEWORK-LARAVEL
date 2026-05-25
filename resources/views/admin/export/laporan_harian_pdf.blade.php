<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian Presensi</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2,
        .header h4 {
            margin: 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }

        .footer .ttd {
            width: 200px;
            float: right;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="header">
        {{-- <img src="{{ asset('img/LOGO_SMK_TI.png') }}" alt="Logo"
            style="width:50px; position:absolute; left:50px; top:20px;"> --}}
        <h2>SMK TI PEMBANGUNAN CIMAHI </h2>
        <h4>Laporan Harian Presensi</h4>
        <p>Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Dispensasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $key => $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->user->NIS ?? '-' }}</td>
                    <td>{{ $row->user->nama ?? '-' }}</td>
                    <td>{{ $row->user->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ ucfirst($row->status) }}</td>
                    <td>{{ $row->jam_masuk ?? '-' }}</td>
                    <td>{{ $row->jam_pulang ?? '-' }}</td>
                    <td>{{ $row->dispensasi ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="ttd">
            <p>Cimahi, {{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</p>
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p><b>dr. kang kdm</b></p>
        </div>
    </div>
</body>

</html>
