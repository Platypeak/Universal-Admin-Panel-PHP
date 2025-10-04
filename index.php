<?php
/**
 * UAP - Frontend Homepage
 * This is a sample frontend that can be customized to your needs
 */

// Define app constant
define('UAP_APP', true);

// Include config if needed for dynamic content
require_once 'admin/config/config.php';
require_once 'admin/includes/auth.php';
require_once 'admin/includes/functions.php';
require_once 'admin/includes/maintenance.php';

// Check maintenance mode
checkMaintenanceMode();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Professional User Management System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/frontend.css">
</head>
<body>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-shield-alt"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary ms-3" href="admin/login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Welcome to <?php echo APP_NAME; ?></h1>
                    <p class="hero-subtitle">A powerful, secure, and scalable user management system with role-based access control (RBAC)</p>
                    <div class="hero-buttons">
                        <a href="admin/login.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-rocket"></i> Get Started
                        </a>
                        <a href="#features" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-info-circle"></i> Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <i class="fas fa-users-cog"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="section-header text-center">
                <h2>Powerful Features</h2>
                <p>Everything you need to manage users, roles, and permissions efficiently</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h3>User Management</h3>
                        <p>Complete CRUD operations for user accounts with detailed profile management and activity tracking.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3>Role-Based Access</h3>
                        <p>Define custom roles with granular permissions. Assign multiple roles to users for flexible access control.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <h3>Permission System</h3>
                        <p>Dynamic permission management with automatic synchronization from feature definitions.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3>Activity Logs</h3>
                        <p>Track all user actions with detailed activity logs including IP addresses and timestamps.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3>Secure Authentication</h3>
                        <p>Industry-standard password hashing, CSRF protection, and secure session management.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>Responsive Design</h3>
                        <p>Fully responsive interface that works seamlessly on desktop, tablet, and mobile devices.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <h3>Unlimited Users</h3>
                        <p>No restrictions</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-user-tag"></i>
                        <h3>Custom Roles</h3>
                        <p>Create as many as needed</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-shield-alt"></i>
                        <h3>100% Secure</h3>
                        <p>Enterprise-grade security</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-crown"></i>
                        <h3>Premium Product</h3>
                        <p>Professional quality</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-image">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section-header">
                        <h2>About UAP</h2>
                        <p>Built with Modern Technologies</p>
                    </div>
                    <div class="about-content">
                        <p>Universal Admin Panel (UAP) is a comprehensive user management system designed for modern web applications. It provides a complete solution for user authentication, authorization, and access control.</p>
                        
                        <div class="tech-stack">
                            <h4>Technology Stack:</h4>
                            <ul>
                                <li><i class="fab fa-php"></i> PHP 7.4+ / 8.x</li>
                                <li><i class="fas fa-database"></i> MySQL 5.7+</li>
                                <li><i class="fab fa-bootstrap"></i> Bootstrap 5</li>
                                <li><i class="fab fa-js"></i> Vanilla JavaScript</li>
                            </ul>
                        </div>
                        
                        <a href="admin/login.php" class="btn btn-primary mt-3">
                            <i class="fas fa-arrow-right"></i> Try It Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header text-center">
                <h2>Get In Touch</h2>
                <p>Have questions? We'd love to hear from you</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-card">
                        <div class="row g-4">
                            <div class="col-md-4 text-center">
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <h4>Email</h4>
                                    <p>info@uap.local</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <h4>Phone</h4>
                                    <p>+1 (555) 123-4567</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <h4>Location</h4>
                                    <p>Your City, Country</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h4><i class="fas fa-shield-alt"></i> <?php echo APP_NAME; ?></h4>
                    <p>A professional user management system with role-based access control.</p>
                </div>
                <div class="col-lg-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="register.php">Register</a></li>
                        <li><a href="admin/login.php">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Follow Us</h5>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 30px 0;">
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth Scroll -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
