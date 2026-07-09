<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-plus-circle me-2"></i>Tambah Driver Baru</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/drivers">Driver</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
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
                <i class="bi bi-person me-2"></i>Detail Informasi Driver
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/drivers/create" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($phone ?? ''); ?>" placeholder="Contoh: 0812XXXXXXXX" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="license_number" class="form-label">Nomor SIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="license_number" name="license_number" 
                                   value="<?php echo htmlspecialchars($license_number ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="daily_rate" class="form-label">Tarif Harian (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="daily_rate" name="daily_rate" 
                                   value="<?php echo htmlspecialchars($daily_rate ?? ''); ?>" placeholder="Contoh: 150000" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status Awal</label>
                            <select class="form-select" id="status" name="status">
                                <option value="available" <?php echo ($status ?? 'available') === 'available' ? 'selected' : ''; ?>>Tersedia (Available)</option>
                                <option value="on_trip" <?php echo ($status ?? '') === 'on_trip' ? 'selected' : ''; ?>>Sedang Bertugas (On Trip)</option>
                                <option value="off_duty" <?php echo ($status ?? '') === 'off_duty' ? 'selected' : ''; ?>>Libur (Off Duty)</option>
                                <option value="cuti" <?php echo ($status ?? '') === 'cuti' ? 'selected' : ''; ?>>Cuti</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="photo" class="form-label">Foto Driver</label>
                            <input class="form-control" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Format: JPG, PNG, WebP (Maks. 2MB)</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($address ?? ''); ?></textarea>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Simpan Driver
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/drivers" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Ketentuan Driver
            </div>
            <div class="card-body">
                <p>Silakan daftarkan driver yang memenuhi syarat berikut:</p>
                <ul class="mb-0 ps-3">
                    <li class="mb-2">Memiliki SIM yang masih aktif (SIM A / SIM B1).</li>
                    <li class="mb-2">Nomor telepon terhubung dengan WhatsApp aktif agar mudah dihubungi saat tugas.</li>
                    <li>Tarif harian dihitung per hari (24 jam) sewa mobil.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
