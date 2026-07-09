<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-bank me-2"></i><?php echo $account ? 'Edit' : 'Tambah'; ?> Rekening Bank</h1>
            <p class="text-muted mb-0">
                <?php echo $account ? 'Perbarui informasi rekening bank' : 'Tambah rekening bank pembayaran baru'; ?>
            </p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/bank-accounts" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4 p-md-5">

                <form method="POST"
                      action="<?php echo BASE_URL . ($account ? '/admin/bank-accounts/edit/' . $account['id'] : '/admin/bank-accounts/create'); ?>">

                    <!-- Bank Name -->
                    <div class="mb-4">
                        <label for="bank_name" class="form-label fw-semibold">
                            <i class="bi bi-bank me-1 text-primary"></i>Nama Bank <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="bank_name" name="bank_name"
                               placeholder="Contoh: Bank BCA, Bank Mandiri, BRI..."
                               value="<?php echo htmlspecialchars($account['bank_name'] ?? ''); ?>" required>
                    </div>

                    <!-- Account Number -->
                    <div class="mb-4">
                        <label for="account_number" class="form-label fw-semibold">
                            <i class="bi bi-credit-card me-1 text-primary"></i>Nomor Rekening <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg font-monospace" id="account_number" name="account_number"
                               placeholder="Contoh: 123-456-7890"
                               value="<?php echo htmlspecialchars($account['account_number'] ?? ''); ?>" required>
                    </div>

                    <!-- Account Holder -->
                    <div class="mb-4">
                        <label for="account_holder" class="form-label fw-semibold">
                            <i class="bi bi-person-fill me-1 text-primary"></i>Atas Nama <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="account_holder" name="account_holder"
                               placeholder="Nama pemilik rekening"
                               value="<?php echo htmlspecialchars($account['account_holder'] ?? ''); ?>" required>
                    </div>

                    <!-- Active Status -->
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
                                   <?php echo (!$account || $account['is_active']) ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Aktifkan rekening ini
                                <small class="text-muted d-block fw-normal">Rekening aktif akan ditampilkan kepada pelanggan</small>
                            </label>
                        </div>
                    </div>

                    <!-- Preview Box -->
                    <div class="bg-light border rounded-3 p-3 mb-4" id="previewBox">
                        <small class="text-muted d-block mb-2 fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.05em;">
                            <i class="bi bi-eye me-1"></i>Preview (tampilan pelanggan)
                        </small>
                        <div class="fw-bold text-dark" id="prev-bank">—</div>
                        <div class="font-monospace fw-bold fs-6 text-primary" id="prev-number">—</div>
                        <div class="text-muted small" id="prev-holder">—</div>
                    </div>

                    <!-- Submit -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-bold">
                            <i class="bi bi-check-lg me-1"></i>
                            <?php echo $account ? 'Simpan Perubahan' : 'Tambah Rekening'; ?>
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/bank-accounts" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const bankInput   = document.getElementById('bank_name');
    const numInput    = document.getElementById('account_number');
    const holderInput = document.getElementById('account_holder');
    const prevBank    = document.getElementById('prev-bank');
    const prevNum     = document.getElementById('prev-number');
    const prevHolder  = document.getElementById('prev-holder');

    function updatePreview() {
        prevBank.textContent   = bankInput.value   || '—';
        prevNum.textContent    = numInput.value     || '—';
        prevHolder.textContent = holderInput.value  ? 'a.n. ' + holderInput.value : '—';
    }

    [bankInput, numInput, holderInput].forEach(el => el.addEventListener('input', updatePreview));
    updatePreview(); // init on edit
})();
</script>
