<!-- Modal Aktifkan Kembali User -->
<div class="modal fade" id="restoreUser{{ $data->id }}" tabindex="-1"
    aria-labelledby="restoreUserLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="restoreUserLabel{{ $data->id }}">
                    <i class="fas fa-user-check me-2"></i> Aktifkan Kembali User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.user.restore', $data->id) }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>
                            <strong>INFORMASI!</strong> User akan diaktifkan kembali ke sistem.
                        </div>
                    </div>

                    <p>Anda akan <strong>mengaktifkan kembali</strong> user berikut:</p>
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
                            <div class="row mt-2">
                                <div class="col-12">
                                    <strong>Dinonaktifkan Pada:</strong><br>
                                    <span class="text-muted">
                                        {{ $data->deleted_at->format('d/m/Y H:i') }}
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
                                <li>User akan muncul di daftar aktif</li>
                                <li>User dapat login kembali ke sistem</li>
                                <li>Semua data historis tetap terjaga</li>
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
