<?php
require_once '../auth.php';
require_once '../key.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: ../home.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Verify reCAPTCHA
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    if (empty($recaptcha_response)) {
        $error = "Please complete the reCAPTCHA.";
    } else {
        $recaptcha_secret = RECAPTCHA_SECRET_KEY;
        $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptcha_data = [
            'secret' => $recaptcha_secret,
            'response' => $recaptcha_response
        ];

        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($recaptcha_data)
            ]
        ];
        $context = stream_context_create($options);
        $result = file_get_contents($recaptcha_url, false, $context);
        $result_json = json_decode($result);

        if (!$result_json->success) {
            $error = "reCAPTCHA verification failed.";
        } else {
            // Basic validation
            if (empty($username) || empty($password)) {
                $error = "Please enter both username and password.";
            } elseif (strlen($username) < 3 || strlen($password) < 6) {
                $error = "Username must be at least 3 characters and password at least 6 characters.";
            } else {
                // Verify user credentials
                if (verify_user_credentials($username, $password)) {
                    // Successful login
                    $_SESSION['login_time'] = time();

                    // Redirect based on role
                    if ($_SESSION['role'] === 'admin') {
                        header("Location: ../home.php");
                    } else {
                        header("Location: ../user/dashboard.php");
                    }
                    exit();
                } else {
                    $error = "Invalid username or password.";
                }
            }
        }
    }
}

$csrf_token = csrf_token();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="BillManager">
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../icon-192.png">
    <title>Login - Bill Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        text-align: center;
        padding: 2rem 0 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .login-header .logo {
        font-size: 3rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .login-header h1 {
        color: #333;
        font-weight: 700;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
    }

    .login-header p {
        color: #666;
        font-size: 0.95rem;
        margin: 0;
    }

    .form-floating>label {
        color: #666;
        font-weight: 500;
    }

    .form-floating>.form-control:focus~label,
    .form-floating>.form-control:not(:placeholder-shown)~label {
        color: #667eea;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1.2rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        color: white;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .alert {
        border-radius: 12px;
        border: none;
        font-weight: 500;
    }

    .alert-danger {
        color: #721c24;
    }

    .demo-info {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1.5rem;
        border: none;
    }

    .demo-info h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .demo-info p {
        color: #6c757d;
        margin: 0;
        font-size: 0.9rem;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
        z-index: 10;
    }

    .g-recaptcha {
        display: inline-block;
    }


    @media (max-width: 576px) {
        .login-container {
            margin: 1rem;
            padding: 0;
        }

        .login-header {
            padding: 1.5rem 1rem 1rem;
        }

        .login-header h1 {
            font-size: 1.5rem;
        }

        .g-recaptcha {
            display: inline-block;
        }

    }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-container p-4 p-md-5">
                    <div class="login-header">
                        <div class="logo">
                            <i class="fas fa-building"></i>
                        </div>
                        <h1>Attendance Management System</h1>
                        <p class="mb-0">Secure Access Portal</p>
                    </div>

                    <div class="login-body p-2">
                        <?php if (isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="loginForm" novalidate>
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                            <div class="mb-4">
                                <label class="form-label fw-bold text-center d-block mb-3"
                                    style="color: #333; font-size: 1.1rem;">Login As:</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="user-type-card employee-card" data-value="user">
                                            <input class="form-check-input d-none" type="radio" name="user_type"
                                                id="employee" value="user" checked>
                                            <label
                                                class="form-check-label w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3"
                                                for="employee" style="cursor: pointer;">
                                                <i class="fas fa-user fa-2x mb-2" style="color: #667eea;"></i>
                                                <span class="fw-bold" style="color: #333;">Employee</span>
                                                <small class="text-muted">Staff Login</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="user-type-card admin-card" data-value="admin">
                                            <input class="form-check-input d-none" type="radio" name="user_type"
                                                id="admin" value="admin">
                                            <label
                                                class="form-check-label w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3"
                                                for="admin" style="cursor: pointer;">
                                                <i class="fas fa-user-shield fa-2x mb-2" style="color: #764ba2;"></i>
                                                <span class="fw-bold" style="color: #333;">Admin</span>
                                                <small class="text-muted">Administrator</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="username" name="username"
                                    placeholder="Username" required autocomplete="username"
                                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                                <label for="username">
                                    <i class="fas fa-user me-2"></i>Username
                                </label>
                            </div>

                            <div class="form-floating mb-4 position-relative">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Password" required autocomplete="current-password">
                                <label for="password">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <i class="fas fa-eye password-toggle" id="passwordToggle"></i>
                            </div>

                            <div class="mb-3 d-flex justify-content-center">
                                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                        </form>
                        <div>
                        </div>
                    </div>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
            <script>
            // Form validation enhancement
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                const username = document.getElementById('username').value.trim();
                const password = document.getElementById('password').value.trim();

                if (!username || !password) {
                    e.preventDefault();
                    alert('Please fill in all fields.');
                    return false;
                }

                // Show loading state
                const submitBtn = this.querySelector('.btn-login');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
                submitBtn.disabled = true;

                // Re-enable after 5 seconds (in case of error)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            });

            // Auto-focus username field
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('username').focus();
            });

            // Password visibility toggle
            document.getElementById('passwordToggle').addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = this;

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            });
            </script>
</body>

</html>