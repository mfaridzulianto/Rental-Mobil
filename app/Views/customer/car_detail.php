<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
/* ===== Car Detail Page ===== */
.detail-hero {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: #0f172a;
    min-height: 380px;
}
.detail-hero img {
    width: 100%;
    height: 100%;
    min-height: 380px;
    object-fit: cover;
    opacity: .85;
    transition: transform .4s;
}
.detail-hero:hover img { transform: scale(1.02); }
.detail-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.75) 0%, rgba(0,0,0,.1) 60%);
    pointer-events: none;
}
.detail-hero-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 2rem;
    color: #fff;
}
.detail-hero-caption h2 {
    font-size: 2rem;
    font-weight: 800;
    margin: 0;
    text-shadow: 0 2px 8px rgba(0,0,0,.4);
}
.detail-hero-caption .badge-available {
    background: #22c55e;
    color: #fff;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: .8rem;
    font-weight: 600;
}
/* Spec cards */
.spec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 12px;
}
.spec-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 12px;
    text-align: center;
    transition: border-color .2s, box-shadow .2s;
}
.spec-item:hover {
    border-color: #f97316;
    box-shadow: 0 2px 10px rgba(249,115,22,.12);
}
.spec-item i {
    font-size: 1.5rem;
    color: #f97316;
    display: block;
    margin-bottom: 6px;
}
.spec-item .spec-label {
    font-size: .7rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: .05em;
    display: block;
}
.spec-item .spec-value {
    font-size: .9rem;
    font-weight: 700;
    color: #1e293b;
}
/* Booking card */
.booking-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,.10);
    position: sticky;
    top: 90px;
}
.booking-card .card-header {
    background: linear-gradient(135deg, #1E3A8A, #172554);
    color: #fff;
    border-radius: 20px 20px 0 0 !important;
    padding: 1.25rem 1.5rem;
    font-weight: 700;
    font-size: 1.1rem;
}
.price-display {
    font-size: 2rem;
    font-weight: 800;
    color: #f97316;
    line-height: 1;
}
.price-display small {
    font-size: .9rem;
    font-weight: 400;
    color: #94a3b8;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px dashed #e2e8f0;
    font-size: .88rem;
}
.summary-row:last-child { border-bottom: none; }
.summary-row .label { color: #64748b; }
.summary-row .value { font-weight: 600; color: #1e293b; }
</style>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/customer/cars" class="text-decoration-none">Browse Cars</a></li>
        <li class="breadcrumb-item active"><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></li>
    </ol>
</nav>

<div class="row g-4">

    <!-- ===== LEFT COLUMN: Car info ===== -->
    <div class="col-lg-7">

        <!-- Hero Carousel -->
        <div id="carGalleryCarousel" class="carousel slide detail-hero mb-4" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carGalleryCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
                <button type="button" data-bs-target="#carGalleryCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carGalleryCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner h-100">
                <!-- Main Image -->
                <div class="carousel-item active h-100">
                    <?php if ($car['image']): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($car['image']); ?>" class="d-block w-100 h-100" style="object-fit: cover;" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center h-100 w-100" style="background:linear-gradient(135deg,#1e293b,#334155);">
                            <i class="bi bi-car-front" style="font-size:7rem;color:#475569;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="detail-hero-overlay"></div>
                    <div class="detail-hero-caption">
                        <span class="badge-available mb-2 d-inline-block">
                            <i class="bi bi-check-circle me-1"></i>Tersedia
                        </span>
                        <h2><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h2>
                        <code class="text-white opacity-75"><?php echo htmlspecialchars($car['plate_number']); ?></code>
                    </div>
                </div>
                <!-- Dummy Interior 1 -->
                <div class="carousel-item h-100">
                    <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80" class="d-block w-100 h-100" style="object-fit: cover;" alt="Premium Interior">
                    <div class="detail-hero-overlay"></div>
                    <div class="detail-hero-caption">
                        <span class="badge bg-dark border mb-2 d-inline-block"><i class="bi bi-stars me-1 text-warning"></i>Premium Interior</span>
                        <h2>Kenyamanan Ekstra</h2>
                    </div>
                </div>
                <!-- Dummy Interior 2 -->
                <div class="carousel-item h-100">
                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80" class="d-block w-100 h-100" style="object-fit: cover;" alt="Spacious Cabin">
                    <div class="detail-hero-overlay"></div>
                    <div class="detail-hero-caption">
                        <span class="badge bg-dark border mb-2 d-inline-block"><i class="bi bi-shield-check me-1 text-success"></i>Keamanan Tinggi</span>
                        <h2>Fitur Lengkap & Modern</h2>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carGalleryCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carGalleryCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- Specifications -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Spesifikasi</h5>
                <div class="spec-grid">
                    <div class="spec-item">
                        <i class="bi bi-gear-wide-connected"></i>
                        <span class="spec-label">Transmisi</span>
                        <span class="spec-value"><?php echo $car['transmission'] === 'automatic' ? 'Otomatis' : 'Manual'; ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="bi bi-people-fill"></i>
                        <span class="spec-label">Kapasitas</span>
                        <span class="spec-value"><?php echo $car['seats']; ?> Kursi</span>
                    </div>
                    <div class="spec-item">
                        <i class="bi bi-fuel-pump-fill"></i>
                        <span class="spec-label">Bahan Bakar</span>
                        <span class="spec-value"><?php echo htmlspecialchars($car['fuel_type']); ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="bi bi-credit-card-2-front-fill"></i>
                        <span class="spec-label">Plat Nomor</span>
                        <span class="spec-value" style="font-size:.78rem"><?php echo htmlspecialchars($car['plate_number']); ?></span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Reviews Section -->
        <div class="card border-0 shadow-sm rounded-4 mt-4">
            <div class="card-body p-4">
                <?php
                $avgRating    = floatval($carStats['avg_rating'] ?? 0);
                $totalReviews = intval($carStats['total_reviews'] ?? 0);
                ?>
                <!-- Rating Summary -->
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-star-fill text-warning me-2"></i>Ulasan Pelanggan</h5>
                    <?php if ($totalReviews > 0): ?>
                    <div class="d-flex align-items-center gap-2">
                        <div style="font-size:2rem;font-weight:800;color:#f97316;line-height:1;"><?php echo number_format($avgRating, 1); ?></div>
                        <div>
                            <div class="text-warning" style="font-size:.9rem;">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="bi bi-star<?php echo $s <= round($avgRating) ? '-fill' : ($s - 0.5 <= $avgRating ? '-half' : ''); ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <div class="text-muted small"><?php echo $totalReviews; ?> ulasan</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($reviews)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-chat-dots" style="font-size:2.5rem;opacity:.3;"></i>
                        <p class="mt-2 mb-0 small">Belum ada ulasan untuk mobil ini.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($reviews as $rev): ?>
                        <div class="p-3 bg-light rounded-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <!-- Avatar initial -->
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#f97316,#ea580c);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.9rem;flex-shrink:0;">
                                        <?php echo strtoupper(mb_substr($rev['reviewer_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size:.9rem;"><?php echo htmlspecialchars($rev['reviewer_name']); ?></div>
                                        <div class="text-muted" style="font-size:.75rem;"><?php echo date('d M Y', strtotime($rev['created_at'])); ?></div>
                                    </div>
                                </div>
                                <!-- Stars -->
                                <div class="text-warning" style="font-size:.85rem;">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="bi bi-star<?php echo $s <= $rev['rating'] ? '-fill' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php if ($rev['comment']): ?>
                                <p class="mb-0 text-dark" style="font-size:.88rem;line-height:1.6;"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- ===== RIGHT COLUMN: Booking form ===== -->
    <div class="col-lg-5">
        <div class="card booking-card">
            <div class="card-header">
                <i class="bi bi-calendar-check me-2"></i>Pesan Mobil Ini
            </div>
            <div class="card-body p-4">

                <!-- Price -->
                <div class="text-center mb-4 py-3 bg-light rounded-3">
                    <div class="price-display">
                        Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?>
                        <small>/hari</small>
                    </div>
                </div>

                <!-- Booking Form -->
                <form id="bookingForm" action="<?php echo BASE_URL; ?>/customer/rentals" method="POST">
                    <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                    <input type="hidden" id="price_per_day" value="<?php echo $car['price_per_day']; ?>">

                    <div class="mb-3">
                        <label for="start_date" class="form-label fw-semibold">
                            <i class="bi bi-calendar-event me-1 text-primary"></i>Tanggal Mulai
                        </label>
                        <input type="text" class="form-control" id="start_date" name="start_date" placeholder="Pilih tanggal" required>
                    </div>

                    <div class="mb-4">
                        <label for="end_date" class="form-label fw-semibold">
                            <i class="bi bi-calendar-event-fill me-1 text-primary"></i>Tanggal Selesai
                        </label>
                        <input type="text" class="form-control" id="end_date" name="end_date" placeholder="Pilih tanggal" required>
                    </div>

                    <!-- Price Summary -->
                    <div class="p-3 bg-light rounded-3 mb-4" id="price-summary" style="display:none;">
                        <div class="summary-row">
                            <span class="label">Durasi</span>
                            <span class="value" id="sum-days">—</span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Harga/hari</span>
                            <span class="value">Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label fw-bold" style="color:#1e293b">Total Biaya</span>
                            <span class="value" id="sum-total" style="color:#f97316;font-size:1.1rem;">—</span>
                        </div>
                    </div>

                    <!-- Conflict Warning -->
                    <div class="alert alert-danger py-2 d-none" id="conflict-warning" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span id="conflict-msg">Tanggal ini sudah dipesan.</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" id="btn-book" disabled>
                        <i class="bi bi-check-circle me-2"></i>Ajukan Pemesanan
                    </button>
                </form>

                <hr class="my-3">
                <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
(function() {
    /* ---- Booked date ranges from PHP ---- */
    const bookedRanges = <?php echo json_encode(array_map(function($r) {
        return ['from' => $r['start_date'], 'to' => $r['end_date']];
    }, $bookedDates)); ?>;

    /* ================ BOOKING FORM ================ */
    const startInput  = document.getElementById('start_date');
    const endInput    = document.getElementById('end_date');
    const summary     = document.getElementById('price-summary');
    const sumDays     = document.getElementById('sum-days');
    const sumTotal    = document.getElementById('sum-total');
    const btnBook     = document.getElementById('btn-book');
    const warning     = document.getElementById('conflict-warning');
    const warningMsg  = document.getElementById('conflict-msg');
    const pricePerDay = parseFloat(document.getElementById('price_per_day').value);

    function formatRp(n) {
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    function updateSummary() {
        const s = startInput.value;
        const e = endInput.value;
        warning.classList.add('d-none');
        summary.style.display = 'none';
        btnBook.disabled = true;

        if (!s || !e) return;
        if (s > e) {
            warningMsg.textContent = 'Tanggal selesai harus setelah tanggal mulai.';
            warning.classList.remove('d-none');
            return;
        }

        const days = Math.round((new Date(e) - new Date(s)) / 86400000) + 1;
        const total = days * pricePerDay;
        
        sumDays.textContent  = days + ' hari';
        sumTotal.textContent = formatRp(total);
        summary.style.display = 'block';
        btnBook.disabled = false;
    }

    /* Initialize Flatpickr */
    const fpConfig = {
        minDate: "today",
        disable: bookedRanges,
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            if (instance.element.id === 'start_date') {
                if (endPicker.selectedDates[0] && endPicker.selectedDates[0] < selectedDates[0]) {
                    endPicker.setDate(selectedDates[0]);
                }
                endPicker.set('minDate', dateStr);
            }
            updateSummary();
        }
    };

    const startPicker = flatpickr(startInput, fpConfig);
    const endPicker = flatpickr(endInput, fpConfig);

})();
</script>
