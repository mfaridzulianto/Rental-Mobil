<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-plus-square me-2"></i>Tambah Spesifikasi Model Baru</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/cars">Mobil</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/cars/create">Tambah Unit Baru</a></li>
                    <li class="breadcrumb-item active">Tambah Spesifikasi</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/cars/create" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-car-front me-2"></i>Detail Spesifikasi Model
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/cars/create-model" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="brand" class="form-label">Merek Mobil <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="brand" name="brand" value="<?php echo htmlspecialchars($brand ?? ''); ?>" required placeholder="Contoh: Toyota">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="model_name" class="form-label">Model Mobil <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="model_name" name="model_name" value="<?php echo htmlspecialchars($model_name ?? ''); ?>" required placeholder="Contoh: Avanza">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price_per_day" class="form-label">Harga Sewa per Hari (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="price_per_day" name="price_per_day" value="<?php echo htmlspecialchars($price_per_day ?? ''); ?>" required min="0" step="1000">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="transmission" class="form-label">Transmisi</label>
                            <select class="form-select" id="transmission" name="transmission">
                                <option value="manual" <?php echo ($transmission ?? '') === 'manual' ? 'selected' : ''; ?>>Manual</option>
                                <option value="automatic" <?php echo ($transmission ?? '') === 'automatic' ? 'selected' : ''; ?>>Automatic</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="seats" class="form-label">Kapasitas Tempat Duduk</label>
                            <input type="number" class="form-control" id="seats" name="seats" value="<?php echo htmlspecialchars($seats ?? 5); ?>" required min="2" max="15">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fuel_type" class="form-label">Tipe Bahan Bakar</label>
                            <input type="text" class="form-control" id="fuel_type" name="fuel_type" value="<?php echo htmlspecialchars($fuel_type ?? 'Bensin'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Foto Mobil</label>
                        <input class="form-control" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Format yang didukung: JPG, PNG, WEBP. Maksimal ukuran file: 2MB.</div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>Simpan Spesifikasi Model
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/cars/create" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informasi
            </div>
            <div class="card-body">
                <p>Formulir ini digunakan untuk mendaftarkan <strong>Spesifikasi Model Mobil</strong> baru ke dalam sistem.</p>
                <p>Setelah Anda berhasil menyimpan data ini, Anda akan diarahkan kembali ke form <strong>Tambah Unit Mobil</strong>, dan model yang baru saja Anda buat akan langsung tersedia di menu dropdown untuk Anda pilih.</p>
                <p>Pastikan nama Merek dan Model diketik dengan benar karena ini akan ditampilkan kepada pelanggan.</p>
            </div>
        </div>
    </div>
</div>
