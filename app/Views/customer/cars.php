<style>
/* ===== Browse Cars - Extended Filter ===== */
.filter-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
}
.filter-card .card-header {
    background: linear-gradient(135deg, #1E3A8A, #172554);
    color: #fff;
    border-radius: 16px 16px 0 0 !important;
    font-weight: 600;
    font-size: .9rem;
    padding: .75rem 1.25rem;
}
.filter-section-title {
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: #6c757d;
    margin-bottom: .5rem;
}
/* Transmission toggle pills */
.trans-group .btn-check:checked + .btn-outline-primary {
    background: linear-gradient(135deg, #1E3A8A, #172554);
    border-color: #1E3A8A;
    color: #fff;
}
/* Car card */
.car-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    transition: transform .2s, box-shadow .2s;
}
.car-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(0,0,0,.13);
}
.car-image {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.car-image-placeholder {
    width: 100%;
    height: 180px;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #94a3b8;
}
.car-price {
    font-size: 1.2rem;
    font-weight: 800;
    color: #1E3A8A;
}
.car-price small {
    font-size: .75rem;
    font-weight: 400;
    color: #6c757d;
}
.spec-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: .72rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 3px 8px;
    color: #475569;
}
.spec-badge i { font-size: .8rem; }
/* Active filter badges */
.active-filter-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #fff3e0;
    border: 1px solid #f97316;
    color: #ea580c;
    border-radius: 20px;
    padding: 3px 10px;
    font-size: .78rem;
    font-weight: 600;
}
.active-filter-badge a {
    color: #ea580c;
    text-decoration: none;
    font-weight: 700;
    margin-left: 2px;
}
.results-bar {
    font-size: .85rem;
    color: #64748b;
}

/* ===== Hero Banner ===== */
.cars-hero {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 2rem;
    background: linear-gradient(135deg, rgba(30, 58, 138, 0.9) 0%, rgba(15, 23, 42, 0.8) 100%),
                url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1200&q=80');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 3.5rem 2.5rem;
    box-shadow: 0 10px 30px rgba(30, 58, 138, 0.15);
}
.cars-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at top right, rgba(249, 115, 22, 0.25), transparent 60%);
    pointer-events: none;
}
.cars-hero-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
}
.cars-hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    line-height: 1.2;
}
.cars-hero-title span {
    color: #f97316; /* Orange emphasis */
}
.cars-hero-subtitle {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 0;
    font-weight: 300;
    line-height: 1.6;
}
.cars-hero-actions {
    position: absolute;
    top: 2rem;
    right: 2.5rem;
    z-index: 2;
}
@media (max-width: 768px) {
    .cars-hero { padding: 2rem 1.5rem; }
    .cars-hero-title { font-size: 1.8rem; }
    .cars-hero-actions { position: static; margin-top: 1.5rem; }
}

