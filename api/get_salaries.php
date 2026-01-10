<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/json');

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
            ORDER BY s.month_year DESC, e.id ASC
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
            echo json_encode(['success' => false, 'error' => 'User not found']);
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
    $salaries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $salaries
    ]);

} catch (Exception $e) {
    error_log('Get salaries error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to fetch salary data: ' . $e->getMessage()]);
}
?>