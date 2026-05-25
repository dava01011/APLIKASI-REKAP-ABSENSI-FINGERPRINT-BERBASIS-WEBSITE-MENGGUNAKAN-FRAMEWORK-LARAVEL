<!-- Modal Tambah Siswa -->
<div class="modal fade" id="tambahsiswa" tabindex="-1" aria-labelledby="addSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addSiswaLabel">
                    <i class="fas fa-user-plus me-2"></i> Tambah Siswa Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>Pastikan data siswa diisi dengan benar sebelum disimpan.</div>
                    </div>

                    <div class="mb-3">
                        <label for="NIS" class="form-label fw-semibold">NIS</label>
                        <input type="number" class="form-control" name="NIS" id="NIS"
                            placeholder="Masukkan NIS siswa" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="nama"
                            placeholder="Masukkan nama siswa" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas_id" class="form-label fw-semibold">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-select" required>
                            <option value="" selected disabled>-- Pilih kelas --</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="contoh: siswa@email.com" required>
                    </div>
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
