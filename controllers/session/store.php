<?php

use Core\Validation\Validator;
use Core\Container\ServiceContainer;
use Core\Session\SessionManager;

$errors = [];
$sanitizedData = [];

// Get database instance
$database = ServiceContainer::get('database');

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Sanitize email
    $cleanEmail = filter_var(
        strtolower(trim($email)), 
        FILTER_SANITIZE_EMAIL
    );
    $cleanEmail = substr($cleanEmail, 0, 255);
    
    $sanitizedData = [
        'email' => $cleanEmail
    ];
    
    // Validate email
    $emailErrors = Validator::email($email);
    if (!empty($emailErrors)) {
        $errors['email'] = $emailErrors[0];
    }
    
    // Validate password
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    // If no validation errors, attempt login
    if (empty($errors)) {
        // Find user by email
        $user = $database->queryOne(
            'SELECT id, full_name, first_name, last_name, email, password FROM users WHERE email = ?',
            [$cleanEmail]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent session hijacking using SessionManager
            $config = require APP_ROOT . '/config/app.php';
            $sessionManager = new SessionManager($config['security']['session']);
            $sessionManager->regenerateId(true);
            
            // Login successful - set session data
            $_SESSION['logged_in']       = true;
            $_SESSION['user_id']         = $user['id'];
            $_SESSION['user_full_name']  = $user['full_name'];
            $_SESSION['user_first_name'] = $user['first_name'];
            $_SESSION['user_last_name']  = $user['last_name'];
            $_SESSION['user_email']      = $user['email'];
            $_SESSION['success']         = 'Welcome back! You have been successfully logged in.';
            
            // Log successful login (for security monitoring)
            error_log("Successful login for user: {$user['email']} (ID: {$user['id']})");
            
            // Redirect to home page
            header('Location: /');
            exit;
        } else {
            // Login failed
            $errors['login'] = 'Invalid email or password. Please try again.';
        }
    }
}

// If there are errors or this is a GET request, show the login form
view('session/create', [
    'errors'        => $errors,
    'sanitizedData' => $sanitizedData
]);
