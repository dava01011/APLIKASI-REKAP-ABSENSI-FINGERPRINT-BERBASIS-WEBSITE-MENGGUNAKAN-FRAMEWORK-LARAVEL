<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan Presensi</title>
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
        {{-- <img src="{{ asset('img/SMK_TI_LOGO.png') }}" alt="Logo"
     style="width:70px; position:absolute; left:50px; top:20px;"> --}}

        <h2>SMK TI PEMBANGUNAN CIMAHI</h2>
        <h4>Laporan Bulanan Presensi</h4>
        <p>Bulan: {{ \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jumlah Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $userId => $presensiList)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $presensiList->first()->user->NIS ?? '-' }}</td>
                    <td>{{ $presensiList->first()->user->nama ?? '-' }}</td>
                    <td>{{ $presensiList->first()->user->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ $presensiList->where('status', 'hadir')->count() }}</td>
                    <td>{{ $presensiList->where('status', 'izin')->count() }}</td>
                    <td>{{ $presensiList->where('status', 'sakit')->count() }}</td>
                    <td>{{ $presensiList->where('status', 'alpha')->count() }}</td>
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
