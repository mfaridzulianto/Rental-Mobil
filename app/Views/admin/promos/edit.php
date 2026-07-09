<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-pencil-square me-2"></i>Edit Kode Promo</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/promos">Promo</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/promos" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <i class="bi bi-tag-fill me-2"></i>Edit Informasi Kode Promo: <?php echo htmlspecialchars($promo['code']); ?>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/promos/edit/<?php echo $promo['id']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label fw-bold">Kode Promo / Voucher <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" 
                                   value="<?php echo htmlspecialchars($promo['code']); ?>" style="text-transform: uppercase;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="discount_type" class="form-label fw-bold">Tipe Potongan Diskon</label>
                            <select class="form-select" id="discount_type" name="discount_type">
                                <option value="percentage" <?php echo $promo['discount_type'] === 'percentage' ? 'selected' : ''; ?>>Persentase (%)</option>
                                <option value="fixed" <?php echo $promo['discount_type'] === 'fixed' ? 'selected' : ''; ?>>Nominal Rupiah (Rp)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="discount_value" class="form-label fw-bold">Nilai Diskon <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" 
                                   value="<?php echo intval($promo['discount_value']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="min_transaction" class="form-label fw-bold">Min. Transaksi (Rp)</label>
                            <input type="number" class="form-control" id="min_transaction" name="min_transaction" 
                                   value="<?php echo intval($promo['min_transaction']); ?>">
                        </div>
                        <div class="col-md-4 mb-3" id="max_discount_container">
                            <label for="max_discount" class="form-label fw-bold">Maks. Diskon (Rp)</label>
                            <input type="number" class="form-control" id="max_discount" name="max_discount" 
                                   value="<?php echo intval($promo['max_discount']); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">Tanggal Mulai Berlaku <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo $promo['start_date']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo $promo['end_date']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch bg-light p-3 rounded border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="is_active" name="is_active" value="1" 
                                   <?php echo $promo['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-bold text-dark" for="is_active">Aktifkan Voucher Ini</label>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Promo
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/promos" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 text-center">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-secondary text-white py-3">
                Status Voucher
            </div>
            <div class="card-body p-4">
                <div class="bg-light p-3 rounded mb-3 border">
                    <span class="text-muted d-block text-uppercase small">Status Saat Ini</span>
                    <h5 class="fw-bold mt-1 mb-0">
                        <?php if ($promo['is_active']): ?>
                            <span class="text-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                        <?php else: ?>
                            <span class="text-danger"><i class="bi bi-x-circle-fill"></i> Nonaktif</span>
                        <?php endif; ?>
                    </h5>
                </div>
                <h5 class="fw-bold font-monospace bg-light p-2 border rounded"><?php echo htmlspecialchars($promo['code']); ?></h5>
                <p class="text-muted small mb-0">
                    Masa Berlaku:<br>
                    <strong><?php echo date('d M Y', strtotime($promo['start_date'])); ?></strong> s.d. <strong><?php echo date('d M Y', strtotime($promo['end_date'])); ?></strong>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const discountType = document.getElementById('discount_type');
    const maxDiscountContainer = document.getElementById('max_discount_container');

    function toggleMaxDiscount() {
        if (discountType.value === 'fixed') {
            maxDiscountContainer.style.opacity = '0.5';
            document.getElementById('max_discount').disabled = true;
            document.getElementById('max_discount').value = 0;
        } else {
            maxDiscountContainer.style.opacity = '1';
            document.getElementById('max_discount').disabled = false;
        }
    }

    discountType.addEventListener('change', toggleMaxDiscount);
    toggleMaxDiscount();
});
</script>
