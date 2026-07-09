<?php
/**
 * Header Layout for MVC
 * Car Rental Application
 */

// Helper to check active menu item
if (!function_exists('isActiveRoute')) {
    function isActiveRoute($path, $exact = false) {
        $route = str_replace(BASE_URL, '', $_SERVER['REQUEST_URI']);
        $route = '/' . trim(explode('?', $route)[0], '/');
        $path = '/' . trim($path, '/');
        
        if ($exact) {
            return $route === $path ? 'active' : '';
        }
        return strpos($route, $path) === 0 ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Car Rental'; ?> - Car Rental System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    
    <!-- Theme Init Script to prevent FOUC -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        })();
    </script>
</head>
<body>
    <!-- Navigation -->
    <?php if (isLoggedIn()): ?>
        <!-- Sidebar Navigation -->
        <div class="sidebar" id="sidebar">
            <a class="sidebar-brand" href="<?php echo BASE_URL; ?>/">
                <i class="bi bi-car-front-fill me-2"></i>Rental Mobil
            </a>
            <ul class="sidebar-menu">
                <?php if (hasRole('admin')): ?>
                    <!-- Admin Menu -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/dashboard'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/dashboard">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/rentals'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/rentals">
                            <i class="bi bi-clipboard-check"></i>
                            <span>Daftar Sewa</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/returns'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/returns">
                            <i class="bi bi-arrow-left-right"></i>
                            <span>Pengembalian</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/cars'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/cars">
                            <i class="bi bi-car-front"></i>
                            <span>Mobil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/maintenances'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/maintenances">
                            <i class="bi bi-wrench-adjustable"></i>
                            <span>Perawatan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/users'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/users">
                            <i class="bi bi-people"></i>
                            <span>Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/drivers'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/drivers">
                            <i class="bi bi-person-badge"></i>
                            <span>Sopir</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/promos'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/promos">
                            <i class="bi bi-tags"></i>
                            <span>Promo & Voucher</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/bank-accounts'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/bank-accounts">
                            <i class="bi bi-bank"></i>
                            <span>Rekening Bank</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/admin/report'); ?>" 
                           href="<?php echo BASE_URL; ?>/admin/report">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                    
                <?php elseif (hasRole('customer')): ?>
                    <!-- Customer Menu -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/customer/cars'); ?>" 
                           href="<?php echo BASE_URL; ?>/customer/cars">
                            <i class="bi bi-car-front"></i>
                            <span>Lihat Mobil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActiveRoute('/customer/rentals'); ?>" 
                           href="<?php echo BASE_URL; ?>/customer/rentals">
                            <i class="bi bi-clock-history"></i>
                            <span>Sewa Saya</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- Shared Menu for All Roles -->

                <li class="nav-item">
                    <a class="nav-link text-danger hover-danger" href="<?php echo BASE_URL; ?>/logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Content Wrapper -->
        <div class="main-wrapper" id="mainWrapper">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="d-flex align-items-center">
                    <button class="btn btn-link text-white p-0 me-3" id="sidebarToggle" type="button">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h1 class="top-bar-title fw-bold" style="letter-spacing: 0.5px;">Rental Mobil Tangsel</h1>
                </div>
                
                <div class="d-flex align-items-center">
                    <button class="btn btn-link text-white p-0 me-4 theme-toggle" id="themeToggleBtn" type="button" title="Toggle Dark Mode">
                        <i class="bi bi-moon-stars-fill fs-5" id="themeIcon"></i>
                    </button>
                    <div class="dropdown">
                        <a class="text-white text-decoration-none dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-4 me-2"></i>
                            <span class="d-none d-md-inline"><?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                            <li>
                                <div class="dropdown-header">Logged in as <strong><?php echo ucfirst(getCurrentUserRole()); ?></strong></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/profile">
                                    <i class="bi bi-person-circle me-2"></i>My Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>/logout">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
    <?php else: ?>
        <?php if (!($isFullWidth ?? false)): ?>
        <!-- Public Navigation (hidden on landing page which has its own nav) -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>/">
                    <i class="bi bi-car-front-fill me-2"></i>Rental Mobil Tangsel
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto"></ul>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-link text-white p-0 me-3 theme-toggle" id="themeToggleBtnPublic" type="button" title="Toggle Dark Mode">
                            <i class="bi bi-moon-stars-fill fs-5" id="themeIconPublic"></i>
                        </button>
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo BASE_URL; ?>/login">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo BASE_URL; ?>/register">
                                    <i class="bi bi-person-plus me-1"></i>Register
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Flash messages are now handled via toasts in footer.php -->
    

    <!-- Main Content -->
    <main class="<?php echo ($isFullWidth ?? false) ? '' : (isLoggedIn() ? 'container-fluid px-4 pt-2 pb-4' : 'container py-4'); ?>">
