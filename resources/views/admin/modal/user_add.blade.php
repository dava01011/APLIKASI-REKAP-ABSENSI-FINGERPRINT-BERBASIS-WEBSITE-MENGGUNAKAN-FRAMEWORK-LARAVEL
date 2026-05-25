<!-- Modal Tambah User -->
<div class="modal fade" id="tambahuser" tabindex="-1" aria-labelledby="addSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addSiswaLabel">
                    <i class="fas fa-user-plus me-2"></i> Tambah User Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                        <i class="fas fa-info-circle fa-lg me-2"></i>
                        <div>Pastikan data user diisi dengan benar sebelum disimpan.</div>
                    </div>


                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="nama"
                            placeholder="Masukkan nama user" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Role --</option>
                            <option value="admin">admin</option>
                            <option value="guru">guru</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="contoh: admin@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" name="password" id="password"
                            placeholder="Masukkan password untuk user" required>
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
