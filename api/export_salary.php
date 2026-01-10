<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="salary_' . date('Y-m-d') . '.xls"');

$month = $_GET['month'] ?? null;

try {
    // Check if user is admin
    $is_admin = ($_SESSION['username'] === 'admin');

    if ($is_admin) {
        // Admin: Get all salary records
        $query = "
            SELECT s.id, s.emp_id, e.emp_code, s.name, s.month_year,
                   s.total_hours, s.salary, s.created_at
            FROM salary s
            JOIN employees e ON s.emp_id = e.id
            ORDER BY s.month_year DESC, e.name ASC
        ";
        $params = [];

        if ($month) {
            $query = "
                SELECT s.id, s.emp_id, e.emp_code, s.name, s.month_year,
                       s.total_hours, s.salary, s.created_at
                FROM salary s
                JOIN employees e ON s.emp_id = e.id
                WHERE s.month_year = ?
                ORDER BY s.month_year DESC, e.name ASC
            ";
            $params = [$month];
        }
    } else {
        // Regular user: Get current user's salary data
        $current_user_stmt = $pdo->prepare("SELECT id, emp_code, name FROM employees WHERE emp_code = ?");
        $current_user_stmt->execute([$_SESSION['username']]);
        $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$current_user) {
            echo 'Error: User not found';
            exit;
        }

        $query = "
            SELECT s.id, s.emp_id, e.emp_code, s.name, s.month_year,
                   s.total_hours, s.salary, s.created_at
            FROM salary s
            JOIN employees e ON s.emp_id = e.id
            WHERE s.emp_id = ?
            ORDER BY s.month_year DESC
        ";
        $params = [$current_user['id']];

        if ($month) {
            $query = "
                SELECT s.id, s.emp_id, e.emp_code, s.name, s.month_year,
                       s.total_hours, s.salary, s.created_at
                FROM salary s
                JOIN employees e ON s.emp_id = e.id
                WHERE s.emp_id = ? AND s.month_year = ?
                ORDER BY s.month_year DESC
            ";
            $params = [$current_user['id'], $month];
        }
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $salary_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output Excel headers
    echo "Employee Code\tEmployee Name\tMonth-Year\tTotal Hours\tSalary\tCreated At\n";

    // Output data
    foreach ($salary_records as $record) {
        echo $record['emp_code'] . "\t";
        echo $record['name'] . "\t";
        echo $record['month_year'] . "\t";
        echo $record['total_hours'] . "\t";
        echo '$' . number_format($record['salary'], 2) . "\t";
        echo $record['created_at'] . "\n";
    }

} catch (Exception $e) {
    error_log('Export salary error: ' . $e->getMessage());
    echo 'Error: Failed to export salary data';
}
?>