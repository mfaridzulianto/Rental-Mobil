<div class="page-header border-0 bg-transparent shadow-none p-0 mb-3 mt-4 no-print">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-bar-graph me-2" style="color: #0f172a;"></i>Laporan Transaksi</h1>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill fw-semibold shadow-sm px-4">
                <i class="bi bi-printer me-2"></i>Cetak PDF
            </button>
            <?php 
            $queryString = http_build_query([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'car_id' => $carId
            ]);
            ?>
            <a href="<?php echo BASE_URL; ?>/admin/report/export?<?php echo $queryString; ?>" class="btn btn-success rounded-pill fw-semibold shadow-sm px-4">
                <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4 border-0 shadow-sm rounded-4 no-print transition-all-hover">
    <div class="card-body p-4">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/report" class="row g-3">
            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label text-muted fw-semibold small text-uppercase">Mulai Tanggal</label>
                <input type="date" class="form-control" name="start_date" 
                       value="<?php echo htmlspecialchars($startDate); ?>">
            </div>
            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label text-muted fw-semibold small text-uppercase">Sampai Tanggal</label>
                <input type="date" class="form-control" name="end_date" 
                       value="<?php echo htmlspecialchars($endDate); ?>">
            </div>
            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label text-muted fw-semibold small text-uppercase">Status Rental</label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="approved" <?php echo $status === 'approved' ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="ongoing" <?php echo $status === 'ongoing' ? 'selected' : ''; ?>>Berlangsung</option>
                    <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Selesai</option>
                    <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label class="form-label text-muted fw-semibold small text-uppercase">Pembayaran</label>
                <select class="form-select" name="payment_status">
                    <option value="">Semua</option>
                    <option value="unpaid" <?php echo $paymentStatus === 'unpaid' ? 'selected' : ''; ?>>Belum Bayar</option>
                    <option value="pending" <?php echo $paymentStatus === 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="paid" <?php echo $paymentStatus === 'paid' ? 'selected' : ''; ?>>Lunas</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="form-label text-muted fw-semibold small text-uppercase">Armada</label>
                <select class="form-select" name="car_id">
                    <option value="">Semua Armada</option>
                    <?php foreach ($cars as $car): ?>
                        <option value="<?php echo $car['id']; ?>" <?php echo $carId == $car['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model'] . ' (' . $car['plate_number'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-lg-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-3 py-2">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="reportContent">
    <!-- Print Header -->
    <div class="d-none d-print-block mb-4 text-center">
        <h2>Laporan Transaksi Rental Mobil</h2>
        <p class="mb-0">Periode: <?php echo date('d M Y', strtotime($startDate)); ?> s/d <?php echo date('d M Y', strtotime($endDate)); ?></p>
        <?php if ($status): ?>
        <span class="badge border text-dark me-2">Status: <?php echo ucfirst($status); ?></span>
        <?php endif; ?>
        <?php if ($paymentStatus): ?>
        <span class="badge border text-dark">Pembayaran: <?php echo ucfirst($paymentStatus); ?></span>
        <?php endif; ?>
        <hr>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4 no-print">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid var(--primary-color); border-radius: 16px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Transaksi</div>
                        <h3 class="fw-bold mb-0 text-dark"><?php echo $totalTransactions; ?></h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(249, 115, 22, 0.1); color: var(--primary-color);">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #10b981; border-radius: 16px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Selesai / Sukses</div>
                        <h3 class="fw-bold mb-0 text-dark"><?php echo $completedCount; ?></h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="bi bi-check-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #f59e0b; border-radius: 16px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Pendapatan</div>
                        <h4 class="fw-bold mb-0 text-dark">Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></h4>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #ef4444; border-radius: 16px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Belum Lunas</div>
                        <h3 class="fw-bold mb-0 text-dark"><?php echo $unpaidCount + $pendingPaymentCount; ?></h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                        <i class="bi bi-exclamation-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Summary Table (Only visible when printing) -->
    <div class="d-none d-print-block mb-4">
        <table class="table table-bordered table-sm">
            <tr>
                <th class="bg-light w-25">Total Transaksi</th>
                <td><?php echo $totalTransactions; ?></td>
                <th class="bg-light w-25">Selesai / Sukses</th>
                <td><?php echo $completedCount; ?></td>
            </tr>
            <tr>
                <th class="bg-light">Total Pendapatan</th>
                <td class="fw-bold">Rp <?php echo number_format($totalRevenue, 0, ',', '.'); ?></td>
                <th class="bg-light">Belum Lunas</th>
                <td><?php echo $unpaidCount + $pendingPaymentCount; ?></td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header border-0 pt-4 px-4 pb-0 bg-transparent no-print">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i>Rincian Transaksi</h5>
        </div>
        <div class="card-body p-4">
            <?php if (empty($reportData)): ?>
                <div class="text-center py-5 no-print">
                    <i class="bi bi-clipboard-x text-muted opacity-50" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 text-dark fw-bold">Tidak Ada Data</h5>
                    <p class="text-secondary">Belum ada transaksi untuk filter yang dipilih.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3">ID</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3">Pelanggan</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3">Armada</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3">Periode Sewa</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3">Biaya</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3 text-center">Status Bayar</th>
                                <th class="text-muted fw-semibold border-bottom-2 small pb-3 text-center">Status Rental</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reportData as $row): ?>
                                <?php 
                                $start = new DateTime($row['start_date']);
                                $end = new DateTime($row['end_date']);
                                $days = $start->diff($end)->days + 1;
                                ?>
                                <tr>
                                    <td class="fw-bold text-dark">#<?php echo $row['id']; ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['customer_email']); ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark"><?php echo htmlspecialchars($row['brand'] . ' ' . $row['model']); ?></div>
                                        <small class="text-muted"><i class="bi bi-tag-fill me-1"></i><?php echo htmlspecialchars($row['plate_number']); ?></small>
                                    </td>
                                    <td>
                                        <div class="text-dark"><i class="bi bi-calendar3 me-1 text-muted"></i> <?php echo date('d M', strtotime($row['start_date'])); ?> - <?php echo date('d M Y', strtotime($row['end_date'])); ?></div>
                                        <small class="text-muted"><?php echo $days; ?> Hari</small>
                                    </td>
                                    <td class="fw-bold text-dark">Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <?php if ($row['payment_status'] === 'unpaid'): ?>
                                            <span class="badge bg-danger rounded-pill fw-medium px-3">Belum Bayar</span>
                                        <?php elseif ($row['payment_status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark rounded-pill fw-medium px-3">Menunggu</span>
                                        <?php else: ?>
                                            <span class="badge bg-success rounded-pill fw-medium px-3">Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-<?php echo $row['status']; ?> rounded-pill px-3">
                                            <?php 
                                            echo match($row['status']) {
                                                'pending' => 'Menunggu',
                                                'approved' => 'Disetujui',
                                                'ongoing' => 'Berlangsung',
                                                'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                default => ucfirst($row['status'])
                                            };
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Print Footer -->
    <div class="d-none d-print-block mt-5 text-end">
        <p class="mb-5">Dicetak pada: <?php echo date('d M Y H:i:s'); ?></p>
        <br><br>
        <p><strong>( ______________________ )</strong><br>Admin</p>
    </div>
</div>

<style>
@media print {
    body { background-color: white !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    .table-hover tbody tr:hover { background-color: transparent !important; }
    .badge { border: 1px solid #ced4da; }
}
</style>
