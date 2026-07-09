<div class="page-header border-0 bg-transparent shadow-none px-0 mb-4 mt-4">
    <div>
        <h1 class="fw-bold text-dark mb-1"><i class="bi bi-person-circle me-2" style="color: #0f172a;"></i>Profil Saya</h1>
    </div>
</div>

<div class="row g-4 mb-4 align-items-stretch">
    <!-- Left Column - Profile Card & Verification Status -->
    <div class="col-12 col-lg-4 d-flex flex-column">
        <div class="card border-0 shadow-sm h-100 flex-grow-1" style="border-radius: 16px;">
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                <!-- Avatar Circle -->
                <div class="position-relative mx-auto mb-3" style="width: 120px; height: 120px;">
                    <?php if (!empty($user['profile_photo'])): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/uploads/profiles/<?php echo htmlspecialchars($user['profile_photo']); ?>" 
                             alt="Profile Photo" class="rounded-circle object-fit-cover shadow-sm" style="width: 100%; height: 100%; border: 3px solid #fff;">
                    <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center h-100 w-100 shadow-sm" 
                             style="background: rgba(249, 115, 22, 0.1); color: var(--primary-color); border: 3px solid #fff;">
                            <i class="bi bi-person-fill" style="font-size: 4rem;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Upload Button Overlay -->
                    <button type="button" class="btn btn-primary rounded-circle position-absolute d-flex align-items-center justify-content-center shadow" 
                            style="top: 50%; left: 50%; transform: translate(-50%, -50%); width: 46px; height: 46px; border: 2px solid #fff; opacity: 0.9; transition: all 0.2s;"
                            onclick="document.getElementById('profile_photo').click()"
                            onmouseover="this.style.opacity='1'; this.style.transform='translate(-50%, -50%) scale(1.1)';"
                            onmouseout="this.style.opacity='0.9'; this.style.transform='translate(-50%, -50%) scale(1)';">
                        <i class="bi bi-camera-fill" style="font-size: 1.2rem;"></i>
                    </button>
                </div>
                
                <!-- Hidden Upload Form -->
                <form id="photoUploadForm" method="POST" action="<?php echo BASE_URL; ?>/profile/photo" enctype="multipart/form-data" class="d-none">
                    <input type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png" onchange="document.getElementById('photoUploadForm').submit()">
                </form>
                
                <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($user['name']); ?></h5>
                <p class="text-secondary small mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                <span class="badge badge-ongoing text-uppercase fs-6 px-3 py-1 mb-2">
                    <?php echo htmlspecialchars($user['role']); ?>
                </span>
            </div>
        </div>
        
        <?php if ($user['role'] === 'customer'): ?>
        <!-- Document Verification Status Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0" style="background-image: none;">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-shield-check me-2" style="color: #f97316;"></i>Status Dokumen</h6>
            </div>
            <div class="card-body p-4">
                <!-- KTP Status -->
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <div>
                        <div class="fw-semibold text-dark" style="font-size: 0.95rem;">Foto KTP</div>
                        <small class="text-muted">Kartu Tanda Penduduk</small>
                    </div>
                    <div>
                        <?php if (!empty($user['ktp_file'])): ?>
                            <span class="badge badge-completed"><i class="bi bi-check-circle-fill me-1"></i>Uploaded</span>
                            <a href="<?php echo BASE_URL; ?>/assets/uploads/documents/<?php echo htmlspecialchars($user['ktp_file']); ?>" 
                               target="_blank" class="btn btn-link btn-sm p-0 d-block text-end mt-1 fw-semibold text-decoration-none">
                                View File
                            </a>
                        <?php else: ?>
                            <span class="badge badge-pending"><i class="bi bi-exclamation-triangle-fill me-1"></i>Not Uploaded</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- SIM A Status -->
                <div class="d-flex align-items-center justify-content-between mb-0">
                    <div>
                        <div class="fw-semibold text-dark" style="font-size: 0.95rem;">Foto SIM A</div>
                        <small class="text-muted">Surat Izin Mengemudi</small>
                    </div>
                    <div>
                        <?php if (!empty($user['sim_file'])): ?>
                            <span class="badge badge-completed"><i class="bi bi-check-circle-fill me-1"></i>Uploaded</span>
                            <a href="<?php echo BASE_URL; ?>/assets/uploads/documents/<?php echo htmlspecialchars($user['sim_file']); ?>" 
                               target="_blank" class="btn btn-link btn-sm p-0 d-block text-end mt-1 fw-semibold text-decoration-none">
                                View File
                            </a>
                        <?php else: ?>
                            <span class="badge badge-pending"><i class="bi bi-exclamation-triangle-fill me-1"></i>Not Uploaded</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right Column - Profile Form & Document Uploader -->
    <div class="col-12 col-lg-8 d-flex flex-column">
        <!-- Profile Info Card -->
        <div class="card border-0 shadow-sm h-100 flex-grow-1" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0" style="background-image: none;">
                <h5 class="fw-bold text-dark mb-0" style="border-left: 4px solid #f97316; padding-left: 12px;"><i class="bi bi-person-lines-fill me-2" style="color: #0f172a;"></i>Ubah Informasi Profil</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?php echo BASE_URL; ?>/profile/update">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">Alamat Email (Akun)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-secondary"></i></span>
                                <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly disabled>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                   placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Full Width Bottom Section -->
