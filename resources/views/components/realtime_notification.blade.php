{{-- ========== NOTIFICATION SYSTEM WITH IMPROVED UI ========== --}}

<!-- Real-time Notification Toast -->
<div id="realtimeNotification" class="position-fixed top-0 end-0 p-3" style="z-index: 10000; margin-top: 80px;">
    <div id="notificationToast" class="toast" role="alert">
        <div class="toast-header" id="notificationHeader">
            <i class="fas fa-fingerprint me-2" id="notificationIcon"></i>
            <strong class="me-auto" id="notificationTitle">Notifikasi</strong>
            <small id="notificationTime">baru saja</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="notificationBody"></div>
    </div>
</div>

<style>
    .toast {
        min-width: 380px;
        max-width: 500px;
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2);
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .toast-header {
        font-weight: 600;
        border-bottom: 3px solid rgba(0, 0, 0, 0.1);
        padding: 12px 16px;
    }

    .toast-header.bg-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .toast-header.bg-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }

    .toast-header.bg-danger {
        background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
        color: white;
    }

    .toast-header.bg-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .toast-header.bg-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .toast-body {
        padding: 16px;
        background: #ffffff;
    }

    .toast-body .alert {
        margin: 8px 0 0 0;
        border-radius: 6px;
        font-size: 13px;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .toast-body .alert-light {
        background-color: #f8f9fa;
        border-color: #e0e0e0;
        color: #333;
    }

    .toast-body .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    .toast-body .alert-warning {
        background-color: #fff3cd;
        border-color: #ffeaa7;
        color: #856404;
    }

    .toast-body .badge {
        font-size: 11px;
        padding: 4px 8px;
    }

    .toast-body small {
        line-height: 1.8;
        display: block;
    }

    .toast-body strong {
        color: #333;
        font-weight: 600;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .toast.show {
        animation: slideInRight 0.4s ease-out;
    }

    .fa-spin {
        animation: fa-spin 2s infinite linear;
    }

    @keyframes fa-spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Styling untuk info box khusus */
    .info-box {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-left: 4px solid #667eea;
        padding: 10px 12px;
        border-radius: 4px;
        margin-top: 10px;
    }

    .info-box.warning {
        background: linear-gradient(135deg, #fff5e1 0%, #ffe0b2 100%);
        border-left-color: #ff9800;
    }

    .info-box.success {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-left-color: #4caf50;
    }

    .countdown-timer {
        font-size: 14px;
        font-weight: bold;
        color: #ff6a00;
        margin-top: 8px;
    }

    .message-detail {
        font-size: 13px;
        color: #555;
        margin-top: 6px;
        line-height: 1.6;
    }
</style>

<script>
    // ========== GLOBAL STATE ==========
    let lastProcessedTimestamp = 0;
    let pollingInterval = null;
    let isPageRefreshing = false;
    let processedNotifications = new Set();

    /**
     * ESCAPE HTML UNTUK KEAMANAN
     *
     * Fungsi: Mencegah XSS attack dengan mengescape karakter HTML
     *
     * Parameter:
     * - unsafe: String yang perlu di-escape
     *
     * Return: String yang sudah aman untuk ditampilkan di HTML
     */
    function escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return '';
        return unsafe
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    /**
     * FORMAT WAKTU UNTUK COUNTDOWN
     *
     * Fungsi: Mengkonversi detik menjadi format waktu yang mudah dibaca
     *
     * Parameter:
     * - seconds: Jumlah detik
     *
     * Return: String format waktu (contoh: "2 jam 30 menit")
     */
    function formatTimeRemaining(seconds) {
        if (seconds <= 0) return "Sekarang";

        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;

        if (hours > 0) {
            return `${hours} jam ${minutes} menit`;
        } else if (minutes > 0) {
            return `${minutes} menit ${secs} detik`;
        } else {
            return `${secs} detik`;
        }
    }

    /**
     * TAMPILKAN NOTIFIKASI (SATU KALI PER EVENT) - UI YANG DITINGKATKAN
     *
     * Fungsi: Menampilkan notifikasi toast dengan styling yang berbeda
     * berdasarkan jenis event
     *
     * Parameter:
     * - type: Jenis notifikasi (enroll_start, enroll_success, dll)
     * - message: Pesan utama notifikasi
     * - data: Data tambahan untuk ditampilkan
     * - timestamp: Timestamp event untuk tracking
     */
    function showNotification(type, message, data, timestamp) {
        // Generate unique ID untuk notifikasi
        const notificationId = `${type}_${timestamp}`;

        // Skip jika notifikasi sudah pernah diproses
        if (processedNotifications.has(notificationId)) {
            console.log('Notification already processed, skipping:', notificationId);
            return;
        }

        // Tandai notifikasi sebagai sudah diproses
        processedNotifications.add(notificationId);
        console.log('Processing notification:', notificationId);

        // Dapatkan elemen DOM
        const toast = document.getElementById('notificationToast');
        const header = document.getElementById('notificationHeader');
        const icon = document.getElementById('notificationIcon');
        const title = document.getElementById('notificationTitle');
        const body = document.getElementById('notificationBody');
        const time = document.getElementById('notificationTime');

        // Reset class untuk header dan icon
        header.className = 'toast-header';
        icon.className = 'fas me-2';

        // Handle berbagai jenis notifikasi
        switch (type) {
            case 'enroll_start':
                header.classList.add('bg-primary', 'text-white');
                icon.classList.add('fa-fingerprint', 'fa-spin');
                title.textContent = 'Mode Enroll Aktif';
                body.innerHTML = `
                    <p class="message-detail"><strong>Scan jari sekarang...</strong></p>
                    <p class="mb-2">${escapeHtml(message)}</p>
                    ${data ? `
                        <div class="alert alert-light mb-0">
                            <small>
                                <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                                <strong>Kelas:</strong> ${escapeHtml(data.kelas)}<br>
                                <strong>FP ID:</strong> <span class="badge bg-info">${escapeHtml(data.fingerprint_id)}</span>
                            </small>
                        </div>
                    ` : ''}
                `;
                break;

            case 'enroll_success':
                // Hentikan polling dan tutup modal enroll
                stopPolling();
                closeEnrollModal();
                header.classList.add('bg-success', 'text-white');
                icon.classList.add('fa-check-circle');
                title.textContent = 'Enroll Berhasil!';
                body.innerHTML = `
                    <p class="mb-2"><strong>${escapeHtml(message)}</strong></p>
                    ${data ? `
                        <div class="alert alert-success mb-0">
                            <small>
                                <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                                <strong>Kelas:</strong> ${escapeHtml(data.kelas)}<br>
                                <strong>FP ID:</strong> <span class="badge bg-light text-dark">${escapeHtml(data.fingerprint_id)}</span><br>
                                <strong>Waktu:</strong> ${escapeHtml(data.completed_at)}
                            </small>
                        </div>
                        <div class="mt-3 text-center">
                            <div class="spinner-border spinner-border-sm me-2" style="color: #38ef7d;"></div>
                            <small class="text-muted">Refresh dalam 3 detik...</small>
                        </div>
                    ` : ''}
                `;
                scheduleRefresh();
                break;

            case 'enroll_fail':
                stopPolling();
                closeEnrollModal();
                header.classList.add('bg-danger', 'text-white');
                icon.classList.add('fa-times-circle');
                title.textContent = 'Enroll Gagal';
                body.innerHTML = `
                    <p class="mb-2"><strong>${escapeHtml(message)}</strong></p>
                    ${data ? `
                        <div class="alert alert-light mb-0" style="border-left: 3px solid #ff6a00;">
                            <small>
                                <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                                ${data.reason ? `<strong>Alasan:</strong> ${escapeHtml(data.reason)}` : ''}
                            </small>
                        </div>
                        <div class="mt-3 text-center">
                            <div class="spinner-border spinner-border-sm me-2" style="color: #ff6a00;"></div>
                            <small class="text-muted">Refresh dalam 3 detik...</small>
                        </div>
                    ` : ''}
                `;
                scheduleRefresh();
                break;

            case 'attendance_success':
                header.classList.add('bg-success', 'text-white');
                icon.classList.add('fa-user-check');
                title.textContent = 'Absensi Berhasil';
                body.innerHTML = `
                    <p class="mb-2"><strong>${escapeHtml(message)}</strong></p>
                    ${data ? `
                        <div class="alert alert-success mb-0">
                            <small>
                                <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                                <strong>Kelas:</strong> ${escapeHtml(data.kelas)}<br>
                                <strong>Jenis:</strong> <span class="badge bg-info">${escapeHtml(data.waktu_type)}</span><br>
                                <strong>Waktu:</strong> ${escapeHtml(data.waktu)}
                            </small>
                        </div>
                        ${data.waktu_type === 'Masuk' ? `
                            <div class="mt-3 text-center">
                                <div class="spinner-border spinner-border-sm me-2" style="color: #38ef7d;"></div>
                                <small class="text-muted">Refresh dalam 3 detik...</small>
                            </div>
                        ` : ''}
                    ` : ''}
                `;

                // Auto refresh jika absen masuk
                if (data && data.waktu_type === 'Masuk') {
                    scheduleRefresh();
                }
                break;

            case 'attendance_fail':
                header.classList.add('bg-danger', 'text-white');
                icon.classList.add('fa-exclamation-triangle');
                title.textContent = 'Fingerprint Tidak Terdaftar';
                body.innerHTML = `
                    <p class="mb-0"><strong>${escapeHtml(message)}</strong></p>
                    <div class="info-box warning mt-2" style="border-left: 3px solid #ff6a00;">
                        <small>
                            Fingerprint belum terdaftar di sistem. Hubungi admin untuk mendaftar.
                        </small>
                    </div>
                `;
                break;

            case 'attendance_wait':
    header.classList.add('bg-warning', 'text-white');
    icon.classList.add('fa-clock');
    title.textContent = 'Menunggu Waktu Pulang';

    // Ambil data waktu dari server (format: HH:mm)
    const jamPulangResmi = data?.jam_pulang_resmi || data?.jadwal_pulang || null;
    const waktuSekarang = new Date();
    let countdownText = '';

    if (jamPulangResmi) {
        const [hour, minute] = jamPulangResmi.split(':');
        const targetTime = new Date();
        targetTime.setHours(parseInt(hour), parseInt(minute), 0, 0);

        // Hitung sisa detik
        const diffSeconds = Math.max(0, Math.floor((targetTime - waktuSekarang) / 1000));
        countdownText = formatTimeRemaining(diffSeconds);
    }

    body.innerHTML = `
        <p class="message-detail"><strong>Anda sudah absen masuk.</strong></p>
        ${data ? `
            <div class="alert alert-light mb-0">
                <small>
                    <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                    <strong>Kelas:</strong> ${escapeHtml(data.kelas)}<br>
                    <strong>Jam Masuk:</strong> ${escapeHtml(data.jam_masuk)}<br>
                    <strong>Jam Pulang Jadwal:</strong> <span class="badge bg-warning text-dark">${escapeHtml(jamPulangResmi || '-')}</span><br>
                    ${jamPulangResmi ? `<strong>Sisa Waktu:</strong> <span class="badge bg-warning text-dark">${escapeHtml(countdownText)}</span>` : ''}
                </small>
            </div>
            <div class="info-box warning mt-2">
                <strong style="color: #ff9800;">Informasi</strong>
                <p class="message-detail" style="color: #333; margin: 6px 0 0 0;">
                    Absen pulang dapat dilakukan pukul: <strong style="color: #ff6a00; font-size: 14px;">${escapeHtml(jamPulangResmi || 'Belum dijadwalkan')}</strong>
                </p>
            </div>
        ` : ''}
    `;
    break;


            case 'attendance_complete':
                header.classList.add('bg-info', 'text-white');
                icon.classList.add('fa-check-double');
                title.textContent = 'Absensi Lengkap';
                body.innerHTML = `
                    <p class="message-detail"><strong>Anda sudah absen lengkap hari ini</strong></p>
                    ${data ? `
                        <div class="alert alert-light mb-0">
                            <small>
                                <strong>Nama:</strong> ${escapeHtml(data.name)}<br>
                                <strong>Kelas:</strong> ${escapeHtml(data.kelas)}<br>
                                <strong>Jam Masuk:</strong> ${escapeHtml(data.jam_masuk)}<br>
                                <strong>Jam Pulang:</strong> ${escapeHtml(data.jam_pulang)}
                            </small>
                        </div>
                    ` : ''}
                `;
                break;

            default:
                console.warn('Unknown notification type:', type);
                return;
        }

        // Set waktu notifikasi
        time.textContent = 'baru saja';

        // Tampilkan toast dengan konfigurasi
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: type.includes('enroll_') ? 10000 : (type === 'attendance_wait' ? 8000 : 5000)
        });
        bsToast.show();
    }

    /**
     * JADWALKAN REFRESH TUNGGAL
     *
     * Fungsi: Menjadwalkan refresh halaman setelah 3 detik
     * Mencegah multiple refresh
     */
    function scheduleRefresh() {
        if (isPageRefreshing) {
            console.log('Refresh already scheduled, skipping...');
            return;
        }
        isPageRefreshing = true;
        console.log('Scheduling refresh in 3 seconds...');
        setTimeout(() => {
            console.log('REFRESHING PAGE NOW...');
            window.location.reload();
        }, 3000);
    }

    /**
     * TUTUP MODAL ENROLL
     *
     * Fungsi: Menutup modal enroll dan membersihkan backdrop
     */
    function closeEnrollModal() {
        const modalElement = document.getElementById('confirmEnroll');
        if (modalElement) {
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) {
                console.log('Closing modal...');
                modalInstance.hide();
                setTimeout(() => {
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('overflow');
                    document.body.style.removeProperty('padding-right');
                }, 300);
            }
        }
    }

    /**
     * CEK STATUS REAL-TIME (POLLING)
     *
     * Fungsi: Mengecek status terbaru dari server secara periodik
     */
    function checkRealtimeStatus() {
        if (isPageRefreshing) {
            console.log('Page refreshing, skipping poll...');
            return;
        }

        fetch('/api/realtime-status')
            .then(res => res.json())
            .then(data => {
                // Cek jika ada event baru
                if (data.timestamp > lastProcessedTimestamp && data.type !== 'idle') {
                    console.log('New event received:', {
                        type: data.type,
                        timestamp: data.timestamp,
                        message: data.message
                    });

                    lastProcessedTimestamp = data.timestamp;

                    // Simpan ke localStorage untuk mencegah duplikasi setelah reload
                    localStorage.setItem('lastProcessedTimestamp', data.timestamp);

                    showNotification(data.type, data.message, data.data, data.timestamp);
                }
            })
            .catch(err => console.error('Polling error:', err));
    }

    /**
     * MULAI POLLING
     *
     * Fungsi: Memulai polling status real-time setiap 2 detik
     */
    function startPolling() {
        if (pollingInterval) {
            console.log('Polling already running');
            return;
        }
        console.log('Starting realtime polling...');
        pollingInterval = setInterval(checkRealtimeStatus, 2000);
    }

    /**
     * BERHENTIKAN POLLING
     *
     * Fungsi: Menghentikan polling status real-time
     */
    function stopPolling() {
        if (pollingInterval) {
            console.log('Stopping realtime polling...');
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    }

    /**
     * INISIALISASI SAAT PAGE LOAD
     *
     * Fungsi: Setup awal sistem notifikasi ketika halaman dimuat
     */
    document.addEventListener('DOMContentLoaded', function() {
        console.log('=== NOTIFICATION SYSTEM INITIALIZED ===');

        // Ambil timestamp terakhir dari localStorage untuk mencegah duplikasi
        const savedTimestamp = localStorage.getItem('lastProcessedTimestamp');
        lastProcessedTimestamp = savedTimestamp ? parseInt(savedTimestamp) : Math.floor(Date.now() / 1000) - 30;

        // Reset state
        isPageRefreshing = false;
        processedNotifications.clear();

        // Mulai polling
        checkRealtimeStatus();
        startPolling();
    });

    /**
     * CLEANUP SAAT PAGE UNLOAD
     *
     * Fungsi: Membersihkan resource ketika halaman ditutup
     */
    window.addEventListener('beforeunload', function() {
        console.log('Page unloading, stopping polling...');
        stopPolling();
    });

    /**
     * HANDLE VISIBILITY CHANGE (Tab switch)
     *
     * Fungsi: Mengoptimalkan polling ketika user berpindah tab
     */
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            console.log('Tab hidden, pausing polling...');
            stopPolling();
        } else {
            console.log('Tab visible, resuming polling...');
            if (!isPageRefreshing) startPolling();
        }
    });
</script>
