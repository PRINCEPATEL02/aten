<?php
require_once 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables@1.10.18/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

    .dashboard-card:nth-child(4) {
        animation-delay: 0.4s;
    }

    .dashboard-card:nth-child(5) {
        animation-delay: 0.5s;
    }

    .dashboard-card:nth-child(6) {
        animation-delay: 0.6s;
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

    .card-icon-success {
        background: var(--success-gradient);
        color: white;
    }

    .card-icon-info {
        background: var(--info-gradient);
        color: white;
    }

    .card-icon-warning {
        background: var(--warning-gradient);
        color: black;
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
    .btn-custom {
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

    .btn-custom::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-custom:hover::before {
        left: 100%;
    }

    .btn-custom:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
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

    .status-present {
        background: var(--success-gradient);
        color: white;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
    }

    .status-absent {
        background: var(--danger-gradient);
        color: white;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }

    .status-late {
        background: var(--warning-gradient);
        color: black;
        box-shadow: 0 2px 8px rgba(253, 126, 20, 0.2);
    }

    /* Enhanced Modal */
    .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        animation: modalSlideIn 0.5s ease-out;
        overflow: hidden;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-header {
        background: var(--primary-gradient);
        color: white;
        border-radius: 20px 20px 0 0;
        border-bottom: none;
        padding: 2rem;
        position: relative;
    }

    .modal-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 15s infinite linear;
    }

    .modal-title {
        font-weight: 600;
        font-size: 1.25rem;
        position: relative;
        z-index: 1;
    }

    .modal-body {
        padding: 2rem;
        background: #fff;
    }

    .modal-footer {
        padding: 1.5rem 2rem;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 20px 20px;
    }

    /* Enhanced Form Controls */
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 0.875rem 1rem;
        transition: var(--transition-normal);
        font-size: 0.95rem;
        background: #fff;
        position: relative;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
        background: #fff;
    }

    .form-control:hover {
        border-color: #667eea;
    }

    .form-floating>label {
        padding: 1rem;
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

    /* Loading States */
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

    /* Alert Animations */
    .alert {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        animation: slideInFromRight 0.5s ease-out;
    }

    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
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

        .modal-header {
            padding: 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
        }

        .form-control {
            padding: 0.75rem;
            font-size: 0.9rem;
        }

        .form-floating>label {
            padding: 1rem;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 0.75rem;
        }

        .page-header {
            padding: 1rem;
            border-radius: 12px;
            padding-top: 65px;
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

        .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100vw - 1rem);
        }

        .modal-header {
            padding: 1.25rem;
        }

        .modal-body {
            padding: 1.25rem;
        }

        .modal-footer {
            padding: 0.75rem 1.25rem;
            flex-direction: column;
        }

        .modal-footer .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.625rem;
            font-size: 0.85rem;
        }

        .form-floating>label {
            padding: 0.875rem;
        }

        .navbar-brand {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .page-header .d-flex {
            flex-direction: column;
            text-align: center;
        }

        .page-header .text-muted {
            font-size: 0.9rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            text-align: center;
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_info {
            text-align: center;
            margin-top: 1rem;
        }

        .dataTables_wrapper .dataTables_paginate {
            text-align: center;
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
    </style>
</head>

<body>
    <!-- MOBILE NAV -->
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
                            <a class="nav-link active" href="attendance.php">
                                <i class="fas fa-calendar-check me-2"></i>SHOW Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="mark_atten.php">
                                <i class="fas fa-user-check me-2"></i>MARK Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="salary.php">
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
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h2 mb-1">
                                <i class="fas fa-calendar-check me-2 text-success"></i>Attendance Records
                            </h1>
                            <p class="text-muted mb-0">Track and manage employee attendance records</p>
                        </div>
                    </div>
                </div>

                <!-- Month/Year Selector -->
                <div class="month-selector mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <label for="monthSelect" class="form-label me-3 mb-0 fw-bold">
                                <i class="fas fa-calendar-alt me-2"></i>Select Month:
                            </label>
                            <select class="form-select" id="monthSelect" style="width: auto;">
                                <?php
                                            $current_year = date('Y');
                                            $current_month = date('m');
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
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success btn-custom" id="exportExcel">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Attendance Excel-like Table -->
                <div class="table-container">
                    <div class="table-responsive"
                        style="max-height: 70vh; overflow-y: auto; overflow-x: auto; -webkit-overflow-scrolling: touch; touch-action: pan-x;">
                        <table id="attendanceExcelTable" class="table table-bordered">
                            <thead class="sticky-top">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle" style="min-width: 200px;">
                                        <i class="fas fa-users me-2"></i>Employee Name
                                    </th>
                                    <th colspan="31" class="text-center" id="monthHeader">
                                        <?php echo date('F Y'); ?> Attendance
                                    </th>
                                    <th rowspan="2" class="text-center align-middle text-success"
                                        style="min-width: 80px;">
                                        <i class="fas fa-clock me-1"></i>Total Hours
                                    </th>
                                </tr>
                                <tr id="dayHeaders">
                                    <!-- Days will be populated by JavaScript -->
                                </tr>
                            </thead>
                            <tbody id="attendanceBody">
                                <!-- Employee rows will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Table Slider -->
                <div class="table-slider mt-3">
                    <label for="tableScrollSlider" class="form-label fw-bold">
                        <i class="fas fa-arrows-alt-h me-2"></i>Scroll Table Horizontally:
                    </label>
                    <input type="range" class="form-range" id="tableScrollSlider" min="0" max="100" value="0" step="1">
                </div>

                <!-- Legend -->
                <div class="mt-3 p-3 bg-light rounded">
                    <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Legend:</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <span class="badge bg-success me-2">Hours</span>Hours Worked
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-secondary me-2">0</span>Holiday/Absent
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-light text-dark me-2">Blank</span>No Data
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables@1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables@1.10.18/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
    $(document).ready(function() {
        // Sample employee data - replace with actual API call
        const employees = [{
                id: 'EMP001',
                name: 'John Doe'
            },
            {
                id: 'EMP002',
                name: 'Jane Smith'
            },
            {
                id: 'EMP003',
                name: 'Bob Johnson'
            },
            {
                id: 'EMP004',
                name: 'Alice Brown'
            },
            {
                id: 'EMP005',
                name: 'Charlie Wilson'
            }
        ];

        // Sample attendance data - replace with actual API call
        const attendanceData = {
            '2024-12': {
                'EMP001': {
                    1: 'P',
                    2: 'P',
                    3: 'L',
                    4: 'P',
                    5: 'A',
                    6: 'P',
                    7: 'H',
                    8: 'P',
                    9: 'P',
                    10: 'P'
                },
                'EMP002': {
                    1: 'P',
                    2: 'P',
                    3: 'P',
                    4: 'A',
                    5: 'P',
                    6: 'P',
                    7: 'H',
                    8: 'L',
                    9: 'P',
                    10: 'P'
                },
                'EMP003': {
                    1: 'L',
                    2: 'P',
                    3: 'P',
                    4: 'P',
                    5: 'P',
                    6: 'A',
                    7: 'H',
                    8: 'P',
                    9: 'P',
                    10: 'P'
                },
                'EMP004': {
                    1: 'P',
                    2: 'A',
                    3: 'P',
                    4: 'P',
                    5: 'L',
                    6: 'P',
                    7: 'H',
                    8: 'P',
                    9: 'P',
                    10: 'P'
                },
                'EMP005': {
                    1: 'P',
                    2: 'P',
                    3: 'L',
                    4: 'P',
                    5: 'P',
                    6: 'P',
                    7: 'H',
                    8: 'A',
                    9: 'P',
                    10: 'P'
                }
            }
        };

        // Initialize with current month
        const currentDate = new Date();
        const currentMonth = currentDate.getFullYear() + '-' + String(currentDate.getMonth() +
            1).padStart(2,
            '0');
        $('#monthSelect').val(currentMonth);
        loadAttendanceTable(currentMonth);

        // Month selector change event
        $('#monthSelect').change(function() {
            const selectedMonth = $(this).val();
            loadAttendanceTable(selectedMonth);
        });

        function loadAttendanceTable(monthYear) {
            // Show loading state
            $('#attendanceBody').html(
                '<tr><td colspan="32" class="text-center py-4"><i class="fas fa-spinner fa-spin me-2"></i>Loading attendance data...</td></tr>'
            );

            // Fetch attendance data from API
            $.ajax({
                url: 'api/get_attendance.php',
                type: 'GET',
                data: {
                    month: monthYear
                },
                success: function(response) {
                    if (response.success) {
                        renderAttendanceTable(response.data, response.month_info);
                    } else {
                        $('#attendanceBody').html(
                            '<tr><td colspan="32" class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error loading data: ' +
                            (response.error || 'Unknown error') + '</td></tr>');
                    }
                },
                error: function(xhr) {
                    $('#attendanceBody').html(
                        '<tr><td colspan="32" class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error loading attendance data</td></tr>'
                    );
                    console.error('API Error:', xhr.responseText);
                }
            });
        }

        function renderAttendanceTable(attendanceData, monthInfo) {
            const {
                year,
                month,
                days_in_month,
                month_name
            } = monthInfo;
            const daysInMonth = days_in_month;

            // Get current date
            const currentDate = new Date();
            const currentYear = currentDate.getFullYear();
            const currentMonth = currentDate.getMonth() + 1;
            const currentDay = currentDate.getDate();

            // Check if the selected month is the current month
            const isCurrentMonth = (parseInt(year) === currentYear && parseInt(month) === currentMonth);

            // Update month header
            $('#monthHeader').html(`${month_name} ${year} Attendance`);

            // Generate day headers
            let dayHeaders = '';
            for (let day = 1; day <= daysInMonth; day++) {
                const dayName = new Date(year, month - 1, day).toLocaleString('default', {
                    weekday: 'short'
                });
                const isCurrentDay = isCurrentMonth && day === currentDay;
                const currentDayClass = isCurrentDay ? 'current-day' : '';
                dayHeaders += `<th class="text-center ${currentDayClass}" style="min-width: 40px; font-size: 0.8rem;">
                    <div>${day}</div>
                    <small class="text-muted">${dayName}</small>
                </th>`;
            }
            $('#dayHeaders').html(dayHeaders);

            // Generate employee rows
            let employeeRows = '';
            attendanceData.forEach(employee => {
                let row = `<tr>
                    <td class="fw-bold">
                        <i class="fas fa-user-circle me-2 text-primary"></i>${employee.name}
                        <br><small class="text-muted">${employee.emp_code}</small>
                    </td>`;

                const empAttendance = employee.attendance || {};

                for (let day = 1; day <= daysInMonth; day++) {
                    const dayName = new Date(year, month - 1, day).toLocaleString('default', {
                        weekday: 'short'
                    });
                    const isWeekend = dayName === 'Sat' || dayName === 'Sun';

                    let hours = empAttendance[day] || '';
                    let bgClass = '';
                    let textClass = 'text-dark';

                    if (hours > 0) {
                        bgClass = 'bg-success';
                        textClass = 'text-white';
                    } else if (hours === 0 || hours === '0') {
                        bgClass = 'bg-secondary';
                        textClass = 'text-white';
                    }

                    row +=
                        `<td class="text-center p-1 ${bgClass} ${textClass}" style="font-weight: bold;">${hours}</td>`;
                }

                // Add total column
                row += `<td class="text-center bg-success text-white fw-bold">
                    <div>${employee.total_hours}</div>
                    <small>Hours</small>
                </td>`;

                row += '</tr>';
                employeeRows += row;
            });

            $('#attendanceBody').html(employeeRows);
        }

        // Global function for showing attendance options
        window.showAttendanceOptions = function(employeeId, day, monthYear, event) {
            event.stopPropagation();

            // Remove any existing options
            $('.attendance-options').remove();

            const cell = $(event.target).closest('td');
            const rect = cell[0].getBoundingClientRect();
            const tableRect = $('#attendanceExcelTable')[0].getBoundingClientRect();

            // Create options container
            const optionsHtml = `
                <div class="attendance-options" style="
                    position: absolute;
                    top: ${rect.top - tableRect.top + rect.height + 5}px;
                    left: ${rect.left - tableRect.left}px;
                    background: white;
                    border: 1px solid #dee2e6;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    z-index: 1000;
                    padding: 8px;
                    display: flex;
                    gap: 4px;
                    align-items: center;
                ">
                    <input type="number" class="form-control form-control-sm" id="hoursInput" placeholder="Hours" min="0" max="24" step="0.5" style="width: 80px;">
                    <button class="btn btn-success btn-sm" onclick="setAttendance('${employeeId}', ${day}, '${monthYear}', document.getElementById('hoursInput').value, event)">
                        <i class="fas fa-save"></i> Save
                    </button>
                    <button class="btn btn-secondary btn-sm" onclick="setAttendance('${employeeId}', ${day}, '${monthYear}', '0', event)">
                        <i class="fas fa-times"></i> 0
                    </button>
                </div>
            `;

            // Add options to the table container
            $('.table-container').append(optionsHtml);

            // Close options when clicking outside
            $(document).one('click', function(e) {
                if (!$(e.target).closest('.attendance-options').length) {
                    $('.attendance-options').remove();
                }
            });
        };
        window.setAttendance = function(employeeId, day, monthYear, status, event) {
            event.stopPropagation();

            const currentCell = $(
                `td[data-employee="${employeeId}"][data-day="${day}"][data-month="${monthYear}"]`);

            // Show loading state
            const originalContent = currentCell.html();
            currentCell.html('<i class="fas fa-spinner fa-spin"></i>');

            // Make API call to save attendance
            $.ajax({
                url: 'api/save_attendance.php',
                type: 'POST',
                data: {
                    csrf_token: '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>',
                    attendance_data: JSON.stringify([{
                        emp_id: employeeId,
                        date: monthYear + '-' + String(day).padStart(2, '0'),
                        hours_worked: parseFloat(status) || 0,
                        coming_time: null,
                        going_time: null
                    }])
                },
                success: function(response) {
                    if (response.success) {
                        // Update cell appearance
                        currentCell.removeClass(
                            'bg-success bg-danger bg-warning bg-secondary text-white text-dark'
                        );
                        const hours = parseFloat(status);
                        if (hours > 0) {
                            currentCell.addClass('bg-success text-white');
                        } else if (hours === 0) {
                            currentCell.addClass('bg-secondary text-white');
                        }
                        currentCell.text(hours);

                        // Reload the table to update totals
                        loadAttendanceTable(monthYear);
                    } else {
                        currentCell.html(originalContent);
                        alert('Error saving attendance: ' + (response.error ||
                            'Unknown error'));
                    }
                },
                error: function(xhr) {
                    currentCell.html(originalContent);
                    alert('Error saving attendance. Please try again.');
                    console.error('Save Error:', xhr.responseText);
                }
            });

            // Remove options
            $('.attendance-options').remove();
        };

        function updateTotals(monthYear) {
            const [year, month] = monthYear.split('-');
            const daysInMonth = new Date(year, month, 0).getDate();

            employees.forEach(employee => {
                let presentCount = 0;
                for (let day = 1; day <= daysInMonth; day++) {
                    const status = attendanceData[monthYear]?. [employee.id]?. [day] || '';
                    if (status === 'P') presentCount++;
                }

                const attendancePercentage = ((presentCount / daysInMonth) * 100)
                    .toFixed(1);
                const totalCell = $(`
                        tr: contains("${employee.name}") td: last - child `);
                totalCell.html(
                    ` < div > $ {
                            presentCount
                        } < /div><small>${attendancePercentage}%</small > `
                );
            });
        }

        // Export to Excel functionality
        $('#exportExcel').click(function() {
            const selectedMonth = $('#monthSelect').val();
            const [year, month] = selectedMonth.split('-');
            const monthName = new Date(year, month - 1, 1).toLocaleString('default', {
                month: 'long'
            });

            // Get attendance data from the current table
            $.ajax({
                url: 'api/get_attendance.php',
                type: 'GET',
                data: {
                    month: selectedMonth,
                    export: true
                },
                success: function(response) {
                    if (response.success) {
                        generateExcelFile(response.data, response.month_info,
                            selectedMonth);
                    } else {
                        alert('Error loading data for export: ' + (response.error ||
                            'Unknown error'));
                    }
                },
                error: function(xhr) {
                    alert('Error loading export data');
                    console.error('Export Error:', xhr.responseText);
                }
            });
        });

        function generateExcelFile(attendanceData, monthInfo, selectedMonth) {
            const {
                year,
                month,
                days_in_month,
                month_name
            } = monthInfo;
            const daysInMonth = days_in_month;

            // Create Excel workbook
            const wb = XLSX.utils.book_new();

            // Create worksheet data
            const wsData = [];

            // Add title row
            wsData.push([`${month_name} ${year} Attendance`]);
            wsData.push([]); // Empty row

            // Add headers
            const headers = ['Employee Name', 'Employee Code'];
            for (let day = 1; day <= daysInMonth; day++) {
                const dayName = new Date(parseInt(year), parseInt(month) - 1, day).toLocaleString('default', {
                    weekday: 'short'
                });
                headers.push(`${day} ${dayName}`);
            }
            headers.push('Total Hours');
            wsData.push(headers);

            // Add data rows
            attendanceData.forEach(employee => {
                const row = [employee.name, employee.emp_code];

                const empAttendance = employee.attendance || {};

                for (let day = 1; day <= daysInMonth; day++) {
                    const hours = empAttendance[day] || '';
                    row.push(hours);
                }

                // Add total hours
                row.push(employee.total_hours);
                wsData.push(row);
            });

            // Create worksheet
            const ws = XLSX.utils.aoa_to_sheet(wsData);

            // Add styles for day columns (green for weekdays, red for weekends)
            for (let r = 2; r < wsData.length; r++) { // start from header row
                for (let day = 1; day <= daysInMonth; day++) {
                    const c = 1 + day; // column 2 for day 1, etc. (0: name, 1: code, 2+: days)
                    const dayName = new Date(parseInt(year), parseInt(month) - 1, day).toLocaleString(
                        'default', {
                            weekday: 'short'
                        });
                    const isThursday = dayName === 'Thu';
                    const bgColor = isThursday ? 'FF0000' : '00FF00'; // red for Thursday, green for other days
                    const fgColor = isThursday ? 'FFFFFF' : '000000'; // white text on red, black on green
                    const address = XLSX.utils.encode_cell({
                        r: r,
                        c: c
                    });
                    if (ws[address]) {
                        ws[address].s = {
                            fill: {
                                fgColor: {
                                    rgb: bgColor
                                }
                            },
                            font: {
                                color: {
                                    rgb: fgColor
                                }
                            }
                        };
                    }
                }
            }

            // Set column widths
            const colWidths = [{
                    wch: 20
                }, // Employee Name
                {
                    wch: 15
                }, // Employee Code
            ];
            for (let day = 1; day <= daysInMonth; day++) {
                colWidths.push({
                    wch: 8
                }); // Day columns
            }
            colWidths.push({
                wch: 12
            }); // Total Hours
            ws['!cols'] = colWidths;

            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, `${month_name} ${year}`);

            // Generate Excel file and download
            XLSX.writeFile(wb, `attendance_${selectedMonth}.xlsx`);
        }

        // Bulk update functionality
        $('#bulkUpdate').click(function() {
            const selectedMonth = $('#monthSelect').val();
            if (confirm(
                    `
                        This will mark all working days as Present
                        for $ {
                            selectedMonth
                        }.Continue ? `
                )) {
                const [year, month] = selectedMonth.split('-');
                const daysInMonth = new Date(year, month, 0).getDate();

                employees.forEach(employee => {
                    if (!attendanceData[selectedMonth]) {
                        attendanceData[selectedMonth] = {};
                    }
                    if (!attendanceData[selectedMonth][employee.id]) {
                        attendanceData[selectedMonth][employee.id] = {};
                    }

                    for (let day = 1; day <= daysInMonth; day++) {
                        const dayName = new Date(year, month - 1, day)
                            .toLocaleString(
                                'default', {
                                    weekday: 'short'
                                });
                        const isWeekend = dayName === 'Sat' || dayName === 'Sun';

                        if (!isWeekend) {
                            attendanceData[selectedMonth][employee.id][day] = 'P';
                        }
                    }
                });

                loadAttendanceTable(selectedMonth);
                alert('Bulk update completed!');
            }
        });

        // Save attendance (modal)
        $('#saveAttendance').click(function() {
            const form = $('#attendanceForm');
            const formData = new FormData(form[0]);

            // Basic validation
            if (!form[0].checkValidity()) {
                form[0].reportValidity();
                return;
            }

            // Show loading state
            const btn = $(this);
            const originalText = btn.html();
            btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...').prop(
                'disabled', true);

            // Simulate API call (replace with actual API endpoint)
            setTimeout(() => {
                // Reset form and close modal
                form[0].reset();
                $('#addAttendanceModal').modal('hide');
                btn.html(originalText).prop('disabled', false);

                // Show success message
                alert('Attendance record saved successfully!');

                // Reload table data
                const selectedMonth = $('#monthSelect').val();
                loadAttendanceTable(selectedMonth);
            }, 1000);
        });

        // Table slider functionality
        $('#tableScrollSlider').on('input', function() {
            const sliderValue = $(this).val();
            const tableContainer = $('.table-responsive');
            const maxScrollLeft = tableContainer[0].scrollWidth - tableContainer[0].clientWidth;
            const scrollLeft = (sliderValue / 100) * maxScrollLeft;
            tableContainer.scrollLeft(scrollLeft);
        });

        // Update slider when table is scrolled manually
        $('.table-responsive').on('scroll', function() {
            const tableContainer = $(this);
            const maxScrollLeft = tableContainer[0].scrollWidth - tableContainer[0].clientWidth;
            const currentScrollLeft = tableContainer.scrollLeft();
            const sliderValue = (currentScrollLeft / maxScrollLeft) * 100;
            $('#tableScrollSlider').val(sliderValue);
        });

        // Update slider max value when table data changes
        function updateSliderMax() {
            setTimeout(() => {
                const tableContainer = $('.table-responsive');
                const maxScrollLeft = tableContainer[0].scrollWidth - tableContainer[0].clientWidth;
                if (maxScrollLeft > 0) {
                    $('#tableScrollSlider').attr('max', 100);
                    $('#tableScrollSlider').prop('disabled', false);
                } else {
                    $('#tableScrollSlider').prop('disabled', true);
                }
            }, 100);
        }

        // Call updateSliderMax after loading table data
        const originalLoadAttendanceTable = loadAttendanceTable;
        loadAttendanceTable = function(monthYear) {
            originalLoadAttendanceTable(monthYear);
            updateSliderMax();
        };
    });
    </script>
</body>

</html>