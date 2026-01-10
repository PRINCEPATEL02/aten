<?php
require_once 'auth.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header("Location: pages/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users and Passwords - Admin View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Employee Users and Passwords</h1>
        <div class="alert alert-warning">
            <strong>Security Note:</strong> Passwords are hashed for security. The default password for new employees is
            'password123'.
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Users Table</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username (Employee Code)</th>
                                <th>Role</th>
                                <th>Hashed Password</th>
                                <th>Plain Password (Default)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT id, username, password, role FROM users ORDER BY id ASC");
                                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($users as $user) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                                    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                                    echo "<td><small class='text-muted'>" . htmlspecialchars($user['password']) . "</small></td>";
                                    echo "<td><span class='badge bg-info'>password123</span></td>";
                                    echo "</tr>";
                                }
                            } catch (PDOException $e) {
                                echo "<tr><td colspan='5' class='text-danger'>Error loading users: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="employees.php" class="btn btn-primary">Back to Employees</a>
            <a href="home.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>