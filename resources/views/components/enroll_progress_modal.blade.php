<!-- Modal Progress Enroll (Blocking) -->
<div class="modal fade" id="enrollProgressModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body text-center p-5">
                <!-- Spinner -->
                <div class="mb-4">
                    <div class="spinner-border text-primary" style="width: 60px; height: 60px;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <!-- User Name -->
                <h5 class="mb-2" id="enrollUserName">-</h5>
                <p class="text-muted mb-4" id="enrollStatusMessage">Memulai proses enroll...</p>

                <!-- Progress Bar -->
                <div class="progress mb-4" style="height: 8px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar"
                        id="enrollProgressBar" style="width: 0%">
                    </div>
                </div>

                <!-- Instruction -->
                <div class="alert alert-sm alert-info py-2 px-3 mb-0" role="alert">
                    <small id="enrollInstruction">Silakan letakkan jari pada sensor...</small>
                </div>

                <!-- Timer -->
                <small class="text-muted d-block mt-3">
                    Waktu: <strong id="enrollTimer">0</strong>s | FP ID: <strong id="enrollFpId">-</strong>
                </small>
            </div>

            <div class="modal-footer border-top py-2">
                <button type="button" class="btn btn-sm btn-danger" id="btnCancelEnroll">
                    <i class="fas fa-times me-1"></i> Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Cancel Enroll -->
<div class="modal fade" id="cancelEnrollConfirmModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0">
            <div class="modal-header bg-warning text-dark border-0">
                <h6 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Batalkan Proses Enroll?
                </h6>
            </div>
            <div class="modal-body">
                <p class="mb-3">Apakah Anda yakin ingin membatalkan proses enroll?</p>
                <div class="alert alert-warning py-2 px-3 mb-0" role="alert">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Siswa <strong id="cancelStudentName">-</strong> harus mengulangi proses enroll dari awal.
                    </small>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-sm btn-secondary" id="btnRejectCancel">
                    <i class="fas fa-times me-1"></i> Tidak
                </button>
                <button type="button" class="btn btn-sm btn-warning text-dark" id="btnConfirmCancel">
                    <i class="fas fa-check me-1"></i> Ya, Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .alert-sm {
        margin-bottom: 0 !important;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }

    /* Smooth progress animation */
    .progress-bar {
        transition: width 0.3s ease;
    }
</style>

