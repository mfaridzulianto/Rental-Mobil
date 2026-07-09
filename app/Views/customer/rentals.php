<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-clock-history me-2"></i>My Rentals</h1>
            <p class="text-muted mb-0">View and manage your rental history</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-primary">
            <i class="bi bi-car-front me-1"></i>Browse Cars
        </a>
    </div>
</div>

<?php if ($selectedCar): ?>
<!-- New Rental Form -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-calendar-plus me-2"></i>Create New Rental
    </div>
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card h-100">
                    <?php if ($selectedCar['image']): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($selectedCar['image']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($selectedCar['brand']); ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-car-front text-muted" style="font-size: 4rem;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($selectedCar['brand'] . ' ' . $selectedCar['model']); ?></h5>
                        <p class="text-muted mb-2"><code><?php echo htmlspecialchars($selectedCar['plate_number']); ?></code></p>
                        <p class="text-primary fw-bold mb-0">
                            Rp <?php echo number_format($selectedCar['price_per_day'], 0, ',', '.'); ?>/day
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <form method="POST" action="<?php echo BASE_URL; ?>/customer/rentals">
                    <input type="hidden" name="car_id" value="<?php echo $selectedCar['id']; ?>">
                    <input type="hidden" id="price_per_day" value="<?php echo $selectedCar['price_per_day']; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Tanggal Mulai Sewa</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo htmlspecialchars($_POST['start_date'] ?? date('Y-m-d')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">Tanggal Selesai Sewa</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo htmlspecialchars($_POST['end_date'] ?? date('Y-m-d', strtotime('+1 day'))); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch bg-light p-3 rounded border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="with_driver" name="with_driver" value="1">
                            <label class="form-check-label fw-bold text-dark" for="with_driver">
                                <i class="bi bi-person-badge-fill text-primary me-1"></i> Sewa dengan Sopir (Driver)
                            </label>
                        </div>
                    </div>

                    <div class="mb-3 d-none animate-fade-in" id="driver_selection_container">
                        <label for="driver_id" class="form-label">Pilih Sopir <span class="text-danger">*</span></label>
                        <select class="form-select" id="driver_id" name="driver_id">
                            <option value="" data-rate="0">-- Memuat driver yang tersedia... --</option>
                        </select>
                        <small class="text-muted d-block mt-1">Daftar sopir disaring otomatis sesuai ketersediaan pada tanggal sewa.</small>
                    </div>
                    <!-- Promo Code Input -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="promo_code" class="form-label fw-semibold text-danger"><i class="bi bi-tag-fill me-1"></i> Punya Kode Promo?</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace" id="promo_code" name="promo_code" 
                                       placeholder="MASUKKAN KODE PROMO" style="text-transform: uppercase;">
                                <button class="btn btn-outline-danger fw-bold" type="button" id="btn_check_promo">Gunakan</button>
                            </div>
                            <div id="promo_status_message" class="small mt-1 d-none"></div>
                        </div>
                    </div>

                    <div class="card bg-light mb-3">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-4 border-end text-center">
                                    <small class="text-muted d-block">Durasi Sewa</small>
                                    <h5 class="fw-bold mb-0" id="days_display">1 Hari</h5>
                                </div>
                                <div class="col-8 text-start ps-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Subtotal:</span>
                                        <span id="subtotal_display">Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between small text-danger mb-1 d-none" id="discount_row">
                                        <span>Diskon Promo:</span>
                                        <span id="discount_display">-Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold border-top pt-2">
                                        <span>Total Bayar:</span>
                                        <span class="text-primary fs-5" id="total_price_display">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Kirim Pengajuan Sewa
                        </button>
                        <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const withDriverCheckbox = document.getElementById('with_driver');
    const driverSelectionContainer = document.getElementById('driver_selection_container');
    const driverIdSelect = document.getElementById('driver_id');
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const pricePerDay = parseFloat(document.getElementById('price_per_day').value);
    
    let appliedPromo = null;

    // Override updateRentalPrice to include driver rate and promo discount
    window.updateRentalPrice = function() {
        if (!startDateInput.value || !endDateInput.value) return;
        
        const start = new Date(startDateInput.value);
        const end = new Date(endDateInput.value);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        const days = Math.max(1, diffDays);
        
        let driverRate = 0;
        if (withDriverCheckbox.checked) {
            const selectedOption = driverIdSelect.options[driverIdSelect.selectedIndex];
            if (selectedOption) {
                driverRate = parseFloat(selectedOption.getAttribute('data-rate') || 0);
            }
        }
        
        const subtotal = (pricePerDay + driverRate) * days;
        document.getElementById('days_display').textContent = days + ' Hari';
        document.getElementById('subtotal_display').textContent = formatCurrency(subtotal);

        let discount = 0;
        if (appliedPromo) {
            // Check minimum transaction
            if (subtotal < parseFloat(appliedPromo.min_transaction)) {
                appliedPromo = null;
                const statusMsg = document.getElementById('promo_status_message');
                statusMsg.textContent = 'Promo dibatalkan karena total sewa di bawah minimum transaksi.';
                statusMsg.className = 'small mt-1 text-danger';
                statusMsg.classList.remove('d-none');
                document.getElementById('promo_code').value = '';
            } else {
                if (appliedPromo.discount_type === 'fixed') {
                    discount = parseFloat(appliedPromo.discount_value);
                } else {
                    discount = subtotal * (parseFloat(appliedPromo.discount_value) / 100);
                    const maxDisc = parseFloat(appliedPromo.max_discount);
                    if (maxDisc > 0 && discount > maxDisc) {
                        discount = maxDisc;
                    }
                }
                if (discount > subtotal) discount = subtotal;
            }
        }

        const discountRow = document.getElementById('discount_row');
        if (discount > 0) {
            document.getElementById('discount_display').textContent = '- ' + formatCurrency(discount);
            discountRow.classList.remove('d-none');
        } else {
            discountRow.classList.add('d-none');
        }

        const grandTotal = subtotal - discount;
        document.getElementById('total_price_display').textContent = formatCurrency(grandTotal);
    };

    // Initialize setMinDate custom hooks
    setMinDate();
    
    // Toggle Driver Selection
    withDriverCheckbox.addEventListener('change', function() {
        if (this.checked) {
            driverSelectionContainer.classList.remove('d-none');
            driverIdSelect.setAttribute('required', 'required');
            fetchAvailableDrivers();
        } else {
            driverSelectionContainer.classList.add('d-none');
            driverIdSelect.removeAttribute('required');
            driverIdSelect.value = '';
            window.updateRentalPrice();
        }
    });

    // Re-fetch drivers when dates change
    startDateInput.addEventListener('change', function() {
        if (withDriverCheckbox.checked) {
            fetchAvailableDrivers();
        } else {
            window.updateRentalPrice();
        }
    });
    endDateInput.addEventListener('change', function() {
        if (withDriverCheckbox.checked) {
            fetchAvailableDrivers();
        } else {
            window.updateRentalPrice();
        }
    });

    driverIdSelect.addEventListener('change', function() {
        window.updateRentalPrice();
    });

    function fetchAvailableDrivers() {
        const start = startDateInput.value;
        const end = endDateInput.value;
        if (!start || !end) return;

        driverIdSelect.innerHTML = '<option value="" data-rate="0">-- Memuat driver yang tersedia... --</option>';
        driverIdSelect.disabled = true;

        fetch(`<?php echo BASE_URL; ?>/customer/rentals/available-drivers?start_date=${start}&end_date=${end}`)
            .then(response => response.json())
            .then(drivers => {
                driverIdSelect.innerHTML = '';
                if (drivers.length === 0) {
                    driverIdSelect.innerHTML = '<option value="" data-rate="0">-- Tidak ada driver yang tersedia untuk tanggal ini --</option>';
                } else {
                    driverIdSelect.innerHTML = '<option value="" data-rate="0">-- Pilih Sopir --</option>';
                    drivers.forEach(d => {
                        const option = document.createElement('option');
                        option.value = d.id;
                        option.setAttribute('data-rate', d.daily_rate);
                        option.textContent = `${d.name} (+ ${d.daily_rate_formatted}/hari)`;
                        driverIdSelect.appendChild(option);
                    });
                }
                driverIdSelect.disabled = false;
                window.updateRentalPrice();
            })
            .catch(err => {
                console.error(err);
                driverIdSelect.innerHTML = '<option value="" data-rate="0">-- Gagal memuat driver --</option>';
                driverIdSelect.disabled = false;
            });
    }

    // AJAX Promo Checker
    const btnCheckPromo = document.getElementById('btn_check_promo');
    const promoCodeInput = document.getElementById('promo_code');
    const promoStatusMessage = document.getElementById('promo_status_message');

    btnCheckPromo.addEventListener('click', function() {
        const code = promoCodeInput.value.trim();
        if (!code) {
            promoStatusMessage.textContent = 'Harap masukkan kode promo.';
            promoStatusMessage.className = 'small mt-1 text-danger';
            promoStatusMessage.classList.remove('d-none');
            return;
        }

        // Calculate current subtotal
        if (!startDateInput.value || !endDateInput.value) return;
        const start = new Date(startDateInput.value);
        const end = new Date(endDateInput.value);
        const diffDays = Math.ceil(Math.abs(end - start) / (1000 * 60 * 60 * 24)) + 1;
        let driverRate = 0;
        if (withDriverCheckbox.checked) {
            const selectedOption = driverIdSelect.options[driverIdSelect.selectedIndex];
            if (selectedOption) {
                driverRate = parseFloat(selectedOption.getAttribute('data-rate') || 0);
            }
        }
        const subtotal = (pricePerDay + driverRate) * diffDays;

        btnCheckPromo.disabled = true;
        btnCheckPromo.textContent = 'Mengecek...';

        document.getElementById('discount_row').classList.remove('d-none');
        document.getElementById('discount_display').innerHTML = '<div class="skeleton skeleton-text short mb-0 d-inline-block"></div>';
        document.getElementById('total_price_display').innerHTML = '<div class="skeleton skeleton-text short mb-0 d-inline-block" style="width:120px;"></div>';

        const formData = new FormData();
        formData.append('code', code);
        formData.append('subtotal', subtotal);

        fetch('<?php echo BASE_URL; ?>/customer/rentals/check-promo', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btnCheckPromo.disabled = false;
            btnCheckPromo.textContent = 'Gunakan';

            if (data.valid) {
                appliedPromo = data.promo;
                promoStatusMessage.textContent = `${data.message} Diskon: ${data.discount_amount_formatted}`;
                promoStatusMessage.className = 'small mt-1 text-success fw-bold';
                promoStatusMessage.classList.remove('d-none');
                window.updateRentalPrice();
            } else {
                appliedPromo = null;
                promoStatusMessage.textContent = data.message;
                promoStatusMessage.className = 'small mt-1 text-danger';
                promoStatusMessage.classList.remove('d-none');
                window.updateRentalPrice();
            }
        })
        .catch(err => {
            console.error(err);
            btnCheckPromo.disabled = false;
            btnCheckPromo.textContent = 'Gunakan';
            appliedPromo = null;
            promoStatusMessage.textContent = 'Terjadi kesalahan sistem saat memproses voucher.';
            promoStatusMessage.className = 'small mt-1 text-danger';
            promoStatusMessage.classList.remove('d-none');
            window.updateRentalPrice();
        });
    });

    // Run first calculation
    window.updateRentalPrice();
});
</script>
<?php endif; ?>

