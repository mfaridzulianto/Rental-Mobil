<style>
/* ============================================
   LANDING PAGE - FULL PREMIUM STYLE
   ============================================ */

/* --- Google Font --- */
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.landing-page {
    font-family: 'Plus Jakarta Sans', sans-serif;
    overflow-x: hidden;
}

/* ========== NAVBAR ========== */
.lp-nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    padding: 18px 0;
    transition: background .3s, padding .3s, box-shadow .3s;
}
.lp-nav.scrolled {
    background: rgba(15,23,42,.95) !important;
    backdrop-filter: blur(12px);
    padding: 10px 0;
    box-shadow: 0 4px 20px rgba(0,0,0,.25);
}
.lp-nav .brand {
    font-size: 1.3rem;
    font-weight: 800;
    color: #fff;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
}
.lp-nav .brand i { color: #f97316; }
.lp-nav .nav-links a {
    color: rgba(255,255,255,.85);
    text-decoration: none;
    font-weight: 500;
    font-size: .9rem;
    margin-left: 28px;
    transition: color .2s;
}
.lp-nav .nav-links a:hover { color: #f97316; }
.lp-nav .btn-login {
    background: #f97316;
    color: #fff !important;
    padding: 8px 22px;
    border-radius: 8px;
    font-weight: 600;
    margin-left: 12px !important;
    transition: background .2s, transform .15s !important;
}
.lp-nav .btn-login:hover {
    background: #ea580c !important;
    transform: translateY(-1px);
}

/* ========== HERO ========== */
.lp-hero {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(15,23,42,.88) 0%, rgba(30,58,138,.75) 60%, rgba(30,58,138,.3) 100%),
        url('https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
    display: flex;
    align-items: center;
    position: relative;
    padding-top: 80px;
}
.lp-hero::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 80px;
    background: linear-gradient(to bottom, transparent, #f8fafc);
}
.lp-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(249,115,22,.15);
    border: 1px solid rgba(249,115,22,.4);
    color: #fb923c;
    padding: 6px 16px;
    border-radius: 40px;
    font-size: .82rem;
    font-weight: 600;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: 24px;
    backdrop-filter: blur(8px);
}
.lp-hero h1 {
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 800;
    line-height: 1.1;
    color: #fff;
    margin-bottom: 20px;
}
.lp-hero h1 span { color: #f97316; }
.lp-hero p {
    color: rgba(255,255,255,.78);
    font-size: 1.05rem;
    line-height: 1.7;
    max-width: 560px;
    margin-bottom: 36px;
}
.btn-hero-primary {
    background: linear-gradient(135deg, #1E3A8A, #172554);
    color: #fff;
    border: none;
    padding: 14px 34px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform .2s, box-shadow .2s;
    box-shadow: 0 6px 24px rgba(30,58,138,.4);
}
.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,58,138,.5);
    color: #fff;
}
.btn-hero-outline {
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(8px);
    color: #fff;
    border: 1px solid rgba(255,255,255,.3);
    padding: 14px 34px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background .2s, transform .2s;
}
.btn-hero-outline:hover {
    background: rgba(255,255,255,.2);
    color: #fff;
    transform: translateY(-2px);
}
/* Stats bar */
.hero-stats {
    display: flex;
    gap: 40px;
    margin-top: 48px;
    flex-wrap: wrap;
}
.hero-stat-item .num {
    font-size: 1.8rem;
    font-weight: 800;
    color: #f97316;
    line-height: 1;
}
.hero-stat-item .lbl {
    font-size: .78rem;
    color: rgba(255,255,255,.6);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: .05em;
}

/* ========== SECTION COMMONS ========== */
.lp-section { padding: 96px 0; }
.section-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    color: #ea580c;
    padding: 5px 14px;
    border-radius: 30px;
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    margin-bottom: 14px;
}
.section-title {
    font-size: clamp(1.6rem, 3vw, 2.3rem);
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 16px;
}
.section-subtitle {
    color: #64748b;
    font-size: .98rem;
    line-height: 1.7;
    max-width: 560px;
}

/* ========== WHY US ========== */
.lp-why { background: #f8fafc; }
.why-card {
    background: #fff;
    border-radius: 20px;
    padding: 32px 28px;
    border: 1px solid #f1f5f9;
    height: 100%;
    transition: transform .2s, box-shadow .2s, border-color .2s;
}
.why-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 36px rgba(0,0,0,.10);
    border-color: #f97316;
}
.why-icon {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, #fff7ed, #ffedd5);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    color: #f97316;
    margin-bottom: 20px;
    transition: background .2s;
}
.why-card:hover .why-icon {
    background: linear-gradient(135deg, #f97316, #ea580c);
    color: #fff;
}
.why-card h5 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}
.why-card p {
    color: #64748b;
    font-size: .88rem;
    line-height: 1.65;
    margin: 0;
}

