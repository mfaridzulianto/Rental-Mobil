<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-pencil-square me-2"></i>Edit Data Driver</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/drivers">Driver</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/drivers" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Edit Detail Driver: <?php echo htmlspecialchars($driver['name']); ?>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/drivers/edit/<?php echo $driver['id']; ?>" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($driver['name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($driver['phone']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="license_number" class="form-label">Nomor SIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="license_number" name="license_number" 
                                   value="<?php echo htmlspecialchars($driver['license_number']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="daily_rate" class="form-label">Tarif Harian (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="daily_rate" name="daily_rate" 
                                   value="<?php echo htmlspecialchars(intval($driver['daily_rate'])); ?>" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="available" <?php echo $driver['status'] === 'available' ? 'selected' : ''; ?>>Tersedia (Available)</option>
                                <option value="on_trip" <?php echo $driver['status'] === 'on_trip' ? 'selected' : ''; ?>>Sedang Bertugas (On Trip)</option>
                                <option value="off_duty" <?php echo $driver['status'] === 'off_duty' ? 'selected' : ''; ?>>Libur (Off Duty)</option>
                                <option value="cuti" <?php echo $driver['status'] === 'cuti' ? 'selected' : ''; ?>>Cuti</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="photo" class="form-label">Ganti Foto Driver</label>
                            <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, WebP (Maks. 2MB)</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($driver['address']); ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Driver
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/drivers" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 text-center">
        <div class="card mb-4">
            <div class="card-header">
                Foto Saat Ini
            </div>
            <div class="card-body">
                <?php if ($driver['photo']): ?>
                    <img src="<?php echo BASE_URL; ?>/assets/images/drivers/<?php echo htmlspecialchars($driver['photo']); ?>" 
                         alt="<?php echo htmlspecialchars($driver['name']); ?>"
                         class="img-thumbnail rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 150px; height: 150px; color: #94a3b8;">
                        <i class="bi bi-person" style="font-size: 5rem;"></i>
                    </div>
                    <p class="text-muted small">Belum ada foto yang diunggah.</p>
                <?php endif; ?>
                <h5 class="fw-bold"><?php echo htmlspecialchars($driver['name']); ?></h5>
                <span class="badge bg-secondary"><?php echo htmlspecialchars(ucfirst($driver['status'])); ?></span>
            </div>
        </div>
    </div>
</div>
