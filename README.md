# 🛡️ UAP - Universal Admin Panel

**Professional Role-Based Access Control (RBAC) System for PHP**

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://codecanyon.net)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/license-CodeCanyon-green.svg)](https://codecanyon.net)

---

## 📋 Table of Contents

- [Introduction](#-introduction)
- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Configuration](#️-configuration)
- [File Structure](#-file-structure)
- [User Guide](#-user-guide)
- [Developer Guide](#-developer-guide)
- [Security](#-security)
- [FAQ](#-faq)
- [Support](#-support)

---

## 🎯 Introduction

**UAP (Universal Admin Panel)** is a production-ready administrative system with complete Role-Based Access Control (RBAC). Built with modern PHP and Bootstrap 5, it provides everything you need to manage users, roles, and permissions in your application.

### What You Get

✅ **Complete RBAC System** - Users, Roles, Permissions with granular control  
✅ **Dynamic Permissions** - Auto-sync from features configuration  
✅ **Activity Logging** - Track every action with IP and user agent  
✅ **Modern UI** - Bootstrap 5 with responsive design  
✅ **Security First** - CSRF protection, password hashing, session management  
✅ **Easy Setup** - 5-minute installation wizard  
✅ **Frontend Included** - Landing page and user registration  
✅ **System Settings** - Configure app name, timezone, maintenance mode  
✅ **Well Documented** - Clean code with comprehensive documentation  

### Perfect For

- Multi-user applications
- SaaS platforms
- Enterprise systems
- Agency projects
- Startups needing a solid foundation

---

## ✨ Features

### 🔐 Core Features

**User Management**
- Complete CRUD operations
- User status (active, inactive, banned)
- Profile management
- Password change functionality
- Role assignment

**Role Management**
- Create unlimited roles
- Assign permissions to roles
- Default role for new users
- Role descriptions

**Permission Management**
- Dynamic permission sync
- Module-based organization
- Granular access control
- Permission status tracking

**Activity Logging**
- Automatic action tracking
- IP address recording
- User agent logging
- Searchable logs
- Real-time activity feed

**System Settings**
- Application name & tagline
- Items per page
- Session lifetime
- Date/time formats
- Timezone
- Registration toggle
- Maintenance mode

### 🎨 UI Features

- Modern dashboard with stats
- Dynamic sidebar navigation
- Permission-based menu display
- Responsive design
- AJAX-powered features
- Toast notifications
- Loading indicators

### 🛡️ Security Features

- SQL injection prevention (PDO prepared statements)
- XSS protection (output escaping)
- CSRF protection (token validation)
- Password hashing (bcrypt)
- Session management
- Permission-based access control
- Maintenance mode with bypass

### 🌐 Frontend

- Professional landing page
- User registration page
- Login integration
- Maintenance mode support
- Fully customizable

---

## 💻 Requirements

### Server Requirements

- **PHP**: 7.4 or higher (PHP 8.0+ recommended)
- **MySQL**: 5.7 or higher
- **Web Server**: Apache 2.4+ or Nginx
- **Memory**: 128MB minimum

### PHP Extensions

```
- PDO
- PDO_MySQL
- mbstring
- session
- json
- openssl
```

### Recommended: XAMPP 8.0+

Download from: https://www.apachefriends.org/

---

## 🚀 Installation

### Step 1: Upload Files

**For XAMPP (Local):**
- Copy `uap` folder to `C:/xampp/htdocs/` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)

**For Live Server:**
- Upload via FTP to your `public_html` directory
- Set permissions: Folders `755`, Files `644`

### Step 2: Create Database

Using phpMyAdmin:
1. Open http://localhost/phpmyadmin
2. Click "New" 
3. Database name: `uap_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 3: Run Installation Wizard

1. Open browser: `http://localhost/uap/setup.php`

2. **Step 1 - Database Connection**
   - Host: `localhost`
   - Database: `uap_db`
   - Username: `root` (XAMPP) or your username
   - Password: (empty for XAMPP) or your password
   - Click "Test Connection & Continue"

3. **Step 2 - Import Tables**
   - Automatically creates 7 tables
   - Click "Import Database Tables"

4. **Step 3 - Create Admin**
   - Enter your admin details
   - Username, email, password
   - Click "Create Admin Account"

5. **Step 4 - Sync Permissions**
   - Loads all permissions from features.php
   - Assigns to Super Admin role
   - Click "Sync Permissions & Finalize"

6. **Step 5 - Complete**
   - Note your database credentials
   - Update `admin/config/config.php` (see below)
   - Delete `setup.php` file
   - Click "Go to Admin Login"

### Step 4: Configure Database

Open `admin/config/config.php` and update the **DATABASE CONFIGURATION** section (around line 56):

```php
if (IS_XAMPP) {
    // XAMPP Configuration
    define('DB_HOST', 'localhost');        // Your host from setup
    define('DB_NAME', 'uap_db');           // Your database name
    define('DB_USER', 'root');             // Your username
    define('DB_PASS', '');                 // Your password
    define('DB_CHARSET', 'utf8mb4');
    define('ENVIRONMENT', 'development');
} else {
    // Production Configuration
    define('DB_HOST', 'localhost');        // Your host from setup
    define('DB_NAME', 'uap_db');           // Your database name  
    define('DB_USER', 'your_db_user');     // Your username
    define('DB_PASS', 'your_db_password'); // Your password
    define('DB_CHARSET', 'utf8mb4');
    define('ENVIRONMENT', 'production');
}
```

Save the file.

### Step 5: Login

Navigate to: `http://localhost/uap/admin/login.php`

Enter your admin credentials and you're in! 🎉

---

## ⚙️ Configuration

### Main Config File: `admin/config/config.php`

This is your central configuration hub. All settings are here.

### Important Settings to Update

#### 1. Application Settings

```php
define('APP_NAME', 'UAP - Universal Admin Panel');  // Change to your brand
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/uap/');          // Update for production
```

**For Production:**
```php
define('APP_URL', 'https://yourdomain.com/');
```

#### 2. Database Settings

Already covered in installation. Update when:
- Moving to different server
- Database credentials change
- Migrating to production

#### 3. Session Settings

```php
define('SESSION_LIFETIME', 3600 * 2);  // 2 hours in seconds
define('SESSION_NAME', 'UAP_SESSION');
```

**Adjust session lifetime:**
- Longer sessions: `3600 * 8` (8 hours)
- Shorter for security: `1800` (30 minutes)

#### 4. Security Settings

```php
define('PASSWORD_HASH_COST', 10);          // Higher = more secure
define('MAX_LOGIN_ATTEMPTS', 5);           // Failed login limit
define('LOGIN_TIMEOUT', 900);              // 15 min lockout
```

#### 5. Pagination

```php
define('ITEMS_PER_PAGE', 10);     // Records per page
```

#### 6. Date & Time

```php
date_default_timezone_set('UTC');  // Change to your timezone

// Examples:
// 'America/New_York'
// 'Europe/London'
// 'Asia/Kolkata'
// 'Australia/Sydney'
```

**Date Formats:**
```php
define('DISPLAY_DATE_FORMAT', 'M d, Y');           // Dec 25, 2025
define('DISPLAY_DATETIME_FORMAT', 'M d, Y h:i A'); // Dec 25, 2025 3:30 PM
```

#### 7. Maintenance Mode

```php
define('MAINTENANCE_MODE', false);  // Set true to enable
```

When enabled:
- Frontend shows maintenance page
- Admin area remains accessible
- Users with `maintenance.bypass` permission can access

#### 8. Feature Flags

```php
define('ENABLE_REGISTRATION', true);      // Allow new user registration
define('ENABLE_PASSWORD_RESET', true);    // Password reset (ready)
define('ENABLE_LOGGING', true);           // Activity logging
```

---

## 📁 File Structure

```
uap/
│
├── 📁 admin/                          # Admin Panel
│   ├── 📁 ajax/                       # AJAX endpoints
│   │   └── get-recent-activities.php
│   │
│   ├── 📁 assets/                     # Admin assets
│   │   ├── css/style.css
│   │   └── js/script.js
│   │
│   ├── 📁 config/                     # ⚙️ Configuration
│   │   ├── config.php                 # Main config (EDIT THIS)
│   │   ├── database.php               # Database class
│   │   └── features.php               # Features & permissions
│   │
│   ├── 📁 database/                   # SQL files
│   │   ├── database.sql               # Full schema
│   │   ├── database_clean.sql         # Clean schema (for setup)
│   │   └── settings.sql               # Settings table
│   │
│   ├── 📁 includes/                   # Core files
│   │   ├── auth.php                   # Authentication
│   │   ├── functions.php              # Helper functions
│   │   ├── header.php                 # Admin header
│   │   ├── footer.php                 # Admin footer
│   │   ├── sidebar.php                # Dynamic sidebar
│   │   └── maintenance.php            # Maintenance mode
│   │
│   ├── 📁 modules/                    # Feature modules
│   │   ├── users/                     # User management
│   │   │   ├── list.php
│   │   │   ├── add.php
│   │   │   ├── edit.php
│   │   │   └── delete.php
│   │   ├── roles/                     # Role management
│   │   ├── permissions/               # Permission management
│   │   ├── logs/                      # Activity logs
│   │   ├── profile/                   # User profile
│   │   └── settings/                  # System settings
│   │
│   ├── index.php                      # Dashboard
│   ├── login.php                      # Login page
│   └── logout.php                     # Logout
│
├── 📁 assets/                         # Frontend assets
├── index.php                          # Landing page
├── register.php                       # Registration page
├── setup.php                          # Installation wizard
└── README.md                          # This file
```

### Key Files to Know

| File | Purpose | Edit? |
|------|---------|-------|
| `admin/config/config.php` | Main configuration | ✅ YES |
| `admin/config/features.php` | Add new features/permissions | ✅ YES |
| `admin/config/database.php` | Database connection class | ❌ NO |
| `admin/includes/auth.php` | Authentication logic | ❌ NO |
| `admin/includes/functions.php` | Helper functions | ⚠️ Extend only |

---

## 👥 User Guide

### Admin Panel Access

**URL:** `http://localhost/uap/admin/login.php`

### Dashboard

After login, you'll see:
- **Statistics Cards**: Users, Roles, Permissions counts
- **Recent Users**: Last 5 registered users
- **Recent Activity**: Latest system activities
- **Quick Actions**: Access to main features

All sections are permission-gated. You only see what you have access to.

### User Management

**Location:** Sidebar → User Management → All Users

**Features:**
- View all users in paginated table
- Search users by name, email, or username
- Add new users with role assignment
- Edit user details and change passwords
- Delete users (with confirmation)
- View user status (Active, Inactive, Banned)

**Permissions Required:**
- `user.view` - View users
- `user.create` - Add users
- `user.edit` - Edit users
- `user.delete` - Delete users

### Role Management

**Location:** Sidebar → Role Management → All Roles

**Features:**
- Create custom roles
- Assign permissions to roles
- Set default role for new users
- Edit role details
- Delete roles (checks for users first)

**Best Practices:**
- Create roles based on job functions (Admin, Editor, Viewer)
- Assign minimal required permissions
- Set one role as default for registration

### Permission Management

**Location:** Sidebar → Permission Management

**Features:**
- View all permissions organized by module
- Sync permissions from features.php
- See which roles have which permissions
- Track obsolete permissions

**Syncing Permissions:**
1. Go to Permission Management → Sync Permissions
2. Click "Sync Now"
3. System will:
   - Add new permissions from features.php
   - Update existing permission descriptions
   - Mark removed permissions as obsolete
4. Assign new permissions to roles as needed

### Activity Logs

**Location:** Sidebar → Activity Logs

**Features:**
- View all system activities
- Filter by module, action, user
- Search by details
- See IP address and user agent
- Paginated view

**Common Actions Logged:**
- User login/logout
- User created/edited/deleted
- Role created/edited/deleted
- Permission synced
- Settings updated
- Password changed

### Profile Management

**Location:** Top-right user menu → My Profile

**Features:**
- View your profile information
- Edit your details (name, email, username)
- Change password
- View your assigned roles

### System Settings

**Location:** Sidebar → System Settings

**Configure:**
- **General**: App name, tagline, items per page, session lifetime
- **Date & Time**: Format, timezone
- **Frontend**: Registration toggle, maintenance mode

**Maintenance Mode:**
- Toggle on/off
- Set custom message
- Frontend shows maintenance page
- Admin area always accessible
- Users with `maintenance.bypass` permission can access

---

## 💻 Developer Guide

### Adding New Features

#### Step 1: Define in features.php

Edit `admin/config/features.php`:

```php
'my_feature' => [
    'name' => 'My Feature',
    'icon' => 'fas fa-star',
    'order' => 7,
    'permissions' => [
        'my_feature.view' => 'View My Feature',
        'my_feature.create' => 'Create Items',
        'my_feature.edit' => 'Edit Items',
        'my_feature.delete' => 'Delete Items'
    ],
    'submenu' => [
        [
            'name' => 'All Items',
            'url' => 'modules/my_feature/list.php',
            'permission' => 'my_feature.view',
            'icon' => 'fas fa-list'
        ],
        [
            'name' => 'Add New',
            'url' => 'modules/my_feature/add.php',
            'permission' => 'my_feature.create',
            'icon' => 'fas fa-plus'
        ]
    ]
]
```

#### Step 2: Create Module Directory

```bash
mkdir admin/modules/my_feature
```

#### Step 3: Create Module Files

**list.php** (List page):
```php
<?php
define('UAP_APP', true);
require_once '../../config/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

requirePermission('my_feature.view');

$pageTitle = 'My Feature';
include '../../includes/header.php';
?>

<!-- Your content here -->

<?php include '../../includes/footer.php'; ?>
```

**add.php** (Create page):
```php
<?php
define('UAP_APP', true);
require_once '../../config/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

requirePermission('my_feature.create');

$pageTitle = 'Add New Item';

if (isPost()) {
    // Validate CSRF
    if (!validateCSRFToken(post('csrf_token'))) {
        $error = 'Invalid security token';
    } else {
        // Process form
        $db = getDB();
        // ... your insert logic
        logActivity(getCurrentUserID(), 'item_created', 'my_feature', 'Item created');
        redirect('list.php?success=1');
    }
}

include '../../includes/header.php';
?>

<form method="POST">
    <?php echo csrfField(); ?>
    <!-- Your form fields -->
    <button type="submit">Create</button>
</form>

<?php include '../../includes/footer.php'; ?>
```

#### Step 4: Sync Permissions

1. Go to Admin → Permissions → Sync Permissions
2. Click "Sync Now"
3. New permissions will be added
4. Assign to appropriate roles

### Available Helper Functions

**Database:**
```php
$db = getDB();                              // Get database instance
$db->query($sql, $params);                  // Execute query
$db->queryOne($sql, $params);               // Get single row
$db->execute($sql, $params);                // Execute without result
```

**Authentication:**
```php
isLoggedIn();                               // Check if user logged in
getCurrentUserID();                         // Get current user ID
getCurrentUser();                           // Get current user data
hasPermission('user.view');                 // Check permission
requirePermission('user.view');             // Require permission (redirect if no access)
```

**Form Helpers:**
```php
isPost();                                   // Check if POST request
post('field_name');                         // Get POST value
get('param_name');                          // Get GET value
csrfField();                                // Generate CSRF hidden input
validateCSRFToken($token);                  // Validate CSRF token
```

**String Helpers:**
```php
e($string);                                 // Escape HTML (prevent XSS)
sanitize($string);                          // Sanitize input
truncate($string, 100);                     // Truncate with ellipsis
slug($string);                              // Generate URL slug
```

**Utility:**
```php
redirect($url);                             // Redirect to URL
flashMessage($message, $type);              // Set flash message
logActivity($user_id, $action, $module, $details); // Log activity
getSetting('setting_key');                  // Get system setting
updateSetting('setting_key', $value);       // Update system setting
```

### Database Queries

**Select:**
```php
$db = getDB();
$users = $db->query("SELECT * FROM users WHERE status = ?", ['active']);
```

**Select One:**
```php
$user = $db->queryOne("SELECT * FROM users WHERE id = ?", [$userId]);
```

**Insert:**
```php
$db->execute(
    "INSERT INTO my_table (name, email) VALUES (?, ?)",
    [$name, $email]
);
$insertId = $db->lastInsertId();
```

**Update:**
```php
$db->execute(
    "UPDATE users SET full_name = ? WHERE id = ?",
    [$fullName, $userId]
);
```

**Delete:**
```php
$db->execute("DELETE FROM users WHERE id = ?", [$userId]);
```

**Transactions:**
```php
try {
    $db->beginTransaction();
    $db->execute("INSERT INTO...");
    $db->execute("UPDATE...");
    $db->commit();
} catch (Exception $e) {
    $db->rollback();
    // Handle error
}
```

---

## 🔒 Security

### Built-in Security Features

✅ **SQL Injection Prevention** - All queries use PDO prepared statements  
✅ **XSS Protection** - All output escaped with `e()` function  
✅ **CSRF Protection** - Token validation on all forms  
✅ **Password Hashing** - Bcrypt with cost factor 10  
✅ **Session Security** - HTTP-only cookies, regeneration, timeout  
✅ **Permission Checks** - Every page validates user permissions  

### Security Best Practices

1. **After Installation:**
   - Delete `setup.php` file immediately
   - Change default admin password
   - Update `APP_URL` in config.php

2. **Database Security:**
   - Never use 'root' in production
   - Create dedicated MySQL user with minimal permissions
   - Use strong database password

3. **File Permissions:**
   - Folders: `755`
   - Files: `644`
   - Config files: `640` (read-only for web server)

4. **Production Settings:**
   - Set `ENVIRONMENT` to `'production'` in config.php
   - Disable error display
   - Enable logging
   - Use HTTPS

5. **Regular Maintenance:**
   - Update passwords regularly
   - Review activity logs
   - Check for obsolete permissions
   - Backup database regularly

### Secure Configuration

```php
// Production config.php settings:
define('ENVIRONMENT', 'production');
define('DEBUG_MODE', false);
ini_set('display_errors', 0);
define('ENABLE_LOGGING', true);
```

---

## ❓ FAQ

**Q: Can I use this with an existing project?**  
A: Yes! UAP is designed to be integrated. Just include the authentication and use permission checks in your pages.

**Q: How do I change the admin URL?**  
A: Rename the `admin` folder and update `ADMIN_URL` in config.php.

**Q: Can users have multiple roles?**  
A: Yes! A user can be assigned multiple roles, and permissions are combined.

**Q: How do I disable user registration?**  
A: Set `ENABLE_REGISTRATION` to `false` in config.php or toggle it in System Settings.

**Q: What if I forget the admin password?**  
A: Run this SQL in phpMyAdmin (password will be `newpassword123`):
```sql
UPDATE users SET password = '$2y$10$X7o5.Uj8hWQFwxdNP0CvPOoGKFLIzZFYQD5mKFxJj1KqYQqGqWNQS' WHERE username = 'admin';
```

**Q: Can I customize the design?**  
A: Absolutely! Edit `admin/assets/css/style.css` and templates in `includes/` folder.

**Q: Is it compatible with shared hosting?**  
A: Yes, as long as PHP 7.4+ and MySQL are available.

**Q: How do I add a new admin user?**  
A: Go to User Management → Add New User, create the user, then assign them the "Super Admin" role.

**Q: Can I export user data?**  
A: The framework is export-ready. You can add CSV/Excel export functionality using the existing queries.

**Q: Does it support multi-language?**  
A: Not currently, but the structure makes it easy to implement. All text is in template files.

**Q: How do I update to a new version?**  
A: Backup your database and files, then replace core files (keeping your custom modules and config.php).

---

## 📞 Support

### Documentation

- Full documentation included in this README
- Code comments throughout the application
- Function documentation in `admin/includes/functions.php`

### Getting Help

For support with your purchase:

1. **Check the FAQ** above
2. **Review troubleshooting** section
3. **Contact via CodeCanyon** support tab
4. **Include**:
   - PHP version
   - Error messages
   - Steps to reproduce issue

### Customization Services

Need custom features or modifications? Contact us through CodeCanyon for:
- Custom module development
- Design customization
- Third-party integrations
- Training and consultation

### Stay Updated

- Check CodeCanyon for updates
- Follow update log in CHANGELOG.md
- Subscribe to notifications for new versions

---

## 📄 License

This item is licensed under CodeCanyon's Regular License.

**You CAN:**
- Use in a single end product (for yourself or a client)
- Modify the source code
- Create end products for clients

**You CANNOT:**
- Redistribute or resell the source code
- Use in multiple end products
- Create SaaS products without Extended License
- Share with others

For Extended License (SaaS, multiple uses), purchase separately on CodeCanyon.

---

## 🙏 Credits

**Developed by:** UAP Team  
**Version:** 1.0.0  
**Release Date:** October 2025

**Built With:**
- PHP 8.0+
- MySQL 8.0
- Bootstrap 5.3
- Font Awesome 6.4
- jQuery 3.6

---

## 📝 Quick Start Checklist

- [ ] Upload files to server
- [ ] Create MySQL database
- [ ] Run `setup.php` installation wizard
- [ ] Update `admin/config/config.php` with database credentials
- [ ] Delete `setup.php` file
- [ ] Login to admin panel
- [ ] Change admin password
- [ ] Configure system settings
- [ ] Sync permissions
- [ ] Create roles for your needs
- [ ] Add users and assign roles
- [ ] Customize frontend (optional)
- [ ] Set maintenance mode message
- [ ] Test all features
- [ ] Go live! 🚀

---

**Thank you for choosing UAP! If you find it useful, please rate it on CodeCanyon. ⭐⭐⭐⭐⭐**

---

*For questions or support, contact us through your CodeCanyon account.*
