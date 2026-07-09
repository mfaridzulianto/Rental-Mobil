<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-pencil-square me-2"></i>Edit Catatan Maintenance</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/maintenances">Maintenance</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/maintenances" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <i class="bi bi-wrench-adjustable-circle me-2"></i>Edit Rincian Perawatan Kendaraan
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/maintenances/edit/<?php echo $maintenance['id']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="car_id" class="form-label fw-bold">Unit Mobil <span class="text-danger">*</span></label>
                            <select class="form-select" id="car_id" name="car_id" required>
                                <option value="">-- Pilih Unit Mobil --</option>
                                <?php foreach ($cars as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $maintenance['car_id'] == $c['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($c['brand'] . ' ' . $c['model'] . ' (' . $c['plate_number'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="maintenance_date" class="form-label fw-bold">Tanggal Perawatan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="maintenance_date" name="maintenance_date" 
                                   value="<?php echo $maintenance['maintenance_date']; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label fw-bold">Jenis Perawatan <span class="text-danger">*</span></label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Servis Rutin" <?php echo $maintenance['type'] === 'Servis Rutin' ? 'selected' : ''; ?>>Servis Rutin / Berkala</option>
                                <option value="Ganti Oli" <?php echo $maintenance['type'] === 'Ganti Oli' ? 'selected' : ''; ?>>Ganti Oli Mesin</option>
                                <option value="Ban" <?php echo $maintenance['type'] === 'Ban' ? 'selected' : ''; ?>>Perbaikan / Ganti Ban</option>
                                <option value="Rem" <?php echo $maintenance['type'] === 'Rem' ? 'selected' : ''; ?>>Perbaikan Rem / Kaki-kaki</option>
                                <option value="Mesin" <?php echo $maintenance['type'] === 'Mesin' ? 'selected' : ''; ?>>Turun Mesin / Kelistrikan</option>
                                <option value="STNK/Pajak" <?php echo $maintenance['type'] === 'STNK/Pajak' ? 'selected' : ''; ?>>Perpanjang STNK / Pajak</option>
                                <option value="Lainnya" <?php echo $maintenance['type'] === 'Lainnya' ? 'selected' : ''; ?>>Lain-lain / Variasi</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cost" class="form-label fw-bold">Biaya Perawatan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="cost" name="cost" 
                                   value="<?php echo intval($maintenance['cost']); ?>" min="1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi Pekerjaan / Rincian <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($maintenance['description']); ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Log
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/maintenances" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#car_id').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Pilih Unit Mobil --',
        width: '100%'
    });
});
</script>
