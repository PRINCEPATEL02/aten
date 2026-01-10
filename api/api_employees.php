<?php
// api/employees.php - Regenerated CRUD API for Employeessession_start();
require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');

// Helper function to send JSON response
function send_json($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Get request method, support method override
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// Get ID from query string
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Check admin authorization for write operations
if (in_array($method, ['POST', 'PUT', 'DELETE']) && (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin')) {
    send_json(['error' => 'Unauthorized'], 401);
}

// GET - Read operations
if ($method === 'GET') {
    try {
        if ($id) {
            // Get single employee
            $stmt = $pdo->prepare("SELECT id, emp_code, name, email, phone, department, hire_date, hourly_rate FROM employees WHERE id = ?");
            $stmt->execute([$id]);
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$employee) {
                send_json(['error' => 'Employee not found'], 404);
            }
            send_json($employee);
        } else {
            // Get all employees
            $stmt = $pdo->query("SELECT id, emp_code, name, email, phone, department, hire_date, hourly_rate FROM employees ORDER BY id ASC");
            $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
            send_json($employees);
        }
    } catch (PDOException $e) {
        send_json(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

// POST - Create new employee
if ($method === 'POST') {
    // Validate CSRF token
    $csrf = $_POST['csrf_token'] ?? '';
    if (!validate_csrf_token($csrf)) {
        send_json(['error' => 'Invalid CSRF token'], 403);
    }

    // Get and validate input data
    $emp_code = trim($_POST['emp_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $hire_date = trim($_POST['hire_date'] ?? '');
    $hourly_rate = floatval($_POST['hourly_rate'] ?? 0);

    // Validation - only check required fields (emp_code, name, phone, hourly_rate)
    if (empty($emp_code) || empty($name) || empty($phone) || $hourly_rate <= 0) {
        send_json(['error' => 'Employee code, name, phone, and hourly rate are required'], 400);
    }

    // Email is optional, but if provided, must be valid
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        send_json(['error' => 'Invalid email format'], 400);
    }

    // Set email to NULL if empty to avoid unique constraint issues
    $email = empty($email) ? null : $email;

    try {
        // Check if employee code already exists
        $check_stmt = $pdo->prepare("SELECT id FROM employees WHERE emp_code = ?");
        $check_stmt->execute([$emp_code]);
        if ($check_stmt->fetch()) {
            send_json(['error' => 'Employee code already exists'], 409);
        }

        // Check if email already exists (only if email is provided)
        if (!empty($email)) {
            $email_check_stmt = $pdo->prepare("SELECT id FROM employees WHERE email = ?");
            $email_check_stmt->execute([$email]);
            if ($email_check_stmt->fetch()) {
                send_json(['error' => 'Email already exists'], 409);
            }
        }

        // Check if username already exists in users table
        $user_check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $user_check_stmt->execute([$emp_code]);
        if ($user_check_stmt->fetch()) {
            send_json(['error' => 'Employee code already exists as username'], 409);
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Insert employee - conditionally include email field
        if (empty($email)) {
            // Insert without email field
            $stmt = $pdo->prepare("INSERT INTO employees (emp_code, name, phone, department, hire_date, hourly_rate) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$emp_code, $name, $phone, $department, $hire_date, $hourly_rate]);
        } else {
            // Insert with email field
            $stmt = $pdo->prepare("INSERT INTO employees (emp_code, name, email, phone, department, hire_date, hourly_rate) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$emp_code, $name, $email, $phone, $department, $hire_date, $hourly_rate]);
        }
        $newId = $pdo->lastInsertId();

        // Create user account for login
        $default_password = password_hash('password123', PASSWORD_DEFAULT); // Default password
        $user_stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
        $user_stmt->execute([$emp_code, $default_password]);

        $pdo->commit();
        send_json(['success' => true, 'id' => $newId, 'message' => 'Employee created successfully with login account'], 201);
    } catch (PDOException $e) {
        $pdo->rollBack();
        send_json(['error' => 'Failed to create employee: ' . $e->getMessage()], 500);
    }
}

// PUT - Update employee
if ($method === 'PUT') {
    if (!$id) {
        send_json(['error' => 'Employee ID required'], 400);
    }

    // Parse input data
    $input = $_POST;
    if (empty($input)) {
        parse_str(file_get_contents("php://input"), $input);
    }

    // Validate CSRF token
    $csrf = $input['csrf_token'] ?? '';
    if (!validate_csrf_token($csrf)) {
        send_json(['error' => 'Invalid CSRF token'], 403);
    }

    // Get input data (only provided fields)
    $updates = [];
    $params = [];

    // Check which fields are provided and validate them
    if (isset($input['emp_code'])) {
        $emp_code = trim($input['emp_code']);
        if (empty($emp_code)) {
            send_json(['error' => 'Employee code cannot be empty'], 400);
        }
        $updates[] = "emp_code = ?";
        $params[] = $emp_code;
    }

    if (isset($input['name'])) {
        $name = trim($input['name']);
        if (empty($name)) {
            send_json(['error' => 'Name cannot be empty'], 400);
        }
        $updates[] = "name = ?";
        $params[] = $name;
    }

    if (isset($input['email'])) {
        $email = trim($input['email']);
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json(['error' => 'Invalid email format'], 400);
        }
        // Set to NULL if empty, otherwise use the value
        $updates[] = "email = ?";
        $params[] = empty($email) ? null : $email;
    }

    if (isset($input['phone'])) {
        $phone = trim($input['phone']);
        if (empty($phone)) {
            send_json(['error' => 'Phone cannot be empty'], 400);
        }
        $updates[] = "phone = ?";
        $params[] = $phone;
    }

    if (isset($input['department'])) {
        $department = trim($input['department']);
        $updates[] = "department = ?";
        $params[] = $department;
    }

    if (isset($input['hire_date'])) {
        $hire_date = trim($input['hire_date']);
        $updates[] = "hire_date = ?";
        $params[] = $hire_date;
    }

    if (isset($input['hourly_rate'])) {
        $hourly_rate = floatval($input['hourly_rate']);
        if ($hourly_rate <= 0) {
            send_json(['error' => 'Hourly rate must be greater than 0'], 400);
        }
        $updates[] = "hourly_rate = ?";
        $params[] = $hourly_rate;
    }

    // Check if any fields are being updated
    if (empty($updates)) {
        send_json(['error' => 'No fields provided for update'], 400);
    }

    try {
        // Build dynamic UPDATE query
        $sql = "UPDATE employees SET " . implode(", ", $updates) . " WHERE id = ?";
        $params[] = $id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        if ($stmt->rowCount() === 0) {
            send_json(['error' => 'Employee not found or no changes made'], 404);
        }
        send_json(['success' => true, 'message' => 'Employee updated successfully']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            send_json(['error' => 'Employee code or email already exists'], 409);
        }
        send_json(['error' => 'Failed to update employee: ' . $e->getMessage()], 500);
    }
}

// DELETE - Delete employee
if ($method === 'DELETE') {
    if (!$id) {
        send_json(['error' => 'Employee ID required'], 400);
    }

    // Get CSRF token
    $csrf = $_POST['csrf_token'] ?? '';
    if (empty($csrf)) {
        parse_str(file_get_contents("php://input"), $body);
        $csrf = $body['csrf_token'] ?? '';
    }

    if (!validate_csrf_token($csrf)) {
        send_json(['error' => 'Invalid CSRF token'], 403);
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            send_json(['error' => 'Employee not found'], 404);
        }
        send_json(['success' => true, 'message' => 'Employee deleted successfully']);
    } catch (PDOException $e) {
        send_json(['error' => 'Failed to delete employee: ' . $e->getMessage()], 500);
    }
}

// Method not allowed
send_json(['error' => 'Method not allowed'], 405);