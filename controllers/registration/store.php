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
    $firstName       = $_POST['first_name'] ?? '';
    $lastName        = $_POST['last_name'] ?? '';
    $email           = $_POST['email'] ?? '';
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm-password'] ?? '';
    
    // Comprehensive data sanitization
    // Step 1: Basic filtering and normalization
    $cleanFirstName = filter_var(
        trim($firstName), 
        FILTER_SANITIZE_SPECIAL_CHARS, 
        FILTER_FLAG_NO_ENCODE_QUOTES
    );
    $cleanLastName = filter_var(
        trim($lastName), 
        FILTER_SANITIZE_SPECIAL_CHARS, 
        FILTER_FLAG_NO_ENCODE_QUOTES
    );
    $cleanEmail = filter_var(
        strtolower(trim($email)), 
        FILTER_SANITIZE_EMAIL
    );
    
    // Step 2: Remove HTML/script tags and limit length
    $cleanFirstName = substr(strip_tags($cleanFirstName), 0, 50);
    $cleanLastName  = substr(strip_tags($cleanLastName), 0, 50);
    $cleanEmail     = substr($cleanEmail, 0, 255);
    
    // Step 3: Assign to sanitized data array
    $sanitizedData = [
        'first_name' => $cleanFirstName,
        'last_name'  => $cleanLastName,
        'email'      => $cleanEmail
    ];
    
    // Additional name validation - only allow letters, spaces, hyphens, apostrophes
    $namePattern = '/^[a-zA-Z\s\-\']+$/';
    if (!empty($sanitizedData['first_name']) && !preg_match($namePattern, $sanitizedData['first_name'])) {
        $errors['first_name'] = 'First name can only contain letters, spaces, hyphens, and apostrophes';
    }
    if (!empty($sanitizedData['last_name']) && !preg_match($namePattern, $sanitizedData['last_name'])) {
        $errors['last_name'] = 'Last name can only contain letters, spaces, hyphens, and apostrophes';
    }
    
    // Validate first name
    $firstNameErrors = Validator::string($firstName, 2, 50);
    if (!empty($firstNameErrors)) {
        $errors['first_name'] = $firstNameErrors[0];
    }
    
    // Validate last name
    $lastNameErrors = Validator::string($lastName, 2, 50);
    if (!empty($lastNameErrors)) {
        $errors['last_name'] = $lastNameErrors[0];
    }
    
    // Validate email
    $emailErrors = Validator::email($email);
    if (!empty($emailErrors)) {
        $errors['email'] = $emailErrors[0];
    }
    
    // Validate password
    $passwordErrors = Validator::string($password, 8, 255);
    if (!empty($passwordErrors)) {
        $errors['password'] = $passwordErrors[0];
    } else {
        // Additional password strength validation
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
            $errors['password'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
        }
    }
    
    // Validate password confirmation
    if (empty($confirmPassword)) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    // Check if email already exists in the database
    if (empty($errors['email'])) {
        $existingUser = $database->queryOne(
            'SELECT id FROM users WHERE email = ?',
            [$email]
        );
        
        if ($existingUser) {
            $errors['email'] = 'An account with this email already exists';
        }
    }
    
    // If no errors, process registration
    if (empty($errors)) {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        try {
            // Insert new user into database
            $fullName = $sanitizedData['first_name'] . ' ' . $sanitizedData['last_name'];
            
            $database->query(
                'INSERT INTO users (full_name, first_name, last_name, email, password, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
                [
                    $fullName,
                    $sanitizedData['first_name'],
                    $sanitizedData['last_name'],
                    $sanitizedData['email'],
                    $hashedPassword
                ]
            );
            
            // Get the newly created user
            $newUser = $database->queryOne(
                'SELECT id, full_name, first_name, last_name, email FROM users WHERE email = ?',
                [$sanitizedData['email']]
            );
            
            // SECURITY: Regenerate session ID to prevent session hijacking using SessionManager
            $config = require APP_ROOT . '/config/app.php';
            $sessionManager = new SessionManager($config['security']['session']);
            $sessionManager->regenerateId(true);
            
            // Set success message and user session data
            $_SESSION['success']         = 'Registration successful! Welcome to our platform.';
            $_SESSION['logged_in']       = true;
            $_SESSION['user_id']         = $newUser['id'];
            $_SESSION['user_full_name']  = $newUser['full_name'];// Use the name field from DB
            $_SESSION['user_first_name'] = $newUser['first_name'];
            $_SESSION['user_last_name']  = $newUser['last_name'];
            $_SESSION['user_email']      = $newUser['email'];
            
            // Log successful registration (for security monitoring)
            error_log("New user registered: {$newUser['email']} (ID: {$newUser['id']})");
            
        } catch (Exception $e) {
            // Log the error (in production you'd use proper logging)
            error_log('User registration failed: ' . $e->getMessage());
            
            // Show user-friendly error message
            $errors['general'] = 'Registration failed. Please try again later.';
        }
        
        // Only redirect if registration was successful (no errors)
        if (empty($errors)) {
            header('Location: /');
            exit;
        }
    }
}

// If there are errors or this is a GET request, show the form
view('registration/create', [
    'errors'        => $errors,
    'sanitizedData' => $sanitizedData
]);

