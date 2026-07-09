<div class="page-header border-0 bg-transparent shadow-none p-0 mb-3 mt-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold text-dark mb-1"><i class="bi bi-speedometer2 me-2" style="color: #0f172a;"></i>Dashboard</h1>
        </div>
        <div class="d-none d-md-block">
            <div class="bg-white border rounded-pill px-3 py-2 shadow-sm d-flex align-items-center gap-2">
                <span class="rounded-circle bg-success" style="width: 8px; height: 8px; display: inline-block;"></span>
                <span class="text-secondary" style="font-size: 0.9rem; font-weight: 500;">
                    Selamat datang kembali, <strong class="text-dark"><?php echo htmlspecialchars(getCurrentUserName()); ?></strong>!
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <!-- Total Mobil -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid var(--primary-color); border-radius: 16px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Mobil</div>
                    <h3 class="fw-bold mb-1 text-dark"><?php echo $stats['total_cars']; ?></h3>
                    <span class="text-success fw-medium" style="font-size: 0.85rem;">
                        <i class="bi bi-check-circle-fill me-1"></i><?php echo $stats['available_cars']; ?> Tersedia
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(249, 115, 22, 0.1); color: var(--primary-color);">
                    <i class="bi bi-car-front-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Pengguna -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #10b981; border-radius: 16px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Pengguna</div>
                    <h3 class="fw-bold mb-1 text-dark"><?php echo $stats['total_users']; ?></h3>
                    <span class="text-muted fw-medium" style="font-size: 0.85rem;">
                        <i class="bi bi-people-fill me-1"></i><?php echo $stats['total_customers']; ?> Pelanggan
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Rental -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #0ea5e9; border-radius: 16px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Rental</div>
                    <h3 class="fw-bold mb-1 text-dark"><?php echo $stats['total_rentals']; ?></h3>
                    <span class="text-warning fw-medium" style="font-size: 0.85rem; color: #d97706 !important;">
                        <i class="bi bi-hourglass-split me-1"></i><?php echo $stats['pending_rentals']; ?> Pending
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(14, 165, 233, 0.1); color: #0ea5e9;">
                    <i class="bi bi-clipboard-check-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pendapatan Total -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-left: 4px solid #f59e0b; border-radius: 16px;">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.75rem; letter-spacing: 0.8px;">Total Pendapatan</div>
                    <h3 class="fw-bold mb-1 text-dark">
                        <?php echo formatRupiahShort($stats['total_revenue']); ?>
                    </h3>
                    <span class="text-primary fw-medium" style="font-size: 0.85rem; color: var(--primary-color) !important;">
                        <i class="bi bi-arrow-repeat me-1"></i><?php echo $stats['ongoing_rentals']; ?> Aktif
                    </span>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center" style="background: transparent !important;">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-graph-up text-primary me-2"></i>Statistik Rental & Pendapatan</h5>
                    <p class="text-secondary small mb-0">Tren transaksi dan pendapatan yang diselesaikan selama 6 bulan terakhir</p>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="chart-container" style="position: relative; height: 320px; width: 100%;">
                    <canvas id="dashboardChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <!-- Kelola Mobil -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-column align-items-start">
                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(249, 115, 22, 0.1); color: var(--primary-color); border-radius: 12px !important;">
                    <i class="bi bi-car-front-fill fs-4"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Kelola Mobil</h5>
                <p class="text-secondary" style="font-size: 0.9rem; line-height: 1.5;">Tambah armada baru, perbarui rincian spesifikasi unit, atau kelola status ketersediaan kendaraan fisik.</p>
                <a href="<?php echo BASE_URL; ?>/admin/cars" class="btn btn-outline-primary btn-sm mt-auto border-2 rounded-pill px-3 py-2 fw-semibold">
                    Ke Daftar Mobil <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Kelola Pengguna -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-column align-items-start">
                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); color: #10b981; border-radius: 12px !important;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Kelola Pengguna</h5>
                <p class="text-secondary" style="font-size: 0.9rem; line-height: 1.5;">Atur akun-akun pengguna terdaftar, tambahkan data staf operasional, atau monitor aktivitas profil pelanggan.</p>
                <a href="<?php echo BASE_URL; ?>/admin/users" class="btn btn-outline-success btn-sm mt-auto border-2 rounded-pill px-3 py-2 fw-semibold" style="color: #10b981; border-color: #10b981;">
                    Kelola Akun <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Kelola Rental -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 transition-all-hover" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-column align-items-start">
                <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(14, 165, 233, 0.1); color: #0ea5e9; border-radius: 12px !important;">
                    <i class="bi bi-clipboard-check-fill fs-4"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Kelola Rental</h5>
                <p class="text-secondary" style="font-size: 0.9rem; line-height: 1.5;">Monitor detail pesanan rental terbaru, lakukan verifikasi bukti transfer pembayaran, atau selesaikan kontrak sewa.</p>
                <a href="<?php echo BASE_URL; ?>/admin/rentals" class="btn btn-outline-info btn-sm mt-auto border-2 rounded-pill px-3 py-2 fw-semibold" style="color: #0ea5e9; border-color: #0ea5e9;">
                    Daftar Transaksi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Rentals -->
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-header border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center" style="background: transparent !important;">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Transaksi Terbaru</h5>
        <a href="<?php echo BASE_URL; ?>/admin/rentals" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold" style="font-size: 0.85rem; padding-top: 0.4rem; padding-bottom: 0.4rem;">Lihat Semua</a>
    </div>
    <div class="card-body px-4 pb-4">
        <?php if (empty($recentRentals)): ?>
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-secondary mt-3 mb-0">Belum ada transaksi penyewaan terbaru.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive d-none d-sm-block">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-0 border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">ID</th>
                            <th class="border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Pelanggan</th>
                            <th class="border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Armada</th>
                            <th class="border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Durasi</th>
                            <th class="border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Total Biaya</th>
                            <th class="border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Status</th>
                            <th class="pe-0 border-bottom-2 text-muted fw-semibold" style="font-size: 0.85rem;">Tanggal Sewa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentRentals as $rental): ?>
                            <tr>
                                <td class="ps-0 fw-semibold text-dark">#<?php echo $rental['id']; ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?php echo htmlspecialchars($rental['user_name']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark"><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></div>
                                </td>
                                <td>
                                    <?php 
                                    $start = new DateTime($rental['start_date']);
                                    $end = new DateTime($rental['end_date']);
                                    $days = $start->diff($end)->days + 1;
                                    echo '<span class="fw-semibold text-dark">' . $days . ' Hari</span>';
                                    ?>
                                </td>
                                <td class="fw-bold text-dark">Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $rental['status']; ?>">
                                        <?php echo ucfirst($rental['status']); ?>
                                    </span>
                                </td>
                                <td class="pe-0 text-secondary" style="font-size: 0.9rem;"><?php echo date('d M Y', strtotime($rental['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Stacked Card List -->
            <div class="d-block d-sm-none">
                <?php foreach ($recentRentals as $rental): ?>
                    <div class="card border border-light-subtle shadow-none mb-3 p-3" style="border-radius: 12px; background-color: #fafafa;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark">#<?php echo $rental['id']; ?></span>
                            <span class="badge badge-<?php echo $rental['status']; ?>">
                                <?php echo ucfirst($rental['status']); ?>
                            </span>
                        </div>
                        <div class="mb-2">
                            <small class="text-secondary d-block" style="font-size: 0.75rem;">Pelanggan</small>
                            <span class="fw-semibold text-dark" style="font-size: 0.9rem;"><?php echo htmlspecialchars($rental['user_name']); ?></span>
                        </div>
                        <div class="mb-2">
                            <small class="text-secondary d-block" style="font-size: 0.75rem;">Armada & Durasi</small>
                            <span class="fw-medium text-dark" style="font-size: 0.9rem;">
                                <?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?> 
                                <span class="text-muted mx-1">|</span> 
                                <?php 
                                $start = new DateTime($rental['start_date']);
                                $end = new DateTime($rental['end_date']);
                                $days = $start->diff($end)->days + 1;
                                echo $days . ' Hari';
                                ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-2 pt-2 border-top">
                            <div>
                                <small class="text-secondary d-block" style="font-size: 0.75rem;">Total Biaya</small>
                                <span class="fw-bold text-primary" style="color: var(--primary-color) !important; font-size: 1rem;">
                                    Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?>
                                </span>
                            </div>
                            <div class="text-end">
                                <small class="text-secondary d-block" style="font-size: 0.75rem;">Tanggal Sewa</small>
                                <span class="small text-secondary" style="font-size: 0.8rem;"><?php echo date('d M Y', strtotime($rental['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Include Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    
    // Prepare monthlyStats data from PHP
    const monthlyStatsData = <?php echo json_encode($monthlyStats); ?>;
    
    const labels = monthlyStatsData.map(item => item.month_name);
    const rentalCounts = monthlyStatsData.map(item => item.total_rentals);
    const revenues = monthlyStatsData.map(item => item.revenue);
    
    // Formatter for Rupiah Currency in Tooltips & Axis
    const formatRupiah = (value) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    };

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Jumlah Transaksi',
                    data: rentalCounts,
                    backgroundColor: 'rgba(14, 165, 233, 0.75)', // Sky blue bars
                    borderColor: '#0ea5e9',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    yAxisID: 'yRentals',
                    barThickness: 28,
                    order: 2
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: revenues,
                    type: 'line',
                    borderColor: '#f97316', // Brand Orange
                    backgroundColor: 'rgba(249, 115, 22, 0.15)',
                    borderWidth: 3.5,
                    pointBackgroundColor: '#ea580c',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    tension: 0.35,
                    fill: true,
                    yAxisID: 'yRevenue',
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        font: {
                            family: 'Segoe UI, sans-serif',
                            weight: '600',
                            size: 12
                        },
                        padding: 20
                    }
                },
                tooltip: {
                    padding: 12,
                    backgroundColor: 'rgba(15, 23, 42, 0.9)', // Dark tailwind slate
                    titleFont: {
                        family: 'Segoe UI, sans-serif',
                        weight: 'bold',
                        size: 13
                    },
                    bodyFont: {
                        family: 'Segoe UI, sans-serif',
                        size: 12
                    },
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.datasetIndex === 1) {
                                label += formatRupiah(context.raw);
                            } else {
                                label += context.raw + ' Transaksi';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Segoe UI, sans-serif',
                            weight: '500'
                        }
                    }
                },
                yRentals: {
                    type: 'linear',
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Jumlah Transaksi',
                        font: {
                            family: 'Segoe UI, sans-serif',
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: 'rgba(226, 232, 240, 0.5)'
                    },
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        font: {
                            family: 'Segoe UI, sans-serif'
                        }
                    },
                    min: 0
                },
                yRevenue: {
                    type: 'linear',
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Total Pendapatan (Rupiah)',
                        font: {
                            family: 'Segoe UI, sans-serif',
                            weight: 'bold'
                        }
                    },
                    grid: {
                        drawOnChartArea: false // prevent grid lines overlapping with left axis
                    },
                    ticks: {
                        callback: function (value) {
                            if (value >= 1e6) return 'Rp ' + (value / 1e6).toFixed(1) + 'M';
                            if (value >= 1e3) return 'Rp ' + (value / 1e3).toFixed(0) + 'K';
                            return 'Rp ' + value;
                        },
                        font: {
                            family: 'Segoe UI, sans-serif'
                        }
                    },
                    min: 0
                }
            }
        }
    });
});
</script>

