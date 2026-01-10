<?php
require_once 'auth.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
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
    <title>Mark Attendance - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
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
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, transparent 70%);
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


    /* Ensure main content is always visible on mobile */
    @media (max-width: 992px) {
        .offcanvas-backdrop {
            display: none;
            /* Remove backdrop to keep main content visible */
        }

        .offcanvas.show {
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
        }

        /* Ensure page header and content are always visible */
        .page-header,
        .date-selector,
        .table-container,
        .text-center {

            position: relative;
            z-index: 1;
        }

        /* Prevent main content from being hidden */
        .main-content {
            pointer-events: auto;
            opacity: 1;
        }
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

    /* Mobile-Specific Enhancements */
    .date-selector {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .date-selector::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, transparent 70%);
        animation: shimmer 4s infinite;
    }

    .hours-input {
        text-align: center;
        font-weight: 600;
        font-size: 1.1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        transition: var(--transition-normal);
    }

    .hours-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: scale(1.05);
    }

    /* Mobile Table Enhancements */
    .attendance-options {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: center;
    }

    /* Save Button Enhancements */
    #saveAttendanceBtn {
        background: var(--success-gradient);
        border: none;
        border-radius: 15px;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        transition: var(--transition-normal);
        position: relative;
        overflow: hidden;
        min-height: 56px;
        width: 100%;
        max-width: 300px;
    }

    #saveAttendanceBtn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    #saveAttendanceBtn:hover::before {
        left: 100%;
    }

    #saveAttendanceBtn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
    }

    #saveAttendanceBtn:active {
        transform: translateY(-1px);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .sidebar {
            width: 250px;
        }

        .main-content {
            margin-left: 250px;
            padding-top: 45px;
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

        .date-selector {
            padding: 1.25rem;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 1rem;
        }

        .page-header {
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .page-header h1 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .page-header .text-muted {
            font-size: 0.95rem;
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

        .date-selector {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .date-selector .d-flex {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .date-selector label {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .date-selector input[type="date"] {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .hours-input {
            font-size: 1rem;
            padding: 0.75rem;
            min-width: 80px;
        }

        #saveAttendanceBtn {
            padding: 1.25rem 2rem;
            font-size: 1.2rem;
            max-width: 100%;
            margin: 0 auto;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 0.75rem;
        }

        .page-header {
            padding: 1rem;
            border-radius: 12px;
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

        .date-selector {
            padding: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .date-selector label {
            font-size: 1rem;
        }

        .hours-input {
            font-size: 0.95rem;
            padding: 0.625rem;
            min-width: 70px;
        }

        #saveAttendanceBtn {
            padding: 1rem 1.5rem;
            font-size: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .page-header .d-flex {
            flex-direction: column;
            text-align: center;
            margin-top: 60px;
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

        .date-selector {
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .date-selector label {
            font-size: 0.95rem;
        }

        .hours-input {
            font-size: 0.9rem;
            padding: 0.5rem;
            min-width: 60px;
        }

        #saveAttendanceBtn {
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
        }

        .table-responsive {
            font-size: 0.85rem;
        }

        .table tbody td {
            padding: 0.375rem 0.25rem;
        }
    }

    /* Extra Small Mobile */
    @media (max-width: 360px) {
        .main-content {
            padding: 0.5rem;
        }

        .page-header {
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .page-header h1 {
            font-size: 1.1rem;
        }

        .table-container {
            padding: 0.5rem;
        }

        .date-selector {
            padding: 0.625rem;
            margin-bottom: 0.875rem;
        }

        .date-selector label {
            font-size: 0.9rem;
        }

        .hours-input {
            font-size: 0.85rem;
            padding: 0.5rem;
            min-width: 50px;
        }

        #saveAttendanceBtn {
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }

        .navbar-brand {
            font-size: 1rem;
        }

        .offcanvas .nav-link {
            padding: 0.875rem 1rem;
            font-size: 0.9rem;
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
                            <a class="nav-link" href="attendance.php">
                                <i class="fas fa-calendar-check me-2"></i>SHOW Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="mark_atten.php">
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
                                <i class="fas fa-user-check me-2 text-danger"></i>Mark Attendance
                            </h1>
                            <p class="text-muted mb-0">Mark daily attendance for employees</p>
                        </div>
                    </div>
                </div>

                <!-- Date Selector -->
                <div class="date-selector mb-4">
                    <div class="d-flex align-items-center">
                        <label for="attendanceDate" class="form-label me-3 mb-0 fw-bold">
                            <i class="fas fa-calendar-alt me-2"></i>Select Date:
                        </label>
                        <input type="date" class="form-control" id="attendanceDate" value="<?php echo date('Y-m-d'); ?>"
                            style="width: auto;">
                    </div>
                </div>

                <!-- Attendance Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="attendanceTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-users me-2"></i>Employee Name</th>
                                    <th><i class="fas fa-clock me-2"></i>Hours Worked</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded by DataTable -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="text-center mt-4 mb-4">
                    <button type="button" class="btn btn-primary btn-lg" id="saveAttendanceBtn"
                        onclick="saveAttendance()">
                        <i class="fas fa-save me-2"></i>Save Attendance
                    </button>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
    let attendanceTable;

    $(document).ready(function() {
        // Initialize DataTable
        attendanceTable = $('#attendanceTable').DataTable({
            ajax: {
                url: 'api/api_employees.php',
                type: 'GET',
                dataSrc: '', // API returns raw array, not wrapped in 'data'
                error: function(xhr, error, thrown) {
                    console.error('DataTable AJAX error:', xhr.responseText, error, thrown);
                    alert('Error loading employee data: ' + xhr.responseText);
                }
            },
            columns: [{
                    data: 'name',
                    render: function(data, type, row) {
                        return `<i class="fas fa-user me-2"></i>${data}`;
                    }
                },
                {
                    data: null,
                    orderable: false,
                    render: function(data) {
                        // Hidden inputs for coming_time and going_time with default values
                        const defaultComingTime = '09:00'; // Default 9:00 AM
                        const defaultGoingTime = '18:00'; // Default 6:00 PM
                        return `<div class="attendance-options">
                            <input type="number" class="form-control form-control-sm hours-input" name="hours_${data.id}" placeholder="8.0" step="0.5" min="0" max="24" value="8">
                            <input type="hidden" name="coming_time_${data.id}" value="${defaultComingTime}">
                            <input type="hidden" name="going_time_${data.id}" value="${defaultGoingTime}">
                        </div>`;
                    }
                }
            ],
            initComplete: function() {
                // Load existing attendance for the selected date
                loadExistingAttendance();

                // Attach event listener for leave radio buttons
                $(document).on('change', '.attendance-leave', function() {
                    const empId = $(this).data('emp-id');
                    const timeInputs = $(`#time_inputs_${empId}`);

                    if ($(this).is(':checked')) {
                        timeInputs.addClass('show');
                    } else {
                        timeInputs.removeClass('show');
                    }
                });
            }
        });

        // Reload attendance data when date changes
        $('#attendanceDate').change(function() {
            loadExistingAttendance();
        });
    });

    function loadExistingAttendance() {
        const selectedDate = $('#attendanceDate').val();

        $.ajax({
            url: 'api/get_attendance.php',
            type: 'GET',
            dataType: 'json',
            data: {
                date: selectedDate,
                single_date: 'true'
            },
            success: function(response) {
                if (response.success && response.data) {
                    // Populate existing attendance data
                    response.data.forEach(employee => {
                        const empId = employee.emp_id;
                        const hoursInput = $(`input[name="hours_${empId}"]`);
                        const comingTimeInput = $(`input[name="coming_time_${empId}"]`);
                        const goingTimeInput = $(`input[name="going_time_${empId}"]`);

                        if (hoursInput.length) {
                            hoursInput.val(employee.hours_worked || 8);
                        }

                        // Set coming time (default: 09:00 if not provided)
                        if (comingTimeInput.length) {
                            comingTimeInput.val(employee.coming_time || '09:00');
                        }

                        // Set going time (default: 18:00 if not provided)
                        if (goingTimeInput.length) {
                            goingTimeInput.val(employee.going_time || '18:00');
                        }
                    });
                } else {
                    // Reset to defaults for new date
                    $('.hours-input').val(8);
                    $('input[name^="coming_time"]').val('09:00');
                    $('input[name^="going_time"]').val('18:00');
                }
            },
            error: function(xhr) {
                console.error('Error loading existing attendance:', xhr.responseText);
                // Reset to defaults on error
                $('.hours-input').val(8);
                $('input[name^="coming_time"]').val('09:00');
                $('input[name^="going_time"]').val('18:00');
            }
        });
    }

    function saveAttendance() {
        const attendanceData = [];

        $('#attendanceTable tbody tr').each(function() {
            const row = $(this);
            const empId = attendanceTable.row(row).data().id;
            const hoursWorked = parseFloat($(`input[name="hours_${empId}"]`).val()) || 0;
            const comingTime = $(`input[name="coming_time_${empId}"]`).val() || '09:00'; // Default 9:00 AM
            const goingTime = $(`input[name="going_time_${empId}"]`).val() || '18:00'; // Default 6:00 PM
            const selectedDate = $('#attendanceDate').val();

            attendanceData.push({
                emp_id: empId,
                hours_worked: hoursWorked,
                coming_time: comingTime,
                going_time: goingTime,
                date: selectedDate
            });
        });

        // Show loading state
        const btn = $('#saveAttendanceBtn');
        const originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...').prop('disabled', true);

        // Send data to API
        $.ajax({
            url: 'api/save_attendance.php',
            type: 'POST',
            dataType: 'json',
            data: {
                attendance_data: JSON.stringify(attendanceData),
                csrf_token: '<?php echo $csrf_token; ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Attendance saved successfully!');
                    // Optionally reload the table or update UI
                    location.reload();
                } else {
                    alert('Error saving attendance: ' + (response.error || 'Unknown error'));
                }
            },
            error: function(xhr) {
                alert('Error saving attendance: ' + xhr.responseText);
            },
            complete: function() {
                // Reset button state
                btn.html(originalText).prop('disabled', false);
            }
        });
    }
    </script>
</body>

</html>