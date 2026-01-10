<?php
require_once 'auth.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: pages/login.php");
    exit();
}

$csrf_token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Employee Management - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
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
        box-shadow: var(--card-shadow);
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        animation: slideInFromTop 0.8s ease-out;
    }

    .page-header::before {
        content: none;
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

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-label i {
        color: #667eea;
        margin-right: 0.5rem;
        font-size: 1rem;
    }

    /* Enhanced Buttons */
    .btn-save {
        background: var(--success-gradient);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        transition: var(--transition-normal);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        color: white;
    }

    .btn-save::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-save:hover::before {
        left: 100%;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        transition: var(--transition-normal);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.2);
        color: white;
    }

    .btn-secondary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-secondary:hover::before {
        left: 100%;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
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

        .btn-action {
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

        .form-label {
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }

        .btn-save,
        .btn-secondary {
            padding: 0.75rem 1.5rem;
            font-size: 0.8rem;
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

        .btn-action {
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

        .form-label {
            font-size: 0.75rem;
        }

        .btn-save,
        .btn-secondary {
            padding: 0.625rem 1.25rem;
            font-size: 0.75rem;

        }

        .navbar-brand {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .page-header .d-flex {
            margin-top: 50px;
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

    table.table {
        min-width: 900px;
        /* you can increase if needed */
    }

    #employeesTable {
        min-width: 1100px;
    }

    #employeesTable td,
    #employeesTable th {
        white-space: nowrap;
    }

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
                            <a class="nav-link active" href="employees.php">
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
                            <h1 class="h2 mb-1">Employee Management</h1>
                            <p class="text-muted mb-0">Manage your organization's employee records</p>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table id="employeesTable" class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="fas fa-id-badge me-2"></i>Emp Code</th>
                                    <th><i class="fas fa-user me-2"></i>Name</th>
                                    <th><i class="fas fa-envelope me-2"></i>Email</th>
                                    <th><i class="fas fa-phone me-2"></i>Phone</th>
                                    <th><i class="fas fa-building me-2"></i>Department</th>
                                    <th><i class="fas fa-clock me-2"></i>Salary per Hour</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Employee Modal -->
    <div class="modal fade" id="employeeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="employeeForm">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <input type="hidden" name="id" id="employeeId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="emp_code" class="form-label">
                                    <i class="fas fa-id-badge me-2"></i>Employee Code *
                                </label>
                                <input type="text" class="form-control" id="emp_code" name="emp_code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Name *
                                </label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone me-2"></i>Phone *
                                </label>
                                <input type="text" class="form-control" id="phone" name="phone" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="department" class="form-label">
                                    <i class="fas fa-building me-2"></i>Department
                                </label>
                                <input type="text" class="form-control" id="department" name="department">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="hire_date" class="form-label">
                                    <i class="fas fa-calendar me-2"></i>Hire Date
                                </label>
                                <input type="date" class="form-control" id="hire_date" name="hire_date">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hourly_rate" class="form-label">
                                    <i class="fas fa-rupee-sign me-2"></i>Salary per Hour *
                                </label>
                                <input type="number" step="0.01" class="form-control" id="hourly_rate"
                                    name="hourly_rate" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
    let employeesTable;

    $(document).ready(function() {
        employeesTable = $('#employeesTable').DataTable({
            ajax: {
                url: 'api/api_employees.php',
                type: 'GET',
                dataSrc: '', // API returns raw array
                error: function(xhr, error, thrown) {
                    console.log('DataTable AJAX error:', xhr.responseText, error,
                        thrown);
                    alert('Error loading data: ' + xhr.responseText);
                }
            },
            columns: [{
                    data: 'emp_code'
                },
                {
                    data: 'name'
                },
                {
                    data: 'email'
                },
                {
                    data: 'phone'
                },
                {
                    data: 'department'
                },
                {
                    data: 'hourly_rate',
                    render: function(data) {
                        return '₹' + parseFloat(data).toLocaleString('en-IN', {
                            minimumFractionDigits: 2
                        });
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        return `
                            <button class="btn btn-sm btn-warning btn-action me-1" onclick="editEmployee(${data.id})">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn btn-sm btn-danger btn-action" onclick="deleteEmployee(${data.id})">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        `;
                    }
                }
            ]
        });
    });

    function openAddModal() {
        $('#modalTitle').text('Add Employee');
        $('#employeeForm')[0].reset();
        $('#employeeId').val('');
        $('#submitBtn').text('Save Employee');
        // show modal
        var myModal = new bootstrap.Modal(document.getElementById('employeeModal'));
        myModal.show();
    }

    function editEmployee(id) {
        $.get('api/api_employees.php?id=' + encodeURIComponent(id), function(data) {
            let employee = Array.isArray(data) ? data[0] : data;
            if (!employee) {
                alert('Employee not found');
                return;
            }
            $('#modalTitle').text('Edit Employee');
            $('#employeeId').val(employee.id);
            $('#emp_code').val(employee.emp_code);
            $('#name').val(employee.name);
            $('#email').val(employee.email);
            $('#phone').val(employee.phone);
            $('#department').val(employee.department);
            $('#hire_date').val(employee.hire_date);
            $('#hourly_rate').val(employee.hourly_rate);
            $('#submitBtn').text('Update Employee');
            var myModal = new bootstrap.Modal(document.getElementById('employeeModal'));
            myModal.show();
        }, 'json').fail(function(xhr) {
            alert('Error fetching employee: ' + xhr.responseText);
        });
    }

    function deleteEmployee(id) {
        if (!confirm('Are you sure you want to delete this employee?')) return;

        $.ajax({
            url: 'api/api_employees.php?id=' + encodeURIComponent(id),
            type: 'POST',
            data: {
                _method: 'DELETE',
                csrf_token: '<?php echo $csrf_token; ?>'
            },
            success: function(response) {
                employeesTable.ajax.reload();
                alert('Employee deleted successfully');
            },
            error: function(xhr) {
                let msg = 'Unknown error';
                try {
                    msg = (xhr.responseJSON && xhr.responseJSON.error) || xhr.responseText;
                } catch (e) {}
                alert('Error deleting employee: ' + msg);
            }
        });
    }

    $('#employeeForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = $('#employeeId').val();
        const submitBtn = $('#submitBtn');

        // Disable submit button and show loading state
        submitBtn.prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

        if (id) {
            // Update existing employee
            formData.append('_method', 'PUT');
            formData.append('csrf_token', '<?php echo $csrf_token; ?>');
            $.ajax({
                url: 'api/api_employees.php?id=' + encodeURIComponent(id),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    submitBtn.prop('disabled', false).text('Update Employee');
                    if (response.success) {
                        $('#employeeModal').modal('hide');
                        employeesTable.ajax.reload(null,
                            false); // Reload without resetting pagination
                        // Reset form after successful update
                        $('#employeeForm')[0].reset();
                        $('#employeeId').val('');
                        // Show success message briefly
                        showSuccessMessage(response.message || 'Employee updated successfully');
                    } else {
                        showErrorMessage('Error: ' + (response.error || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).text('Update Employee');
                    let msg = 'Unknown error';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        msg = response.error || xhr.responseText;
                    } catch (e) {
                        msg = xhr.responseText;
                    }
                    showErrorMessage('Error updating employee: ' + msg);
                }
            });
        } else {
            // Create new employee
            formData.append('csrf_token', '<?php echo $csrf_token; ?>');
            $.ajax({
                url: 'api/api_employees.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    submitBtn.prop('disabled', false).text('Save Employee');
                    if (response.success) {
                        $('#employeeModal').modal('hide');
                        // Reload table after modal is hidden
                        setTimeout(function() {
                            employeesTable.ajax.reload(null,
                                false); // Reload without resetting pagination
                        }, 300);
                        // Reset form after successful creation
                        $('#employeeForm')[0].reset();
                        $('#employeeId').val('');
                        // Show success message briefly
                        showSuccessMessage(response.message || 'Employee added successfully');
                    } else {
                        showErrorMessage('Error: ' + (response.error || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).text('Save Employee');
                    let msg = 'Unknown error';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        msg = response.error || xhr.responseText;
                    } catch (e) {
                        msg = xhr.responseText;
                    }
                    showErrorMessage('Error adding employee: ' + msg);
                }
            });
        }
    });

    // Success message function
    function showSuccessMessage(message) {
        // Create and show a temporary success message
        const alertDiv = $(
                '<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">'
            )
            .html('<i class="fas fa-check-circle me-2"></i>' + message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>');
        $('body').append(alertDiv);
        setTimeout(function() {
            alertDiv.alert('close');
        }, 3000);
    }

    // Error message function
    function showErrorMessage(message) {
        // Create and show a temporary error message
        const alertDiv = $(
                '<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">'
            )
            .html('<i class="fas fa-exclamation-triangle me-2"></i>' + message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>');
        $('body').append(alertDiv);
        setTimeout(function() {
            alertDiv.alert('close');
        }, 5000);
    }
    </script>
</body>

</html>