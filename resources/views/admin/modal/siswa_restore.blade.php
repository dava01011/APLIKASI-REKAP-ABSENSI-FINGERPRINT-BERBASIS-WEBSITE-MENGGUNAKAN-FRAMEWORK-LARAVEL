<!-- Modal Aktifkan Kembali Siswa -->
<div class="modal fade" id="restoreSiswa{{ $data->id }}" tabindex="-1"
    aria-labelledby="restoreSiswaLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="restoreSiswaLabel{{ $data->id }}">
                    <i class="fas fa-user-graduate me-2"></i> Aktifkan Kembali Siswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.siswa.restore', $data->id) }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>
                            <strong>INFORMASI!</strong> Siswa akan diaktifkan kembali ke sistem.
                        </div>
                    </div>

                    <p>Anda akan <strong>mengaktifkan kembali</strong> siswa berikut:</p>
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <strong>NIS:</strong><br>
                                    {{ $data->NIS }}
                                </div>
                                <div class="col-6">
                                    <strong>Nama:</strong><br>
                                    {{ $data->nama }}
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <strong>Kelas:</strong><br>
                                    {{ $data->kelas->nama_kelas ?? '-' }}
                                </div>
                                <div class="col-6">
                                    <strong>Status Fingerprint:</strong><br>
                                    @if ($data->is_enrolled)
                                        <span class="badge bg-success">Terenroll</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Terenroll</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <strong>Dinonaktifkan Pada:</strong><br>
                                    <span class="text-muted">
                                        @if ($data->deleted_at)
                                            {{ $data->deleted_at->format('d/m/Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-success mb-0">
                        <small>
                            <i class="fas fa-check-circle me-1"></i>
                            <strong>Setelah diaktifkan:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Siswa akan muncul di daftar aktif</li>
                                <li>Siswa dapat melakukan absen kembali</li>
                                <li>Semua data presensi historis tetap terjaga</li>
                                <li>Status fingerprint tetap sama seperti sebelumnya</li>
                            </ul>
                        </small>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-user-check me-1"></i> Ya, Aktifkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
