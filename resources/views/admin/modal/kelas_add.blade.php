<!-- Modal Tambah Siswa -->
<div class="modal fade" id="tambahkelas" tabindex="-1" aria-labelledby="addSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addSiswaLabel">
                    <i class="fas fa-user-plus me-2"></i> Tambah Kelas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>Pastikan data kelas diisi dengan benar sebelum disimpan.</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label fw-semibold">Nama kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" id="nama_kelas"
                            placeholder="Masukkan nama kelas" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi" id="deskripsi"
                            placeholder="Masukkan deskripsi kelas (opsional)">
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
            </form>
        </div>
    </div>
</div>
