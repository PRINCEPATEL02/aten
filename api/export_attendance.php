<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="attendance_' . date('Y-m-d') . '.xls"');

$month = $_GET['month'] ?? null;

try {
    // Check if user is admin
    $is_admin = ($_SESSION['username'] === 'admin');

    if ($is_admin) {
        // Admin: Get all attendance records
        $query = "
            SELECT a.id, e.emp_code, e.name, a.date, a.coming_time, a.going_time, a.hours_worked
            FROM attendance a
            JOIN employees e ON a.emp_id = e.id
            ORDER BY a.date DESC, e.name ASC
        ";
        $params = [];

        if ($month) {
            $query = "
                SELECT a.id, e.emp_code, e.name, a.date, a.coming_time, a.going_time, a.hours_worked
                FROM attendance a
                JOIN employees e ON a.emp_id = e.id
                WHERE DATE_FORMAT(a.date, '%Y-%m') = ?
                ORDER BY a.date DESC, e.name ASC
            ";
            $params = [$month];
        }
    } else {
        // Regular user: Get current user's attendance data
        $current_user_stmt = $pdo->prepare("SELECT id, emp_code, name FROM employees WHERE emp_code = ?");
        $current_user_stmt->execute([$_SESSION['username']]);
        $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$current_user) {
            echo 'Error: User not found';
            exit;
        }

        $query = "
            SELECT a.id, e.emp_code, e.name, a.date, a.coming_time, a.going_time, a.hours_worked
            FROM attendance a
            JOIN employees e ON a.emp_id = e.id
            WHERE a.emp_id = ?
            ORDER BY a.date DESC
        ";
        $params = [$current_user['id']];

        if ($month) {
            $query = "
                SELECT a.id, e.emp_code, e.name, a.date, a.coming_time, a.going_time, a.hours_worked
                FROM attendance a
                JOIN employees e ON a.emp_id = e.id
                WHERE a.emp_id = ? AND DATE_FORMAT(a.date, '%Y-%m') = ?
                ORDER BY a.date DESC
            ";
            $params = [$current_user['id'], $month];
        }
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $attendance_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output Excel headers
    echo "Employee Code\tEmployee Name\tDate\tComing Time\tGoing Time\tHours Worked\n";

    // Output data
    foreach ($attendance_records as $record) {
        echo $record['emp_code'] . "\t";
        echo $record['name'] . "\t";
        echo $record['date'] . "\t";
        echo $record['coming_time'] . "\t";
        echo $record['going_time'] . "\t";
        echo $record['hours_worked'] . "\n";
    }

} catch (Exception $e) {
    error_log('Export attendance error: ' . $e->getMessage());
    echo 'Error: Failed to export attendance data';
}
?>