<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-tags me-2" style="color: #0f172a;"></i>Kelola Promo & Voucher</h1>
            <p class="text-muted mb-0">Kelola kode diskon/voucher untuk customer</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/promos/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Promo Baru
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/admin/promos" class="row g-3">
            <div class="col-12 col-md-9">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" 
                           placeholder="Cari kode promo..."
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

<!-- Promos Table -->
<div class="card">
    <div class="card-header bg-light">
        <i class="bi bi-table me-2"></i>Daftar Kode Promo (<?php echo count($promos); ?> voucher)
    </div>
    <div class="card-body">
        <?php if (empty($promos)): ?>
            <div class="text-center py-5">
                <i class="bi bi-ticket-perforated text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Belum ada kode promo terdaftar.</p>
                <a href="<?php echo BASE_URL; ?>/admin/promos/create" class="btn btn-primary">Tambah Promo Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode Promo</th>
                            <th>Tipe Diskon</th>
                            <th>Nilai Diskon</th>
                            <th>Min. Transaksi</th>
                            <th>Maks. Diskon</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($promos as $promo): ?>
                            <tr>
                                <td><span class="badge bg-primary font-monospace fs-6 px-3"><?php echo htmlspecialchars($promo['code']); ?></span></td>
                                <td>
                                    <?php if ($promo['discount_type'] === 'percentage'): ?>
                                        <span class="badge bg-info text-dark">Persentase (%)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nominal Rupiah (Rp)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold">
                                    <?php if ($promo['discount_type'] === 'percentage'): ?>
                                        <?php echo intval($promo['discount_value']); ?>%
                                    <?php else: ?>
                                        Rp <?php echo number_format($promo['discount_value'], 0, ',', '.'); ?>
                                    <?php endif; ?>
                                </td>
                                <td>Rp <?php echo number_format($promo['min_transaction'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($promo['discount_type'] === 'percentage' && $promo['max_discount'] > 0): ?>
                                        Rp <?php echo number_format($promo['max_discount'], 0, ',', '.'); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak Ada Batas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small">
                                        <?php echo date('d M Y', strtotime($promo['start_date'])); ?> s.d.<br>
                                        <?php echo date('d M Y', strtotime($promo['end_date'])); ?>
                                    </div>
                                    <?php
                                    $today = date('Y-m-d');
                                    if ($today > $promo['end_date']) {
                                        echo '<span class="badge bg-danger mt-1" style="font-size:0.65rem;">Expired</span>';
                                    } elseif ($today < $promo['start_date']) {
                                        echo '<span class="badge bg-warning text-dark mt-1" style="font-size:0.65rem;">Belum Aktif</span>';
                                    } else {
                                        echo '<span class="badge bg-success mt-1" style="font-size:0.65rem;">Berjalan</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($promo['is_active']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?php echo BASE_URL; ?>/admin/promos/edit/<?php echo $promo['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/promos/delete/<?php echo $promo['id']; ?>" class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kode promo ini?')">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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
