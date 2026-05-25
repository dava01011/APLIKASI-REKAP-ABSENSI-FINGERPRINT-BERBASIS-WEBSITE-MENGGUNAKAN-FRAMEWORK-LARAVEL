document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('confirmationModal');

    if (!modal) return;

    modal.addEventListener('show.bs.modal', function(event) {
        // Button yang men-trigger modal
        const button = event.relatedTarget;

        if (!button) return;

        // Ambil semua data dari button
        const title = button.getAttribute('data-modal-title') || 'Konfirmasi';
        const icon = button.getAttribute('data-modal-icon') || 'bi-question-circle-fill';
        const headerClass = button.getAttribute('data-modal-header') || 'bg-primary text-white';
        const message = button.getAttribute('data-modal-message') || 'Apakah Anda yakin ingin melanjutkan?';
        const detailsJson = button.getAttribute('data-modal-details') || null;
        const confirmText = button.getAttribute('data-modal-confirm-text') || 'Konfirmasi';
        const confirmClass = button.getAttribute('data-modal-confirm-class') || 'btn-primary';
        const url = button.getAttribute('data-modal-url') || '';
        const method = button.getAttribute('data-modal-method') || 'POST';
        const size = button.getAttribute('data-modal-size') || '';

        // ==============================
        // SET MODAL ELEMENTS
        // ==============================

        // Title & Icon
        document.getElementById('confirmationModalTitle').textContent = title;
        const iconElement = document.getElementById('confirmationModalIcon');
        iconElement.className = 'bi me-2 ' + icon;

        // Header Style (hapus class lama, tambah yang baru)
        const header = document.getElementById('confirmationModalHeader');
        header.className = 'modal-header ' + headerClass;

        // Message
        document.getElementById('confirmationModalMessage').textContent = message;

        // Details (jika ada)
        const detailsContainer = document.getElementById('confirmationModalDetails');
        const detailsList = document.getElementById('confirmationModalDetailsList');

        if (detailsJson) {
            try {
                const details = JSON.parse(detailsJson);
                detailsList.innerHTML = '';

                for (const [key, value] of Object.entries(details)) {
                    const li = document.createElement('li');
                    li.innerHTML = `<strong>${key}:</strong> ${value}`;
                    detailsList.appendChild(li);
                }

                detailsContainer.classList.remove('d-none');
            } catch (e) {
                console.error('Invalid JSON in data-modal-details:', e);
                detailsContainer.classList.add('d-none');
            }
        } else {
            detailsContainer.classList.add('d-none');
        }

        // Confirm Button
        const confirmBtn = document.getElementById('confirmationModalConfirmBtn');
        confirmBtn.className = 'btn ' + confirmClass;
        document.getElementById('confirmationModalConfirmText').textContent = confirmText;

        // Modal Size
        const modalDialog = document.getElementById('confirmationModalDialog');
        modalDialog.className = 'modal-dialog modal-dialog-centered';
        if (size) {
            modalDialog.classList.add('modal-' + size);
        }

        // ==============================
        // CRITICAL: SET FORM ACTION & METHOD
        // ==============================
        const form = document.getElementById('confirmationModalForm');
        const methodInput = document.getElementById('confirmationModalMethod');

        // WAJIB: Set action ke URL dari button
        if (url) {
            form.setAttribute('action', url);
        } else {
            console.error('⚠️ PERINGATAN: data-modal-url tidak diset pada button!');
            form.setAttribute('action', '#');
        }

        // Set method (untuk Laravel method spoofing)
        methodInput.value = method.toUpperCase();
    });

    // Reset modal saat ditutup
    modal.addEventListener('hidden.bs.modal', function() {
        // Reset form action
        document.getElementById('confirmationModalForm').setAttribute('action', '');
        document.getElementById('confirmationModalMethod').value = 'POST';

        // Reset header class ke default
        document.getElementById('confirmationModalHeader').className = 'modal-header bg-primary text-white';

        // Hide details
        document.getElementById('confirmationModalDetails').classList.add('d-none');

        // Reset modal size
        document.getElementById('confirmationModalDialog').className = 'modal-dialog modal-dialog-centered';
    });
});

