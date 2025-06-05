<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use App\Validation\Validator;

$heading = 'Create Project';
$errors = [];
$sanitizedData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data using the Validator class
    $validation = Validator::validateProject([
        'title' => $_POST['title'] ?? '',
        'description' => $_POST['description'] ?? '',
        'link' => $_POST['link'] ?? ''
    ]);
    
    $errors = $validation['errors'];
    $sanitizedData = $validation['data'];

    // If no errors, insert the project
    if (empty($errors)) {
        try {
            db()->query(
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
            
            // Show user-friendly error message
            $errors['database'] = 'Could not create project. Please try again.';
        }
    }
}

view('projects/create', [
    'heading' => $heading,
    'errors' => $errors,
    'sanitizedData' => $sanitizedData
]);
