<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-car-front me-2" style="color: #0f172a;"></i>Manajemen Mobil</h1>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/cars/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Mobil Baru
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/cars" class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari merek, model, atau plat nomor..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="available" <?php echo $status === 'available' ? 'selected' : ''; ?>>Tersedia</option>
                    <option value="rented" <?php echo $status === 'rented' ? 'selected' : ''; ?>>Disewa</option>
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

<!-- Cars Table -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Inventaris Mobil (<?php echo count($cars); ?> mobil)
    </div>
    <div class="card-body">
        <?php if (empty($cars)): ?>
            <div class="text-center py-5">
                <i class="bi bi-car-front text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Mobil tidak ditemukan.</p>
                <a href="<?php echo BASE_URL; ?>/admin/cars/create" class="btn btn-primary">Tambah Mobil Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover" id="carsTable" data-paginate="true" data-page-size="10">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Merek</th>
                            <th>Model</th>
                            <th>Plat Nomor</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td>
                                    <?php if ($car['image']): ?>
                                        <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($car['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($car['brand']); ?>"
                                             class="rounded" style="width: 60px; height: 45px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 45px;">
                                            <i class="bi bi-car-front text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($car['brand']); ?></td>
                                <td><?php echo htmlspecialchars($car['model']); ?></td>
                                <td><code><?php echo htmlspecialchars($car['plate_number']); ?></code></td>
                                <td>Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $car['status']; ?>">
                                        <?php echo ucfirst($car['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?php echo BASE_URL; ?>/admin/cars/edit/<?php echo $car['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/cars/delete/<?php echo $car['id']; ?>" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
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
