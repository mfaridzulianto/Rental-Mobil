<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-calendar-check me-2"></i>Catat Pengembalian Mobil</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/admin/rentals">Rental</a></li>
                    <li class="breadcrumb-item active">Catat Pengembalian</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/rentals" class="btn btn-outline-secondary">
            <i class="bi bg-arrow-left me-1"></i>Batal
        </a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Formulir Inspeksi & Denda</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?php echo BASE_URL; ?>/admin/returns/create" id="returnForm">
                    <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                    <input type="hidden" id="price_per_day" value="<?php echo $pricePerDay; ?>">
                    <input type="hidden" id="end_date" value="<?php echo $rental['end_date']; ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="actual_return_date" class="form-label fw-bold">Tanggal Pengembalian Sebenarnya</label>
                            <input type="date" class="form-control" id="actual_return_date" name="actual_return_date" 
                                   value="<?php echo $today; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_mileage" class="form-label fw-bold">Kilometer Akhir (KM) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="end_mileage" name="end_mileage" 
                                   placeholder="Contoh: 125430" min="1" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fuel_level" class="form-label fw-bold">Level BBM Sisa (%)</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="range" class="form-range flex-grow-1" id="fuel_level" name="fuel_level" 
                                       min="0" max="100" step="10" value="100">
                                <span class="badge bg-success fs-6" id="fuel_level_badge" style="min-width: 60px;">100%</span>
                            </div>
                            <small class="text-muted d-block mt-1">BBM di bawah 100% akan memicu denda otomatis Rp 3.000 per 1% bensin kurang.</small>
                        </div>
                        <div class="col-md-6">
                            <label for="condition_desc" class="form-label fw-bold">Kondisi Kendaraan</label>
                            <input type="text" class="form-control" id="condition_desc" name="condition_desc" 
                                   value="Selesai sewa dalam kondisi baik dan bersih." required>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="fw-bold mb-3 text-danger"><i class="bi bi-calculator me-2"></i>Rincian Denda (Fines)</h5>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="late_days" class="form-label fw-bold">Keterlambatan (Hari)</label>
                            <input type="number" class="form-control bg-light" id="late_days" name="late_days" 
                                   value="<?php echo $lateDays; ?>" readonly>
                        </div>
                        <div class="col-md-8">
                            <label for="late_fine" class="form-label fw-bold">Denda Keterlambatan (Rp)</label>
                            <input type="number" class="form-control bg-light" id="late_fine" name="late_fine" 
                                   value="<?php echo intval($lateFine); ?>" readonly>
                            <small class="text-muted">Dihitung otomatis: Hari terlambat &times; tarif sewa harian mobil.</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fuel_fine" class="form-label fw-bold">Denda BBM Kurang (Rp)</label>
                            <input type="number" class="form-control" id="fuel_fine" name="fuel_fine" 
                                   value="0" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="damage_fine" class="form-label fw-bold">Denda Kerusakan & Lainnya (Rp)</label>
                            <input type="number" class="form-control" id="damage_fine" name="damage_fine" 
                                   value="0" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="fine_reason" class="form-label fw-bold">Alasan Denda</label>
                        <textarea class="form-control" id="fine_reason" name="fine_reason" rows="2" 
                                  placeholder="Tulis alasan jika ada denda (misal: bemper baret, terlambat 2 jam, bensin kosong setengah)..."></textarea>
                    </div>

                    <div class="card bg-danger-subtle border-0 mb-4">
                        <div class="card-body py-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-danger-emphasis fs-5">TOTAL DENDA PENGEMBALIAN:</span>
                            <span class="fw-extrabold text-danger fs-3" id="total_fine_display">Rp 0</span>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                            <i class="bi bi-check-lg me-1"></i>Selesaikan Transaksi & Simpan
                        </button>
                        <a href="<?php echo BASE_URL; ?>/admin/rentals" class="btn btn-outline-secondary py-2">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Rental Information Card -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-secondary text-white py-3">
                <h6 class="card-title mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Detail Penyewaan</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width: 120px;">Customer</td>
                        <td>: <strong><?php echo htmlspecialchars($rental['user_name']); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Unit Mobil</td>
                        <td>: <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Plat Nomor</td>
                        <td>: <code><?php echo htmlspecialchars($car['plate_number']); ?></code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Sopir (Driver)</td>
                        <td>: 
                            <?php if ($rental['with_driver']): ?>
                                <span class="text-primary"><i class="bi bi-person-fill"></i> Dengan Sopir (+Rp <?php echo number_format($rental['driver_price'], 0, ',', '.'); ?>/hari)</span>
                            <?php else: ?>
                                <span class="text-muted">Lepas Kunci</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Mulai Sewa</td>
                        <td>: <?php echo date('d M Y', strtotime($rental['start_date'])); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jadwal Selesai</td>
                        <td>: <?php echo date('d M Y', strtotime($rental['end_date'])); ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tarif Mobil</td>
                        <td>: Rp <?php echo number_format($pricePerDay, 0, ',', '.'); ?>/hari</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-dark py-3">
                <h6 class="card-title mb-0 fw-bold"><i class="bi bi-shield-alert me-2"></i>Panduan Denda Otomatis</h6>
            </div>
            <div class="card-body font-sm">
                <ul class="mb-0 ps-3 text-muted">
                    <li class="mb-2"><strong>Terlambat</strong>: Dihitung secara hari penuh sejak tanggal berakhirnya sewa yang tertera.</li>
                    <li class="mb-2"><strong>Bensin Kurang</strong>: Dihitung secara otomatis saat slider level BBM digeser ke kiri.</li>
                    <li><strong>Kerusakan</strong>: Input denda manual di kolom kerusakan jika terdapat goresan/pecah pada mobil fisik saat dikembalikan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const actualReturnInput = document.getElementById('actual_return_date');
    const endDateStr = document.getElementById('end_date').value;
    const pricePerDay = parseFloat(document.getElementById('price_per_day').value);
    
    const lateDaysInput = document.getElementById('late_days');
    const lateFineInput = document.getElementById('late_fine');
    const fuelLevelInput = document.getElementById('fuel_level');
    const fuelLevelBadge = document.getElementById('fuel_level_badge');
    const fuelFineInput = document.getElementById('fuel_fine');
    const damageFineInput = document.getElementById('damage_fine');
    const totalFineDisplay = document.getElementById('total_fine_display');
    const fineReasonInput = document.getElementById('fine_reason');

    function calculateFines() {
        // 1. Calculate Late Days and Late Fine
        const endDate = new Date(endDateStr);
        const actualReturnDate = new Date(actualReturnInput.value);
        
        let lateDays = 0;
        let lateFine = 0;

        if (actualReturnDate > endDate) {
            const diffTime = actualReturnDate - endDate;
            lateDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            lateFine = lateDays * pricePerDay;
        }

        lateDaysInput.value = lateDays;
        lateFineInput.value = lateFine;

        // 2. Fuel Fine (Automatically suggest Rp 3.000 for each 1% missing)
        const fuelLevel = parseInt(fuelLevelInput.value);
        const missingFuel = 100 - fuelLevel;
        let suggestedFuelFine = missingFuel * 3000;
        
        // Update badge color based on level
        fuelLevelBadge.textContent = fuelLevel + '%';
        if (fuelLevel >= 80) {
            fuelLevelBadge.className = 'badge bg-success fs-6';
        } else if (fuelLevel >= 50) {
            fuelLevelBadge.className = 'badge bg-warning text-dark fs-6';
        } else {
            fuelLevelBadge.className = 'badge bg-danger fs-6';
        }

        // If fuel fine is 0 or wasn't manually overridden yet, update fuel fine input
        // For simplicity, we just pre-populate/suggest it
        if (fuelLevel === 100) {
            fuelFineInput.value = 0;
        } else if (missingFuel > 0 && (fuelFineInput.dataset.manual !== 'true')) {
            fuelFineInput.value = suggestedFuelFine;
        }

        // 3. Calculate Total Fine
        const fuelFine = parseFloat(fuelFineInput.value || 0);
        const damageFine = parseFloat(damageFineInput.value || 0);
        const totalFine = lateFine + fuelFine + damageFine;

        // Update display
        totalFineDisplay.textContent = formatCurrency(totalFine);

        // Auto update reason text if denda applies and reason is empty
        let reasons = [];
        if (lateDays > 0) reasons.push(`Terlambat ${lateDays} hari`);
        if (missingFuel > 0) reasons.push(`Bensin kurang ${missingFuel}%`);
        if (damageFine > 0) reasons.push(`Denda kerusakan`);

        if (reasons.length > 0 && !fineReasonInput.value.trim()) {
            fineReasonInput.placeholder = reasons.join(', ');
        }
    }

    // Event listeners
    actualReturnInput.addEventListener('change', calculateFines);
    
    fuelLevelInput.addEventListener('input', function() {
        fuelFineInput.dataset.manual = 'false'; // Recalculate suggested
        calculateFines();
    });

    fuelFineInput.addEventListener('input', function() {
        this.dataset.manual = 'true'; // Lock manual input
        calculateFines();
    });

    damageFineInput.addEventListener('input', calculateFines);

    // Initial calculation
    calculateFines();
});
</script>
