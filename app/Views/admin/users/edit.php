<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-pencil-square me-2"></i>Ubah Pengguna</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/users">Pengguna</a></li>
                    <li class="breadcrumb-item active">Ubah</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/users" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Detail Pengguna
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/users/edit/<?php echo $user['id']; ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Peran</label>
                            <select class="form-select" id="role" name="role" required <?php echo $user['id'] == getCurrentUserId() ? 'disabled' : ''; ?>>
                                <option value="customer" <?php echo ($user['role'] ?? '') === 'customer' ? 'selected' : ''; ?>>Pelanggan</option>
                                <option value="admin" <?php echo ($user['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                            <?php if ($user['id'] == getCurrentUserId()): ?>
                                <input type="hidden" name="role" value="<?php echo $user['role']; ?>">
                                <small class="text-muted">Anda tidak dapat mengubah peran Anda sendiri.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Perbarui Pengguna
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/users" class="btn btn-outline-secondary">Batal</a>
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
                <ul class="mb-0">
                    <li class="mb-2">Ubah nama, email, atau peran pengguna.</li>
                    <li class="mb-2">Masukkan kata sandi baru hanya jika Anda ingin meresetnya untuk pengguna ini.</li>
                    <li>Demi keamanan, administrator tidak dapat mengubah peran mereka sendiri.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
