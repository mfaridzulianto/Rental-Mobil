<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-clipboard-check me-2" style="color: #0f172a;"></i>Manajemen Sewa</h1>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/rentals" class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari nama pelanggan atau mobil..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="approved" <?php echo $status === 'approved' ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="ongoing" <?php echo $status === 'ongoing' ? 'selected' : ''; ?>>Berlangsung</option>
                    <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Selesai</option>
                    <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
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

<!-- Rentals Table -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Transaksi Sewa (<?php echo count($rentals); ?> sewa)
    </div>
    <div class="card-body">
        <?php if (empty($rentals)): ?>
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Transaksi sewa tidak ditemukan.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover" data-paginate="true" data-page-size="10">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Mobil</th>
                            <th>Durasi</th>
                            <th>Total Harga</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($rentals as $rental): ?>
                            <tr>
                                <td class="text-muted fw-semibold"><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($rental['user_name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($rental['user_email']); ?></small>
                                </td>
                                <td>
                                    <div><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></div>
                                    <small class="text-muted d-block"><code><?php echo htmlspecialchars($rental['plate_number']); ?></code></small>
                                    <?php if ($rental['with_driver']): ?>
                                        <span class="badge bg-info text-dark font-monospace" style="font-size:0.75rem;">
                                            <i class="bi bi-person-badge-fill"></i> Sopir: <?php echo htmlspecialchars($rental['driver_name'] ?? 'Tercatat'); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted font-monospace" style="font-size:0.75rem; border: 1px solid #dee2e6;">
                                            <i class="bi bi-person-x"></i> Lepas Kunci
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $start = new DateTime($rental['start_date']);
                                    $end = new DateTime($rental['end_date']);
                                    $days = $start->diff($end)->days + 1;
                                    ?>
                                    <div><?php echo date('d M', strtotime($rental['start_date'])); ?> - <?php echo date('d M Y', strtotime($rental['end_date'])); ?></div>
                                    <small class="text-muted"><?php echo $days; ?> hari</small>
                                </td>
                                <td class="fw-semibold">
                                    <?php if ($rental['discount_amount'] > 0): ?>
                                        <div class="text-decoration-line-through text-muted fw-normal" style="font-size:0.75rem;">
                                            Rp <?php echo number_format($rental['total_price'] + $rental['discount_amount'], 0, ',', '.'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></div>
                                    <?php if (!empty($rental['promo_code'])): ?>
                                        <span class="badge bg-danger text-white font-monospace mt-1" style="font-size:0.65rem; padding: 0.15rem 0.3rem;">
                                            <i class="bi bi-tag-fill"></i> <?php echo htmlspecialchars($rental['promo_code']); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($rental['payment_status'] === 'unpaid'): ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Belum Bayar</span>
                                    <?php elseif ($rental['payment_status'] === 'pending'): ?>
                                        <div class="d-flex flex-column gap-1 align-items-start">
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>
                                            <?php if ($rental['payment_proof']): ?>
                                                <a href="<?php echo BASE_URL; ?>/assets/images/payments/<?php echo htmlspecialchars($rental['payment_proof']); ?>" target="_blank" class="btn btn-xs btn-outline-info p-1 py-0 fw-semibold" style="font-size: 0.75rem;">
                                                    <i class="bi bi-eye"></i> Lihat Bukti
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif ($rental['payment_status'] === 'paid'): ?>
                                        <div class="d-flex flex-column gap-1 align-items-start">
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Lunas</span>
                                            <?php if ($rental['payment_proof']): ?>
                                                <a href="<?php echo BASE_URL; ?>/assets/images/payments/<?php echo htmlspecialchars($rental['payment_proof']); ?>" target="_blank" class="text-muted small" style="text-decoration: none;">
                                                    <i class="bi bi-file-earmark-image"></i> Lihat Bukti
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $rental['status']; ?>">
                                        <?php 
                                        echo match($rental['status']) {
                                            'pending' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'ongoing' => 'Berlangsung',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($rental['status'])
                                        };
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y H:i', strtotime($rental['created_at'])); ?></td>
                                <td>
                                    <?php if (!in_array($rental['status'], ['completed', 'cancelled'])): ?>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" 
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                Perbarui
                                            </button>
                                            <ul class="dropdown-menu">
                                                <?php if ($rental['status'] === 'pending'): ?>
                                                    <?php if ($rental['payment_status'] === 'pending'): ?>
                                                        <li>
                                                            <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-payment" class="d-inline">
                                                                <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                                <input type="hidden" name="action" value="verify">
                                                                <button type="submit" class="dropdown-item text-success fw-bold">
                                                                    <i class="bi bi-shield-check me-2"></i>Verifikasi Pembayaran
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-payment" class="d-inline"
                                                                  onsubmit="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?')">
                                                                <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                                <input type="hidden" name="action" value="reject">
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="bi bi-shield-x me-2"></i>Tolak Pembayaran
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                    <?php endif; ?>
                                                    <li>
                                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-status" class="d-inline">
                                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" class="dropdown-item text-success">
                                                                <i class="bi bi-check-circle me-2"></i>Setujui Manual
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-status" class="d-inline"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan sewa ini?')">
                                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="bi bi-x-circle me-2"></i>Batalkan
                                                            </button>
                                                        </form>
                                                    </li>
                                                <?php elseif ($rental['status'] === 'approved'): ?>
                                                    <li>
                                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-status" class="d-inline">
                                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                            <input type="hidden" name="status" value="ongoing">
                                                            <button type="submit" class="dropdown-item text-primary">
                                                                <i class="bi bi-play-circle me-2"></i>Mulai Sewa
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/rentals/update-status" class="d-inline"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan sewa ini?')">
                                                            <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="bi bi-x-circle me-2"></i>Batalkan
                                                            </button>
                                                        </form>
                                                    </li>
                                                <?php elseif ($rental['status'] === 'ongoing'): ?>
                                                     <li>
                                                         <a href="<?php echo BASE_URL; ?>/admin/returns/create/<?php echo $rental['id']; ?>" class="dropdown-item text-success fw-bold">
                                                             <i class="bi bi-calendar-check me-2"></i>Proses Pengembalian
                                                         </a>
                                                     </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
