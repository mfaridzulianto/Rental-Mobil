<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-arrow-left-right me-2" style="color: #0f172a;"></i>Kelola Pengembalian</h1>
            <p class="text-muted mb-0">Catatan pengembalian unit mobil sewaan dari customer</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/returns" class="row g-3">
            <div class="col-12 col-md-9">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari berdasarkan nama customer, mobil, plat nomor..."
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

<!-- Returns Table -->
<div class="card animate-fade-in">
    <div class="card-header bg-light">
        <i class="bi bi-table me-2"></i>Daftar Pengembalian Mobil (<?php echo count($returns); ?> transaksi)
    </div>
    <div class="card-body">
        <?php if (empty($returns)): ?>
            <div class="text-center py-5">
                <i class="bi bi-arrow-repeat text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Belum ada catatan pengembalian mobil.</p>
                <a href="<?php echo BASE_URL; ?>/admin/rentals" class="btn btn-primary">Lihat Transaksi Aktif</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No. Sewa</th>
                            <th>Customer</th>
                            <th>Mobil</th>
                            <th>Tgl Sewa</th>
                            <th>Tgl Kembali</th>
                            <th>KM Akhir</th>
                            <th>BBM</th>
                            <th>Denda</th>
                            <th>Kondisi / Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($returns as $ret): ?>
                            <tr>
                                <td><strong>#<?php echo $ret['rental_id']; ?></strong></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($ret['user_name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($ret['user_email']); ?></small>
                                </td>
                                <td>
                                    <div><?php echo htmlspecialchars($ret['brand'] . ' ' . $ret['model']); ?></div>
                                    <small class="text-muted"><code><?php echo htmlspecialchars($ret['plate_number']); ?></code></small>
                                </td>
                                <td>
                                    <div class="small">
                                        <?php echo date('d M Y', strtotime($ret['start_date'])); ?> s.d.<br>
                                        <?php echo date('d M Y', strtotime($ret['end_date'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-bold text-success">
                                        <?php echo date('d M Y', strtotime($ret['actual_return_date'])); ?>
                                    </div>
                                    <?php if ($ret['late_days'] > 0): ?>
                                        <span class="badge bg-danger small" style="font-size: 0.7rem;">Terlambat <?php echo $ret['late_days']; ?> hari</span>
                                    <?php endif; ?>
                                </td>
                                <td><code><?php echo number_format($ret['end_mileage'], 0, ',', '.'); ?> KM</code></td>
                                <td>
                                    <div class="progress" style="height: 15px; min-width: 60px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?php echo $ret['fuel_level']; ?>%; font-size: 0.7rem;" 
                                             aria-valuenow="<?php echo $ret['fuel_level']; ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?php echo $ret['fuel_level']; ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($ret['total_fine'] > 0): ?>
                                        <div class="text-danger fw-bold">Rp <?php echo number_format($ret['total_fine'], 0, ',', '.'); ?></div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;" title="<?php echo htmlspecialchars($ret['fine_reason'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($ret['fine_reason'] ? (strlen($ret['fine_reason']) > 20 ? substr($ret['fine_reason'], 0, 18) . '..' : $ret['fine_reason']) : 'Denda Terlambat/BBM'); ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-success"><i class="bi bi-patch-check"></i> Bebas Denda</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small text-truncate" style="max-width: 150px;" title="<?php echo htmlspecialchars($ret['condition_desc']); ?>">
                                        <?php echo htmlspecialchars($ret['condition_desc']); ?>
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
