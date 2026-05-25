<!-- Modal Nonaktifkan Siswa -->
<div class="modal fade" id="hapussiswa{{ $data->id }}" tabindex="-1"
    aria-labelledby="hapusSiswaLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="hapusSiswaLabel{{ $data->id }}">
                    <i class="fas fa-user-slash me-2"></i> Nonaktifkan Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('hapus_siswa', $data->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>
                            <strong>INFORMASI!</strong> Data akan dinonaktifkan tetapi tetap tersimpan.
                        </div>
                    </div>

                    <p>Anda akan <strong>menonaktifkan</strong> siswa berikut:</p>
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
                                        <span class="badge bg-warning">Belum Terenroll</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <small>
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Perhatian:</strong> Siswa yang dinonaktifkan:
                            <ul class="mb-0 mt-1">
                                <li>Tidak akan bisa absen</li>
                                <li>Tidak muncul di daftar aktif</li>
                                <li>Data presensi dan histori tetap tersimpan</li>
                                <li>Dapat diaktifkan kembali kapan saja</li>
                            </ul>
                        </small>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-user-slash me-1"></i> Ya, Nonaktifkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
