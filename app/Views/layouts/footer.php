        <footer class="app-footer d-flex flex-column flex-md-row justify-content-between gap-2">
            <div>DevHire Job Portal</div>
            <div>Version 1.0</div>
            <div>&copy; 2026</div>
        </footer>
    </main>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1080">
    <?php if (session('success')): ?>
        <div class="toast align-items-center border-0 shadow rounded-4 text-bg-success" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle me-2"></i><?= esc(session('success')) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <div class="toast align-items-center border-0 shadow rounded-4 text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5500">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-exclamation-circle me-2"></i><?= esc(session('error')) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                    <p class="text-muted mb-0 small">This action cannot be undone.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-3 align-items-start">
                    <div class="rounded-4 bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                        <i class="bi bi-trash fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Delete this record?</div>
                        <div class="text-muted" id="deleteConfirmMessage">Please confirm before continuing.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger rounded-4" id="deleteConfirmButton">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toast').forEach((toastElement) => {
        bootstrap.Toast.getOrCreateInstance(toastElement).show();
    });

    const deleteModalElement = document.getElementById('deleteConfirmModal');
    const deleteModal = deleteModalElement ? bootstrap.Modal.getOrCreateInstance(deleteModalElement) : null;
    const deleteMessage = document.getElementById('deleteConfirmMessage');
    const deleteButton = document.getElementById('deleteConfirmButton');
    let pendingDeleteForm = null;

    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();
            pendingDeleteForm = form;

            if (deleteMessage) {
                deleteMessage.textContent = form.dataset.confirmMessage || 'Please confirm before continuing.';
            }

            if (deleteModal) {
                deleteModal.show();
            }
        });
    });

    if (deleteButton) {
        deleteButton.addEventListener('click', () => {
            if (!pendingDeleteForm) {
                return;
            }

            pendingDeleteForm.dataset.confirmed = 'true';
            pendingDeleteForm.requestSubmit();
        });
    }

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const submitter = event.submitter || form.querySelector('button[type="submit"]');

            if (!submitter || submitter.classList.contains('is-loading')) {
                return;
            }

            submitter.classList.add('is-loading');

            const existingSpinner = submitter.querySelector('.spinner-border');
            if (existingSpinner) {
                existingSpinner.classList.remove('d-none');
            } else {
                submitter.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>');
            }
        });
    });
</script>
</body>
</html>
