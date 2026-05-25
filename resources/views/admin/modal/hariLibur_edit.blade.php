<!-- Modal Edit Hari Libur -->
<div class="modal fade" id="editLibur{{ $data->id }}" tabindex="-1" aria-labelledby="editLiburLabel{{ $data->id }}"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editLiburLabel{{ $data->id }}">
                    <i class="fas fa-edit me-2"></i> Edit Hari Libur
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('pengaturan.hariLibur.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Body -->
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_tanggal_libur{{ $data->id }}" class="form-label">Tanggal Libur</label>
                        <input type="date" class="form-control" id="edit_tanggal_libur{{ $data->id }}"
                            name="tanggal_libur" value="{{ $data->tanggal_libur }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_keterangan{{ $data->id }}" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="edit_keterangan{{ $data->id }}"
                            name="keterangan" value="{{ $data->keterangan }}" placeholder="Misal: Tahun Baru">
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
