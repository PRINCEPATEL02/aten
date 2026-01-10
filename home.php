<?php require_once 'auth.php'; require_admin(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="BillManager">
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="icon-192.png">
    <title>Dashboard - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        --danger-gradient: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        --info-gradient: linear-gradient(135deg, #17a2b8 0%, #5bc0de 100%);
        --sidebar-bg: linear-gradient(180deg, #343a40 0%, #495057 100%);
        --card-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        --card-shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.15);
        --transition-fast: all 0.2s ease;
        --transition-normal: all 0.3s ease;
        --transition-slow: all 0.5s ease;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    /* Enhanced Sidebar */
    .sidebar {
        min-height: 100vh;
        background: var(--sidebar-bg);
        color: white;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        width: 280px;
        transition: var(--transition-normal);
        backdrop-filter: blur(10px);
    }

    .sidebar.collapsed {
        width: 70px;
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.8);
        transition: var(--transition-normal);
        border-radius: 12px;
        margin: 4px 12px;
        padding: 12px 16px;
        position: relative;
        overflow: hidden;
        font-weight: 500;
    }

    .sidebar .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transition: left 0.5s;
    }

    .sidebar .nav-link:hover::before {
        left: 100%;
    }

    .sidebar .nav-link:hover {
        color: white;
        background: rgba(255, 255, 255, 0.15);
        transform: translateX(8px);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
    }

    .sidebar .nav-link.active {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transform: translateX(5px);
    }

    .sidebar .nav-link i {
        width: 20px;
        margin-right: 12px;
        transition: var(--transition-fast);
    }

    .sidebar.collapsed .nav-link span {
        display: none;
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
        text-align: center;
        width: 100%;
    }

    /* Main Content */
    .main-content {
        background: transparent;
        min-height: 100vh;
        margin-left: 280px;
        transition: margin-left var(--transition-normal);
        padding: 2rem;
    }

    .main-content.expanded {
        margin-left: 70px;
    }

    /* Enhanced Welcome Message */
    .welcome-message {
        background: var(--primary-gradient);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        animation: slideInFromTop 0.8s ease-out;
    }

    .welcome-message::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 20s infinite linear;
    }

    @keyframes slideInFromTop {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    /* Enhanced Dashboard Cards */
    .dashboard-card {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        transition: var(--transition-normal);
        height: 100%;
        overflow: hidden;
        position: relative;
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .dashboard-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .dashboard-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .dashboard-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: var(--card-shadow-hover);
    }

    .card-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        transition: var(--transition-normal);
        position: relative;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .card-icon::after {
        content: '';
        position: absolute;
        top: -5px;
        left: -5px;
        right: -5px;
        bottom: -5px;
        border-radius: 50%;
        background: inherit;
        opacity: 0.3;
        z-index: -1;
        filter: blur(10px);
    }

    .card-icon-primary {
        background: var(--primary-gradient);
        color: white;
    }

    .card-icon-danger {
        background: var(--danger-gradient);
        color: white;
    }

    .dashboard-card:hover .card-icon {
        transform: scale(1.15) rotate(5deg);
        animation: bounce 0.6s ease;
    }

    @keyframes bounce {

        0%,
        20%,
        50%,
        80%,
        100% {
            transform: scale(1.15) rotate(5deg);
        }

        40% {
            transform: scale(1.25) rotate(5deg);
        }

        60% {
            transform: scale(1.2) rotate(5deg);
        }
    }

    /* Enhanced Stats Cards */
    .stats-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        padding: 2rem;
        text-align: center;
        transition: var(--transition-normal);
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
        animation: slideInFromBottom 0.8s ease-out;
        animation-fill-mode: both;
    }

    .stats-card:nth-child(1) {
        animation-delay: 0.4s;
    }

    .stats-card:nth-child(2) {
        animation-delay: 0.5s;
    }

    .stats-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    @keyframes slideInFromBottom {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
        transition: left 0.6s;
    }

    .stats-card:hover::before {
        left: 100%;
    }

    .stats-card:hover {
        transform: translateY(-8px) scale(1.05);
        border-color: #667eea;
        box-shadow: var(--card-shadow-hover);
    }

    .stats-number {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: countUp 2s ease-out;
        position: relative;
    }

    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stats-label {
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        position: relative;
    }

    .stats-primary .stats-number {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stats-success .stats-number {
        background: var(--success-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stats-info .stats-number {
        background: var(--info-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Enhanced Buttons */
    .btn-dashboard {
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        transition: var(--transition-normal);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-dashboard::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-dashboard:hover::before {
        left: 100%;
    }

    .btn-dashboard:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    /* Mobile Navigation Enhancements */
    .navbar-toggler {
        border: none;
        background: rgba(255, 255, 255, 0.15);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: var(--transition-fast);
        color: white;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .navbar-toggler:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }

    .navbar-toggler i {
        font-size: 1.2rem;
    }

    .navbar-brand {
        font-weight: 600;
        transition: var(--transition-fast);
    }

    .navbar-brand:hover {
        transform: scale(1.05);
    }

    /* Sidebar Toggle Button */
    .sidebar-toggle {
        position: fixed;
        top: 20px;
        left: 290px;
        z-index: 1051;
        background: var(--sidebar-bg);
        color: white;
        border: none;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition-normal);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        opacity: 0;
        visibility: hidden;
    }

    .sidebar-toggle.show {
        opacity: 1;
        visibility: visible;
    }

    .sidebar-toggle:hover {
        background: #495057;
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .main-content.expanded .sidebar-toggle {
        left: 80px;
    }

    /* Loading Animation */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(5px);
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .sidebar {
            width: 250px;
        }

        .main-content {
            margin-left: 250px;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .sidebar-toggle {
            left: 260px;
        }

        .main-content.expanded .sidebar-toggle {
            left: 80px;
        }
    }

    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
            transition: all 0.15s ease;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .sidebar-toggle {
            display: none;
        }

        .welcome-message {
            padding: 1.5rem;
        }

        .stats-card {
            padding: 1.5rem;
        }

        .dashboard-card {
            margin-bottom: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 1rem;
        }

        .welcome-message {
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .welcome-message h2 {
            font-size: 1.5rem;
        }

        .stats-number {
            font-size: 2.5rem;
        }

        .stats-card {
            padding: 1.25rem;
            margin-bottom: 1rem;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        .btn-dashboard {
            padding: 0.75rem 1.5rem;
            font-size: 0.8rem;
        }

        .dashboard-card {
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 0.75rem;
        }

        .welcome-message {
            padding: 1rem;
            border-radius: 15px;
        }

        .welcome-message h2 {
            font-size: 1.25rem;
        }

        .stats-number {
            font-size: 2rem;
        }

        .stats-label {
            font-size: 0.8rem;
        }

        .stats-card {
            padding: 1rem;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .btn-dashboard {
            padding: 0.625rem 1.25rem;
            font-size: 0.75rem;
        }

        .dashboard-card .card-body {
            padding: 1.25rem;
        }

        .navbar-brand {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .welcome-message .d-flex {
            flex-direction: column;
            text-align: center;
        }

        .welcome-message .text-end {
            text-align: center;
            margin-top: 1rem;
        }

        .stats-card {
            margin-bottom: 0.75rem;
        }
    }

    /* Accessibility Improvements */
    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .sidebar {
            background: #000;
            color: #fff;
        }

        .dashboard-card,
        .stats-card {
            border: 2px solid #000;
        }
    }

    /* Mobile Sidebar Specific Styles */
    #mobileSidebar .offcanvas-body {
        background: linear-gradient(180deg, #343a40 0%, #495057 100%) !important;
        color: white !important;
        padding: 0 !important;
    }

    #mobileSidebar .nav {
        padding: 1rem 0;
    }

    #mobileSidebar .nav-item {
        margin: 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    #mobileSidebar .nav-item:last-child {
        border-bottom: none;
    }

    #mobileSidebar .nav-link {
        color: rgba(255, 255, 255, 0.9) !important;
        text-decoration: none !important;
        padding: 1rem 1.5rem !important;
        font-weight: 500 !important;
        font-size: 1rem !important;
        display: flex !important;
        align-items: center !important;
        transition: all 0.3s ease !important;
        border-radius: 0 !important;
        margin: 0 !important;
        position: relative !important;
        overflow: hidden !important;
    }

    #mobileSidebar .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: var(--primary-gradient);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    #mobileSidebar .nav-link:hover {
        color: white !important;
        background: rgba(255, 255, 255, 0.1) !important;
        transform: translateX(8px) !important;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1) !important;
    }

    #mobileSidebar .nav-link:hover::before {
        transform: scaleY(1);
    }

    #mobileSidebar .nav-link.active {
        background: var(--primary-gradient) !important;
        color: white !important;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3) !important;
    }

    #mobileSidebar .nav-link.active::before {
        transform: scaleY(1);
        background: white;
    }

    #mobileSidebar .nav-link i {
        width: 20px !important;
        margin-right: 12px !important;
        font-size: 1.1rem !important;
        opacity: 0.9 !important;
        transition: all 0.3s ease !important;
    }

    #mobileSidebar .nav-link:hover i {
        opacity: 1 !important;
        transform: scale(1.1) !important;
    }

    #mobileSidebar .nav-link span {
        flex: 1 !important;
        font-weight: 500 !important;
    }

    #mobileSidebar .offcanvas-title {
        color: white !important;
        font-weight: 600 !important;
        font-size: 1.2rem !important;
    }

    #mobileSidebar .offcanvas-header {
        background: linear-gradient(180deg, #343a40 0%, #495057 100%) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        padding: 1rem 1.5rem !important;
    }

    #mobileSidebar .btn-close-white {
        filter: brightness(0) invert(1) !important;
    }

    /* Print styles */
    @media print {

        .sidebar,
        .sidebar-toggle,
        .btn-dashboard {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }
    }
    </style>
