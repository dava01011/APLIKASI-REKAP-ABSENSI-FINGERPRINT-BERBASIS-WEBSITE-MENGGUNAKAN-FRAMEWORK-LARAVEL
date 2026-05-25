@extends('layouts.mainLayout')

@section('title', 'Admin - Pengaturan Sistem')

@section('content')
    <div class="container-fluid">

        {{-- ALERTS --}}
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

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- PAGE TITLE --}}
        <h1 class="h3 mb-4 text-gray-800">Pengaturan Sistem</h1>

        {{-- CARD: Tombol Pengaturan --}}
        <div class="card shadow mb-4 fade-in">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-tools me-2"></i> Tombol Pengaturan
                </h6>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    {{-- RESET SYSTEM --}}
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light fade-in">
                            <button class="btn btn-danger w-100" onclick="confirmResetSystem()">
                                <i class="fas fa-trash-restore me-2"></i> Reset System
                            </button>
                            <small class="text-muted d-block text-center mt-2">
                                Menghapus seluruh fingerprint & status siswa.
                            </small>
                        </div>
                    </div>

                    {{-- CLEAR CACHE --}}
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light fade-in">
                            <button class="btn btn-warning text-dark w-100" data-bs-toggle="modal"
                                data-bs-target="#clearCacheModal">
                                <i class="fas fa-broom me-2"></i> Clear Cache
                            </button>
                            <small class="text-muted d-block text-center mt-2">
                                Membersihkan cache Laravel & konfigurasi.
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- CARD: Hari Libur --}}
        <div class="card shadow mb-4 fade-in">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-day me-2"></i> Pengaturan Hari Libur
                </h6>
            </div>

            <div class="card-body">
                <form id="formHariLibur" action="{{ route('pengaturan.hariLibur.tambah') }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label mb-1">Tanggal Libur</label>
                            <input type="date" name="tanggal_libur" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm"
                                placeholder="Misal: Tahun Baru">
                        </div>
                        <div class="col-md-2 align-self-end">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-plus me-2"></i> Tambah
                            </button>
                        </div>
                    </div>
                </form>

                <hr class="mt-2 mb-2">
                <h6 class="fw-semibold">Daftar Hari Libur</h6>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableHariLibur">
                            @foreach ($hariLibur as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($data->tanggal_libur)->format('d/m/Y') }}</td>
                                    <td>{{ $data->keterangan }}</td>
                                    <td class="text-center">
                                        {{-- Tombol Edit --}}
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#editLibur{{ $data->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapusLibur{{ $data->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- CARD: Jam Belajar --}}
        <div class="card shadow mb-4 fade-in">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas bi-clock-day me-2"></i> Pengaturan Jam Pembelajaran
                </h6>
            </div>

            <div class="card-body">
                <form id="formJamBelajar" action="{{ route('pengaturan.jamBelajar.tambah') }}" method="POST">
                    @csrf
                    <div class="row g-2">

                        <div class="col-md-4">
                            <label class="form-label mb-1">Hari</label>
                            <input type="text" name="hari" class="form-control form-control-sm"
                                placeholder="Misal: Senin">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label mb-1">Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label mb-1">Jam Pulang</label>
                            <input type="time" name="jam_pulang" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-2 align-self-end">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-plus me-2"></i> Tambah
                            </button>
                        </div>
                    </div>
                </form>

                <hr class="mt-2 mb-2">
                <h6 class="fw-semibold">Daftar Hari & Jam Pembelajaran</h6>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Hari</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableJamBelajar">
                            @foreach ($jam_belajar as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->hari }}</td>
                                    <td>{{ $data->jam_masuk  }}</td>
 <td>{{ $data->jam_pulang  }}</td>
                                    <td class="text-center">
                                        {{-- Tombol Edit --}}
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#editJam{{ $data->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapusJam{{ $data->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        {{-- Modal Konfirmasi Reset System --}}
        <div class="modal fade" id="resetSystemModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>Reset Complete System
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="resetInitial">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>PERINGATAN!</strong>
                            </div>
                            <p><strong>Tindakan ini akan:</strong></p>
                            <ul>
                                <li>Menghapus SEMUA fingerprint di ESP32 sensor</li>
                                <li>Reset status enrollment semua siswa</li>
                                <li>Hapus semua fingerprint_id di database</li>
                                <li>Anda harus enroll ulang SEMUA siswa</li>
                            </ul>
                            <p class="text-danger"><strong>Tindakan ini TIDAK BISA dibatalkan!</strong></p>
                            <p>Ketik <code>RESET</code> untuk konfirmasi:</p>
                            <input type="text" class="form-control" id="resetConfirmText" placeholder="Ketik RESET">
                        </div>

                        <div id="resetProgress" class="d-none">
                            <div class="text-center">
                                <div class="spinner-border text-danger mb-3" style="width: 3rem; height: 3rem;"></div>
                                <h5>Sedang mereset system...</h5>
                                <p class="text-muted">ESP32 akan reset sensor dalam 10 detik</p>
                            </div>
                        </div>

                        <div id="resetSuccess" class="d-none">
                            <div class="text-center">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h5 class="text-success">Reset Berhasil!</h5>
                                <p id="resetSuccessText"></p>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-1"></i>
                                    ESP32 sedang menghapus semua fingerprint. Tunggu 30 detik.
                                </div>
                                <small class="text-muted">Halaman akan refresh otomatis...</small>
                            </div>
                        </div>

                        <div id="resetError" class="d-none">
                            <div class="text-center">
                                <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                                <h5 class="text-danger">Reset Gagal!</h5>
                                <p id="resetErrorText"></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelReset">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="button" class="btn btn-danger" id="btnConfirmReset">
                            <i class="fas fa-trash-restore me-1"></i> Ya, Reset Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Clear Cache --}}
        <div class="modal fade" id="clearCacheModal" tabindex="-1" aria-labelledby="clearCacheLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="clearCacheLabel">
                            <i class="fas fa-broom me-2"></i> Konfirmasi Clear Cache
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form id="formClearCache" action="{{ route('pengaturan.clearCache') }}" method="POST">
                        @csrf
                        <div class="modal-body text-center">
                            <p class="mb-2">Apakah Anda yakin ingin clear cache?</p>
                            <small class="text-muted">Tindakan ini akan menyegarkan sistem & konfigurasi.</small>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="fas fa-check me-1"></i> Ya, Clear Cache
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Semua modal taruh di luar container utama --}}
        @foreach ($hariLibur as $data)
            @include('admin.modal.hariLibur_edit')
            @include('admin.modal.hariLibur_delete')
        @endforeach
    </div>

    <script>
        // ========== RESET SYSTEM FUNCTIONS ==========
        function confirmResetSystem() {
            const modal = new bootstrap.Modal(document.getElementById('resetSystemModal'));

            // Reset tampilan
            document.getElementById('resetInitial').classList.remove('d-none');
            document.getElementById('resetProgress').classList.add('d-none');
            document.getElementById('resetSuccess').classList.add('d-none');
            document.getElementById('resetError').classList.add('d-none');
            document.getElementById('btnConfirmReset').classList.remove('d-none');
            document.getElementById('btnConfirmReset').disabled = false;
            document.getElementById('btnCancelReset').disabled = false;
            document.getElementById('resetConfirmText').value = '';

            modal.show();
        }

        // ========== CLEAR CACHE ==========


        // ========== FORM JAM KERJA ==========


        // ========== RESET CONFIRM BUTTON ==========
        document.getElementById('btnConfirmReset').addEventListener('click', async function() {
            const confirmText = document.getElementById('resetConfirmText').value;

            if (confirmText !== 'RESET') {
                alert('Ketik RESET dengan huruf kapital untuk konfirmasi!');
                return;
            }

            console.log('=== RESET SYSTEM INITIATED ===');

            this.disabled = true;
            document.getElementById('btnCancelReset').disabled = true;

            document.getElementById('resetInitial').classList.add('d-none');
            document.getElementById('resetProgress').classList.remove('d-none');

            try {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 15000);

                const response = await fetch('/api/admin/reset-complete-system', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    signal: controller.signal
                });

                clearTimeout(timeoutId);

                console.log('Response Status:', response.status);
                const data = await response.json();
                console.log('Response Data:', data);

                if (response.ok && data.status === 'success') {
                    console.log('=== RESET SUCCESS ===');

                    document.getElementById('resetProgress').classList.add('d-none');
                    document.getElementById('resetSuccess').classList.remove('d-none');
                    document.getElementById('btnConfirmReset').classList.add('d-none');

                    document.getElementById('resetSuccessText').innerHTML =
                        `<strong>${data.data.users_reset} siswa</strong> berhasil direset.<br>` +
                        `ESP32 akan menghapus <strong>semua fingerprint</strong> dalam 10 detik.`;

                    // Polling status reset ESP32
                    let pollCount = 0;
                    const pollInterval = setInterval(async () => {
                        pollCount++;

                        const statusResponse = await fetch('/api/admin/check-reset-status');
                        const statusData = await statusResponse.json();

                        console.log('Poll #' + pollCount + ':', statusData);

                        if (!statusData.is_resetting || pollCount > 20) {
                            clearInterval(pollInterval);

                            setTimeout(() => {
                                bootstrap.Modal.getInstance(document.getElementById(
                                    'resetSystemModal')).hide();
                                location.reload();
                            }, 3000);
                        }
                    }, 2000);

                } else {
                    throw new Error(data.message || 'Reset gagal');
                }

            } catch (error) {
                console.error('=== RESET ERROR ===', error);

                let errorMessage = 'Terjadi kesalahan';

                if (error.name === 'AbortError') {
                    errorMessage = 'Request timeout! Server tidak merespon.';
                } else if (error.message) {
                    errorMessage = error.message;
                }

                document.getElementById('resetProgress').classList.add('d-none');
                document.getElementById('resetError').classList.remove('d-none');
                document.getElementById('resetErrorText').innerText = errorMessage;

                document.getElementById('btnConfirmReset').disabled = false;
                document.getElementById('btnCancelReset').disabled = false;
            }
        });

        // ========== FORM HARI LIBUR ==========
        document.getElementById('formHariLibur').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menambah...';

            // Submit form biasa (bukan AJAX) agar bisa redirect dengan session flash
            form.submit();
        });

        // ========== CLEAR CACHE ==========
        document.getElementById('formClearCache').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Sedang diproses...';

            // Submit form biasa
            form.submit();
        });
    </script>

@endsection
