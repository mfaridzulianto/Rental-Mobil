<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Register'; ?> - Rental Mobil</title>
    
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
            min-height: 660px;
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
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(234, 88, 12, 0.85) 100%),
                        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3.5rem;
            color: #ffffff;
            position: relative;
        }
        
        .brand-panel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at top left, rgba(249, 115, 22, 0.15), transparent 60%);
            pointer-events: none;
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
        }
        
        .brand-content p {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
            font-weight: 300;
        }
        
        .brand-footer {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 300;
            z-index: 2;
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
            margin-bottom: 1.25rem;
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
            padding: 0.85rem 1rem 0.85rem 2.8rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            color: #334155;
            transition: all 0.2s ease;
            font-weight: 400;
        }
        
        .input-group-custom .form-control:focus {
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
            outline: none;
        }
        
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
        
        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.95rem;
            color: #64748b;
        }
        
        .login-link a {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        
        .login-link a:hover {
            color: var(--primary-dark-orange);
        }
        
        /* Animations */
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
                <h2>Mulai Perjalanan Anda<br>Bersama Kami.</h2>
                <p>Buat akun pelanggan Anda hari ini untuk mendapatkan kemudahan memesan berbagai pilihan mobil prima dengan harga terbaik.</p>
            </div>
            
            <div class="brand-footer">
                &copy; <?php echo date('Y'); ?> Rental Mobil. All rights reserved.
            </div>
        </div>
        
        <!-- Right Form Section -->
        <div class="form-panel">
            <div class="form-header">
                <h3>Buat Akun Baru</h3>
                <p>Silakan isi detail di bawah untuk mendaftar.</p>
            </div>
            

            <form method="POST" action="<?php echo BASE_URL; ?>/register">
                <div class="input-group-custom">
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                           placeholder="Nama Lengkap" required>
                    <i class="bi bi-person"></i>
                </div>
                
                <div class="input-group-custom">
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                           placeholder="Alamat Email" required>
                    <i class="bi bi-envelope"></i>
                </div>
                
                <div class="input-group-custom">
                    <input type="password" class="form-control password-input" id="password" name="password" 
                           placeholder="Kata Sandi (Min 6 Karakter)" required>
                    <i class="bi bi-lock"></i>
                    <i class="bi bi-eye-slash toggle-password" onclick="togglePassword(this, 'password')"></i>
                </div>
                
                <div class="input-group-custom">
                    <input type="password" class="form-control password-input" id="confirm_password" name="confirm_password" 
                           placeholder="Konfirmasi Kata Sandi" required>
                    <i class="bi bi-lock-fill"></i>
                    <i class="bi bi-eye-slash toggle-password" onclick="togglePassword(this, 'confirm_password')"></i>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="bi bi-person-plus me-2"></i>Buat Akun Sekarang
                </button>
            </form>
            
            <div class="login-link">
                Sudah memiliki akun? 
                <a href="<?php echo BASE_URL; ?>/login">Masuk ke Akun Anda</a>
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
    </script>
    <?php include __DIR__ . '/../layout/toast_messages.php'; ?>
</body>
</html>
