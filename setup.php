<?php
/**
 * UAP - Installation & Setup Script
 * 
 * This script guides users through the initial setup process:
 * 1. Database connection configuration
 * 2. Database and tables creation
 * 3. Admin user creation
 * 4. Permissions synchronization
 * 
 * IMPORTANT: Delete this file after successful installation for security!
 */

// Check if already installed
if (file_exists('admin/.installed')) {
    die('
   
    ');
}

// Start session for multi-step setup
session_start();

// Define constants
define('UAP_APP', true);
define('SETUP_MODE', true);

// Setup step tracking
$currentStep = $_SESSION['setup_step'] ?? 1;
$errors = [];
$success = [];
$configCode = ''; // Store config code for manual copy

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ============================================
    // STEP 1: Database Connection Configuration
    // ============================================
    if (isset($_POST['step1'])) {
        $dbHost = trim($_POST['db_host'] ?? '');
        $dbName = trim($_POST['db_name'] ?? '');
        $dbUser = trim($_POST['db_user'] ?? '');
        $dbPass = $_POST['db_pass'] ?? '';
        
        // Validate inputs
        if (empty($dbHost)) $errors[] = "Database host is required";
        if (empty($dbName)) $errors[] = "Database name is required";
        if (empty($dbUser)) $errors[] = "Database username is required";
        
        if (empty($errors)) {
            // Test connection
            try {
                $testConn = new PDO(
                    "mysql:host=$dbHost;charset=utf8mb4",
                    $dbUser,
                    $dbPass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                
                // Check if database exists, create if not
                $dbExists = $testConn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbName'")->rowCount() > 0;
                
                if (!$dbExists) {
                    $testConn->exec("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $success[] = "Database '$dbName' created successfully!";
                } else {
                    $success[] = "Connected to existing database '$dbName'";
                }
                
                // Save credentials to session
                $_SESSION['db_config'] = [
                    'host' => $dbHost,
                    'name' => $dbName,
                    'user' => $dbUser,
                    'pass' => $dbPass
                ];
                
                // Move to step 2
                $_SESSION['setup_step'] = 2;
                $currentStep = 2;
                
            } catch (PDOException $e) {
                $errors[] = "Database connection failed: " . $e->getMessage();
            }
        }
    }
    
    // ============================================
    // STEP 2: Import Database Tables
    // ============================================
    elseif (isset($_POST['step2'])) {
        $config = $_SESSION['db_config'] ?? null;
        
        if (!$config) {
            $errors[] = "Database configuration not found. Please start from Step 1.";
        } else {
            try {
                // Connect to database
                $pdo = new PDO(
                    "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
                    $config['user'],
                    $config['pass'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
                    ]
                );
                
                // Read SQL files
                $sqlFiles = [
                    'admin/database/database_clean.sql',  // Use clean version without seed data
                    'admin/database/settings.sql'
                ];
                
                $totalQueries = 0;
                
                foreach ($sqlFiles as $sqlFile) {
                    if (file_exists($sqlFile)) {
                        $sql = file_get_contents($sqlFile);
                        
                        // Remove comments
                        $sql = preg_replace('/--[^\n]*\n/', "\n", $sql);
                        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
                        
                        // Split by semicolon but keep multi-line statements together
                        $queries = [];
                        $currentQuery = '';
                        $lines = explode("\n", $sql);
                        
                        foreach ($lines as $line) {
                            $line = trim($line);
                            
                            // Skip empty lines
                            if (empty($line)) {
                                continue;
                            }
                            
                            $currentQuery .= ' ' . $line;
                            
                            // Check if line ends with semicolon
                            if (substr($line, -1) === ';') {
                                $currentQuery = trim($currentQuery);
                                if (!empty($currentQuery)) {
                                    $queries[] = $currentQuery;
                                }
                                $currentQuery = '';
                            }
                        }
                        
                        // Add last query if not empty
                        if (!empty(trim($currentQuery))) {
                            $queries[] = trim($currentQuery);
                        }
                        
                        // Execute each query
                        foreach ($queries as $query) {
                            if (!empty($query)) {
                                // Skip SHOW and SELECT statements (they're just for info)
                                $queryUpper = strtoupper(trim($query));
                                if (strpos($queryUpper, 'SHOW ') === 0 || 
                                    strpos($queryUpper, 'SELECT ') === 0) {
                                    continue;
                                }
                                
                                // Skip INSERT INTO user_roles and sample user inserts (setup wizard will create admin)
                                if (strpos($queryUpper, 'INSERT INTO `USER_ROLES`') === 0 ||
                                    strpos($queryUpper, 'INSERT INTO `USERS`') === 0 ||
                                    strpos($queryUpper, 'INSERT INTO `ACTIVITY_LOGS`') === 0) {
                                    continue;
                                }
                                
                                try {
                                    $pdo->exec($query);
                                    $totalQueries++;
                                } catch (PDOException $e) {
                                    // Only show errors for critical queries (DROP, CREATE, INSERT INTO roles/permissions)
                                    if (strpos($queryUpper, 'DROP ') === 0 || 
                                        strpos($queryUpper, 'CREATE ') === 0 ||
                                        strpos($queryUpper, 'INSERT INTO `ROLES`') === 0 ||
                                        strpos($queryUpper, 'INSERT INTO `PERMISSIONS`') === 0 ||
                                        strpos($queryUpper, 'INSERT INTO `ROLE_PERMISSIONS`') === 0) {
                                        $errors[] = "Query error: " . $e->getMessage() . " (Query: " . substr($query, 0, 50) . "...)";
                                    }
                                }
                            }
                        }
                        
                        $success[] = "Imported: " . basename($sqlFile);
                    } else {
                        $errors[] = "SQL file not found: $sqlFile";
                    }
                }
                
                if (empty($errors)) {
                    $success[] = "Successfully executed $totalQueries SQL queries!";
                    $success[] = "All database tables created successfully!";
                    
                    // Move to step 3
                    $_SESSION['setup_step'] = 3;
                    $currentStep = 3;
                } else {
                    $errors[] = "Some queries failed. Please check the errors above.";
                }
                
            } catch (PDOException $e) {
                $errors[] = "Database connection failed: " . $e->getMessage();
            }
        }
    }
    
    // ============================================
    // STEP 3: Create Admin User
    // ============================================
    elseif (isset($_POST['step3'])) {
        $config = $_SESSION['db_config'] ?? null;
        
        if (!$config) {
            $errors[] = "Database configuration not found. Please start from Step 1.";
        } else {
            $username = trim($_POST['admin_username'] ?? '');
            $email = trim($_POST['admin_email'] ?? '');
            $password = $_POST['admin_password'] ?? '';
            $confirmPassword = $_POST['admin_password_confirm'] ?? '';
            $fullName = trim($_POST['admin_fullname'] ?? '');
            
            // Validate inputs
            if (empty($username)) $errors[] = "Username is required";
            if (empty($email)) $errors[] = "Email is required";
            if (empty($password)) $errors[] = "Password is required";
            if (empty($fullName)) $errors[] = "Full name is required";
            
            if (!empty($username) && strlen($username) < 3) {
                $errors[] = "Username must be at least 3 characters";
            }
            
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email address";
            }
            
            if (!empty($password) && strlen($password) < 6) {
                $errors[] = "Password must be at least 6 characters";
            }
            
            if ($password !== $confirmPassword) {
                $errors[] = "Passwords do not match";
            }
            
            if (empty($errors)) {
                try {
                    // Connect to database
                    $pdo = new PDO(
                        "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
                        $config['user'],
                        $config['pass'],
                        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                    );
                    
                    $pdo->beginTransaction();
                    
                    // Create Super Admin role if not exists
                    $roleStmt = $pdo->prepare("INSERT INTO roles (name, description, is_default) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
                    $roleStmt->execute(['Super Admin', 'Full system access with all permissions', 0]);
                    $roleId = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM roles WHERE name = 'Super Admin'")->fetchColumn();
                    
                    // Create admin user
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $userStmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, status) VALUES (?, ?, ?, ?, 'active')");
                    $userStmt->execute([$username, $email, $hashedPassword, $fullName]);
                    $userId = $pdo->lastInsertId();
                    
                    // Assign Super Admin role to user
                    $userRoleStmt = $pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");
                    $userRoleStmt->execute([$userId, $roleId]);
                    
                    $pdo->commit();
                    
                    $success[] = "Admin user created successfully!";
                    $success[] = "Username: $username";
                    $success[] = "Role: Super Admin";
                    
                    // Save admin ID for step 4
                    $_SESSION['admin_user_id'] = $userId;
                    $_SESSION['admin_role_id'] = $roleId;
                    
                    // Move to step 4
                    $_SESSION['setup_step'] = 4;
                    $currentStep = 4;
                    
                } catch (PDOException $e) {
                    $errors[] = "Failed to create admin user: " . $e->getMessage();
                }
            }
        }
    }
    
    // ============================================
    // STEP 4: Sync Permissions
    // ============================================
    elseif (isset($_POST['step4'])) {
        $config = $_SESSION['db_config'] ?? null;
        
        if (!$config) {
            $errors[] = "Database configuration not found. Please start from Step 1.";
        } else {
            try {
                // Connect to database
                $pdo = new PDO(
                    "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
                    $config['user'],
                    $config['pass'],
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                
                // Load features
                $features = include 'admin/config/features.php';
                
                // Collect all permissions from features.php
                $allPermissions = [];
                foreach ($features as $featureKey => $feature) {
                    $module = $featureKey;
                    
                    // Single permission feature
                    if (isset($feature['permission'])) {
                        $permName = $feature['permission'];
                        $allPermissions[$permName] = [
                            'display_name' => $feature['name'] ?? $permName,
                            'description' => "Access to " . ($feature['name'] ?? $permName),
                            'module' => $module
                        ];
                    }
                    
                    // Multiple permissions feature
                    if (isset($feature['permissions'])) {
                        foreach ($feature['permissions'] as $permName => $displayName) {
                            $allPermissions[$permName] = [
                                'display_name' => $displayName,
                                'description' => $displayName,
                                'module' => $module
                            ];
                        }
                    }
                    
                    // Submenu permissions
                    if (isset($feature['submenu'])) {
                        foreach ($feature['submenu'] as $submenuItem) {
                            if (isset($submenuItem['permission'])) {
                                $permName = $submenuItem['permission'];
                                if (!isset($allPermissions[$permName])) {
                                    $allPermissions[$permName] = [
                                        'display_name' => $submenuItem['name'],
                                        'description' => "Access to " . $submenuItem['name'],
                                        'module' => $module
                                    ];
                                }
                            }
                        }
                    }
                }
                
                // Insert permissions
                $insertedCount = 0;
                $stmt = $pdo->prepare("INSERT INTO permissions (name, display_name, description, module, status) VALUES (?, ?, ?, ?, 'active') ON DUPLICATE KEY UPDATE display_name = VALUES(display_name), description = VALUES(description), module = VALUES(module)");
                
                foreach ($allPermissions as $permName => $permData) {
                    $stmt->execute([
                        $permName,
                        $permData['display_name'],
                        $permData['description'],
                        $permData['module']
                    ]);
                    $insertedCount++;
                }
                
                $success[] = "Synced $insertedCount permissions successfully!";
                
                // Assign all permissions to Super Admin role
                $roleId = $_SESSION['admin_role_id'] ?? null;
                if ($roleId) {
                    // Get all permission IDs
                    $permissionIds = $pdo->query("SELECT id FROM permissions")->fetchAll(PDO::FETCH_COLUMN);
                    
                    // Assign to Super Admin role
                    $assignStmt = $pdo->prepare("INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
                    foreach ($permissionIds as $permId) {
                        $assignStmt->execute([$roleId, $permId]);
                    }
                    
                    $success[] = "All permissions assigned to Super Admin role!";
                }
                
                // Store database credentials for user to manually update config.php
                $_SESSION['db_credentials'] = [
                    'host' => $config['host'],
                    'name' => $config['name'],
                    'user' => $config['user'],
                    'pass' => $config['pass']
                ];
                
                $success[] = "Permissions synced successfully!";
                
                // Create .installed file to prevent re-running setup
                @file_put_contents('admin/.installed', date('Y-m-d H:i:s'));
                
                // Move to step 5 (completion)
                $_SESSION['setup_step'] = 5;
                $currentStep = 5;
                
            } catch (Exception $e) {
                $errors[] = "Permission sync failed: " . $e->getMessage();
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
    <title>UAP - Installation Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .setup-container {
            max-width: 700px;
            margin: 0 auto;
        }
        
        .setup-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .setup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .setup-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }
        
        .setup-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        
        .setup-body {
            padding: 40px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
            flex: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .step.active .step-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .step.completed .step-number {
            background: #28a745;
            color: white;
        }
        
        .step-label {
            font-size: 0.75rem;
            color: #999;
            text-align: center;
        }
        
        .step.active .step-label {
            color: #667eea;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .completion-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card">
            <div class="setup-header">
                <h1><i class="fas fa-shield-alt"></i> UAP Setup</h1>
                <p>Universal Admin Panel - Installation Wizard</p>
            </div>
            
            <div class="setup-body">
                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step <?php echo $currentStep >= 1 ? 'active' : ''; ?> <?php echo $currentStep > 1 ? 'completed' : ''; ?>">
                        <div class="step-number"><?php echo $currentStep > 1 ? '<i class="fas fa-check"></i>' : '1'; ?></div>
                        <div class="step-label">Database</div>
                    </div>
                    <div class="step <?php echo $currentStep >= 2 ? 'active' : ''; ?> <?php echo $currentStep > 2 ? 'completed' : ''; ?>">
                        <div class="step-number"><?php echo $currentStep > 2 ? '<i class="fas fa-check"></i>' : '2'; ?></div>
                        <div class="step-label">Tables</div>
                    </div>
                    <div class="step <?php echo $currentStep >= 3 ? 'active' : ''; ?> <?php echo $currentStep > 3 ? 'completed' : ''; ?>">
                        <div class="step-number"><?php echo $currentStep > 3 ? '<i class="fas fa-check"></i>' : '3'; ?></div>
                        <div class="step-label">Admin</div>
                    </div>
                    <div class="step <?php echo $currentStep >= 4 ? 'active' : ''; ?> <?php echo $currentStep > 4 ? 'completed' : ''; ?>">
                        <div class="step-number"><?php echo $currentStep > 4 ? '<i class="fas fa-check"></i>' : '4'; ?></div>
                        <div class="step-label">Permissions</div>
                    </div>
                    <div class="step <?php echo $currentStep >= 5 ? 'active' : ''; ?>">
                        <div class="step-number">5</div>
                        <div class="step-label">Complete</div>
                    </div>
                </div>
                
                <!-- Alerts -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-triangle"></i> Error!</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <strong><i class="fas fa-check-circle"></i> Success!</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($success as $msg): ?>
                                <li><?php echo htmlspecialchars($msg); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <!-- Step Content -->
                
                <?php if ($currentStep == 1): ?>
                    <!-- STEP 1: Database Connection -->
                    <h4 class="mb-3"><i class="fas fa-database"></i> Database Connection</h4>
                    <div class="info-box">
                        <strong><i class="fas fa-info-circle"></i> Before you start:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Create a MySQL database or have credentials ready</li>
                            <li>Ensure your MySQL server is running</li>
                            <li>Database will be created automatically if it doesn't exist</li>
                        </ul>
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Database Host</label>
                            <input type="text" name="db_host" class="form-control" value="localhost" required>
                            <small class="text-muted">Usually "localhost" or "127.0.0.1"</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Database Name</label>
                            <input type="text" name="db_name" class="form-control" value="uap_db" required>
                            <small class="text-muted">Name for your database (will be created if doesn't exist)</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Database Username</label>
                            <input type="text" name="db_user" class="form-control" value="root" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Database Password</label>
                            <input type="password" name="db_pass" class="form-control" placeholder="Leave empty if no password">
                        </div>
                        
                        <button type="submit" name="step1" class="btn btn-primary w-100">
                            <i class="fas fa-arrow-right"></i> Test Connection & Continue
                        </button>
                    </form>
                    
                <?php elseif ($currentStep == 2): ?>
                    <!-- STEP 2: Import Tables -->
                    <h4 class="mb-3"><i class="fas fa-table"></i> Import Database Tables</h4>
                    <div class="info-box">
                        <strong><i class="fas fa-info-circle"></i> What will be created:</strong>
                        <ul class="mb-0 mt-2">
                            <li><strong>users</strong> - User accounts</li>
                            <li><strong>roles</strong> - User roles</li>
                            <li><strong>permissions</strong> - System permissions</li>
                            <li><strong>user_roles</strong> - User-role assignments</li>
                            <li><strong>role_permissions</strong> - Role-permission assignments</li>
                            <li><strong>activity_logs</strong> - Activity tracking</li>
                            <li><strong>settings</strong> - System configuration</li>
                        </ul>
                    </div>
                    
                    <form method="POST">
                        <button type="submit" name="step2" class="btn btn-primary w-100">
                            <i class="fas fa-download"></i> Import Database Tables
                        </button>
                    </form>
                    
                <?php elseif ($currentStep == 3): ?>
                    <!-- STEP 3: Create Admin User -->
                    <h4 class="mb-3"><i class="fas fa-user-shield"></i> Create Admin Account</h4>
                    <div class="info-box">
                        <strong><i class="fas fa-info-circle"></i> Important:</strong><br>
                        This will be your main administrator account with full access to all features.
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="admin_fullname" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="admin_username" class="form-control" required minlength="3">
                            <small class="text-muted">At least 3 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="admin_email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="admin_password" class="form-control" required minlength="6">
                            <small class="text-muted">At least 6 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="admin_password_confirm" class="form-control" required minlength="6">
                        </div>
                        
                        <button type="submit" name="step3" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus"></i> Create Admin Account
                        </button>
                    </form>
                    
                <?php elseif ($currentStep == 4): ?>
                    <!-- STEP 4: Sync Permissions -->
                    <h4 class="mb-3"><i class="fas fa-sync"></i> Synchronize Permissions</h4>
                    <div class="info-box">
                        <strong><i class="fas fa-info-circle"></i> What will happen:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Load all permissions from features configuration</li>
                            <li>Insert permissions into database</li>
                            <li>Assign all permissions to Super Admin role</li>
                            <li>Create installation lock file (.installed)</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong><i class="fas fa-info-circle"></i> Note:</strong> After completion, you'll need to manually update <code>admin/config/config.php</code> with your database credentials.
                    </div>
                    
                    <form method="POST">
                        <button type="submit" name="step4" class="btn btn-primary w-100">
                            <i class="fas fa-cogs"></i> Sync Permissions & Finalize
                        </button>
                    </form>
                    
                <?php elseif ($currentStep == 5): ?>
                    <!-- STEP 5: Completion -->
                    <div class="text-center">
                        <div class="success-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4 class="mb-3">Installation Complete!</h4>
                        <p class="mb-4">Your UAP has been successfully installed and configured.</p>
                        
                        <!-- Configuration Instructions -->
                        <div class="alert alert-info text-start">
                            <strong><i class="fas fa-cog"></i> Final Configuration Step:</strong><br>
                            Please manually update your database configuration in <code>admin/config/config.php</code>
                        </div>
                        
                        <?php if (isset($_SESSION['db_credentials'])): ?>
                        <div class="text-start mb-4">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-database"></i> Your Database Credentials
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm mb-0">
                                        <tr>
                                            <td><strong>Database Host:</strong></td>
                                            <td><code><?php echo htmlspecialchars($_SESSION['db_credentials']['host']); ?></code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Database Name:</strong></td>
                                            <td><code><?php echo htmlspecialchars($_SESSION['db_credentials']['name']); ?></code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Database User:</strong></td>
                                            <td><code><?php echo htmlspecialchars($_SESSION['db_credentials']['user']); ?></code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Database Password:</strong></td>
                                            <td><code><?php echo htmlspecialchars($_SESSION['db_credentials']['pass']); ?></code></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mt-3">
                                <strong><i class="fas fa-exclamation-triangle"></i> Important:</strong><br>
                                Open <code>admin/config/config.php</code> and update the <strong>DATABASE CONFIGURATION</strong> section (around line 56-80) with your credentials above.
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-danger text-start">
                            <strong><i class="fas fa-exclamation-triangle"></i> Security Notice:</strong><br>
                            For security reasons, please <strong>DELETE</strong> the <code>setup.php</code> file from your server immediately!
                        </div>
                        
                        <div class="info-box text-start">
                            <strong><i class="fas fa-info-circle"></i> What's Next?</strong>
                            <ol class="mb-0 mt-2">
                                <li><strong>Update <code>admin/config/config.php</code> with your database credentials shown above</strong></li>
                                <li>Delete <code>setup.php</code> file for security</li>
                                <li>Login to admin panel</li>
                                <li>Configure system settings</li>
                                <li>Create additional users and roles</li>
                                <li>Customize your admin panel</li>
                            </ol>
                        </div>
                        
                        <div class="completion-actions mt-4">
                            <a href="admin/login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Go to Admin Login
                            </a>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home"></i> View Frontend
                            </a>
                        </div>
                    </div>
                    
                <?php endif; ?>
                
            </div>
        </div>
        
        <div class="text-center mt-3">
            <small class="text-white">
                <i class="fas fa-shield-alt"></i> UAP v1.0.0 - Universal Admin Panel
            </small>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