<div class="row g-4">
    <div class="col-12">
        <!-- Change Password Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0" style="background-image: none;">
                <h5 class="fw-bold text-dark mb-0" style="border-left: 4px solid #f97316; padding-left: 12px;"><i class="bi bi-key-fill me-2" style="color: #0f172a;"></i>Ubah Kata Sandi</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?php echo BASE_URL; ?>/profile/password" style="max-width: 800px;">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="new_password" class="form-label fw-semibold">Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <div class="form-text">Minimal 6 karakter.</div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="confirm_password" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-dark rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-shield-lock me-1"></i>Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if ($user['role'] === 'customer'): ?>
    <div class="col-12">
        <!-- Document Upload Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0" style="background-image: none;">
                <h5 class="fw-bold text-dark mb-0" style="border-left: 4px solid #f97316; padding-left: 12px;"><i class="bi bi-cloud-arrow-up-fill me-2" style="color: #0f172a;"></i>Unggah Dokumen Verifikasi</h5>
            </div>
            <div class="card-body p-4">
                <p class="text-secondary small mb-4">Silakan unggah pindaian/foto kartu identitas Anda untuk mempermudah verifikasi staf saat pengambilan kendaraan. Format file yang didukung: **JPG, PNG, PDF** (Maks. **2MB** per berkas).</p>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/profile/documents" enctype="multipart/form-data">
                    <div class="row g-4">
                        <!-- KTP Uploader -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded p-3 bg-light text-center h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <i class="bi bi-card-image text-muted fs-2"></i>
                                    <h6 class="fw-bold text-dark mt-2 mb-1">Foto KTP</h6>
                                    <p class="text-secondary small mb-3">Pastikan tulisan & foto di kartu KTP terbaca jelas.</p>
                                </div>
                                <div class="mt-auto">
                                    <input type="file" class="form-control form-control-sm mb-2" id="ktp_file" name="ktp_file" accept=".jpg,.jpeg,.png,.pdf">
                                </div>
                            </div>
                        </div>

                        <!-- SIM A Uploader -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded p-3 bg-light text-center h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <i class="bi bi-file-earmark-person text-muted fs-2"></i>
                                    <h6 class="fw-bold text-dark mt-2 mb-1">Foto SIM A</h6>
                                    <p class="text-secondary small mb-3">Surat Izin Mengemudi khusus pengemudi mobil.</p>
                                </div>
                                <div class="mt-auto">
                                    <input type="file" class="form-control form-control-sm mb-2" id="sim_file" name="sim_file" accept=".jpg,.jpeg,.png,.pdf">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-4 rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-upload me-1"></i>Unggah Berkas
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