</head>

<body>
    <!-<!-- MOBILE NAV -->
        <nav class="navbar navbar-dark bg-primary fixed-top d-lg-none">
            <div class="container-fluid">
                <a class="navbar-brand">
                    <i class="fas fa-building me-2"></i>Bill Manager
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>


        <!-- MOBILE OFFCANVAS MENU -->
        <div class="offcanvas offcanvas-start text-bg-dark" id="mobileMenu">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title">
                    <i class="fas fa-building me-2"></i>Bill Management
                </h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">

                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link text-white active" href="home.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="attendance.php">
                            <i class="fas fa-calendar-check me-2"></i> SHOW Attendance
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="mark_atten.php">
                            <i class="fas fa-user-check me-2"></i> MARK Attendance
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="salary.php">
                            <i class="fas fa-money-bill me-2"></i> Salary
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="add_employee.php">
                            <i class="fas fa-user-plus me-2"></i> Add Employee
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="employees.php">
                            <i class="fas fa-users me-2"></i> Employees
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>

                </ul>

            </div>
        </div>


        <div class="container-fluid">
            <div class="row">
                <!-- Desktop Sidebar -->
                <nav class="col-lg-2 d-none d-lg-block sidebar">
                    <div class="sidebar-sticky">
                        <h5 class="pt-3 pb-3 mb-3"> <i class="fas fa-building me-2"></i>Bill Management </h5>
                        <ul class="nav flex-column">
                            <li class="nav-item"> <a class="nav-link active" href="home.php"> <i
                                        class="fas fa-tachometer-alt me-2"></i>Dashboard </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="attendance.php"> <i
                                        class="fas fa-calendar-check me-2"></i>SHOW Attendance </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="mark_atten.php"> <i
                                        class="fas fa-user-check me-2"></i>MARK Attendance </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="salary.php"> <i
                                        class="fas fa-money-bill-wave me-2"></i>Salary </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="add_employee.php"> <i
                                        class="fas fa-user-plus me-2"></i>Add Employee </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="employees.php"> <i
                                        class="fas fa-users me-2"></i>Employees </a> </li>
                            <li class="nav-item"> <a class="nav-link" href="logout.php"> <i
                                        class="fas fa-sign-out-alt me-2"></i>Logout </a> </li>
                        </ul>
                    </div>
                </nav> <!-- Main content -->
                <main class="col-lg-10 px-4 main-content mt-5 pt-3">
                    <div class="welcome-message">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1"> <i class="fas fa-tachometer-alt me-2"></i>Welcome back,
                                    <?php echo htmlspecialchars($_SESSION['username']); ?>! </h2>
                                <p class="mb-0 opacity-75">Here's what's happening with your system today.</p>
                            </div>
                            <div class="text-end">
                                <div class="h4 mb-0"><?php echo date('F j, Y'); ?></div> <small
                                    class="opacity-75"><?php echo date('l'); ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="row"> <?php if ($_SESSION['role'] === 'admin'): ?> <div class="col-md-6 mb-4">
                            <div class="card dashboard-card h-100">
                                <div class="card-body text-center">
                                    <div class="card-icon card-icon-primary"> <i class="fas fa-users"></i> </div>
                                    <h5 class="card-title">Employee Management</h5>
                                    <p class="card-text">Manage employee records, add, edit, and delete employees.</p>
                                    <a href="employees.php" class="btn btn-primary btn-dashboard">Manage Employees</a>
                                </div>
                            </div>
                        </div> <?php endif; ?> <div
                            class="col-md-<?php echo $_SESSION['role'] === 'admin' ? '6' : '12'; ?> mb-4">
                            <div class="card dashboard-card h-100">
                                <div class="card-body text-center">
                                    <div class="card-icon card-icon-danger"> <i class="fas fa-sign-out-alt"></i> </div>
                                    <h5 class="card-title">Account</h5>
                                    <p class="card-text">Securely logout from your account.</p> <a href="logout.php"
                                        class="btn btn-outline-danger btn-dashboard">Logout</a>
                                </div>
                            </div>
                        </div>
                    </div> <!-- Quick Stats -->
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="stats-card stats-primary">
                                <div class="stats-number">
                                    <?php try { $stmt = $pdo->query("SELECT COUNT(*) as count FROM employees"); $result = $stmt->fetch(PDO::FETCH_ASSOC); echo $result['count']; } catch (PDOException $e) { echo '0'; } ?>
                                </div>
                                <div class="stats-label"> <i class="fas fa-users me-1"></i>Total Employees </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="stats-card stats-success">
                                <div class="stats-number">
                                    <?php try { $stmt = $pdo->query("SELECT COUNT(*) as count FROM employees WHERE status = 'active'"); $result = $stmt->fetch(PDO::FETCH_ASSOC); echo $result['count']; } catch (PDOException $e) { echo '0'; } ?>
                                </div>
                                <div class="stats-label"> <i class="fas fa-user-check me-1"></i>Active Employees </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="stats-card stats-info">
                                <div class="stats-number">
                                    <?php try { $stmt = $pdo->query("SELECT COUNT(*) as count FROM users"); $result = $stmt->fetch(PDO::FETCH_ASSOC); echo $result['count']; } catch (PDOException $e) { echo '0'; } ?>
                                </div>
                                <div class="stats-label"> <i class="fas fa-user-shield me-1"></i>Total Users </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>

</html>