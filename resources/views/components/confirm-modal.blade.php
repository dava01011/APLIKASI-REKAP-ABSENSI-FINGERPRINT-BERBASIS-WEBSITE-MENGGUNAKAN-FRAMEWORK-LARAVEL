

<!-- ============================================ -->
<!-- 1️⃣ BLADE COMPONENT: resources/views/components/confirmation-modal.blade.php -->
<!-- ============================================ -->

<!-- Universal Confirmation Modal -->
<div class="modal fade" id="confirmaModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" id="confirmationModalDialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header" id="confirmationModalHeader">
                <h5 class="modal-title d-flex align-items-center" id="confirmationModalLabel">
                    <i class="bi me-2" id="confirmationModalIcon"></i>
                    <span id="confirmationModalTitle">Konfirmasi</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <p class="mb-3" id="confirmationModalMessage">Apakah Anda yakin ingin melanjutkan?</p>

                <!-- Details Section (Hidden by default) -->
                <div id="confirmationModalDetails" class="d-none">
                    <div class="alert alert-light border">
                        <strong class="d-block mb-2">Detail:</strong>
                        <ul class="mb-0 ps-3" id="confirmationModalDetailsList"></ul>
                    </div>
                </div>
            </div>

            <!-- Modal Footer with Form -->
            <div class="modal-footer">
                <form id="confirmationModalForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" id="confirmationModalMethod" value="POST">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn" id="confirmationModalConfirmBtn">
                        <i class="bi bi-check-circle me-1"></i>
                        <span id="confirmationModalConfirmText">Konfirmasi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
