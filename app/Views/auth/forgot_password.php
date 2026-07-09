<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Lupa Password'; ?> - Rental Mobil</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --primary: #1E3A8A; --primary-dark: #172554; --dark: #0f172a; }
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #1e3a8a33 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .fp-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0,0,0,.25);
            max-width: 480px;
            width: 100%;
            padding: 3rem 2.5rem;
            animation: slideUp .5s cubic-bezier(.16,1,.3,1);
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .fp-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #fff7ed, #ffedd5);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: var(--primary);
            margin: 0 auto 1.5rem;
        }
        h2 { font-size: 1.7rem; font-weight: 800; color: var(--dark); margin-bottom: .4rem; text-align:center; }
        .subtitle { color: #64748b; font-size: .93rem; text-align:center; margin-bottom: 2rem; }
        .form-control {
            border: 1.5px solid #e2e8f0; border-radius: 12px;
            padding: .85rem 1rem; font-size: .95rem; transition: all .2s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(249,115,22,.1); }
        .btn-main {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff; border: none; border-radius: 12px;
            padding: .85rem; font-weight: 700; font-size: 1rem;
            width: 100%; margin-top: .5rem;
            box-shadow: 0 8px 20px rgba(249,115,22,.3);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-main:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(249,115,22,.4); color:#fff; }
        .back-link { text-align: center; margin-top: 1.5rem; font-size: .9rem; color: #64748b; }
        .back-link a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .reset-box {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1.5px solid #86efac;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            margin-top: 1.5rem;
        }
        .reset-box h6 { font-weight: 700; color: #15803d; margin-bottom: .5rem; }
        .reset-link-url {
            font-family: monospace;
            font-size: .78rem;
            word-break: break-all;
            background: rgba(0,0,0,.05);
            padding: 8px 12px;
            border-radius: 8px;
            display: block;
            margin-top: 8px;
            color: #0f172a;
        }
        .alert-warn {
            background: #fff7ed;
            border: 1.5px solid #fed7aa;
            color: #c2410c;
            border-radius: 12px;
            padding: .85rem 1rem;
            font-size: .88rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="fp-card">
        <!-- Logo -->
        <div class="fp-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>

        <?php if (!isset($success)): ?>
        <!-- FORM STATE -->
        <h2>Lupa Password?</h2>
        <p class="subtitle">Masukkan email akun kamu dan kami akan memberikan link untuk reset password.</p>


        <form method="POST" action="<?php echo BASE_URL; ?>/forgot-password">
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold" style="color:#334155;">Alamat Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?php echo htmlspecialchars($email ?? ''); ?>"
                       placeholder="email@kamu.com" required autofocus>
            </div>
            <button type="submit" class="btn-main">
                <i class="bi bi-send me-2"></i>Kirim Link Reset Password
            </button>
        </form>

        <?php else: ?>
        <!-- SUCCESS STATE -->
        <h2>Email Terkirim!</h2>
        <p class="subtitle">
            Permintaan reset password untuk <strong><?php echo htmlspecialchars($email ?? ''); ?></strong> telah diproses.
        </p>

        <?php if ($resetLink): ?>
        <!-- Development only: show link directly since XAMPP has no SMTP -->
        <div class="reset-box">
            <h6><i class="bi bi-link-45deg me-1"></i>Link Reset Password (Mode Development)</h6>
            <p style="font-size:.82rem;color:#166534;margin-bottom:6px;">
                Di production, link ini akan dikirim via email. Klik link berikut untuk reset password:
            </p>
            <a href="<?php echo htmlspecialchars($resetLink); ?>" class="reset-link-url">
                <?php echo htmlspecialchars($resetLink); ?>
            </a>
            <a href="<?php echo htmlspecialchars($resetLink); ?>" class="btn btn-success btn-sm mt-3 w-100 fw-bold">
                <i class="bi bi-arrow-right-circle me-1"></i>Klik di Sini untuk Reset Password
            </a>
        </div>
        <?php else: ?>
        <div class="alert alert-secondary border-0 rounded-3 text-center mt-3" style="font-size:.9rem;">
            <i class="bi bi-info-circle me-1"></i>
            Jika email tersebut terdaftar, link reset akan dikirimkan. Cek inbox Anda.
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <div class="back-link">
            <a href="<?php echo BASE_URL; ?>/login"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../layout/toast_messages.php'; ?>
</body>
</html>