/* ===== Scroll Reveal Animations ===== */
.reveal-on-scroll {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.7s cubic-bezier(0.165, 0.84, 0.44, 1), transform 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.reveal-on-scroll.is-visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<div class="cars-hero fade-in">
    <div class="cars-hero-actions">
        <a href="<?php echo BASE_URL; ?>/customer/rentals" class="btn btn-outline-light rounded-pill px-4 fw-semibold" style="backdrop-filter: blur(5px); background: rgba(255,255,255,0.1);">
            <i class="bi bi-clock-history me-2"></i>Riwayat Sewa
        </a>
    </div>
    <div class="cars-hero-content">
        <h1 class="cars-hero-title">Perjalanan Terbaik,<br>Berawal dari <span>Sini</span>.</h1>
        <p class="cars-hero-subtitle">Jelajahi armada premium kami. Dari mobil keluarga yang luas hingga sedan elegan untuk urusan bisnis, temukan kendaran yang tepat untuk setiap momen Anda.</p>
    </div>
</div>

<!-- ===== Filter Panel ===== -->
<div class="card filter-card mb-4">
    <div class="card-header">
        <i class="bi bi-funnel-fill me-2"></i>Filter & Cari Mobil
    </div>
    <div class="card-body p-4">
        <form method="GET" action="<?php echo BASE_URL; ?>/customer/cars" id="filterForm">
            <div class="row g-3">

                <!-- Search -->
                <div class="col-12 col-md-4">
                    <p class="filter-section-title mb-1"><i class="bi bi-search me-1"></i>Cari</p>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control" name="search"
                               placeholder="Merk atau model..."
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>

                <!-- Price Range -->
                <div class="col-12 col-md-4">
                    <p class="filter-section-title mb-1"><i class="bi bi-tag me-1"></i>Harga / Hari</p>
                    <div class="d-flex gap-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white small">Rp</span>
                            <input type="number" class="form-control" name="min_price"
                                   placeholder="Min"
                                   value="<?php echo htmlspecialchars($minPrice); ?>">
                        </div>
                        <span class="align-self-center text-muted">–</span>
                        <div class="input-group">
                            <span class="input-group-text bg-white small">Rp</span>
                            <input type="number" class="form-control" name="max_price"
                                   placeholder="Max"
                                   value="<?php echo htmlspecialchars($maxPrice); ?>">
                        </div>
                    </div>
                </div>

                <!-- Seats -->
                <div class="col-6 col-md-2">
                    <p class="filter-section-title mb-1"><i class="bi bi-people me-1"></i>Kursi</p>
                    <select class="form-select" name="seats">
                        <option value="">Semua</option>
                        <?php foreach ($seatOptions as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo ($seats == $s) ? 'selected' : ''; ?>>
                                <?php echo $s; ?> Kursi
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Fuel Type -->
                <div class="col-6 col-md-2">
                    <p class="filter-section-title mb-1"><i class="bi bi-fuel-pump me-1"></i>Bahan Bakar</p>
                    <select class="form-select" name="fuel_type">
                        <option value="">Semua</option>
                        <?php foreach ($fuelTypes as $ft): ?>
                            <option value="<?php echo htmlspecialchars($ft); ?>" <?php echo ($fuelType === $ft) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ft); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Transmission & Action Buttons -->
                <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mt-1">
                    <div>
                        <p class="filter-section-title mb-1"><i class="bi bi-gear me-1"></i>Transmisi</p>
                        <div class="d-flex gap-2 flex-wrap trans-group">
                            <input type="radio" class="btn-check" name="transmission" id="trans_all" value="" autocomplete="off"
                                   <?php echo ($transmission === '') ? 'checked' : ''; ?>>
                            <label class="btn btn-outline-primary btn-sm" for="trans_all">
                                <i class="bi bi-grid me-1"></i>Semua
                            </label>

                            <input type="radio" class="btn-check" name="transmission" id="trans_manual" value="manual" autocomplete="off"
                                   <?php echo ($transmission === 'manual') ? 'checked' : ''; ?>>
                            <label class="btn btn-outline-primary btn-sm" for="trans_manual">
                                <i class="bi bi-gear-wide me-1"></i>Manual
                            </label>

                            <input type="radio" class="btn-check" name="transmission" id="trans_auto" value="automatic" autocomplete="off"
                                   <?php echo ($transmission === 'automatic') ? 'checked' : ''; ?>>
                            <label class="btn btn-outline-primary btn-sm" for="trans_auto">
                                <i class="bi bi-stars me-1"></i>Otomatis
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search me-1"></i>Cari Sekarang
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- ===== Active Filter Badges + Results Count ===== -->
<div id="carsGridContainer" style="transition: opacity 0.3s ease;">
<?php
$hasFilter = $search || $minPrice || $maxPrice || $transmission || $seats || $fuelType;
$baseUrl   = BASE_URL . '/customer/cars';

function buildFilterUrl($baseUrl, $params, $excludeKey) {
    $q = array_filter($params, fn($k) => $k !== $excludeKey && $params[$k] !== '', ARRAY_FILTER_USE_KEY);
    return $baseUrl . (count($q) ? '?' . http_build_query($q) : '');
}
$filterParams = [
    'search'       => $search,
    'min_price'    => $minPrice,
    'max_price'    => $maxPrice,
    'transmission' => $transmission,
    'seats'        => $seats,
    'fuel_type'    => $fuelType,
];
?>
<div class="d-flex align-items-center flex-wrap gap-2 mb-3 results-bar">
    <span class="fw-semibold text-dark">
        <i class="bi bi-car-front me-1 text-primary"></i><?php echo count($cars); ?> mobil ditemukan
    </span>

    <?php if ($hasFilter): ?>
        <span class="text-muted mx-1">|</span>
        <span class="text-muted me-1">Filter aktif:</span>

        <?php if ($search): ?>
            <span class="active-filter-badge">
                Cari: "<?php echo htmlspecialchars($search); ?>"
                <a href="<?php echo buildFilterUrl($baseUrl, $filterParams, 'search'); ?>">×</a>
            </span>
        <?php endif; ?>

        <?php if ($minPrice || $maxPrice): ?>
            <span class="active-filter-badge">
                Harga: <?php echo $minPrice ? 'Rp'.number_format($minPrice,0,',','.') : '...'; ?>
                – <?php echo $maxPrice ? 'Rp'.number_format($maxPrice,0,',','.') : '...'; ?>
                <a href="<?php
                    $p = $filterParams; $p['min_price'] = ''; $p['max_price'] = '';
                    $q = array_filter($p, fn($v) => $v !== '');
                    echo $baseUrl . (count($q) ? '?'.http_build_query($q) : '');
                ?>">×</a>
            </span>
        <?php endif; ?>

        <?php if ($transmission): ?>
            <span class="active-filter-badge">
                <?php echo ucfirst($transmission); ?>
                <a href="<?php echo buildFilterUrl($baseUrl, $filterParams, 'transmission'); ?>">×</a>
            </span>
        <?php endif; ?>

        <?php if ($seats): ?>
            <span class="active-filter-badge">
                <?php echo $seats; ?> Kursi
                <a href="<?php echo buildFilterUrl($baseUrl, $filterParams, 'seats'); ?>">×</a>
            </span>
        <?php endif; ?>

        <?php if ($fuelType): ?>
            <span class="active-filter-badge">
                <?php echo htmlspecialchars($fuelType); ?>
                <a href="<?php echo buildFilterUrl($baseUrl, $filterParams, 'fuel_type'); ?>">×</a>
            </span>
        <?php endif; ?>

        <a href="<?php echo $baseUrl; ?>" class="btn btn-sm btn-outline-danger ms-1">
            <i class="bi bi-x-lg me-1"></i>Hapus Semua
        </a>
    <?php endif; ?>
</div>

<!-- ===== Cars Grid ===== -->
<?php if (empty($cars)): ?>
    <div class="card border-0 shadow-sm rounded-4" style="background: var(--surface-color);">
        <div class="card-body text-center py-5 my-4">
            <div class="empty-state-icon mx-auto mb-4" style="width:100px; height:100px; background:rgba(30,58,138,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                <i class="bi bi-car-front-fill" style="font-size: 3.5rem; color: var(--primary-color);"></i>
            </div>
            <h3 class="fw-bold text-dark mb-2">Tidak Ada Mobil yang Sesuai</h3>
            <p class="text-muted mb-4 mx-auto" style="font-size: 1.05rem; max-width: 500px;">Maaf, kami tidak dapat menemukan mobil dengan kriteria yang Anda terapkan. Silakan ubah filter Anda untuk melihat pilihan mobil lain.</p>
            <a href="<?php echo BASE_URL; ?>/customer/cars" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm" style="border-radius: 50px;">
                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Semua Filter
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" data-paginate="true" data-page-size="8">
        <?php $animIndex = 0; ?>
        <?php foreach ($cars as $car): ?>
            <div class="col reveal-on-scroll" style="transition-delay: <?php echo ($animIndex % 4) * 0.1; ?>s;">
                <div class="card car-card h-100">
                    <!-- Car Image -->
                    <?php if ($car['image']): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($car['image']); ?>"
                             class="car-image" alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>">
                    <?php else: ?>
                        <div class="car-image-placeholder">
                            <i class="bi bi-car-front"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column p-3">
                        <!-- Brand & Model -->
                        <h6 class="card-title fw-bold mb-0 text-dark" style="font-size: 1rem;"><?php echo htmlspecialchars($car['brand']); ?></h6>
                        <small class="text-muted mb-2 d-block" style="font-size: 0.85rem;"><?php echo htmlspecialchars($car['model']); ?></small>

                        <!-- Specifications -->
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="spec-badge">
                                <i class="bi bi-gear"></i>
                                <?php echo $car['transmission'] === 'automatic' ? 'Otomatis' : 'Manual'; ?>
                            </span>
                            <span class="spec-badge">
                                <i class="bi bi-people"></i>
                                <?php echo $car['seats']; ?> kursi
                            </span>
                            <span class="spec-badge">
                                <i class="bi bi-fuel-pump"></i>
                                <?php echo htmlspecialchars($car['fuel_type']); ?>
                            </span>
                        </div>

                        <!-- Plate Number -->
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-credit-card text-primary me-2" style="font-size: 0.8rem;"></i>
                            <code class="small text-danger fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;"><?php echo htmlspecialchars($car['plate_number']); ?></code>
                        </div>

                        <!-- Price -->
                        <div class="car-price mb-2 mt-auto">
                            Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?>
                            <small class="text-muted fw-normal" style="font-size: 0.75rem;">/hari</small>
                        </div>

                        <!-- Rent Button -->
                        <a href="<?php echo BASE_URL; ?>/customer/cars/<?php echo $car['id']; ?>"
                           class="btn btn-primary w-100 btn-sm py-2 fw-semibold" style="border-radius: 8px;">
                            <i class="bi bi-info-circle me-1"></i>Lihat Detail & Pesan
                        </a>
                    </div>
                </div>
            </div>
            <?php $animIndex++; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Intersection Observer for Scroll Reveal Animations
    let observer;
    function initObserver() {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15
        };
        
        observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.reveal-on-scroll').forEach(el => {
            observer.observe(el);
        });
    }
    initObserver();

    // 2. AJAX Live Search
    const form = document.getElementById('filterForm');
    const container = document.getElementById('carsGridContainer');
    
    let debounceTimer;
    form.addEventListener('input', function(e) {
        if(e.target.name === 'search' || e.target.type === 'number') {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(performLiveSearch, 500);
        }
    });
    
    form.addEventListener('change', function(e) {
        if(e.target.tagName === 'SELECT' || e.target.type === 'radio') {
            performLiveSearch();
        }
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('a[href*="/customer/cars"]')) {
            const link = e.target.closest('a');
            if (!link.classList.contains('btn-primary') || link.textContent.includes('Reset') || link.textContent.includes('×')) {
                e.preventDefault();
                performLiveSearch(link.href);
            }
        }
    });

    // Handle form submit to prevent full reload
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        performLiveSearch();
    });

    // Also handle top Reset button (which is an anchor tag in the form)
    const topResetBtn = form.querySelector('a.btn-outline-secondary');
    if (topResetBtn) {
        topResetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            form.reset();
            form.querySelectorAll('input[type="radio"]').forEach(r => r.checked = r.defaultChecked);
            performLiveSearch(this.href);
        });
    }

    function performLiveSearch(customUrl = null) {
        container.style.opacity = '0.5';
        
        let url;
        if (customUrl) {
            url = customUrl;
        } else {
            const formData = new FormData(form);
            const queryString = new URLSearchParams(formData).toString();
            url = form.action + '?' + queryString;
        }
        
        window.history.pushState({}, '', url);
        
        fetch(url)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('carsGridContainer');
                if (newContainer) {
                    container.innerHTML = newContainer.innerHTML;
                    container.style.opacity = '1';
                    initObserver(); // Re-bind animations
                }
            })
            .catch(err => {
                console.error("Live search error:", err);
                container.style.opacity = '1';
            });
    }
});
</script>
