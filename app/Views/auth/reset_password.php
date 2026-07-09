<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Reset Password'; ?> - Rental Mobil</title>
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
        .rp-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(0,0,0,.25);
            max-width: 480px;
            width: 100%;
            padding: 3rem 2.5rem;
            animation: slideUp .5s cubic-bezier(.16,1,.3,1);
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .rp-icon {
            width: 72px; height: 72px;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 1.5rem;
        }
        .rp-icon.ok   { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: var(--primary); }
        .rp-icon.err  { background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #dc2626; }
        h2 { font-size: 1.7rem; font-weight: 800; color: var(--dark); margin-bottom: .4rem; text-align:center; }
        .subtitle { color: #64748b; font-size: .93rem; text-align:center; margin-bottom: 2rem; }
        .input-wrap { position: relative; margin-bottom: 1.25rem; }
        .input-wrap i.icon {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 1.1rem; z-index: 4;
            pointer-events: none;
        }
        .input-wrap .toggle-pw {
            position: absolute; right: 1rem; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: #94a3b8; z-index: 4; font-size: 1.1rem;
            pointer-events: all;
        }
        .form-control {
            border: 1.5px solid #e2e8f0; border-radius: 12px;
            padding: .85rem 3rem; font-size: .95rem; transition: all .2s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(249,115,22,.1); outline: none; }
        .strength-bar { height: 4px; border-radius: 2px; margin-top: 6px; background: #e2e8f0; }
        .strength-fill { height: 100%; border-radius: 2px; width: 0; transition: width .3s, background .3s; }
        .strength-label { font-size: .75rem; margin-top: 4px; font-weight: 600; }
        .btn-main {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff; border: none; border-radius: 12px;
            padding: .85rem; font-weight: 700; font-size: 1rem;
            width: 100%; margin-top: .5rem;
            box-shadow: 0 8px 20px rgba(249,115,22,.3);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-main:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(249,115,22,.4); color:#fff; }
        .back-link { text-align:center; margin-top:1.5rem; font-size:.9rem; color:#64748b; }
        .back-link a { color:var(--primary); font-weight:600; text-decoration:none; }
        .req-item { font-size:.8rem; color:#94a3b8; display:flex; align-items:center; gap:6px; margin-bottom:3px; transition:color .2s; }
        .req-item.met { color:#16a34a; }
        .req-item i { font-size:.75rem; }
    </style>
</head>
<body>
    <div class="rp-card">

        <?php if (!empty($invalid)): ?>
        <!-- ========== TOKEN INVALID STATE ========== -->
        <div class="rp-icon err"><i class="bi bi-x-circle-fill"></i></div>
        <h2>Link Tidak Valid</h2>
        <p class="subtitle">Link reset password sudah kedaluwarsa atau tidak valid.<br>Silakan minta link baru.</p>
        <a href="<?php echo BASE_URL; ?>/forgot-password" class="btn-main d-block text-center text-decoration-none">
            <i class="bi bi-arrow-repeat me-2"></i>Minta Link Baru
        </a>

        <?php else: ?>
        <!-- ========== RESET FORM STATE ========== -->
        <div class="rp-icon ok"><i class="bi bi-key-fill"></i></div>
        <h2>Reset Password</h2>
        <p class="subtitle">
            Buat password baru untuk akun<br>
            <strong style="color:#0f172a;"><?php echo htmlspecialchars($email ?? ''); ?></strong>
        </p>



        <form method="POST" action="<?php echo BASE_URL; ?>/reset-password" id="resetForm">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token ?? ''); ?>">

            <!-- New Password -->
            <div class="input-wrap">
                <i class="bi bi-lock icon"></i>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Password baru" required minlength="6" autocomplete="new-password">
                <i class="bi bi-eye toggle-pw" id="togglePw1"></i>
            </div>
            <!-- Strength indicator -->
            <div class="strength-bar mb-1"><div class="strength-fill" id="strengthFill"></div></div>
            <div class="strength-label" id="strengthLabel" style="color:#94a3b8;"></div>
            <div class="mt-2 mb-3">
                <div class="req-item" id="req-len"><i class="bi bi-circle-fill"></i> Minimal 6 karakter</div>
                <div class="req-item" id="req-upper"><i class="bi bi-circle-fill"></i> Mengandung huruf besar</div>
                <div class="req-item" id="req-num"><i class="bi bi-circle-fill"></i> Mengandung angka</div>
            </div>

            <!-- Confirm Password -->
            <div class="input-wrap">
                <i class="bi bi-lock-fill icon"></i>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                       placeholder="Konfirmasi password baru" required autocomplete="new-password">
                <i class="bi bi-eye toggle-pw" id="togglePw2"></i>
            </div>
            <div id="matchMsg" style="font-size:.78rem;min-height:18px;margin-top:-8px;margin-bottom:12px;"></div>

            <button type="submit" class="btn-main" id="btnSubmit">
                <i class="bi bi-check-circle me-2"></i>Simpan Password Baru
            </button>
        </form>
        <?php endif; ?>

        <div class="back-link">
            <a href="<?php echo BASE_URL; ?>/login"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php include __DIR__ . '/../layout/toast_messages.php'; ?>
    <script>
    (function() {
        const pwInput   = document.getElementById('password');
        const cfInput   = document.getElementById('confirm_password');
        if (!pwInput) return;

        const fill  = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');
        const reqLen   = document.getElementById('req-len');
        const reqUpper = document.getElementById('req-upper');
        const reqNum   = document.getElementById('req-num');
        const matchMsg = document.getElementById('matchMsg');
        const btnSubmit= document.getElementById('btnSubmit');

        /* Toggle visibility */
        document.getElementById('togglePw1').addEventListener('click', function() {
            const t = pwInput.type === 'password' ? 'text' : 'password';
            pwInput.type = t;
            this.className = 'bi bi-eye' + (t === 'text' ? '-slash' : '') + ' toggle-pw';
        });
        document.getElementById('togglePw2').addEventListener('click', function() {
            const t = cfInput.type === 'password' ? 'text' : 'password';
            cfInput.type = t;
            this.className = 'bi bi-eye' + (t === 'text' ? '-slash' : '') + ' toggle-pw';
        });

        /* Strength checker */
        function getStrength(pw) {
            let s = 0;
            if (pw.length >= 6)  s++;
            if (pw.length >= 10) s++;
            if (/[A-Z]/.test(pw)) s++;
            if (/[0-9]/.test(pw)) s++;
            if (/[^A-Za-z0-9]/.test(pw)) s++;
            return s;
        }

        const levels = [
            { w: '0%',   color: '#e2e8f0', text: '' },
            { w: '25%',  color: '#ef4444', text: 'Sangat Lemah' },
            { w: '50%',  color: '#f97316', text: 'Lemah' },
            { w: '70%',  color: '#eab308', text: 'Cukup' },
            { w: '85%',  color: '#22c55e', text: 'Kuat' },
            { w: '100%', color: '#16a34a', text: 'Sangat Kuat ✓' },
        ];

        pwInput.addEventListener('input', function() {
            const pw = this.value;
            const s  = getStrength(pw);
            const lv = levels[Math.min(s, 5)];
            fill.style.width    = lv.w;
            fill.style.background = lv.color;
            label.textContent   = lv.text;
            label.style.color   = lv.color;

            reqLen.classList.toggle('met',   pw.length >= 6);
            reqUpper.classList.toggle('met', /[A-Z]/.test(pw));
            reqNum.classList.toggle('met',   /[0-9]/.test(pw));
            checkMatch();
        });

        function checkMatch() {
            const pw = pwInput.value;
            const cf = cfInput.value;
            if (!cf) { matchMsg.textContent = ''; return; }
            if (pw === cf) {
                matchMsg.textContent = '✓ Password cocok';
                matchMsg.style.color = '#16a34a';
            } else {
                matchMsg.textContent = '✗ Password tidak cocok';
                matchMsg.style.color = '#dc2626';
            }
        }
        cfInput.addEventListener('input', checkMatch);
    })();
    </script>
</body>
</html>
