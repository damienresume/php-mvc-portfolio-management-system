<?php

use Core\Session\SessionManager;
use Core\Container\ServiceContainer;

// Only process DELETE requests (for security)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'DELETE') {
    // Redirect to home if not a proper logout request
    header('Location: /');
    exit;
}

// Check if user is actually logged in
if (!($_SESSION['logged_in'] ?? false)) {
    // Already logged out, redirect to login page
    header('Location: /login');
    exit;
}

// Log the logout attempt for security monitoring
$userEmail = $_SESSION['user_email'] ?? 'unknown';
$userId = $_SESSION['user_id'] ?? 'unknown';
error_log("User logout: {$userEmail} (ID: {$userId})");

// Get application configuration for SessionManager
$config = require APP_ROOT . '/config/app.php';

// Use SessionManager to properly destroy the session
$sessionManager = new SessionManager($config['security']['session']);
$sessionManager->destroy();

// Start a new session for the success message
$sessionManager->start();
$_SESSION['success'] = 'You have been successfully logged out.';

// Redirect to home page
header('Location: /');
exit;
