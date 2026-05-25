<!-- Modal Konfirmasi Enroll -->
<div class="modal fade" id="confirmEnroll" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-dark">
                    <i class="fas fa-fingerprint me-2"></i>Konfirmasi Enroll Fingerprint
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Initial -->
                <div id="enrollInitial">
                    <div class="text-center mb-3">
                        <i class="fas fa-fingerprint fa-4x text-warning"></i>
                    </div>
                    <p id="enrollText" class="text-center mb-3"></p>
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Setelah klik "Ya, Mulai Enroll", modal progress akan muncul dan memblokir semua interaksi
                            hingga proses selesai.
                        </small>
                    </div>
                </div>

                <!-- Loading -->
                <div id="enrollLoading" class="d-none">
                    <div class="text-center">
                        <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;"></div>
                        <h5>Mengirim perintah ke ESP32...</h5>
                        <p class="text-muted">Harap tunggu</p>
                    </div>
                </div>

                <!-- Error -->
                <div id="enrollError" class="d-none">
                    <div class="text-center">
                        <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                        <h5 class="text-danger">Gagal!</h5>
                        <p id="enrollErrorText" class="text-muted"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelConfirm">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-success" id="btnConfirmEnroll">
                    <i class="fas fa-check me-1"></i> Ya, Mulai Enroll
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentEnrollUserId = null;
    let currentEnrollUserName = null;

    function showEnrollModal(userId, userName) {
        currentEnrollUserId = userId;
        currentEnrollUserName = userName;

        const modal = new bootstrap.Modal(document.getElementById('confirmEnroll'));
        document.getElementById('enrollText').innerText =
            `Apakah Anda yakin ingin enroll fingerprint untuk ${userName}?`;

        // Reset tampilan
        document.getElementById('enrollInitial').classList.remove('d-none');
        document.getElementById('enrollLoading').classList.add('d-none');
        document.getElementById('enrollError').classList.add('d-none');
        document.getElementById('btnConfirmEnroll').classList.remove('d-none');
        document.getElementById('btnConfirmEnroll').disabled = false;
        document.getElementById('btnCancelConfirm').disabled = false;

        modal.show();
    }

    document.getElementById('btnConfirmEnroll').addEventListener('click', async function() {
        if (!currentEnrollUserId) {
            alert('❌ Error: User ID tidak ditemukan');
            return;
        }

        // Disable buttons
        this.disabled = true;
        document.getElementById('btnCancelConfirm').disabled = true;

        // Show loading
        document.getElementById('enrollInitial').classList.add('d-none');
        document.getElementById('enrollLoading').classList.remove('d-none');

        try {
            const response = await fetch('/api/admin/trigger-enroll', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: currentEnrollUserId
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                // ✅ SUKSES: Hide konfirmasi modal
                const confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmEnroll'));
                confirmModal.hide();

                // 🔒 SHOW PROGRESS MODAL (dengan delay kecil untuk smooth transition)
                setTimeout(() => {
                    showEnrollProgress(
                        data.data.user_id,
                        data.data.name,
                        data.data.fingerprint_id
                    );
                }, 300);

            } else {
                throw new Error(data.message || 'Gagal trigger enroll');
            }
        } catch (error) {
            console.error('Error:', error);

            // Show error
            document.getElementById('enrollLoading').classList.add('d-none');
            document.getElementById('enrollError').classList.remove('d-none');
            document.getElementById('enrollErrorText').innerText = error.message;

            // Hide confirm button, only show close
            document.getElementById('btnConfirmEnroll').classList.add('d-none');
            document.getElementById('btnCancelConfirm').disabled = false;
            document.getElementById('btnCancelConfirm').innerHTML =
                '<i class="fas fa-times me-1"></i> Tutup';
        }
    });

    // Reset saat modal ditutup
    document.getElementById('confirmEnroll').addEventListener('hidden.bs.modal', function() {
        currentEnrollUserId = null;
        currentEnrollUserName = null;
    });
</script>
