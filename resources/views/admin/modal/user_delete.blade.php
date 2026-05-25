<!-- Modal Nonaktifkan User -->
<div class="modal fade" id="hapususer{{ $data->id }}" tabindex="-1" aria-labelledby="hapusUserLabel{{ $data->id }}"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="hapusUserLabel{{ $data->id }}">
                    <i class="fas fa-user-slash me-2"></i> Nonaktifkan User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Form - PERBAIKI ACTION -->
            <form action="{{ route('hapus_user', $data->id) }}" method="POST">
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

                    <p>Anda akan <strong>menonaktifkan</strong> user berikut:</p>
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <strong>Nama:</strong><br>
                                    {{ $data->nama }}
                                </div>
                                <div class="col-6">
                                    <strong>Role:</strong><br>
                                    <span class="badge bg-{{ $data->role == 'admin' ? 'primary' : 'success' }}">
                                        {{ $data->role }}
                                    </span>
                                </div>
                            </div>
                            @if ($data->email)
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <strong>Email:</strong><br>
                                        {{ $data->email }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <small>
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Perhatian:</strong> User yang dinonaktifkan tidak akan bisa login dan tidak muncul
                            di daftar aktif,
                            tetapi data tetap tersimpan untuk keperluan laporan dan histori.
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
