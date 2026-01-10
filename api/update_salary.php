<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

try {
    $month_year = $_POST['month_year'] ?? date('Y-m');
    $emp_id = $_POST['emp_id'] ?? null;

    // If no specific employee, update all employees for the month
    if (!$emp_id) {
        // Get all employees
        $employees_stmt = $pdo->query("SELECT id, emp_code, name, hourly_rate FROM employees ORDER BY id");
        $employees = $employees_stmt->fetchAll(PDO::FETCH_ASSOC);

        $updated_count = 0;
        foreach ($employees as $employee) {
            $updated_count += updateEmployeeSalary($pdo, $employee['id'], $month_year);
        }

        echo json_encode([
            'success' => true,
            'message' => "Salaries updated for $updated_count employees",
            'updated_count' => $updated_count
        ]);
        exit;
    }

    // Update single employee salary
    $result = updateEmployeeSalary($pdo, $emp_id, $month_year);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Salary updated successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Employee not found or no attendance data']);
    }

} catch (Exception $e) {
    error_log('Salary update error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to update salary']);
}

function updateEmployeeSalary($pdo, $emp_id, $month_year) {
    // Parse month/year
    list($year, $month_num) = explode('-', $month_year);
    $start_date = "$year-$month_num-01";
    $end_date = date('Y-m-t', strtotime($start_date));

    // Get employee details
    $employee_stmt = $pdo->prepare("SELECT id, emp_code, name, hourly_rate FROM employees WHERE id = ?");
    $employee_stmt->execute([$emp_id]);
    $employee = $employee_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {
        return false;
    }

    // Get attendance data for the month
    $attendance_stmt = $pdo->prepare("
        SELECT COALESCE(SUM(hours_worked), 0) as total_hours
        FROM attendance_emp
        WHERE emp_id = ? AND date BETWEEN ? AND ?
    ");
    $attendance_stmt->execute([$emp_id, $start_date, $end_date]);
    $total_hours_worked = $attendance_stmt->fetchColumn();

    // Calculate salary using formula: salary = total_hours * hourly_rate
    $hourly_rate = $employee['hourly_rate'];
    $salary = $total_hours_worked * $hourly_rate;

    // Insert or update salary record
    $salary_stmt = $pdo->prepare("
        INSERT INTO salary (emp_id, name, month_year, total_hours, salary)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        total_hours = VALUES(total_hours),
        salary = VALUES(salary)
    ");
    $salary_stmt->execute([
        $emp_id,
        $employee['name'],
        $month_year,
        $total_hours_worked,
        round($salary, 2)
    ]);

    return true;
}
?>