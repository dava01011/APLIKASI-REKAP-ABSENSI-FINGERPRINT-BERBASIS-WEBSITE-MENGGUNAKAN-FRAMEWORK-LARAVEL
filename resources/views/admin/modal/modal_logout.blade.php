<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="logoutLabel">
                    <i class="fas fa-sign-out-alt me-2"></i> Konfirmasi Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Form -->
            <form action="/logout" method="post">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-circle fa-lg me-2"></i>
                        <div>
                            Anda akan keluar dari akun ini.
                        </div>
                    </div>

                    <p class="mb-0 text-center"><strong>Apakah Anda yakin ingin logout?</strong></p>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="fas fa-sign-out-alt me-1"></i> Ya, Logout
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
