<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Toko Bu Parti</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --orange: #f97316;
            --orange-light: #fb923c;
            --bg-light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light);
        }
        
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: white;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .logo {
            padding: 15px;
            font-weight: 600;
            color: var(--orange);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-link {
            padding: 10px 15px;
            color: #4b5563;
            border-radius: 5px;
            margin: 5px 10px;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: var(--orange-light);
            color: white;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
        }
        
        .btn-orange {
            background-color: var(--orange);
            color: white;
        }
        
        .btn-orange:hover {
            background-color: #ea580c;
            color: white;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Overlay (for mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="logo">
                <span>
                    <i class="fas fa-store me-2"></i>
                    Toko Bu Parti
                </span>
                <button class="btn btn-sm btn-outline-danger d-md-none" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <nav class="mt-3">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?php echo e(route('kelompok-barang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('kelompok-barang.*') ? 'active' : ''); ?>">
                    <i class="fas fa-layer-group"></i>
                    <span>Kelompok Barang</span>
                </a>
                
                <a href="<?php echo e(route('barang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('barang.*') ? 'active' : ''); ?>">
                    <i class="fas fa-box-open"></i>
                    <span>Barang</span>
                </a>
                
                <a href="<?php echo e(route('stok-masuk.index')); ?>" class="nav-link <?php echo e(request()->routeIs('stok-masuk.*') ? 'active' : ''); ?>">
                    <i class="fas fa-arrow-down"></i>
                    <span>Stok Masuk</span>
                </a>
                
                <a href="<?php echo e(route('stok-keluar.index')); ?>" class="nav-link <?php echo e(request()->routeIs('stok-keluar.*') ? 'active' : ''); ?>">
                    <i class="fas fa-arrow-up"></i>
                    <span>Stok Keluar</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Top Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <button class="btn btn-orange d-md-none" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>
                        Admin Toko
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Page Content -->
            <div class="bg-white rounded shadow-sm p-4">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const closeSidebar = document.getElementById('closeSidebar');
        
        menuToggle.addEventListener('click', function() {
            sidebar.classList.add('show');
            sidebarOverlay.classList.add('show');
        });
        
        closeSidebar.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
        
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
        
        // Close sidebar when clicking a nav link on mobile
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/layouts/app.blade.php ENDPATH**/ ?>