<script>
    // Global variables untuk tracking progress enroll
    let enrollProgressInterval = null;
    let enrollTimerInterval = null;
    let enrollStartTime = null;
    let enrollProgress = 0;
    let isEnrolling = false;
    let currentUserId = null;

    // Langkah-langkah proses enroll dengan progress, pesan, dan instruksi
    const enrollSteps = [
        {
            progress: 20,
            message: 'Scanning jari pertama...',
            instruction: 'Letakkan jari pada sensor'
        },
        {
            progress: 40,
            message: 'Scan pertama berhasil!',
            instruction: 'Angkat jari dari sensor'
        },
        {
            progress: 60,
            message: 'Scanning jari kedua...',
            instruction: 'Tempelkan jari yang SAMA lagi'
        },
        {
            progress: 80,
            message: 'Memproses data...',
            instruction: 'Sedang menyimpan fingerprint'
        },
        {
            progress: 100,
            message: 'Memproses data...',
            instruction: 'Sedang menyimpan fingerprint'
        }
    ];

    let currentStepIndex = 0;

    /**
     * MENAMPILKAN MODAL PROGRESS ENROLL
     *
     * Fungsi: Menampilkan modal progress enroll dengan data user
     * Dipanggil oleh: Sistem ketika memulai proses enroll fingerprint
     *
     * Parameter:
     * - userId: ID user/siswa yang sedang di-enroll
     * - userName: Nama user/siswa
     * - fingerprintId: ID fingerprint yang akan digunakan
     */
    function showEnrollProgress(userId, userName, fingerprintId) {
        // Inisialisasi modal Bootstrap dengan konfigurasi blocking
        const modal = new bootstrap.Modal(document.getElementById('enrollProgressModal'), {
            backdrop: 'static',  // Tidak bisa tutup dengan klik outside
            keyboard: false      // Tidak bisa tutup dengan ESC key
        });

        // Set data awal pada elemen modal
        document.getElementById('enrollUserName').textContent = userName;
        document.getElementById('enrollFpId').textContent = fingerprintId;
        document.getElementById('enrollTimer').textContent = '0';
        document.getElementById('btnCancelEnroll').disabled = false;
        document.getElementById('btnCancelEnroll').innerHTML = '<i class="fas fa-times me-1"></i> Batalkan';

        // Reset state progress
        enrollProgress = 0;
        currentStepIndex = 0;
        isEnrolling = true;
        currentUserId = userId;

        // Set status awal
        updateProgressBar(0);
        updateEnrollStatus(enrollSteps[0].message, enrollSteps[0].instruction);

        // Tampilkan modal
        modal.show();

        // Mulai semua proses monitoring
        enrollStartTime = Date.now();
        startEnrollTimer();
        startEnrollProgressSimulation();
        startEnrollStatusCheck();
    }

    /**
     * UPDATE PROGRESS BAR
     *
     * Fungsi: Mengupdate tampilan progress bar berdasarkan persentase
     *
     * Parameter:
     * - percent: Persentase progress (0-100)
     */
    function updateProgressBar(percent) {
        const bar = document.getElementById('enrollProgressBar');
        bar.style.width = Math.min(percent, 100) + '%';
    }

    /**
     * UPDATE STATUS ENROLL
     *
     * Fungsi: Mengupdate pesan status dan instruksi pada modal
     *
     * Parameter:
     * - message: Pesan status yang ditampilkan
     * - instruction: Instruksi untuk user
     */
    function updateEnrollStatus(message, instruction) {
        document.getElementById('enrollStatusMessage').textContent = message;
        document.getElementById('enrollInstruction').textContent = instruction;
    }

    /**
     * MULAI TIMER ENROLL
     *
     * Fungsi: Menghitung waktu yang telah berlalu sejak enroll dimulai
     * dan melakukan timeout otomatis setelah 120 detik (2 menit)
     */
    function startEnrollTimer() {
        enrollTimerInterval = setInterval(() => {
            if (!isEnrolling) return;

            // Hitung waktu yang telah berlalu dalam detik
            const elapsed = Math.floor((Date.now() - enrollStartTime) / 1000);
            document.getElementById('enrollTimer').textContent = elapsed;

            // Timeout setelah 120 detik (2 menit)
            if (elapsed >= 120) {
                stopEnrollProgress();
                hideEnrollProgress();
                showErrorNotification('Enroll timeout! Proses melebihi 2 menit.');
            }
        }, 1000);
    }

    /**
     * MULAI SIMULASI PROGRESS ENROLL
     *
     * Fungsi: Mensimulasikan progress enroll secara visual
     * dengan pergerakan bertahap setiap 3 detik
     */
    function startEnrollProgressSimulation() {
        let stepTimer = 0;

        enrollProgressInterval = setInterval(() => {
            if (!isEnrolling) return;

            stepTimer++;

            // Maju ke step berikutnya setiap 3 detik
            if (stepTimer % 3 === 0 && currentStepIndex < enrollSteps.length - 1) {
                advanceToNextStep();
            }

            // Animasi progress smooth antar steps
            if (currentStepIndex < enrollSteps.length - 1) {
                const currentProgress = enrollSteps[currentStepIndex].progress;
                const nextProgress = enrollSteps[currentStepIndex + 1].progress;
                const progressIncrement = (nextProgress - currentProgress) / 30; // 30 frame per step

                if (enrollProgress < nextProgress) {
                    enrollProgress += progressIncrement;
                    updateProgressBar(enrollProgress);
                }
            } else {
                // Jika sudah di step terakhir, set progress ke 100%
                updateProgressBar(100);
            }
        }, 100); // Update setiap 100ms
    }

    /**
     * MAJU KE STEP BERIKUTNYA
     *
     * Fungsi: Memajukan proses ke step berikutnya dalam alur enroll
     */
    function advanceToNextStep() {
        if (currentStepIndex < enrollSteps.length - 1) {
            currentStepIndex++;
            const step = enrollSteps[currentStepIndex];
            enrollProgress = step.progress;
            updateProgressBar(step.progress);
            updateEnrollStatus(step.message, step.instruction);
        }
    }

    /**
     * MULAI PEMANTAUAN STATUS DARI SERVER
     *
     * Fungsi: Mengecek status enroll secara real-time dari server
     * setiap 2 detik untuk mengetahui kapan proses selesai
     */
    function startEnrollStatusCheck() {
        const statusCheckInterval = setInterval(() => {
            if (!isEnrolling) {
                clearInterval(statusCheckInterval);
                return;
            }

            // Fetch status dari endpoint server
            fetch('/api/enroll-progress')
                .then(res => res.json())
                .then(data => {
                    if (!data.is_enrolling) {
                        // Enroll sudah selesai di server
                        clearInterval(statusCheckInterval);
                        isEnrolling = false;

                        // Tunggu animasi selesai kemudian tutup modal
                        setTimeout(() => {
                            stopEnrollProgress();
                            hideEnrollProgress();
                            showSuccessNotification('Enroll berhasil!');
                            setTimeout(() => location.reload(), 2000);
                        }, 500);
                    }
                })
                .catch(err => {
                    console.error('Error checking enroll status:', err);
                });
        }, 2000); // Check setiap 2 detik
    }

    /**
     * BERHENTIKAN SEMUA PROGRESS ENROLL
     *
     * Fungsi: Membersihkan semua interval dan menghentikan proses
     */
    function stopEnrollProgress() {
        isEnrolling = false;

        if (enrollProgressInterval) {
            clearInterval(enrollProgressInterval);
            enrollProgressInterval = null;
        }
        if (enrollTimerInterval) {
            clearInterval(enrollTimerInterval);
            enrollTimerInterval = null;
        }
    }

    /**
     * SEMBUNYIKAN MODAL PROGRESS ENROLL
     *
     * Fungsi: Menutup modal progress dan membersihkan state
     */
    function hideEnrollProgress() {
        const modal = bootstrap.Modal.getInstance(document.getElementById('enrollProgressModal'));
        if (modal) {
            modal.hide();
        }
        stopEnrollProgress();
    }

    /**
     * TAMPILKAN NOTIFIKASI SUKSES
     *
     * Fungsi: Menampilkan notifikasi sukses menggunakan sistem yang ada
     * atau fallback ke alert biasa
     */
    function showSuccessNotification(message) {
        if (typeof showNotification === 'function') {
            showNotification('enroll_success', message, null);
        } else {
            alert(message);
        }
    }

    /**
     * TAMPILKAN NOTIFIKASI ERROR
     *
     * Fungsi: Menampilkan notifikasi error menggunakan sistem yang ada
     * atau fallback ke alert biasa
     */
    function showErrorNotification(message) {
        if (typeof showNotification === 'function') {
            showNotification('enroll_fail', message, null);
        } else {
            alert(message);
        }
    }

    // EVENT LISTENERS

    /**
     * TOMBOL BATALKAN - Tampilkan modal konfirmasi
     */
    document.getElementById('btnCancelEnroll').addEventListener('click', function() {
        // Set nama siswa di modal konfirmasi
        const studentName = document.getElementById('enrollUserName').textContent;
        document.getElementById('cancelStudentName').textContent = studentName;

        // Tampilkan modal konfirmasi cancel
        const confirmModal = new bootstrap.Modal(document.getElementById('cancelEnrollConfirmModal'), {
            backdrop: 'static',
            keyboard: false
        });
        confirmModal.show();
    });

    /**
     * TOMBOL TOLAK BATAL - Tutup modal konfirmasi
     */
    document.getElementById('btnRejectCancel').addEventListener('click', function() {
        bootstrap.Modal.getInstance(document.getElementById('cancelEnrollConfirmModal')).hide();
    });

    /**
     * TOMBOL KONFIRMASI BATAL - Proses pembatalan enroll
     */
    document.getElementById('btnConfirmCancel').addEventListener('click', async function() {
        // Disable tombol dan tampilkan loading state
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Membatalkan...';

        try {
            // Kirim request cancel ke server
            const response = await fetch('/api/cancel-enroll', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                // Tutup modal konfirmasi
                bootstrap.Modal.getInstance(document.getElementById('cancelEnrollConfirmModal')).hide();

                // Hentikan progress dan tampilkan notifikasi
                stopEnrollProgress();
                hideEnrollProgress();
                showErrorNotification('Proses enroll dibatalkan');
                setTimeout(() => location.reload(), 1500);
            } else {
                throw new Error(data.message || 'Gagal membatalkan');
            }
        } catch (error) {
            console.error('Cancel Enroll Error:', error);
            showErrorNotification(error.message);

            // Reset tombol ke state semula
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-check me-1"></i> Ya, Batalkan';
        }
    });

    /**
     * CLEANUP SAAT MODAL DITUTUP
     * Memastikan semua interval dihentikan ketika modal ditutup
     */
    document.getElementById('enrollProgressModal').addEventListener('hidden.bs.modal', function() {
        stopEnrollProgress();
    });
</script>
