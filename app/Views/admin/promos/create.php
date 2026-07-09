<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-plus-circle me-2"></i>Tambah Promo Baru</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/promos">Promo</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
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
                <i class="bi bi-tag-fill me-2"></i>Detail Informasi Kode Promo
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/promos/create">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label fw-bold">Kode Promo / Voucher <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" 
                                   value="<?php echo htmlspecialchars($code ?? ''); ?>" 
                                   placeholder="Contoh: PROMOHEMAT, MERDEKA80" style="text-transform: uppercase;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="discount_type" class="form-label fw-bold">Tipe Potongan Diskon</label>
                            <select class="form-select" id="discount_type" name="discount_type">
                                <option value="percentage" <?php echo ($discount_type ?? 'percentage') === 'percentage' ? 'selected' : ''; ?>>Persentase (%)</option>
                                <option value="fixed" <?php echo ($discount_type ?? '') === 'fixed' ? 'selected' : ''; ?>>Nominal Rupiah (Rp)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="discount_value" class="form-label fw-bold">Nilai Diskon <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="discount_value" name="discount_value" 
                                   value="<?php echo htmlspecialchars($discount_value ?? ''); ?>" placeholder="Misal: 10 atau 50000" min="1" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="min_transaction" class="form-label fw-bold">Min. Transaksi (Rp)</label>
                            <input type="number" class="form-control" id="min_transaction" name="min_transaction" 
                                   value="<?php echo htmlspecialchars($min_transaction ?? '0'); ?>" min="0">
                        </div>
                        <div class="col-md-4 mb-3" id="max_discount_container">
                            <label for="max_discount" class="form-label fw-bold">Maks. Diskon (Rp)</label>
                            <input type="number" class="form-control" id="max_discount" name="max_discount" 
                                   value="<?php echo htmlspecialchars($max_discount ?? '0'); ?>" min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">Tanggal Mulai Berlaku <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo htmlspecialchars($start_date ?? date('Y-m-d')); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo htmlspecialchars($end_date ?? date('Y-m-d', strtotime('+30 days'))); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch bg-light p-3 rounded border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="is_active" name="is_active" value="1" 
                                   <?php echo ($is_active ?? 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-bold text-dark" for="is_active">Aktifkan Voucher Ini Segera</label>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Simpan Promo
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/promos" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-dark py-3">
                <h6 class="card-title mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Panduan Tipe Diskon</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">Terdapat 2 jenis diskon:</p>
                <ol class="mb-0 ps-3 text-muted">
                    <li class="mb-3">
                        <strong>Persentase (%)</strong>:<br>
                        Memotong harga sewa berdasarkan persentase (misal: 10% dari total sewa Rp 1.000.000 = Rp 100.000). Batas maksimum nominal potongan dapat diatur di kolom <em>Maks. Diskon</em>.
                    </li>
                    <li>
                        <strong>Nominal Rupiah (Rp)</strong>:<br>
                        Memotong harga sewa langsung secara flat sesuai nominal (misal: Rp 50.000 potong langsung). Kolom <em>Maks. Diskon</em> diabaikan dalam tipe ini.
                    </li>
                </ol>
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
