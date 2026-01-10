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
    // Get attendance data
    $attendance_data = json_decode($_POST['attendance_data'], true);

    if (!$attendance_data || !is_array($attendance_data)) {
        echo json_encode(['success' => false, 'error' => 'Invalid attendance data']);
        exit;
    }

    // Begin transaction
    $pdo->beginTransaction();

    // Insert or update attendance records
    $stmt = $pdo->prepare("
        INSERT INTO attendance_emp (emp_id, date, hours_worked, coming_time, going_time)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        hours_worked = VALUES(hours_worked),
        coming_time = VALUES(coming_time),
        going_time = VALUES(going_time)
    ");

    foreach ($attendance_data as $record) {
        $stmt->execute([
            $record['emp_id'],
            $record['date'],
            $record['hours_worked'],
            $record['coming_time'],
            $record['going_time']
        ]);
    }

    $pdo->commit();

    // Update salary for the month of the selected attendance date
    foreach ($attendance_data as $record) {
        // Get employee details
        $emp_stmt = $pdo->prepare("SELECT id, name, hourly_rate FROM employees WHERE id = ?");
        $emp_stmt->execute([$record['emp_id']]);
        $employee = $emp_stmt->fetch(PDO::FETCH_ASSOC);

        if ($employee) {
            // Extract month_year from the attendance date
            $attendance_date = $record['date'];
            $month_year = date('Y-m', strtotime($attendance_date));

            // Get total hours for the month
            $hours_stmt = $pdo->prepare("
                SELECT COALESCE(SUM(hours_worked), 0) as total_hours
                FROM attendance_emp
                WHERE emp_id = ? AND DATE_FORMAT(date, '%Y-%m') = ?
            ");
            $hours_stmt->execute([$record['emp_id'], $month_year]);
            $total_hours = $hours_stmt->fetchColumn();

            // Calculate salary
            $earned_salary = $total_hours * $employee['hourly_rate'];
            $pf_deduction = $earned_salary * 0.12;
            $professional_tax = 235;
            $net_salary = $earned_salary - $pf_deduction - $professional_tax;

            // Update salary table
            $salary_stmt = $pdo->prepare("
                INSERT INTO salary (emp_id, name, month_year, total_hours, salary)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                total_hours = VALUES(total_hours),
                salary = VALUES(salary)
            ");
            $salary_stmt->execute([
                $record['emp_id'],
                $employee['name'],
                $month_year,
                $total_hours,
                round($net_salary, 2)
            ]);
        }
    }

    echo json_encode(['success' => true, 'message' => 'Attendance saved successfully']);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Attendance save error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to save attendance']);
}
?>