/* ========== FLEET (cars) ========== */
.lp-fleet { background: #fff; }
.fleet-card {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
    transition: transform .2s, box-shadow .2s;
    height: 100%;
}
.fleet-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 36px rgba(0,0,0,.13);
}
.fleet-card img, .fleet-img-placeholder {
    width: 100%;
    height: 185px;
    object-fit: cover;
}
.fleet-img-placeholder {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    color: #94a3b8;
}
.fleet-spec-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 10px 0;
}
.fleet-spec {
    font-size: .72rem;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 3px 9px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.fleet-price {
    font-size: 1.1rem;
    font-weight: 800;
    color: #f97316;
}
.fleet-price small {
    font-size: .75rem;
    font-weight: 400;
    color: #94a3b8;
}

/* ========== HOW IT WORKS ========== */
.lp-how { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); }
.lp-how .section-title { color: #fff; }
.lp-how .section-subtitle { color: rgba(255,255,255,.6); }
.lp-how .section-tag {
    background: rgba(249,115,22,.15);
    border-color: rgba(249,115,22,.4);
    color: #fb923c;
}
.step-card {
    text-align: center;
    padding: 20px 10px;
    position: relative;
}
.step-number {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, #1E3A8A, #172554);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    font-weight: 800;
    color: #fff;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px rgba(30,58,138,.4);
}
.step-card h5 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 10px;
}
.step-card p {
    color: rgba(255,255,255,.6);
    font-size: .88rem;
    line-height: 1.6;
    margin: 0;
}
/* Connecting line between steps */
.step-line {
    display: none;
}
@media (min-width: 768px) {
    .step-line {
        display: block;
        position: absolute;
        top: 36px;
        left: calc(50% + 36px);
        width: calc(100% - 72px);
        height: 2px;
        background: rgba(249,115,22,.3);
        border-top: 2px dashed rgba(249,115,22,.4);
    }
    .step-item:last-child .step-line { display: none; }
}

