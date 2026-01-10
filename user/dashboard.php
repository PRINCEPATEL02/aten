<?php
require_once '../auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
    }

    .sidebar {
        min-height: 100vh;
        background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        color: white;
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 280px;
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .sidebar.collapsed {
        width: 70px;
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, .75);
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 2px 8px;
        padding: 12px 15px;
        position: relative;
    }

    .sidebar .nav-link:hover {
        color: white;
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    .sidebar .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .sidebar .nav-link i {
        width: 20px;
        margin-right: 10px;
    }

    .sidebar.collapsed .nav-link span {
        display: none;
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
        text-align: center;
        width: 100%;
    }

    .main-content {
        background: transparent;
        min-height: 100vh;
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }

    .main-content.expanded {
        margin-left: 70px;
    }

    .welcome-message {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .welcome-message::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: pulse 4s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .dashboard-card {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        height: 100%;
        overflow: hidden;
        position: relative;
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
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
        transition: all 0.4s ease;
        position: relative;
    }

    .card-icon-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .card-icon-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    }

    .card-icon-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    }

    .card-icon-danger {
        background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        color: white;
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
    }

    .dashboard-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stats-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        text-align: center;
        transition: all 0.4s ease;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .stats-card:hover::before {
        left: 100%;
    }

    .stats-card:hover {
        transform: translateY(-8px) scale(1.05);
        border-color: #667eea;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .stats-number {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: countUp 2s ease-out;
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
    }

    .btn-dashboard {
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
        position: relative;
        overflow: hidden;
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

    .activity-feed {
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        padding: 1rem;
        border-left: 4px solid #667eea;
        margin-bottom: 1rem;
        background: rgba(102, 126, 234, 0.05);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: rgba(102, 126, 234, 0.1);
        transform: translateX(5px);
    }

    .real-time-clock {
        font-size: 1.5rem;
        font-weight: 600;
        color: #667eea;
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .quick-action-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        font-weight: 600;
    }

    .quick-action-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .progress-bar {
        height: 8px;
        border-radius: 4px;
        background: #e9ecef;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        transition: width 1s ease;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #dc3545;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
    }

    .toggle-sidebar {
        position: fixed;
        top: 20px;
        left: 290px;
        z-index: 1001;
        background: #2c3e50;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .toggle-sidebar:hover {
        background: #34495e;
        transform: scale(1.1);
    }

    .main-content.expanded .toggle-sidebar {
        left: 80px;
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

        .toggle-sidebar {
            left: 20px;
        }

        .welcome-message {
            padding: 1.5rem;
        }

        .stats-card {
            margin-bottom: 1rem;
        }

        .quick-actions {
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        }
    }

    @media (max-width: 576px) {
        .stats-number {
            font-size: 2.5rem;
        }

        .welcome-message h2 {
            font-size: 1.5rem;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }
    }

    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .slide-in-left {
        animation: slideInLeft 0.6s ease-out;
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .slide-in-right {
        animation: slideInRight 0.6s ease-out;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Additional Responsive Enhancements */
    @media (max-width: 1024px) {
        .sidebar {
            width: 250px;
        }

        .main-content {
            margin-left: 250px;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .toggle-sidebar {
            left: 260px;
        }

        .main-content.expanded .toggle-sidebar {
            left: 80px;
        }

        .welcome-message {
            padding: 1.5rem;
        }

        .stats-card {
            padding: 1.5rem;
        }

        .quick-actions {
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        }
    }

    @media (min-width: 1200px) {
        .sidebar {
            width: 300px;
        }

        .main-content {
            margin-left: 300px;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        .toggle-sidebar {
            left: 310px;
        }

        .main-content.expanded .toggle-sidebar {
            left: 80px;
        }

        .welcome-message {
            padding: 2.5rem;
        }

        .stats-card {
            padding: 2.5rem;
        }

        .quick-actions {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .dashboard-card {
            max-width: 100%;
        }
    }

    /* Dynamic Content Animations */
    .dynamic-update {
        animation: fadeInUpdate 0.5s ease-out;
    }

    @keyframes fadeInUpdate {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table-dynamic {
        transition: all 0.3s ease;
    }

    .table-dynamic tr {
        transition: background-color 0.3s ease;
    }

    .table-dynamic tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }

    .card-dynamic {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-dynamic.updated {
        animation: cardUpdate 0.6s ease-out;
    }

    @keyframes cardUpdate {
        0% {
            transform: scale(1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        50% {
            transform: scale(1.02);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        100% {
            transform: scale(1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
    }

    /* Improved Grid Responsiveness */
    .responsive-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .responsive-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Smooth Transitions for Interactive Elements */
    .interactive-element {
        transition: all 0.3s ease;
    }

    .interactive-element:hover {
        transform: translateY(-2px);
    }

    /* Loading States for Dynamic Content */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid #667eea;
        border-top: 2px solid transparent;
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
    </style>
</head>

<body>
    <?php
                // Get employee name for welcome message
                $employee_name = $_SESSION['username']; // Default to username
                try {
                    $stmt = $pdo->prepare("SELECT name FROM employees WHERE emp_code = ?");
                    $stmt->execute([$_SESSION['username']]);
                    $emp = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($emp) {
                        $employee_name = $emp['name'];
                    }
                } catch (PDOException $e) {
                    // Keep default username if error
                }
                ?>

    <div class="welcome-message">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-tachometer-alt me-2"></i>Welcome back,
                    <?php echo htmlspecialchars($employee_name); ?>!
                </h2>
                <p class="mb-0 opacity-75">Here's what's happening with your system today.</p>
            </div>
            <div class="text-end">
                <div class="h4 mb-0"><?php echo date('F j, Y'); ?></div>
                <small class="opacity-75"><?php echo date('l'); ?></small>
            </div>
        </div>
    </div>

    <?php
                // Check if the user is an employee
                $is_employee = false;
                try {
                    $stmt = $pdo->prepare("SELECT id FROM employees WHERE emp_code = ?");
                    $stmt->execute([$_SESSION['username']]);
                    $emp = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($emp) {
                        $is_employee = true;
                        $emp_id = $emp['id'];
                    }
                } catch (PDOException $e) {
                    // Handle error if needed
                }
                ?>

    <?php if ($is_employee): ?>
    <!-- Attendance Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card dashboard-card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i
                            class="fas fa-calendar-check me-2"></i><?php echo htmlspecialchars($employee_name); ?>'s
                        Attendance</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select" id="attendanceMonthSelect" style="width: auto;">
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
                                $month_name = date('F Y', mktime(0, 0, 0, $month_num, 1, $year));
                                $value = sprintf('%04d-%02d', $year, $month_num);
                                $selected = ($i == 0) ? ' selected' : '';
                                echo "<option value=\"$value\"$selected>$month_name</option>\n";
                            }
                            ?>
                        </select>
                        <button class="btn btn-light btn-sm" id="exportAttendanceExcel">
                            <i class="fas fa-file-excel me-2"></i>Export Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="attendance-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Coming Time</th>
                                    <th>Going Time</th>
                                    <th>Hours Worked</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Attendance data will be loaded dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card dashboard-card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i
                            class="fas fa-money-bill-wave me-2"></i><?php echo htmlspecialchars($employee_name); ?>'s
                        Salary</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select" id="salaryMonthSelect" style="width: auto;">
                            <option value="">All Months</option>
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
                                $month_name = date('F Y', mktime(0, 0, 0, $month_num, 1, $year));
                                $value = sprintf('%04d-%02d', $year, $month_num);
                                echo "<option value=\"$value\">$month_name</option>\n";
                            }
                            ?>
                        </select>
                        <button class="btn btn-light btn-sm" id="exportSalaryExcel">
                            <i class="fas fa-file-excel me-2"></i>Export Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="salary-table">
                            <thead>
                                <tr>
                                    <th>Month-Year</th>
                                    <th>Total Hours</th>
                                    <th>Salary</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Salary data will be loaded dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($_SESSION['username'] === 'admin'): ?>
        <div class="col-md-6 mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-body text-center">
                    <div class="card-icon card-icon-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 class="card-title">Employee Management</h5>
                    <p class="card-text">Manage employee records, add, edit, and delete employees.</p>
                    <a href="../employees.php" class="btn btn-primary btn-dashboard">Manage Employees</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="col-md-<?php echo $_SESSION['username'] === 'admin' ? '6' : '12'; ?> mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-body text-center">
                    <div class="card-icon card-icon-danger">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <h5 class="card-title">Account</h5>
                    <p class="card-text">Securely logout from your account.</p>
                    <a href="../logout.php" class="btn btn-outline-danger btn-dashboard">Logout</a>
                </div>
            </div>
        </div>
    </div>


    </main>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script>
    var currentUsername = <?php echo json_encode($_SESSION['username']); ?>;

    // Function to fetch and update attendance data
    async function updateAttendance(selectedMonth = null) {
        try {
            const monthParam = selectedMonth || new Date().toISOString().slice(0, 7);
            const response = await fetch('../api/get_attendance.php?month=' + monthParam);
            const data = await response.json();

            if (data.success && data.data.length > 0) {
                // Data is already filtered for current user
                const currentUser = data.data[0];
                const tbody = document.querySelector('#attendance-table tbody');
                tbody.innerHTML = '';

                // Get attendance records for the selected month
                const attendanceRecords = [];
                for (let day = 1; day <= 31; day++) {
                    const date = new Date();
                    date.setDate(date.getDate() - (31 - day));
                    const dateStr = date.toISOString().slice(0, 10);

                    if (currentUser.attendance[day]) {
                        attendanceRecords.push({
                            date: dateStr,
                            hours: currentUser.attendance[day],
                            coming: '09:00', // Default, could be enhanced
                            going: '18:00' // Default, could be enhanced
                        });
                    }
                }

                // Sort by date descending
                attendanceRecords.sort((a, b) => new Date(b.date) - new Date(a.date));

                if (attendanceRecords.length > 0) {
                    attendanceRecords.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                                <td>${record.date}</td>
                                <td>${record.coming}</td>
                                <td>${record.going}</td>
                                <td>${record.hours}</td>
                            `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="4">No attendance records found.</td></tr>';
                }
            } else {
                const tbody = document.querySelector('#attendance-table tbody');
                tbody.innerHTML = '<tr><td colspan="4">No attendance records found.</td></tr>';
            }
        } catch (error) {
            console.error('Error updating attendance:', error);
        }
    }

    // Function to fetch and update salary data
    async function updateSalary(selectedMonth = null) {
        try {
            const url = selectedMonth ? `../api/get_salaries.php?month=${selectedMonth}` :
                '../api/get_salaries.php';
            const response = await fetch(url);
            const data = await response.json();

            if (data.success && data.data.length > 0) {
                // Data is already filtered for current user
                const tbody = document.querySelector('#salary-table tbody');
                tbody.innerHTML = '';

                data.data.forEach(salary => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                                <td>${salary.month_year}</td>
                                <td>${salary.total_hours}</td>
                                <td>$${parseFloat(salary.salary).toFixed(2)}</td>
                            `;
                    tbody.appendChild(row);
                });
            } else {
                const tbody = document.querySelector('#salary-table tbody');
                tbody.innerHTML = '<tr><td colspan="3">No salary records found.</td></tr>';
            }
        } catch (error) {
            console.error('Error updating salary:', error);
        }
    }


    // Event listeners for dropdowns and export buttons
    document.addEventListener('DOMContentLoaded', function() {
        <?php if ($is_employee): ?>
        // Attendance month selector
        const attendanceMonthSelect = document.getElementById('attendanceMonthSelect');
        if (attendanceMonthSelect) {
            attendanceMonthSelect.addEventListener('change', function() {
                const selectedMonth = this.value;
                updateAttendance(selectedMonth);
            });
        }

        // Salary month selector
        const salaryMonthSelect = document.getElementById('salaryMonthSelect');
        if (salaryMonthSelect) {
            salaryMonthSelect.addEventListener('change', function() {
                const selectedMonth = this.value;
                updateSalary(selectedMonth);
            });
        }

        // Export buttons
        const exportAttendanceBtn = document.getElementById('exportAttendanceExcel');
        if (exportAttendanceBtn) {
            exportAttendanceBtn.addEventListener('click', function() {
                const selectedMonth = attendanceMonthSelect ? attendanceMonthSelect.value : null;
                const url = selectedMonth ? `../api/export_attendance.php?month=${selectedMonth}` :
                    '../api/export_attendance.php';
                window.open(url, '_blank');
            });
        }

        const exportSalaryBtn = document.getElementById('exportSalaryExcel');
        if (exportSalaryBtn) {
            exportSalaryBtn.addEventListener('click', function() {
                const selectedMonth = salaryMonthSelect ? salaryMonthSelect.value : null;
                const url = selectedMonth ? `../api/export_salary.php?month=${selectedMonth}` :
                    '../api/export_salary.php';
                window.open(url, '_blank');
            });
        }

        // Initial load
        updateAttendance();
        updateSalary();
        <?php endif; ?>
    });
    </script>
</body>

</html>