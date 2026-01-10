<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/json');

$month = $_GET['month'] ?? date('Y-m');
$employee_id = $_GET['employee_id'] ?? null;

try {
    // Parse month/year
    list($year, $month_num) = explode('-', $month);
    $start_date = "$year-$month_num-01";
    $end_date = date('Y-m-t', strtotime($start_date));

    // Get employee details
    $employee_stmt = $pdo->prepare("SELECT id, emp_code, name, hourly_rate FROM employees WHERE id = ?");
    $employee_stmt->execute([$employee_id]);
    $employee = $employee_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$employee) {
        echo json_encode(['success' => false, 'error' => 'Employee not found']);
        exit;
    }

    // Get attendance data for the month
    $attendance_stmt = $pdo->prepare("
        SELECT date, hours_worked
        FROM attendance_emp
        WHERE emp_id = ? AND date BETWEEN ? AND ?
        ORDER BY date
    ");
    $attendance_stmt->execute([$employee_id, $start_date, $end_date]);
    $attendance_records = $attendance_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate total hours worked
    $total_hours_worked = 0;
    foreach ($attendance_records as $record) {
        $total_hours_worked += $record['hours_worked'];
    }

    // Calculate salary based on hours worked using employee's hourly rate
    $hourly_rate = $employee['hourly_rate'];
    $earned_salary = $total_hours_worked * $hourly_rate;

    // No deductions applied
    $pf_deduction = 0;
    $professional_tax = 0;
    $total_deductions = 0;

    // Net salary equals earned salary
    $net_salary = $earned_salary;

    echo json_encode([
        'success' => true,
        'employee' => $employee,
        'calculation' => [
            'month' => $month,
            'total_hours_worked' => $total_hours_worked,
            'gross_salary' => round($earned_salary, 2),
            'deductions' => [
                'pf' => round($pf_deduction, 2),
                'professional_tax' => $professional_tax,
                'total' => round($total_deductions, 2)
            ],
            'net_salary' => round($net_salary, 2)
        ]
    ]);

} catch (Exception $e) {
    error_log('Salary calculation error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to calculate salary']);
}
?>