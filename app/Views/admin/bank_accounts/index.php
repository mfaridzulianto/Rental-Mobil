<div class="page-header mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-bank me-2" style="color: #0f172a;"></i>Rekening Bank</h1>
            <p class="text-muted mb-0">Kelola rekening bank untuk pembayaran pelanggan</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/admin/bank-accounts/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Rekening
        </a>
    </div>
</div>

<?php if (empty($accounts)): ?>
    <div class="card border-0 shadow-sm" style="border-radius:16px;">
        <div class="card-body text-center py-5">
            <i class="bi bi-bank text-muted" style="font-size:4rem;opacity:.35;"></i>
            <h5 class="mt-3 text-muted">Belum ada rekening bank</h5>
            <p class="text-muted small">Tambahkan rekening bank agar pelanggan bisa melakukan transfer pembayaran.</p>
            <a href="<?php echo BASE_URL; ?>/admin/bank-accounts/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Rekening Pertama
            </a>
        </div>
    </div>
<?php else: ?>

<!-- Info Banner -->
<div class="alert alert-info border-0 shadow-sm mb-4 d-flex align-items-start gap-2" style="border-radius:12px;">
    <i class="bi bi-info-circle-fill text-info fs-5 mt-1"></i>
    <div>
        <strong>Informasi:</strong> Rekening yang berstatus <span class="badge bg-success">Aktif</span> akan ditampilkan kepada pelanggan saat mereka melakukan pembayaran.
        Rekening <span class="badge bg-secondary">Nonaktif</span> tidak akan ditampilkan.
    </div>
</div>

<div class="row g-4">
    <?php foreach ($accounts as $acc): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:16px; border-left: 4px solid <?php echo $acc['is_active'] ? '#22c55e' : '#94a3b8'; ?> !important; border-left-style:solid !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="width:48px;height:48px;background:<?php echo $acc['is_active'] ? 'rgba(34,197,94,.1)' : 'rgba(148,163,184,.1)'; ?>;color:<?php echo $acc['is_active'] ? '#16a34a' : '#94a3b8'; ?>">
                            <i class="bi bi-bank fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($acc['bank_name']); ?></h6>
                            <span class="badge <?php echo $acc['is_active'] ? 'bg-success' : 'bg-secondary'; ?> mt-1" style="font-size:.7rem;">
                                <?php echo $acc['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mb-1">
                    <small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;">Nomor Rekening</small>
                    <div class="fw-bold text-dark font-monospace fs-6"><?php echo htmlspecialchars($acc['account_number']); ?></div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;">Atas Nama</small>
                    <div class="fw-semibold text-dark"><?php echo htmlspecialchars($acc['account_holder']); ?></div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?php echo BASE_URL; ?>/admin/bank-accounts/edit/<?php echo $acc['id']; ?>"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>

                    <!-- Toggle Active -->
                    <form method="POST" action="<?php echo BASE_URL; ?>/admin/bank-accounts/toggle/<?php echo $acc['id']; ?>">
                        <input type="hidden" name="is_active" value="<?php echo $acc['is_active'] ? 0 : 1; ?>">
                        <button type="submit" class="btn btn-sm <?php echo $acc['is_active'] ? 'btn-outline-warning' : 'btn-outline-success'; ?>">
                            <i class="bi <?php echo $acc['is_active'] ? 'bi-pause-circle' : 'bi-play-circle'; ?> me-1"></i>
                            <?php echo $acc['is_active'] ? 'Nonaktifkan' : 'Aktifkan'; ?>
                        </button>
                    </form>

                    <!-- Delete -->
                    <form method="POST" action="<?php echo BASE_URL; ?>/admin/bank-accounts/delete/<?php echo $acc['id']; ?>"
                          onsubmit="return confirm('Yakin hapus rekening bank ini?')">
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>
