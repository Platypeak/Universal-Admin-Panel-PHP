<?php
/**
 * UAP - User Registration
 */

define('UAP_APP', true);
require_once 'admin/config/config.php';
require_once 'admin/includes/functions.php';
require_once 'admin/includes/auth.php';
require_once 'admin/includes/maintenance.php';

// Check maintenance mode
checkMaintenanceMode();

// Check if registration is allowed
$db = getDB();
try {
    $setting = $db->queryOne("SELECT setting_value FROM settings WHERE setting_key = 'allow_registration'");
    if ($setting && $setting['setting_value'] == '0') {
        setFlashMessage('Registration is currently disabled.', 'error');
        redirect('index.php');
    }
} catch (Exception $e) {
    // If settings table doesn't exist, allow registration
}

// If already logged in, redirect to admin
if (isLoggedIn()) {
    redirect(ADMIN_URL . 'index.php');
}

$errors = [];
$success = '';

// Handle registration
if (isPost()) {
    // Validate CSRF token
    if (!validateCSRFToken(post('csrf_token'))) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        // Get form data
        $username = post('username');
        $email = post('email');
        $full_name = post('full_name');
        $password = post('password');
        $confirm_password = post('confirm_password');

        // Validate username
        if (empty($username)) {
            $errors[] = 'Username is required';
        } else {
            $usernameValidation = validateUsername($username);
            if (!$usernameValidation['valid']) {
                $errors = array_merge($errors, $usernameValidation['errors']);
            } else {
                // Check if username exists
                $db = getDB();
                $existingUser = $db->queryOne("SELECT id FROM users WHERE username = ?", [$username]);
                if ($existingUser) {
                    $errors[] = 'Username already exists';
                }
            }
        }

        // Validate email
        if (empty($email)) {
            $errors[] = 'Email is required';
        } elseif (!isValidEmail($email)) {
            $errors[] = 'Invalid email format';
        } else {
            // Check if email exists
            $db = getDB();
            $existingEmail = $db->queryOne("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existingEmail) {
                $errors[] = 'Email already registered';
            }
        }

        // Validate full name
        if (empty($full_name)) {
            $errors[] = 'Full name is required';
        }

        // Validate password
        if (empty($password)) {
            $errors[] = 'Password is required';
        } else {
            $passwordValidation = validatePassword($password);
            if (!$passwordValidation['valid']) {
                $errors = array_merge($errors, $passwordValidation['errors']);
            }
        }

        // Validate confirm password
        if (empty($confirm_password)) {
            $errors[] = 'Please confirm your password';
        } elseif ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match';
        }

        // If no errors, create user
        if (empty($errors)) {
            try {
                $db = getDB();
                $db->beginTransaction();

                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $sql = "INSERT INTO users (username, email, password, full_name, status, created_at, updated_at) 
                        VALUES (?, ?, ?, ?, 'active', NOW(), NOW())";
                
                if ($db->execute($sql, [$username, $email, $hashedPassword, $full_name])) {
                    $userId = $db->lastInsertId();

                    // Assign default role (usually "User" or lowest permission role)
                    $defaultRole = $db->queryOne("SELECT id FROM roles WHERE name = 'User' OR name = 'Viewer' ORDER BY id ASC LIMIT 1");
                    if ($defaultRole) {
                        $db->execute("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)", [$userId, $defaultRole['id']]);
                    }

                    // Log activity
                    $db->execute("INSERT INTO activity_logs (user_id, action, module, details, ip_address, user_agent, created_at) 
                                  VALUES (?, 'register', 'auth', ?, ?, ?, NOW())", 
                                 [$userId, "New user registered: {$username}", getUserIP(), getUserAgent()]);

                    $db->commit();

                    setFlashMessage("Registration successful! Please login with your credentials.", 'success');
                    redirect('admin/login.php');
                } else {
                    throw new Exception('Failed to create user account');
                }
            } catch (Exception $e) {
                $db->rollback();
                $errors[] = 'Registration failed: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
        }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .register-header i {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .register-header h2 {
            margin: 0;
            font-weight: 700;
        }

        .register-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .input-group-text {
            background: white;
            border: 2px solid #e2e8f0;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .text-center a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .text-center a:hover {
            text-decoration: underline;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e2e8f0;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
            color: #718096;
        }

        .password-requirements {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 5px;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h2>Create Account</h2>
                <p style="margin: 10px 0 0 0; opacity: 0.95;">Join <?php echo APP_NAME; ?> today</p>
            </div>
            
            <div class="register-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <h6 style="margin: 0 0 10px 0;"><i class="fas fa-exclamation-circle"></i> Please fix the following errors:</h6>
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <!-- Full Name -->
                    <div class="form-group">
                        <label class="form-label" for="full_name">
                            <i class="fas fa-user"></i> Full Name
                        </label>
                        <input type="text" name="full_name" id="full_name" class="form-control" 
                               value="<?php echo htmlspecialchars(post('full_name', '')); ?>" 
                               placeholder="Enter your full name" required>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label class="form-label" for="username">
                            <i class="fas fa-at"></i> Username
                        </label>
                        <input type="text" name="username" id="username" class="form-control" 
                               value="<?php echo htmlspecialchars(post('username', '')); ?>" 
                               placeholder="Choose a username" 
                               pattern="[a-zA-Z0-9_]+" 
                               minlength="3" 
                               maxlength="50" required>
                        <div class="password-requirements">3-50 characters, letters, numbers, underscore only</div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?php echo htmlspecialchars(post('email', '')); ?>" 
                               placeholder="Enter your email" required>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Create a password" minlength="8" required>
                        <div class="password-requirements">Min 8 characters, include uppercase, lowercase, number</div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">
                            <i class="fas fa-lock"></i> Confirm Password
                        </label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" 
                               placeholder="Re-enter your password" minlength="8" required>
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>

                <div class="divider">
                    <span>Already have an account?</span>
                </div>

                <div class="text-center">
                    <a href="admin/login.php"><i class="fas fa-sign-in-alt"></i> Login Here</a>
                </div>
            </div>
        </div>

        <div class="back-home">
            <a href="index.php">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Password Match Validation -->
    <script>
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');

        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
