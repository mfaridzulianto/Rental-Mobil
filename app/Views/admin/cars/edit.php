<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-pencil-square me-2"></i>Ubah Unit Mobil</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/cars">Mobil</a></li>
                    <li class="breadcrumb-item active">Ubah Unit</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/cars" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Detail Unit Mobil
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/cars/edit/<?php echo $car['id']; ?>">
                    <div class="mb-3">
                        <label for="model_id" class="form-label">Spesifikasi Model Mobil <span class="text-danger">*</span></label>
                        <select class="form-select" id="model_id" name="model_id" required>
                            <option value="">-- Pilih Spesifikasi Model --</option>
                            <?php foreach ($models as $m): ?>
                                <option value="<?php echo $m['id']; ?>" <?php echo ($car['model_id'] ?? 0) == $m['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m['brand'] . ' ' . $m['model_name'] . ' (Rp ' . number_format($m['price_per_day'], 0, ',', '.') . '/hari, ' . ucfirst($m['transmission']) . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="plate_number" class="form-label">Plat Nomor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="plate_number" name="plate_number" 
                                   value="<?php echo htmlspecialchars($car['plate_number'] ?? ''); ?>" 
                                   style="text-transform: uppercase;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="available" <?php echo ($car['status'] ?? 'available') === 'available' ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="rented" <?php echo ($car['status'] ?? '') === 'rented' ? 'selected' : ''; ?>>Disewa</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Unit Mobil
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/cars" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Tips
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li class="mb-2">Anda dapat memindahkan unit mobil fisik ini ke spesifikasi model yang berbeda.</li>
                    <li>Pastikan plat nomor tetap unik dan tidak ganda.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#model_id').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Pilih Spesifikasi Model --',
        width: '100%'
    });
});
</script>
