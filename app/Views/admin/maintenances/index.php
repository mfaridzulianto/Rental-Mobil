<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-wrench-adjustable me-2" style="color: #0f172a;"></i>Maintenance Kendaraan</h1>
            <p class="text-muted mb-0">Catatan perbaikan, servis rutin, oli, dan pajak unit mobil</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/maintenances/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Catat Maintenance Baru
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/maintenances" class="row g-3">
            <div class="col-12 col-md-9">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari berdasarkan mobil, plat nomor, atau jenis servis..."
                           value="<?php echo htmlspecialchars($search ?? ''); ?>">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Maintenance Logs Table -->
<div class="card animate-fade-in">
    <div class="card-header bg-light">
        <i class="bi bi-table me-2"></i>Log Perawatan Mobil (<?php echo count($maintenances); ?> catatan)
    </div>
    <div class="card-body">
        <?php if (empty($maintenances)): ?>
            <div class="text-center py-5">
                <i class="bi bi-tools text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Belum ada log perawatan yang dicatat.</p>
                <a href="<?php echo BASE_URL; ?>/admin/maintenances/create" class="btn btn-primary">Catat Servis Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tgl Servis</th>
                            <th>Mobil</th>
                            <th>No. Plat</th>
                            <th>Jenis Perawatan</th>
                            <th>Deskripsi / Kerusakan</th>
                            <th>Biaya Servis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($maintenances as $m): ?>
                            <tr>
                                <td class="fw-semibold"><?php echo date('d M Y', strtotime($m['maintenance_date'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($m['brand'] . ' ' . $m['model']); ?></strong></td>
                                <td><code><?php echo htmlspecialchars($m['plate_number']); ?></code></td>
                                <td>
                                    <?php
                                    $badgeColor = 'bg-secondary';
                                    switch(strtolower($m['type'])) {
                                        case 'ganti oli':
                                            $badgeColor = 'bg-warning text-dark';
                                            break;
                                        case 'servis rutin':
                                        case 'servis berkala':
                                            $badgeColor = 'bg-success';
                                            break;
                                        case 'ban':
                                        case 'rem':
                                            $badgeColor = 'bg-danger';
                                            break;
                                        case 'stnk/pajak':
                                        case 'pajak':
                                            $badgeColor = 'bg-info text-dark';
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $badgeColor; ?>"><?php echo htmlspecialchars($m['type']); ?></span>
                                </td>
                                <td>
                                    <div class="small text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($m['description']); ?>">
                                        <?php echo htmlspecialchars($m['description']); ?>
                                    </div>
                                </td>
                                <td class="fw-bold">Rp <?php echo number_format($m['cost'], 0, ',', '.'); ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?php echo BASE_URL; ?>/admin/maintenances/edit/<?php echo $m['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/maintenances/delete/<?php echo $m['id']; ?>" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus log maintenance ini?')">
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
