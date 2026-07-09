<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Login'; ?> - Rental Mobil</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-orange: #1E3A8A;
            --primary-dark-orange: #172554;
            --dark-bg: #0f172a;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow-x: hidden;
        }
        
        .split-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            display: flex;
            margin: 2rem;
        }
        
        /* Left Panel - Hero Branding */
        .brand-panel {
            flex: 1.2;
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.72) 0%, rgba(30, 58, 138, 0.65) 50%, rgba(234, 88, 12, 0.55) 100%),
                        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3.5rem;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        
        /* Animated shimmer overlay for premium feel */
        .brand-panel::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 60% 40%, rgba(249,115,22,0.12) 0%, transparent 55%),
                        radial-gradient(ellipse at 20% 80%, rgba(30,58,138,0.18) 0%, transparent 45%);
            animation: shimmer 8s ease-in-out infinite alternate;
            pointer-events: none;
        }
        
        @keyframes shimmer {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(3%, 2%) scale(1.03); }
            100% { transform: translate(-2%, -3%) scale(1.05); }
        }
        
        .brand-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(15, 23, 42, 0.55) 100%);
            pointer-events: none;
            z-index: 1;
        }
        
        .brand-logo {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 2;
        }
        
        .brand-logo i {
            color: #ffffff;
            font-size: 1.8rem;
            filter: drop-shadow(0 0 8px rgba(255,255,255,0.5));
        }
        
        .brand-content {
            z-index: 2;
            margin-top: auto;
            margin-bottom: auto;
        }
        
        .brand-content h2 {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.2rem;
            text-shadow: 0 2px 12px rgba(0,0,0,0.3);
        }
        
        .brand-content p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            font-weight: 300;
        }
        
        .brand-footer {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.55);
            font-weight: 300;
            z-index: 2;
            text-align: center;
            line-height: 1.7;
        }
        
        .brand-footer .author {
            font-style: italic;
            color: rgba(255, 255, 255, 0.75);
            font-weight: 400;
            letter-spacing: 0.3px;
        }
        
        /* Right Panel - Form */
        .form-panel {
            flex: 1;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }
        
        .form-header h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-bg);
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            font-size: 0.95rem;
            color: #64748b;
            margin-bottom: 2rem;
        }
        
        .input-group-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .input-group-custom i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            transition: color 0.2s ease;
            z-index: 4;
        }
        
        .input-group-custom .form-control {
            padding: 1.4rem 1rem 0.35rem 2.8rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #334155;
            transition: all 0.2s ease;
            font-weight: 400;
            height: 58px;
        }
        
        /* Floating Label */
        .input-group-custom .floating-label {
            position: absolute;
            left: 2.8rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.95rem;
            color: #94a3b8;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 3;
            background: transparent;
        }
        
        /* Float up when focused OR has value */
        .input-group-custom .form-control:focus ~ .floating-label,
        .input-group-custom .form-control:not(:placeholder-shown) ~ .floating-label {
            top: 30%;
            font-size: 0.72rem;
            color: var(--primary-orange);
            font-weight: 600;
            letter-spacing: 0.2px;
        }
        
        .input-group-custom .form-control {
            /* placeholder needed for :not(:placeholder-shown) to work */
        }
        
        .input-group-custom .form-control:focus {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.08);
            outline: none;
        }
        
        /* Real-time Validation States */
        .input-group-custom.is-valid .form-control {
            border-color: #10b981 !important;
        }
        .input-group-custom.is-valid .floating-label {
            color: #10b981 !important;
        }
        .input-group-custom.is-invalid .form-control {
            border-color: #f43f5e !important;
        }
        .input-group-custom.is-invalid .floating-label {
            color: #f43f5e !important;
        }
        .field-hint {
            font-size: 0.75rem;
            margin-top: -1rem;
            margin-bottom: 1rem;
            padding-left: 0.25rem;
            min-height: 1rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .field-hint.valid   { color: #10b981; }
        .field-hint.invalid { color: #f43f5e; }
        
        .input-group-custom i.toggle-password {
            left: auto;
            right: 1rem;
            cursor: pointer;
            z-index: 5;
        }
        
        .input-group-custom i.toggle-password:hover {
            color: var(--primary-orange);
        }
        
        .input-group-custom .form-control.password-input {
            padding-right: 2.8rem;
        }
        
        /* Sembunyikan ikon mata bawaan dari browser (seperti Edge) */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
        
        .input-group-custom .form-control:focus + i {
            color: var(--primary-orange);
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark-orange) 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 0.85rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 10px 20px rgba(249, 115, 22, 0.2);
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.3);
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        /* Loading state */
        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.85;
            background: linear-gradient(135deg, #4a7fcb 0%, #2d5ba8 100%);
        }
        
        .btn-submit .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            margin-right: 0.5rem;
        }
        
        .btn-submit.loading .spinner {
            display: inline-block;
        }
        
        .btn-submit.loading .btn-icon {
            display: none;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Social Login Divider */
        .social-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0 1.2rem;
            color: #cbd5e1;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .social-divider::before,
        .social-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        
        /* Social Buttons */
        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.7rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            position: relative;
        }
        .social-btn:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            color: #334155;
        }
        .social-btn img {
            width: 18px;
            height: 18px;
        }
        
        /* Coming Soon Badge */
        .coming-soon-badge {
            position: absolute;
            top: -8px;
            right: -6px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            font-size: 0.58rem;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 20px;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        
        .register-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.95rem;
            color: #64748b;
        }
        
        .register-link a {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        
        .register-link a:hover {
            color: var(--primary-dark-orange);
        }
        
        /* Minimalist Error */
        .error-alert {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            margin-bottom: 1rem;
            font-size: 0.88rem;
            color: #c53030;
            animation: slideInError 0.3s ease;
        }
        
        @keyframes slideInError {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        
        /* Shake animation for inputs on error */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-5px); }
            40%       { transform: translateX(5px); }
            60%       { transform: translateX(-3px); }
            80%       { transform: translateX(3px); }
        }
        
        .shake { animation: shake 0.4s ease both; }
        
        .input-error .form-control {
            border-color: #fc8181 !important;
        }
        .fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .split-container {
                flex-direction: column;
                max-width: 500px;
                margin: 1.5rem;
                min-height: auto;
            }
            
            .brand-panel {
                padding: 2.5rem;
                min-height: 200px;
            }
            
            .brand-content h2 {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
            }
            
            .brand-content p, .brand-footer {
                display: none;
            }
            
            .form-panel {
                padding: 2.5rem;
            }
        }
        
        @media (max-width: 575.98px) {
            .split-container {
                margin: 1rem;
                border-radius: 16px;
            }
            
            .brand-panel {
                padding: 2rem;
            }
            
            .form-panel {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="split-container fade-in-up">
        <!-- Left Brand Section -->
        <div class="brand-panel">
            <div class="brand-logo">
                <i class="bi bi-car-front-fill"></i>
                <span>Rental Mobil Tangsel</span>
            </div>
            
            <div class="brand-content">
                <h2>Perjalanan Terbaik,<br>Dimulai Di Sini.</h2>
                <p>Temukan kemudahan berkendara dengan armada prima dan terawat. Layanan profesional dengan harga transparan untuk kenyamanan perjalanan Anda.</p>
            </div>
            
            <div class="brand-footer">
                &copy; <?php echo date('Y'); ?> Rental Mobil Tangsel. All rights reserved.<br>
                <span class="author">Website by M. Farid Zulianto</span>
            </div>
        </div>
        
        <!-- Right Form Section -->
        <div class="form-panel">
            <div class="form-header">
                <h3>Selamat Datang</h3>
                <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
            </div>
            

            <form method="POST" action="<?php echo BASE_URL; ?>/login" id="loginForm">
                
                <?php if (!empty($error)): ?>
                <div class="error-alert">
                    <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                
                <div class="input-group-custom <?php echo !empty($error) ? 'input-error' : ''; ?>" id="emailGroup">
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                           placeholder=" " required>
                    <i class="bi bi-envelope"></i>
                    <label class="floating-label" for="email">Alamat Email</label>
                </div>
                <div class="field-hint" id="emailHint"></div>
                
                <div class="input-group-custom <?php echo !empty($error) ? 'input-error' : ''; ?>" id="passGroup">
                    <input type="password" class="form-control password-input" id="password" name="password" 
                           placeholder=" " required>
                    <i class="bi bi-lock"></i>
                    <label class="floating-label" for="password">Kata Sandi</label>
                    <i class="bi bi-eye-slash toggle-password" onclick="togglePassword(this, 'password')"></i>
                </div>
                <div class="field-hint" id="passHint"></div>
                
                <button type="submit" class="btn-submit" id="loginBtn">
                    <span class="spinner"></span>
                    <i class="bi bi-box-arrow-in-right me-2 btn-icon"></i>
                    <span class="btn-text">Masuk Sekarang</span>
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>/forgot-password"
                   style="font-size:.88rem;color:#94a3b8;text-decoration:none;transition:color .2s;"
                   onmouseover="this.style.color='#f97316'" onmouseout="this.style.color='#94a3b8'">
                    <i class="bi bi-question-circle me-1"></i>Lupa password?
                </a>
            </div>

            <!-- Social Login -->
            <div class="social-divider">atau masuk dengan</div>
            <div class="d-flex gap-2">
                <button type="button" class="social-btn" onclick="showComingSoon('Google')"
                        title="Login dengan Google">
                    <span class="coming-soon-badge">Segera</span>
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.32-8.16 2.32-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Google
                </button>
            </div>

            <div class="register-link">
                Belum memiliki akun?
                <a href="<?php echo BASE_URL; ?>/register">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
    <script>
        function togglePassword(icon, inputId) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
        
        // Loading state on form submit
        document.querySelector('#loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.querySelector('.btn-text').textContent = 'Memproses...';
        });
        
        // Real-time Validation
        const emailInput = document.getElementById('email');
        const emailGroup = document.getElementById('emailGroup');
        const emailHint  = document.getElementById('emailHint');
        
        const passInput  = document.getElementById('password');
        const passGroup  = document.getElementById('passGroup');
        const passHint   = document.getElementById('passHint');
        
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        emailInput.addEventListener('input', function() {
            const val = this.value.trim();
            if (val === '') {
                emailGroup.classList.remove('is-valid', 'is-invalid');
                emailHint.textContent = '';
                emailHint.className = 'field-hint';
                return;
            }
            if (emailRegex.test(val)) {
                emailGroup.classList.add('is-valid');
                emailGroup.classList.remove('is-invalid');
                emailHint.textContent = ''; // cukup border hijau, tanpa teks
                emailHint.className = 'field-hint';
            } else {
                emailGroup.classList.add('is-invalid');
                emailGroup.classList.remove('is-valid');
                emailHint.innerHTML = '<i class="bi bi-x-circle-fill"></i> Format email tidak valid';
                emailHint.className = 'field-hint invalid';
            }
        });
        
        passInput.addEventListener('input', function() {
            const len = this.value.length;
            if (len === 0) {
                passGroup.classList.remove('is-valid', 'is-invalid');
                passHint.textContent = '';
                passHint.className = 'field-hint';
                return;
            }
            if (len >= 6) {
                passGroup.classList.add('is-valid');
                passGroup.classList.remove('is-invalid');
                passHint.textContent = ''; // cukup border hijau, tanpa teks
                passHint.className = 'field-hint';
            } else {
                passGroup.classList.add('is-invalid');
                passGroup.classList.remove('is-valid');
                passHint.innerHTML = `<i class="bi bi-info-circle-fill"></i> Minimal 6 karakter (${len}/6)`;
                passHint.className = 'field-hint invalid';
            }
        });
        
        // Trigger validation if email was pre-filled (e.g. after server error)
        if (emailInput.value.trim() !== '') emailInput.dispatchEvent(new Event('input'));
        
        // Shake inputs if there is a server-side error
        <?php if (!empty($error)): ?>
        window.addEventListener('DOMContentLoaded', function() {
            const groups = document.querySelectorAll('.input-error');
            groups.forEach(g => {
                g.classList.add('shake');
                setTimeout(() => g.classList.remove('shake'), 500);
            });
        });
        <?php endif; ?>
        
        // Coming Soon notification for social login
        function showComingSoon(provider) {
            // Create toast element
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%) translateY(20px);
                background: linear-gradient(135deg, #1e3a8a, #172554);
                color: #fff; padding: 0.9rem 1.5rem; border-radius: 14px;
                font-family: 'Outfit', sans-serif; font-size: 0.92rem; font-weight: 500;
                box-shadow: 0 12px 32px rgba(15,23,42,0.25); z-index: 9999;
                display: flex; align-items: center; gap: 0.6rem;
                opacity: 0; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
                white-space: nowrap;
            `;
            toast.innerHTML = `<span style="font-size:1.1rem">🚀</span> Login dengan <strong>${provider}</strong> akan segera hadir!`;
            document.body.appendChild(toast);
            
            // Animate in
            requestAnimationFrame(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateX(-50%) translateY(0)';
            });
            
            // Animate out
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(20px)';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }
    </script>
    <?php
    // Unset $error agar toast tidak menampilkan duplikat dari error inline di form
    unset($error);
    include __DIR__ . '/../layout/toast_messages.php';
    ?>
</body>
</html>
