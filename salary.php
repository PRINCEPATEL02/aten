<?php
require_once 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Management - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        --danger-gradient: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        --warning-gradient: linear-gradient(135deg, #fd7e14 0%, #e8680d 100%);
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

    /* Enhanced Page Header */
    .page-header {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        animation: slideInFromTop 0.8s ease-out;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.05), transparent);
        animation: shimmer 3s infinite;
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

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .btn-custom {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* Enhanced Table Container */
    .table-container {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out;
        animation-fill-mode: both;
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

    .table-container::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.03) 0%, transparent 70%);
        animation: rotate 20s infinite linear;
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    /* Enhanced DataTable Styles */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        color: #6c757d;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 0.5rem 1rem;
        transition: var(--transition-normal);
        font-size: 0.9rem;
        background: #fff;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
        background: #fff;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.375rem 0.75rem;
        transition: var(--transition-normal);
        background: #fff;
    }

    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    /* Enhanced Table */
    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.8rem;
        padding: 1rem 0.75rem;
        position: relative;
    }

    .table thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .table thead th:hover::after {
        transform: scaleX(1);
    }

    .table tbody tr {
        transition: var(--transition-fast);
        border-bottom: 1px solid #f1f3f4;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .table tbody td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #495057;
    }

    /* Enhanced Action Buttons */
    .btn-action {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        transition: var(--transition-normal);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
        border: none;
        margin: 0.125rem;
    }

    .btn-action::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-action:hover::before {
        left: 100%;
    }

    .btn-warning {
        background: var(--warning-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(253, 126, 20, 0.2);
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #e8680d 0%, #d4550a 100%);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 25px rgba(253, 126, 20, 0.4);
    }

    .btn-danger {
        background: var(--danger-gradient);
        color: white;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #e83e8c 0%, #d63384 100%);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
    }

    /* Status Badges */
    .status-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .status-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .status-badge:hover::before {
        left: 100%;
    }

    .status-active {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        box-shadow: 0 2px 8px rgba(21, 87, 36, 0.2);
    }

    .status-inactive {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        box-shadow: 0 2px 8px rgba(114, 28, 36, 0.2);
    }

    .salary-amount {
        font-weight: bold;
        color: #28a745;
    }

    .hours-badge {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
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
    }

    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .page-header {
            padding: 1.5rem;
        }

        .table-container {
            padding: 1.5rem;
        }

        .modal-dialog {
            margin: 1rem;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 1rem;
        }

        .page-header {
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
        }

        .table-container {
            padding: 1rem;
            border-radius: 15px;
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead th {
            font-size: 0.75rem;
            padding: 0.75rem 0.5rem;
        }

        .table tbody td {
            font-size: 0.8rem;
            padding: 0.75rem 0.5rem;
        }

        .btn-custom {
            padding: 0.375rem 0.5rem;
            font-size: 0.7rem;
            margin: 0.0625rem;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 0.75rem;
        }

        .page-header {
            padding: 1rem;
            border: none;
            box-shadow: none;
            background: transparent;
            margin-top: 50px;
        }

        .page-header::before {
            content: none;
        }

        .table-container {
            box-shadow: none;
            border-radius: 0;
            border: none;
        }

        .table,
        .table th,
        .table td {
            border: none;
        }

        .table tbody tr {
            border-bottom: none;
        }

        .page-header h1 {
            font-size: 1.25rem;
        }

        .table-container {
            padding: 0.75rem;
        }

        .table thead th {
            font-size: 0.7rem;
            padding: 0.5rem 0.25rem;
        }

        .table tbody td {
            font-size: 0.75rem;
            padding: 0.5rem 0.25rem;
        }

        .btn-custom {
            padding: 0.25rem 0.375rem;
            font-size: 0.65rem;
        }

        .navbar-brand {
            font-size: 1.1rem;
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

        .table-container,
        .page-header,
        .modal-content {
            border: 2px solid #000;
        }

        .form-control {
            border: 2px solid #000;
        }

        .table thead th {
            border-bottom: 3px solid #000;
        }
    }

    /* Focus states for accessibility */
    .form-control:focus,
    .btn:focus,
    .dataTables_wrapper .dataTables_filter input:focus {
        outline: 2px solid #667eea;
        outline-offset: 2px;
    }

    /* Print styles */
    @media print {

        .sidebar,
        .navbar,
        .btn,
        .modal {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        .table-container {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        .table {
            border-collapse: collapse;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
        }
    }

    .page-header h1,
    .page-header p {
        white-space: nowrap !important;
    }

    .page-header .d-flex {
        flex-wrap: nowrap !important;
    }

    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    #salaryTable {
        min-width: 1100px;
    }

    #salaryTable td,
    #salaryTable th {
        white-space: nowrap;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
    }

    /* ⭐ Make header text stay on 1 line */
    .page-header h1,
    .page-header p {
        white-space: nowrap !important;
    }

    .page-header .d-flex {
        flex-wrap: nowrap !important;
    }

    /* ⭐ Enable horizontal scrolling on small screens */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    /* ⭐ Force wider table so columns stretch horizontally */
    #salaryTable {
        min-width: 1200px;
        /* increase to 1400/1600 if needed */
    }

    /* ⭐ Prevent text from wrapping in table cells */
    #salaryTable th,
    #salaryTable td {
        white-space: nowrap !important;
    }

    /* ⭐ Optional: smooth scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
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
                        <h5 class="pt-3 pb-3 mb-3">
                            <i class="fas fa-building me-2"></i>Bill Management
                        </h5>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="home.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="attendance.php">
                                    <i class="fas fa-calendar-check me-2"></i>SHOW Attendance
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="mark_atten.php">
                                    <i class="fas fa-user-check me-2"></i>MARK Attendance
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="salary.php">
                                    <i class="fas fa-money-bill-wave me-2"></i>Salary
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="add_employee.php">
                                    <i class="fas fa-user-plus me-2"></i>Add Employee
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="employees.php">
                                    <i class="fas fa-users me-2"></i>Employees
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>

                <!-- Main content -->
                <main class="col-lg-10 px-4 main-content <?php echo isset($_SESSION['mobile']) ? 'mt-5 pt-3' : ''; ?>">
                    <div class="page-header">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                            <div class="mb-3 mb-lg-0">
                                <h1 class="h2 mb-1">
                                    <i class="fas fa-money-bill-wave me-2 text-success"></i>Salary Management
                                </h1>
                                <p class="text-muted mb-0">View and manage employee salary records</p>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <select class="form-select" id="monthFilter" style="width: auto;">
                                    <?php
                                $current_year = date('Y');
                                $current_month = date('m');
                                $current_month_year = date('Y-m');
                                for ($i = 0; $i < 12; $i++) {
                                    $month_num = $current_month - $i;
                                    $year = $current_year;
                                    if ($month_num <= 0) {
                                        $month_num += 12;
                                        $year--;
                                    }
                                    $month_name = date('F', mktime(0, 0, 0, $month_num, 1, $year));
                                    $value = sprintf('%04d-%02d', $year, $month_num);
                                    $selected = ($i == 0) ? ' selected' : '';
                                    echo "<option value=\"$value\"$selected>$month_name $year</option>\n";
                                }
                                ?>
                                </select>
                                <button class="btn btn-warning btn-custom" id="recalculateSalaries">
                                    <i class="fas fa-calculator me-2"></i>Recalculate Salaries
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-container">
                        <div class="table-responsive">
                            <table id="salaryTable" class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-id-badge me-2"></i>Employee ID</th>
                                        <th><i class="fas fa-hashtag me-2"></i>Employee Code</th>
                                        <th><i class="fas fa-user me-2"></i>Employee Name</th>
                                        <th><i class="fas fa-calendar me-2"></i>Month/Year</th>
                                        <th><i class="fas fa-clock me-2"></i>Total Hours</th>
                                        <th><i class="fas fa-dollar-sign me-2"></i>Salary Amount</th>
                                        <th><i class="fas fa-calendar-check me-2"></i>Created Date</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

        <script>
        $(document).ready(function() {
            // Get the initially selected month
            const initialMonth = $('#monthFilter').val();

            let salaryTable = $('#salaryTable').DataTable({
                ajax: {
                    url: 'api/get_salaries.php' + (initialMonth ? '?month=' + initialMonth : ''),
                    type: 'GET',
                    dataSrc: 'data',
                    error: function(xhr, error, thrown) {
                        console.log('DataTable AJAX error:', xhr.responseText, error, thrown);
                        alert('Error loading salary data: ' + xhr.responseText);
                    }
                },
                columns: [{
                        data: 'emp_id',
                        render: function(data) {
                            return `<code>${data}</code>`;
                        }
                    },
                    {
                        data: 'emp_code',
                        render: function(data) {
                            return `<span class="badge bg-secondary">${data}</span>`;
                        }
                    },
                    {
                        data: 'name',
                        render: function(data) {
                            return `<strong>${data}</strong>`;
                        }
                    },
                    {
                        data: 'month_year',
                        render: function(data) {
                            const [year, month] = data.split('-');
                            const monthNames = ['January', 'February', 'March', 'April', 'May',
                                'June',
                                'July', 'August', 'September', 'October', 'November',
                                'December'
                            ];
                            return `${monthNames[parseInt(month) - 1]} ${year}`;
                        }
                    },
                    {
                        data: 'total_hours',
                        render: function(data) {
                            return `<span class="hours-badge">${parseFloat(data).toFixed(1)} hrs</span>`;
                        }
                    },
                    {
                        data: 'salary',
                        render: function(data) {
                            return `<span class="salary-amount">₹${parseFloat(data).toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>`;
                        }
                    },
                    {
                        data: 'created_at',
                        render: function(data) {
                            return new Date(data).toLocaleDateString('en-IN', {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric'
                            });
                        }
                    }
                ],
                order: [
                    [1, 'desc'],
                    [0, 'asc']
                ], // Sort by month/year desc, then name asc
                pageLength: 25,
                language: {
                    emptyTable: "No salary records found"
                }
            });

            // Month filter functionality
            $('#monthFilter').change(function() {
                const selectedMonth = $(this).val();
                salaryTable.ajax.url('api/get_salaries.php' + (selectedMonth ? '?month=' +
                    selectedMonth :
                    '')).load();
            });

            // Recalculate salaries functionality
            $('#recalculateSalaries').click(function() {
                const selectedMonth = $('#monthFilter').val();

                if (!selectedMonth) {
                    alert('Please select a month to recalculate salaries for.');
                    return;
                }

                if (!confirm(
                        `Are you sure you want to recalculate salaries for ${selectedMonth}? This will update all salary records for this month based on current attendance data.`
                    )) {
                    return;
                }

                // Show loading state
                const btn = $(this);
                const originalText = btn.html();
                btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Recalculating...').prop('disabled',
                    true);

                // Make API call to recalculate salaries
                $.ajax({
                    url: 'api/update_salary.php',
                    type: 'POST',
                    data: {
                        csrf_token: '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>',
                        month_year: selectedMonth
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(
                                `Salaries recalculated successfully! Updated ${response.updated_count || 1} record(s).`
                            );
                            salaryTable.ajax.reload();
                        } else {
                            alert('Error recalculating salaries: ' + (response.error ||
                                'Unknown error'));
                        }
                    },
                    error: function(xhr) {
                        alert('Error recalculating salaries. Please try again.');
                        console.error('Recalculate Error:', xhr.responseText);
                    },
                    complete: function() {
                        // Reset button state
                        btn.html(originalText).prop('disabled', false);
                    }
                });
            });
        });
        </script>
</body>

</html>