<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <a href="<?php echo BASE_URL; ?>/customer/rentals" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button onclick="window.print()" class="btn btn-primary shadow-sm">
                    <i class="bi bi-printer me-2"></i>Cetak / Simpan PDF
                </button>
            </div>

            <!-- Invoice Card -->
            <div class="card border-0 shadow-sm invoice-container p-4 p-md-5" style="border-radius: 12px; background: white;">
                <!-- Header -->
                <div class="row mb-5 align-items-center">
                    <div class="col-sm-6 text-center text-sm-start mb-3 mb-sm-0">
                        <div class="d-flex align-items-center justify-content-center justify-content-sm-start">
                            <i class="bi bi-car-front-fill text-primary" style="font-size: 2.5rem;"></i>
                            <h2 class="ms-3 mb-0 fw-bold" style="color: #0f172a;">Rental Mobil</h2>
                        </div>
                        <p class="text-muted mt-2 mb-0 small">Jl. Raya Serpong No. 123, Tangerang Selatan<br>Telp: 0812-3456-7890 | Email: cs@rentalmobil.com</p>
                    </div>
                    <div class="col-sm-6 text-center text-sm-end">
                        <h1 class="fw-bold" style="color: #64748b; font-size: 2.5rem; text-transform: uppercase;">Invoice</h1>
                        <p class="mb-0 fw-semibold text-dark">#INV-<?php echo date('Ym', strtotime($rental['created_at'])) . str_pad($rental['id'], 4, '0', STR_PAD_LEFT); ?></p>
                        <p class="text-muted small">Tanggal: <?php echo date('d M Y', strtotime($rental['created_at'])); ?></p>
                    </div>
                </div>

                <hr class="mb-5 border-light">

                <!-- Customer Info -->
                <div class="row mb-5">
                    <div class="col-sm-6 mb-4 mb-sm-0">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.8rem; letter-spacing: 1px;">Ditagihkan Kepada:</h6>
                        <h5 class="fw-bold mb-1" style="color: #0f172a;"><?php echo htmlspecialchars($rental['customer_name']); ?></h5>
                        <p class="mb-1 text-secondary"><?php echo htmlspecialchars($rental['customer_email']); ?></p>
                        <p class="mb-1 text-secondary"><?php echo htmlspecialchars($rental['customer_phone'] ?? '-'); ?></p>
                        <p class="mb-0 text-secondary" style="max-width: 250px;"><?php echo htmlspecialchars($rental['customer_address'] ?? '-'); ?></p>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.8rem; letter-spacing: 1px;">Status Pembayaran:</h6>
                        <div class="mb-3">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill fw-bold" style="font-size: 0.9rem;">
                                <i class="bi bi-check-circle-fill me-1"></i> LUNAS
                            </span>
                        </div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.8rem; letter-spacing: 1px;">Periode Sewa:</h6>
                        <p class="mb-0 text-dark fw-medium">
                            <?php echo date('d M Y', strtotime($rental['start_date'])); ?> 
                            - 
                            <?php echo date('d M Y', strtotime($rental['end_date'])); ?>
                        </p>
                        <?php 
                        $start = new DateTime($rental['start_date']);
                        $end = new DateTime($rental['end_date']);
                        $days = $start->diff($end)->days + 1;
                        ?>
                        <p class="text-muted small">(<?php echo $days; ?> Hari)</p>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive mb-5">
                    <table class="table mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-uppercase text-secondary py-3 px-4 fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0;">Deskripsi Layanan</th>
                                <th class="text-uppercase text-secondary py-3 px-4 fw-bold text-center" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0;">Durasi</th>
                                <th class="text-uppercase text-secondary py-3 px-4 fw-bold text-end" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0;">Harga Satuan</th>
                                <th class="text-uppercase text-secondary py-3 px-4 fw-bold text-end" style="font-size: 0.75rem; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Car Rental Item -->
                            <tr>
                                <td class="py-4 px-4 border-bottom border-light">
                                    <div class="fw-bold text-dark mb-1">Sewa Mobil: <?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></div>
                                    <small class="text-muted">Plat Nomor: <?php echo htmlspecialchars($rental['plate_number']); ?></small>
                                </td>
                                <td class="py-4 px-4 text-center border-bottom border-light align-middle text-secondary">
                                    <?php echo $days; ?> Hari
                                </td>
                                <td class="py-4 px-4 text-end border-bottom border-light align-middle text-secondary">
                                    Rp <?php echo number_format($rental['price_per_day'], 0, ',', '.'); ?>
                                </td>
                                <td class="py-4 px-4 text-end border-bottom border-light align-middle fw-medium text-dark">
                                    Rp <?php echo number_format($rental['price_per_day'] * $days, 0, ',', '.'); ?>
                                </td>
                            </tr>

                            <!-- Driver Item if applicable -->
                            <?php if ($rental['with_driver'] && !empty($rental['driver_id'])): ?>
                            <tr>
                                <td class="py-4 px-4 border-bottom border-light">
                                    <div class="fw-bold text-dark mb-1">Layanan Sopir: <?php echo htmlspecialchars($rental['driver_name'] ?? 'Sopir Rental'); ?></div>
                                </td>
                                <td class="py-4 px-4 text-center border-bottom border-light align-middle text-secondary">
                                    <?php echo $days; ?> Hari
                                </td>
                                <td class="py-4 px-4 text-end border-bottom border-light align-middle text-secondary">
                                    Rp <?php echo number_format($rental['driver_rate'] ?? 0, 0, ',', '.'); ?>
                                </td>
                                <td class="py-4 px-4 text-end border-bottom border-light align-middle fw-medium text-dark">
                                    Rp <?php echo number_format(($rental['driver_rate'] ?? 0) * $days, 0, ',', '.'); ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                            
                            <!-- Promo Item if applicable -->
                            <?php 
                            $carTotal = $rental['price_per_day'] * $days;
                            $driverTotal = ($rental['with_driver'] && !empty($rental['driver_id'])) ? ($rental['driver_rate'] ?? 0) * $days : 0;
                            $subtotal = $carTotal + $driverTotal;
                            $discount = $subtotal - $rental['total_price'];
                            ?>
                            <?php if ($discount > 0): ?>
                            <tr>
                                <td colspan="3" class="py-3 px-4 text-end border-bottom border-light text-success fw-medium">
                                    Diskon / Promo Voucher
                                </td>
                                <td class="py-3 px-4 text-end border-bottom border-light fw-bold text-success">
                                    - Rp <?php echo number_format($discount, 0, ',', '.'); ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot style="background: #f8fafc;">
                            <tr>
                                <td colspan="3" class="py-4 px-4 text-end fw-bold text-uppercase" style="color: #64748b; letter-spacing: 1px;">Total Pembayaran</td>
                                <td class="py-4 px-4 text-end fw-bold text-primary" style="font-size: 1.25rem;">
                                    Rp <?php echo number_format($rental['total_price'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Footer Note -->
                <div class="row align-items-end">
                    <div class="col-sm-8 text-center text-sm-start">
                        <p class="text-muted mb-0 small"><strong>Catatan:</strong> Invoice ini adalah bukti pembayaran yang sah. Terima kasih telah menggunakan layanan Rental Mobil Tangsel. Semoga perjalanan Anda menyenangkan!</p>
                    </div>
                    <div class="col-sm-4 text-center mt-4 mt-sm-0">
                        <div class="d-inline-block p-2 border border-2 border-primary rounded-circle mb-2" style="transform: rotate(-15deg); opacity: 0.8;">
                            <div class="border border-1 border-primary rounded-circle d-flex align-items-center justify-content-center fw-bold text-primary text-uppercase" style="width: 80px; height: 80px; font-size: 0.8rem; letter-spacing: 1px;">
                                PAID
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 mb-5 text-muted small no-print">
                &copy; <?php echo date('Y'); ?> Rental Mobil Tangsel. All rights reserved.
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body {
        background-color: white !important;
        margin: 0;
        padding: 0;
    }
    .main-wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }
    .no-print, .sidebar, .top-bar {
        display: none !important;
    }
    .invoice-container {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin-top: 0 !important;
    }
    .container-fluid {
        background-color: white !important;
        padding: 0 !important;
    }
}
</style>
