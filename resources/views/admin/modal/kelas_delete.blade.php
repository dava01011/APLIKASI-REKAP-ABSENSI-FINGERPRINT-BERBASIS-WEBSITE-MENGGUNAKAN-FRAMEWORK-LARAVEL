<!-- Modal Hapus User -->
<div class="modal fade" id="hapuskelas{{ $data->id }}" tabindex="-1"
    aria-labelledby="hapusKelasLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="hapusKelasLabel{{ $data->id }}">
                    <i class="fas fa-user-times me-2"></i> Hapus User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('hapus_kelas', $data->id) }}" method="post">
                @csrf
                @method('DELETE')

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                        <div>
                            <strong>PERINGATAN!</strong> Tindakan ini tidak bisa dibatalkan.
                        </div>
                    </div>

                    <p>Anda akan menghapus data user berikut:</p>
                    <ul class="mb-3">
                        <li><strong>Nama Kelas:</strong> {{ $data->nama_kelas }}</li>
                        <li><strong>Deskripsi:</strong> {{ $data->deskripsi }}</li>
                    </ul>

                    <p class="text-danger mb-0"><strong>Apakah Anda yakin ingin melanjutkan?</strong></p>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
