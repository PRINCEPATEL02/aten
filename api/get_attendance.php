<?php
require_once '../auth.php';
require_login();

header('Content-Type: application/json');

// Check if single_date parameter is provided
$single_date = isset($_GET['single_date']) && $_GET['single_date'] === 'true';
$date = $_GET['date'] ?? date('Y-m-d');

// If single_date is requested, return data for that specific date
if ($single_date) {
    try {
        // Check if user is admin
        $is_admin = ($_SESSION['username'] === 'admin');
        
        if ($is_admin) {
            // Admin: Get all employees with their attendance for the specific date
            $query = "
                SELECT
                    e.id as emp_id,
                    e.emp_code,
                    e.name,
                    a.hours_worked,
                    a.coming_time,
                    a.going_time
                FROM employees e
                LEFT JOIN attendance_emp a ON e.id = a.emp_id AND a.date = ?
                ORDER BY e.id ASC
            ";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$date]);
            $attendance_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format data for mark attendance page
            $formatted_data = [];
            foreach ($attendance_data as $row) {
                $formatted_data[] = [
                    'emp_id' => $row['emp_id'],
                    'emp_code' => $row['emp_code'],
                    'name' => $row['name'],
                    'hours_worked' => $row['hours_worked'] ?? null,
                    'coming_time' => $row['coming_time'] ?? null,
                    'going_time' => $row['going_time'] ?? null
                ];
            }
            
            echo json_encode([
                'success' => true,
                'data' => $formatted_data
            ]);
            exit;
        } else {
            // Regular user: Get current user's attendance for the specific date
            $current_user_stmt = $pdo->prepare("SELECT id, emp_code, name FROM employees WHERE emp_code = ?");
            $current_user_stmt->execute([$_SESSION['username']]);
            $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$current_user) {
                echo json_encode(['success' => false, 'error' => 'User not found']);
                exit;
            }
            
            $query = "
                SELECT
                    hours_worked,
                    coming_time,
                    going_time
                FROM attendance_emp
                WHERE emp_id = ? AND date = ?
            ";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$current_user['id'], $date]);
            $attendance = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => [[
                    'emp_id' => $current_user['id'],
                    'emp_code' => $current_user['emp_code'],
                    'name' => $current_user['name'],
                    'hours_worked' => $attendance['hours_worked'] ?? null,
                    'coming_time' => $attendance['coming_time'] ?? null,
                    'going_time' => $attendance['going_time'] ?? null
                ]]
            ]);
            exit;
        }
    } catch (Exception $e) {
        error_log('Get single date attendance error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to fetch attendance data: ' . $e->getMessage()]);
        exit;
    }
}

$month = $_GET['month'] ?? date('Y-m');

try {
    // Parse month/year
    list($year, $month_num) = explode('-', $month);
    $start_date = "$year-$month_num-01";
    $end_date = date('Y-m-t', strtotime($start_date));
    $total_days = date('t', strtotime($start_date));

    // Check if user is admin
    $is_admin = ($_SESSION['username'] === 'admin');

    if ($is_admin) {
        // Admin: Get all employees with their attendance data
        $query = "
            SELECT
                e.id as employee_id,
                e.emp_code,
                e.name,
                a.date,
                a.hours_worked,
                a.coming_time,
                a.going_time
            FROM employees e
            LEFT JOIN attendance_emp a ON e.id = a.emp_id
                AND a.date BETWEEN ? AND ?
            ORDER BY e.id ASC, a.date ASC
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$start_date, $end_date]);
        $raw_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Group data by employee
        $employees_data = [];
        foreach ($raw_data as $row) {
            $emp_id = $row['employee_id'];
            if (!isset($employees_data[$emp_id])) {
                $employees_data[$emp_id] = [
                    'employee_id' => $row['employee_id'],
                    'emp_code' => $row['emp_code'],
                    'name' => $row['name'],
                    'attendance' => [],
                    'total_hours' => 0
                ];
            }

            if ($row['date']) {
                $day = (int)date('j', strtotime($row['date']));
                $employees_data[$emp_id]['attendance'][$day] = $row['hours_worked'];
                $employees_data[$emp_id]['total_hours'] += $row['hours_worked'];
            }
        }

        $excel_data = array_values($employees_data);
    } else {
        // Regular user: Get current user's attendance data
        // First, try to find employee by user_id (if column exists)
        $current_user_stmt = $pdo->prepare("SELECT id, emp_code, name FROM employees WHERE user_id = ?");
        $current_user_stmt->execute([$_SESSION['user_id']]);
        $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);

        // If not found by user_id, try by emp_code = username
        if (!$current_user) {
            $current_user_stmt = $pdo->prepare("SELECT id, emp_code, name FROM employees WHERE emp_code = ?");
            $current_user_stmt->execute([$_SESSION['username']]);
            $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$current_user) {
            echo json_encode(['success' => false, 'error' => 'User not found']);
            exit;
        }

        $query = "
            SELECT
                e.id as employee_id,
                e.emp_code,
                e.name,
                a.date,
                a.hours_worked,
                a.coming_time,
                a.going_time
            FROM employees e
            LEFT JOIN attendance_emp a ON e.id = a.emp_id
                AND a.date BETWEEN ? AND ?
            WHERE e.id = ?
            ORDER BY a.date ASC
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$start_date, $end_date, $current_user['id']]);
        $raw_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process data for current user
        $emp_attendance = [];
        $total_hours = 0;

        foreach ($raw_data as $row) {
            if ($row['date']) {
                $day = (int)date('j', strtotime($row['date']));
                $emp_attendance[$day] = $row['hours_worked'];
                $total_hours += $row['hours_worked'];
            }
        }

        $excel_data = [
            [
                'employee_id' => $current_user['id'],
                'emp_code' => $current_user['emp_code'],
                'name' => $current_user['name'],
                'attendance' => $emp_attendance,
                'total_hours' => $total_hours
            ]
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $excel_data,
        'month_info' => [
            'year' => $year,
            'month' => $month_num,
            'days_in_month' => $total_days,
            'month_name' => date('F', strtotime($start_date))
        ]
    ]);

} catch (Exception $e) {
    error_log('Get attendance error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Failed to fetch attendance data: ' . $e->getMessage()]);
}
?>