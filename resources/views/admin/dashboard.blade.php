@extends('layouts.mainLayout')

@section('title', 'Dashboard - Sistem Absensi')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div class="stat-value">142</div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </div>

    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div>
            <div class="stat-value">128</div>
            <div class="stat-label">Hadir Hari Ini</div>
        </div>
    </div>

    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <div>
            <div class="stat-value">5</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>

    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-user-times"></i>
        </div>
        <div>
            <div class="stat-value">9</div>
            <div class="stat-label">Tidak Hadir</div>
        </div>
    </div>
</div>

<!-- Content Sections -->
<div class="row">
    <div class="col-lg-8">
        <div class="content-section fade-in">
            <div class="section-header">
                <h2 class="section-title">Aktivitas Absensi Terbaru</h2>
                <button class="btn btn-custom">
                    <i class="fas fa-plus me-2"></i>Tambah Data
                </button>
            </div>

            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Dava Aria Guntoro</td>
                            <td>XII RPL B</td>
                            <td>07:15:32</td>
                            <td><span class="status-badge badge-success">Hadir</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Zidan Ahmad</td>
                            <td>XII RPL B</td>
                            <td>07:20:15</td>
                            <td><span class="status-badge badge-success">Hadir</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Rizki Aditya</td>
                            <td>XII RPL B</td>
                            <td>07:05:45</td>
                            <td><span class="status-badge badge-success">Hadir</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Jajang Olympus</td>
                            <td>XII RPL B</td>
                            <td>07:45:20</td>
                            <td><span class="status-badge badge-warning">Terlambat</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>Asep Ragnarok</td>
                            <td>XII RPL B</td>
                            <td>-</td>
                            <td><span class="status-badge badge-danger">Tidak Hadir</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-section fade-in">
            <div class="section-header">
                <h2 class="section-title">Dispensasi Terbaru</h2>
            </div>

            <div class="dispensasi-list">
                <div class="dispensasi-item">
                    <div class="dispensasi-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div class="dispensasi-content">
                        <div class="dispensasi-title">Izin Sakit</div>
                        <div class="dispensasi-desc">Dava Aria Guntoro - XII RPL B</div>
                    </div>
                </div>

                <div class="dispensasi-item">
                    <div class="dispensasi-icon">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="dispensasi-content">
                        <div class="dispensasi-title">Izin Keluar</div>
                        <div class="dispensasi-desc">Jajang Olympus - XII RPL B</div>
                    </div>
                </div>

                <div class="dispensasi-item">
                    <div class="dispensasi-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="dispensasi-content">
                        <div class="dispensasi-title">Izin Kepentingan</div>
                        <div class="dispensasi-desc">Rizki Aditya - XII RPL B</div>
                    </div>
                </div>

                <div class="dispensasi-item">
                    <div class="dispensasi-icon">
                        <i class="fas fa-tooth"></i>
                    </div>
                    <div class="dispensasi-content">
                        <div class="dispensasi-title">Izin Dokter</div>
                        <div class="dispensasi-desc">Zidan Ahmad - XII RPL B</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