<!-- Rental History -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Rental History
    </div>
    <div class="card-body">
        <?php if (empty($rentals)): ?>
            <div class="text-center py-5 my-4">
                <div class="empty-state-icon mx-auto mb-4" style="width:100px; height:100px; background:rgba(30,58,138,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-journal-x" style="font-size: 3.5rem; color: var(--primary-color);"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Belum Ada Riwayat Sewa</h3>
                <p class="text-muted mb-4 mx-auto" style="font-size: 1.05rem; max-width: 500px;">Anda belum memiliki riwayat penyewaan mobil. Jelajahi koleksi mobil premium kami dan mulai perjalanan Anda sekarang!</p>
                <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm" style="border-radius: 50px;">
                    <i class="bi bi-car-front-fill me-2"></i>Pesan Mobil Sekarang
                </a>
            </div>
        <?php else: ?>
            <!-- Bank Account Info -->
            <?php if (!empty($bankAccounts)): ?>
            <div class="alert alert-info border-0 shadow-sm mb-4">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-info-circle-fill text-info fs-4"></i>
                    <div class="w-100">
                        <h6 class="alert-heading fw-bold mb-1">Informasi Transfer Pembayaran</h6>
                        <p class="mb-2">Silakan transfer jumlah total biaya sewa ke salah satu rekening bank berikut:</p>
                        <div class="row g-2">
                            <?php foreach ($bankAccounts as $bank): ?>
                            <div class="col-sm-6">
                                <div class="bg-white p-2 rounded border">
                                    <small class="text-muted d-block"><?php echo htmlspecialchars($bank['bank_name']); ?></small>
                                    <span class="fw-bold font-monospace"><?php echo htmlspecialchars($bank['account_number']); ?></span>
                                    <span class="text-muted small"> a.n. <?php echo htmlspecialchars($bank['account_holder']); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <small class="d-block mt-2 text-muted">*Setelah transfer, klik tombol <strong>Pay / Upload Bukti</strong> pada tabel di bawah.</small>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover" data-paginate="true" data-page-size="5">
                    <thead>
                        <tr>
                            <th>Car</th>
                            <th>Duration</th>
                            <th>Total Price</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Ordered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rentals as $rental): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($rental['image']): ?>
                                            <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($rental['image']); ?>" 
                                                 class="rounded me-2" style="width: 50px; height: 35px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 35px;">
                                                <i class="bi bi-car-front text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></div>
                                            <small class="text-muted d-block"><code><?php echo htmlspecialchars($rental['plate_number']); ?></code></small>
                                            <?php if ($rental['with_driver']): ?>
                                                <span class="badge bg-info text-dark font-monospace" style="font-size:0.75rem;">
                                                    <i class="bi bi-person-fill"></i> Sopir: <?php echo htmlspecialchars($rental['driver_name'] ?? 'Tercatat'); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted font-monospace" style="font-size:0.75rem; border: 1px solid #dee2e6;">
                                                    <i class="bi bi-person-x"></i> Lepas Kunci
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if ($rental['status'] === 'completed' && $rental['return_id']): ?>
                                                <div class="mt-1">
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.72rem;">
                                                        <i class="bi bi-check-circle"></i> Kembali: <?php echo date('d M Y', strtotime($rental['actual_return_date'])); ?>
                                                    </span>
                                                    <?php if ($rental['total_fine'] > 0): ?>
                                                        <div class="text-danger small fw-bold mt-1" style="font-size:0.75rem;">
                                                            <i class="bi bi-exclamation-triangle-fill"></i> Denda: Rp <?php echo number_format($rental['total_fine'], 0, ',', '.'); ?>
                                                            <div class="text-muted fw-normal font-monospace" style="font-size:0.68rem;"><?php echo htmlspecialchars($rental['fine_reason'] ?? 'Denda Keterlambatan/BBM/Kerusakan'); ?></div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $start = new DateTime($rental['start_date']);
                                    $end = new DateTime($rental['end_date']);
                                    $days = $start->diff($end)->days + 1;
                                    ?>
                                    <div><?php echo date('d M', strtotime($rental['start_date'])); ?> - <?php echo date('d M Y', strtotime($rental['end_date'])); ?></div>
                                    <small class="text-muted"><?php echo $days; ?> day(s)</small>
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
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Unpaid</span>
                                    <?php elseif ($rental['payment_status'] === 'pending'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                    <?php elseif ($rental['payment_status'] === 'paid'): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Paid</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $rental['status']; ?>">
                                        <?php echo ucfirst($rental['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y H:i', strtotime($rental['created_at'])); ?></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <?php if ($rental['payment_status'] === 'unpaid' && $rental['status'] === 'pending'): ?>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#upload-form-<?php echo $rental['id']; ?>" title="Pay / Upload Bukti">
                                                <i class="bi bi-wallet2 me-1"></i>Pay
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($rental['payment_status'] === 'paid'): ?>
                                            <a href="<?php echo BASE_URL; ?>/customer/rentals/invoice/<?php echo $rental['id']; ?>" class="btn btn-sm btn-secondary" target="_blank" title="Cetak Invoice">
                                                <i class="bi bi-printer me-1"></i>Invoice
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($rental['status'] === 'pending'): ?>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/customer/rentals/cancel" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to cancel this rental?')">
                                                <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Rental">
                                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($rental['status'] === 'completed' && !in_array($rental['id'], $reviewedRentalIds)): ?>
                                            <button type="button" class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal" data-bs-target="#reviewModal"
                                                    data-rental-id="<?php echo $rental['id']; ?>"
                                                    data-car-id="<?php echo $rental['car_id']; ?>"
                                                    data-car-name="<?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?>"
                                                    title="Beri Ulasan">
                                                <i class="bi bi-star-fill me-1"></i>Ulas
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if ($rental['status'] === 'completed' && in_array($rental['id'], $reviewedRentalIds)): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success px-2 py-1"><i class="bi bi-check-all me-1"></i>Diulas</span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($rental['payment_status'] === 'unpaid' && $rental['status'] === 'pending'): ?>
                                        <div class="collapse mt-2" id="upload-form-<?php echo $rental['id']; ?>" style="min-width: 200px;">
                                            <form method="POST" action="<?php echo BASE_URL; ?>/customer/rentals/upload-payment" enctype="multipart/form-data" class="p-3 border rounded bg-light">
                                                <input type="hidden" name="rental_id" value="<?php echo $rental['id']; ?>">
                                                <div class="mb-2">
                                                     <label class="form-label small fw-bold">Unggah Bukti:</label>
                                                     <input type="file" name="payment_proof" class="form-control form-control-sm" accept="image/jpeg,image/png,image/gif,image/webp" required>
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-success w-100">
                                                    <i class="bi bi-check-lg me-1"></i>Kirim Bukti
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- The reviewModal is at the bottom of the file -->
        <?php endif; ?>
    </div>
</div>

<!-- ===== Review Modal ===== -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:20px;">
            <div class="modal-header border-0 pb-0">

                <div>
                    <h5 class="modal-title fw-bold" id="reviewModalLabel">
                        <i class="bi bi-star-fill text-warning me-2"></i>Beri Ulasan
                    </h5>
                    <p class="text-muted small mb-0" id="reviewCarName">Mobil</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <form method="POST" action="<?php echo BASE_URL; ?>/customer/rentals/review" id="reviewForm">
                    <input type="hidden" name="rental_id" id="reviewRentalId">
                    <input type="hidden" name="car_id" id="reviewCarId">
                    <input type="hidden" name="rating" id="reviewRating" value="0">

                    <!-- Star Rating -->
                    <div class="text-center mb-4">
                        <p class="text-muted small mb-2">Seberapa puas kamu dengan pengalaman sewa ini?</p>
                        <div class="star-rating d-flex justify-content-center gap-2" id="starContainer">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star star-btn"
                                   data-value="<?php echo $i; ?>"
                                   style="font-size:2.2rem; cursor:pointer; color:#d1d5db; transition:color .15s, transform .15s;"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="mt-2 fw-semibold" id="ratingLabel" style="color:#f97316;min-height:24px;"></p>
                    </div>

                    <!-- Comment -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Komentar <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control" name="comment" rows="3"
                                  placeholder="Ceritakan pengalamanmu saat menyewa mobil ini..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 fw-bold" id="btnSubmitReview" disabled>
                            <i class="bi bi-send me-1"></i>Kirim Ulasan
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.star-btn:hover, .star-btn.hovered, .star-btn.selected { color: #f97316 !important; transform: scale(1.15); }
</style>
<script>
(function() {
    const ratingLabels = ['', 'Sangat Buruk 😞', 'Kurang Memuaskan 😐', 'Cukup Baik 🙂', 'Bagus! 😊', 'Luar Biasa! 🤩'];
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput  = document.getElementById('reviewRating');
    const ratingLabel  = document.getElementById('ratingLabel');
    const btnSubmit    = document.getElementById('btnSubmitReview');
    let currentRating  = 0;

    function renderStars(val) {
        stars.forEach((s, i) => {
            s.classList.toggle('bi-star-fill', i < val);
            s.classList.toggle('bi-star',      i >= val);
            s.style.color = i < val ? '#f97316' : '#d1d5db';
        });
    }

    stars.forEach((star) => {
        star.addEventListener('mouseenter', () => renderStars(parseInt(star.dataset.value)));
        star.addEventListener('mouseleave', () => renderStars(currentRating));
        star.addEventListener('click', () => {
            currentRating = parseInt(star.dataset.value);
            ratingInput.value = currentRating;
            ratingLabel.textContent = ratingLabels[currentRating];
            btnSubmit.disabled = false;
            renderStars(currentRating);
        });
    });

    // Populate modal with rental data
    document.getElementById('reviewModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('reviewRentalId').value = btn.dataset.rentalId;
        document.getElementById('reviewCarId').value    = btn.dataset.carId;
        document.getElementById('reviewCarName').textContent = btn.dataset.carName;
        // Reset
        currentRating = 0;
        ratingInput.value = 0;
        ratingLabel.textContent = '';
        btnSubmit.disabled = true;
        renderStars(0);
        document.querySelector('#reviewForm textarea[name="comment"]').value = '';
    });
})();
</script>
