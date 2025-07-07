<?php

use Core\Validation\Validator;
use Core\Container\ServiceContainer;

$errors = [];
$sanitizedData = [];


// Validate and sanitize input data using the Validator class
$validation = Validator::validateProject([
    'title'       => $_POST['title'] ?? '',
    'description' => $_POST['description'] ?? '',
    'link'        => $_POST['link'] ?? ''
]);

$errors = $validation['errors'];
$sanitizedData = $validation['data'];

if (!empty($errors)) {
    // Store errors and data in session for PRG pattern
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: /projects/create');
    exit;
}

// If no errors, insert the project
if (empty($errors)) {
    // Get database instance from ServiceContainer
    $database = ServiceContainer::get('database');
    // Alternative using helper: $database = service('database');
    // Alternative using nickname: $database = ServiceContainer::get('db');
    
    try {
        $database->query(
            'INSERT INTO projects (title, `desc`, link, user_id) VALUES (:title, :desc, :link, :user_id)',
            [
                ':title'   => $sanitizedData['title'],
                ':desc'    => $sanitizedData['description'],
                ':link'    => $sanitizedData['link'],
                ':user_id' => 1  // Hardcoded user ID for now
            ]
        );

        // Set success message and redirect
        $_SESSION['success'] = 'Project added successfully';
        header('Location: /projects');
        exit();
        
    } catch (RuntimeException $e) {
        // Log the actual error for debugging
        error_log("Failed to create project: " . $e->getMessage());
        
        // Store error in session and redirect back
        $_SESSION['errors'] = ['database' => 'Could not create project. Please try again.'];
        $_SESSION['old'] = $_POST;
        header('Location: /projects/create');
        exit;
    }
}

