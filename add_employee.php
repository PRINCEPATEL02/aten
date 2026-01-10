<?php
require_once 'auth.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: pages/login.php");
    exit();
}

$csrf_token = csrf_token();

// Handle form submission
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    $csrf = $_POST['csrf_token'] ?? '';
    if (!validate_csrf_token($csrf)) {
        $error = "❌ Invalid CSRF token!";
    } else {
        // Get and sanitize input data
        $emp_code    = trim($_POST['emp_code'] ?? '');
        $name        = trim($_POST['name'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $hourly_rate = trim($_POST['hourly_rate'] ?? '');

        $email       = !empty($_POST['email']) ? trim($_POST['email']) : null;
        $department  = !empty($_POST['department']) ? trim($_POST['department']) : null;
        $hire_date   = !empty($_POST['hire_date']) ? trim($_POST['hire_date']) : null;

        if ($emp_code == "" || $name == "" || $phone == "" || $hourly_rate == "") {
            $error = "❌ Employee code, name, phone, and hourly rate are mandatory!";
        } else {
            try {
                // Check for duplicate employee code
                $check_stmt = $pdo->prepare("SELECT id FROM employees WHERE emp_code = ?");
                $check_stmt->execute([$emp_code]);
                if ($check_stmt->fetch()) {
                    $error = "❌ Employee code already exists!";
                } else {
                    // Check for duplicate email if provided
                    if (!empty($email)) {
                        $email_check_stmt = $pdo->prepare("SELECT id FROM employees WHERE email = ?");
                        $email_check_stmt->execute([$email]);
                        if ($email_check_stmt->fetch()) {
                            $error = "❌ Email already exists!";
                        }
                    }

                    // Check if username already exists in users table
                    if (empty($error)) {
                        $user_check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                        $user_check_stmt->execute([$emp_code]);
                        if ($user_check_stmt->fetch()) {
                            $error = "❌ Employee code already exists as username!";
                        }
                    }

                    if (empty($error)) {
                        // Begin transaction
                        $pdo->beginTransaction();

                        // Insert employee
                        $stmt = $pdo->prepare("INSERT INTO employees
                        (emp_code, name, phone, hourly_rate, email, department, hire_date)
                        VALUES (?, ?, ?, ?, ?, ?, ?)");

                        $stmt->execute([
                            $emp_code,
                            $name,
                            $phone,
                            $hourly_rate,
                            $email,
                            $department,
                            $hire_date
                        ]);

                        // Create user account for login
                        $default_password = password_hash('password123', PASSWORD_DEFAULT);
                        $user_stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
                        $user_stmt->execute([$emp_code, $default_password]);

                        $pdo->commit();
                        $success = "✅ Employee added successfully with login account (default password: password123)!";

                        // Clear form data
                        $_POST = [];
                    }
                }
            } catch(PDOException $e){
                if($e->getCode() == 23000){
                    $error = "❌ Employee code or email already exists!";
                } else {
                    $error = "❌ " . $e->getMessage();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Employee - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        --danger-gradient: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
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

    /* Enhanced Form Container */
    .form-container {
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

    .form-container::before {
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

    .btn-cancel {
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

    .btn-cancel::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn-cancel:hover::before {
        left: 100%;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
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

        .form-container {
            padding: 1.5rem;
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

        .form-container {
            padding: 1.25rem;
            border-radius: 15px;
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
        .btn-cancel {
            padding: 0.75rem 1.5rem;
            font-size: 0.8rem;
        }

        .row {
            --bs-gutter-x: 1rem;
        }

        .col-md-6 {
            margin-bottom: 1rem;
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

        .form-container {
            padding: 1rem;
        }

        .form-control {
            padding: 0.625rem;
            font-size: 0.85rem;
        }

        .form-label {
            font-size: 0.75rem;
        }

        .btn-save,
        .btn-cancel {
            padding: 0.625rem 1.25rem;
            font-size: 0.75rem;
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .d-flex.gap-2 {
            flex-direction: column;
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

        .form-container,
        .page-header {
            border: 2px solid #000;
        }

        .form-control {
            border: 2px solid #000;
        }
    }

    /* Focus states for accessibility */
    .form-control:focus,
    .btn:focus {
        outline: 2px solid #667eea;
        outline-offset: 2px;
    }

    /* Print styles */
    @media print {

        .sidebar,
        .navbar,
        .btn {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        .form-container {
            box-shadow: none;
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
                            <a class="nav-link active" href="add_employee.php">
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
                            <h1 class="h2 mb-1">Add New Employee</h1>
                            <p class="text-muted mb-0">Create a new employee record</p>
                        </div>
                    </div>
                </div>

                <div class="form-container">
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form id="employeeForm" method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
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
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save" id="submitBtn">
                                <i class="fas fa-save me-2"></i>Save Employee
                            </button>
                            <a href="employees.php" class="btn btn-cancel">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <!-- scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>