/* ========== TESTIMONIALS ========== */
.lp-testi { background: #f8fafc; }
.testi-card {
    background: #fff;
    border-radius: 20px;
    padding: 28px;
    border: 1px solid #f1f5f9;
    height: 100%;
    transition: box-shadow .2s, transform .2s;
}
.testi-card:hover {
    box-shadow: 0 8px 28px rgba(0,0,0,.10);
    transform: translateY(-3px);
}
.testi-stars { color: #f97316; font-size: 1rem; margin-bottom: 14px; }
.testi-text {
    color: #475569;
    font-size: .9rem;
    line-height: 1.7;
    font-style: italic;
    margin-bottom: 20px;
}
.testi-avatar {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, #1E3A8A, #172554);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 1rem;
    flex-shrink: 0;
}
.testi-name { font-size: .9rem; font-weight: 700; color: #0f172a; }
.testi-role { font-size: .75rem; color: #94a3b8; }

/* ========== CTA BANNER ========== */
.lp-cta {
    background: linear-gradient(135deg, #1E3A8A 0%, #172554 50%, #0F172A 100%);
    padding: 80px 0;
}
.lp-cta h2 {
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    font-weight: 800;
    color: #fff;
    margin-bottom: 14px;
}
.lp-cta p { color: rgba(255,255,255,.8); font-size: 1rem; margin-bottom: 32px; }
.btn-cta-white {
    background: #fff;
    color: #1E3A8A;
    font-weight: 700;
    padding: 13px 32px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform .2s, box-shadow .2s;
}
.btn-cta-white:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,.2);
    color: #ea580c;
}
.btn-cta-outline {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255,255,255,.5);
    font-weight: 600;
    padding: 13px 32px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: border-color .2s, background .2s;
}
.btn-cta-outline:hover {
    border-color: #fff;
    background: rgba(255,255,255,.1);
    color: #fff;
}

/* ========== FOOTER ========== */
.lp-footer {
    background: #0f172a;
    color: rgba(255,255,255,.7);
    padding: 64px 0 12px;
}
.lp-footer .brand { font-size: 1.2rem; font-weight: 800; color: #fff; }
.lp-footer .brand i { color: #f97316; }
.lp-footer p { font-size: .87rem; line-height: 1.7; color: rgba(255,255,255,.55); }
.lp-footer h6 { font-weight: 700; color: #fff; margin-bottom: 16px; font-size: .9rem; }
.lp-footer ul { list-style: none; padding: 0; margin: 0; }
.lp-footer ul li { margin-bottom: 10px; }
.lp-footer ul li a {
    color: rgba(255,255,255,.55);
    text-decoration: none;
    font-size: .87rem;
    transition: color .2s;
}
.lp-footer ul li a:hover { color: #f97316; }
.lp-footer .contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,.6);
    font-size: .87rem;
    margin-bottom: 12px;
}
.lp-footer .contact-item i { color: #f97316; font-size: 1.1rem; flex-shrink: 0; }
.lp-footer-bottom {
    border-top: 1px solid rgba(255,255,255,.08);
    padding-top: 12px;
    margin-top: 24px;
    font-size: .8rem;
    color: rgba(255,255,255,.35);
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}
/* Scroll animation */
.fade-up {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity .6s ease, transform .6s ease;
}
.fade-up.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<div class="landing-page">

<!-- ========================================
     NAVBAR
======================================== -->
<nav class="lp-nav" id="lpNav">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="#" class="brand">
            <i class="bi bi-car-front-fill"></i> Rental Mobil Tangsel
        </a>
        <div class="nav-links d-none d-md-flex align-items-center">
            <a href="#fleet">Armada</a>
            <a href="#how">Cara Sewa</a>
            <a href="#testi">Testimoni</a>
            <a href="#kontak">Kontak</a>
            <a href="<?php echo BASE_URL; ?>/login" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
            <a href="<?php echo BASE_URL; ?>/register" class="nav-link" style="color:rgba(255,255,255,.7);margin-left:8px;">
                Daftar
            </a>
        </div>
        <!-- Mobile -->
        <div class="d-flex d-md-none gap-2">
            <a href="<?php echo BASE_URL; ?>/login" class="btn-login" style="padding:8px 16px;font-size:.85rem;">Login</a>
        </div>
    </div>
</nav>

<!-- ========================================
     HERO
======================================== -->
<section class="lp-hero" id="home">
    <div class="container" style="position:relative;z-index:1;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="lp-hero-badge">
                    <i class="bi bi-shield-check-fill"></i> Terpercaya & Berpengalaman
                </div>
                <h1>
                    Sewa Mobil <span>Nyaman</span><br>
                    Harga <span>Terjangkau</span>
                </h1>
                <p>
                    Solusi terbaik untuk kebutuhan perjalanan Anda di Tangerang Selatan dan sekitarnya. Armada lengkap, kondisi prima, proses mudah, harga transparan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo BASE_URL; ?>/register" class="btn-hero-primary">
                        <i class="bi bi-person-plus-fill"></i>Daftar & Sewa Sekarang
                    </a>
                    <a href="#fleet" class="btn-hero-outline">
                        <i class="bi bi-car-front"></i>Lihat Armada
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="num">12+</div>
                        <div class="lbl">Armada Mobil</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="num">500+</div>
                        <div class="lbl">Perjalanan Sukses</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="num">4.9★</div>
                        <div class="lbl">Rating Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================
     WHY US
======================================== -->
<section class="lp-section lp-why" id="why">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag"><i class="bi bi-star-fill"></i>Kenapa Kami?</span>
            <h2 class="section-title">Keunggulan Yang Kami Tawarkan</h2>
            <p class="section-subtitle mx-auto">Kami berkomitmen memberikan layanan sewa mobil terbaik dengan pengalaman yang menyenangkan dari awal hingga akhir perjalanan Anda.</p>
        </div>
        <div class="row g-4">
            <?php
            $reasons = [
                ['bi-shield-check-fill','Armada Terawat','Setiap mobil melalui pengecekan rutin. Anda berkendara dengan kendaraan yang prima dan aman.'],
                ['bi-lightning-charge-fill','Proses Cepat','Pemesanan mudah secara online. Konfirmasi cepat, siap jalan dalam hitungan jam.'],
                ['bi-tag-fill','Harga Transparan','Tidak ada biaya tersembunyi. Harga yang tertera adalah yang Anda bayar.'],
                ['bi-headset','Dukungan 24/7','Tim kami siap membantu kapanpun Anda membutuhkan, siang maupun malam.'],
                ['bi-geo-alt-fill','Area Luas','Melayani seluruh area Tangerang Selatan dan Jabodetabek.'],
                ['bi-cash-coin','Pembayaran Fleksibel','Berbagai metode pembayaran tersedia untuk kemudahan transaksi Anda.'],
            ];
            foreach ($reasons as $i => [$icon, $title, $desc]):
            ?>
            <div class="col-md-6 col-lg-4 fade-up" style="transition-delay: <?php echo $i * 80; ?>ms">
                <div class="why-card">
                    <div class="why-icon"><i class="bi <?php echo $icon; ?>"></i></div>
                    <h5><?php echo $title; ?></h5>
                    <p><?php echo $desc; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================================
     FLEET SHOWCASE
======================================== -->
<section class="lp-section lp-fleet" id="fleet">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">
            <div class="fade-up">
                <span class="section-tag"><i class="bi bi-car-front-fill"></i>Armada Kami</span>
                <h2 class="section-title mb-0">Pilihan Mobil Tersedia</h2>
            </div>
            <a href="<?php echo BASE_URL; ?>/register" class="btn btn-outline-primary mt-3 fade-up">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (!empty($featuredCars)): ?>
        <div class="row g-4">
            <?php foreach ($featuredCars as $i => $car): ?>
            <div class="col-sm-6 col-lg-4 fade-up" style="transition-delay: <?php echo $i * 80; ?>ms">
                <div class="fleet-card card">
                    <?php if ($car['image']): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/images/cars/<?php echo htmlspecialchars($car['image']); ?>"
                             alt="<?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>">
                    <?php else: ?>
                        <div class="fleet-img-placeholder"><i class="bi bi-car-front"></i></div>
                    <?php endif; ?>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($car['brand']); ?></h6>
                        <p class="text-muted small mb-2"><?php echo htmlspecialchars($car['model']); ?></p>
                        <div class="fleet-spec-bar">
                            <span class="fleet-spec"><i class="bi bi-gear"></i><?php echo $car['transmission'] === 'automatic' ? 'Otomatis' : 'Manual'; ?></span>
                            <span class="fleet-spec"><i class="bi bi-people"></i><?php echo $car['seats']; ?> kursi</span>
                            <span class="fleet-spec"><i class="bi bi-fuel-pump"></i><?php echo htmlspecialchars($car['fuel_type']); ?></span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <div class="fleet-price">
                                Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?>
                                <small>/hari</small>
                            </div>
                            <a href="<?php echo BASE_URL; ?>/login" class="btn btn-sm btn-primary">
                                Sewa <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-car-front" style="font-size:4rem;opacity:.3"></i>
            <p class="mt-3">Armada sedang diperbarui.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ========================================
     HOW IT WORKS
======================================== -->
<section class="lp-section lp-how" id="how">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag"><i class="bi bi-map-fill"></i>Cara Mudah</span>
            <h2 class="section-title">Cara Sewa Hanya 4 Langkah</h2>
            <p class="section-subtitle mx-auto">Proses pemesanan yang sederhana dan cepat agar Anda bisa segera memulai perjalanan.</p>
        </div>
        <div class="row g-0">
            <?php
            $steps = [
                ['bi-person-plus-fill', '01', 'Daftar Akun', 'Buat akun gratis dalam hitungan menit menggunakan email Anda.'],
                ['bi-car-front-fill',   '02', 'Pilih Mobil', 'Telusuri armada kami dan pilih mobil sesuai kebutuhan & budget.'],
                ['bi-calendar-check-fill','03','Pilih Tanggal','Tentukan tanggal mulai dan selesai sewa, sistem otomatis hitung biaya.'],
                ['bi-credit-card-fill', '04', 'Bayar & Jalan', 'Upload bukti pembayaran, tunggu konfirmasi, dan siap berangkat!'],
            ];
            foreach ($steps as $i => [$icon, $num, $title, $desc]):
            ?>
            <div class="col-6 col-md-3 step-item fade-up" style="transition-delay: <?php echo $i * 100; ?>ms; position:relative;">
                <?php if ($i < count($steps) - 1): ?><div class="step-line"></div><?php endif; ?>
                <div class="step-card">
                    <div class="step-number"><?php echo $num; ?></div>
                    <h5><?php echo $title; ?></h5>
                    <p><?php echo $desc; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================================
     TESTIMONIALS
======================================== -->
<section class="lp-section lp-testi" id="testi">
    <div class="container">
        <div class="text-center mb-5 fade-up">
            <span class="section-tag"><i class="bi bi-chat-quote-fill"></i>Testimoni</span>
            <h2 class="section-title">Yang Mereka Katakan</h2>
            <p class="section-subtitle mx-auto">Kepuasan pelanggan adalah prioritas utama kami. Ini beberapa pengalaman mereka.</p>
        </div>
        <div class="row g-4">
            <?php
            $testimonials = [
                ['Budi Santoso', 'Pengusaha, Jakarta', 'Pelayanannya sangat memuaskan! Mobil bersih dan terawat. Proses pemesanan mudah, tidak ribet. Pasti akan sewa lagi untuk perjalanan bisnis berikutnya.', 5],
                ['Siti Rahayu', 'Ibu Rumah Tangga, Tangerang', 'Harganya sangat terjangkau dibanding tempat lain. Mobilnya nyaman dan aman untuk keluarga. Terima kasih Rental Mobil Tangsel!', 5],
                ['Ahmad Fauzi', 'Mahasiswa, BSD', 'Cepat responnya, mobil langsung siap. Cocok banget buat perjalanan wisata bareng teman-teman. Recommended banget!', 5],
            ];
            foreach ($testimonials as $i => [$name, $role, $text, $stars]):
            ?>
            <div class="col-md-4 fade-up" style="transition-delay: <?php echo $i * 100; ?>ms">
                <div class="testi-card">
                    <div class="testi-stars">
                        <?php echo str_repeat('<i class="bi bi-star-fill"></i>', $stars); ?>
                    </div>
                    <p class="testi-text">"<?php echo $text; ?>"</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="testi-avatar"><?php echo strtoupper($name[0]); ?></div>
                        <div>
                            <div class="testi-name"><?php echo $name; ?></div>
                            <div class="testi-role"><?php echo $role; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========================================
     CTA BANNER
======================================== -->
<section class="lp-cta fade-up">
    <div class="container text-center">
        <h2>Siap Memulai Perjalanan Anda?</h2>
        <p>Daftar sekarang dan nikmati kemudahan sewa mobil online. Prosesnya cepat, harganya jelas!</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?php echo BASE_URL; ?>/register" class="btn-cta-white">
                <i class="bi bi-person-plus-fill"></i>Daftar Sekarang — Gratis!
            </a>
            <a href="<?php echo BASE_URL; ?>/login" class="btn-cta-outline">
                <i class="bi bi-box-arrow-in-right"></i>Sudah Punya Akun
            </a>
        </div>
    </div>
</section>

<!-- ========================================
     FOOTER
======================================== -->
<footer class="lp-footer" id="kontak">
    <div class="container">
        <div class="row g-5">
            <!-- Brand -->
            <div class="col-lg-4">
                <div class="brand mb-3"><i class="bi bi-car-front-fill"></i> Rental Mobil Tangsel</div>
                <p>Jasa sewa mobil terpercaya di Tangerang Selatan dengan armada lengkap dan pelayanan profesional untuk kenyamanan perjalanan Anda.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" style="color:#f97316;font-size:1.3rem;" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" style="color:#f97316;font-size:1.3rem;" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color:#f97316;font-size:1.3rem;" title="Facebook"><i class="bi bi-facebook"></i></a>
                </div>
            </div>
            <!-- Links -->
            <div class="col-6 col-lg-2">
                <h6>Layanan</h6>
                <ul>
                    <li><a href="#fleet">Armada Mobil</a></li>
                    <li><a href="#how">Cara Sewa</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/register">Daftar Sekarang</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/login">Login</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Informasi</h6>
                <ul>
                    <li><a href="#why">Tentang Kami</a></li>
                    <li><a href="#testi">Testimoni</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <!-- Contact -->
            <div class="col-lg-4">
                <h6>Hubungi Kami</h6>
                <div class="contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Jl. Raya BSD No. 123, Tangerang Selatan, Banten</span>
                </div>
                <div class="contact-item">
                    <i class="bi bi-telephone-fill"></i>
                    <span>+62 812-3456-7890</span>
                </div>
                <div class="contact-item">
                    <i class="bi bi-envelope-fill"></i>
                    <span>info@rentalmobiltangsel.com</span>
                </div>
                <div class="contact-item">
                    <i class="bi bi-clock-fill"></i>
                    <span>Senin – Minggu, 08.00 – 20.00 WIB</span>
                </div>
            </div>
        </div>

        <div class="lp-footer-bottom" style="justify-content: center; text-align: center; flex-direction: column; gap: 4px;">
            <span>&copy; <?php echo date('Y'); ?> Rental Mobil Tangsel. All rights reserved.</span>
            <span style="font-size: 0.85rem;">Website by M. Farid Zulianto</span>
        </div>
    </div>
</footer>

</div><!-- /landing-page -->

<script>
(function() {
    /* Sticky navbar */
    const nav = document.getElementById('lpNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    /* Scroll-triggered fade-up animation */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

    /* Smooth scroll for anchor links */
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                window.scrollTo({ top: target.offsetTop - 70, behavior: 'smooth' });
            }
        });
    });
})();
</script>
