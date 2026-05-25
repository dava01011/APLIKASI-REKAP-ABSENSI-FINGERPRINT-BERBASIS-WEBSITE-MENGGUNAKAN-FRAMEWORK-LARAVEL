<!-- Modal Hapus Hari Libur -->
<div class="modal fade" id="hapusLibur{{ $data->id }}" tabindex="-1"
    aria-labelledby="hapusLiburLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="hapusLiburLabel{{ $data->id }}">
                    <i class="fas fa-calendar-times me-2"></i> Hapus Hari Libur
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('pengaturan.hariLibur.hapus', $data->id) }}" method="POST">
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

                    <p>Anda akan menghapus hari libur berikut:</p>
                    <ul class="mb-3">
                        <li><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($data->tanggal_libur)->format('d F Y') }}
                        </li>
                        <li><strong>Keterangan:</strong> {{ $data->keterangan ?: '-' }}</li>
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
