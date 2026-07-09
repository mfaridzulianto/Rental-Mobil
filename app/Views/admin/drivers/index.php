<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-people me-2" style="color: #0f172a;"></i>Kelola Driver</h1>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/drivers/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Driver Baru
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/drivers" class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari berdasarkan nama, nomor telepon, atau nomor SIM..."
                           value="<?php echo htmlspecialchars($search ?? ''); ?>">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="available" <?php echo ($status ?? '') === 'available' ? 'selected' : ''; ?>>Tersedia (Available)</option>
                    <option value="on_trip" <?php echo ($status ?? '') === 'on_trip' ? 'selected' : ''; ?>>Sedang Bertugas (On Trip)</option>
                    <option value="off_duty" <?php echo ($status ?? '') === 'off_duty' ? 'selected' : ''; ?>>Libur (Off Duty)</option>
                    <option value="cuti" <?php echo ($status ?? '') === 'cuti' ? 'selected' : ''; ?>>Cuti</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Drivers Table -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Daftar Driver (<?php echo count($drivers); ?> orang)
    </div>
    <div class="card-body">
        <?php if (empty($drivers)): ?>
            <div class="text-center py-5">
                <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Tidak ada data driver ditemukan.</p>
                <a href="<?php echo BASE_URL; ?>/admin/drivers/create" class="btn btn-primary">Tambah Driver Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>No. Telp</th>
                            <th>No. SIM</th>
                            <th>Alamat</th>
                            <th>Tarif Harian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($drivers as $driver): ?>
                            <tr>
                                <td>
                                    <?php if ($driver['photo']): ?>
                                        <img src="<?php echo BASE_URL; ?>/assets/images/drivers/<?php echo htmlspecialchars($driver['photo']); ?>" 
                                             alt="<?php echo htmlspecialchars($driver['name']); ?>"
                                             class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px; color: #94a3b8;">
                                            <i class="bi bi-person fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($driver['name']); ?></td>
                                <td><?php echo htmlspecialchars($driver['phone']); ?></td>
                                <td><code><?php echo htmlspecialchars($driver['license_number']); ?></code></td>
                                <td class="text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($driver['address']); ?></td>
                                <td>Rp <?php echo number_format($driver['daily_rate'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'bg-secondary';
                                    $statusText = $driver['status'];
                                    switch($driver['status']) {
                                        case 'available':
                                            $badgeClass = 'bg-success';
                                            $statusText = 'Tersedia';
                                            break;
                                        case 'on_trip':
                                            $badgeClass = 'bg-primary';
                                            $statusText = 'Bertugas';
                                            break;
                                        case 'off_duty':
                                            $badgeClass = 'bg-warning text-dark';
                                            $statusText = 'Libur';
                                            break;
                                        case 'cuti':
                                            $badgeClass = 'bg-danger';
                                            $statusText = 'Cuti';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?php echo BASE_URL; ?>/admin/drivers/edit/<?php echo $driver['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/drivers/delete/<?php echo $driver['id']; ?>" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus driver ini?')">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
