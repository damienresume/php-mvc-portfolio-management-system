<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$heading = 'Create Repo';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input data
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');
    
    // Validate required fields with specific error messages
    if (empty($title)) {
        $errors['title'] = 'Title is required';
    } elseif (strlen($title) > 255) {
        $errors['title'] = 'Title must be less than 255 characters';
    } elseif (strlen($title) < 3) {
        $errors['title'] = 'Title must be at least 3 characters';
    }
    
    if (empty($description)) {
        $errors['description'] = 'Description is required';
    } elseif (strlen($description) > 1000) {
        $errors['description'] = 'Description must be less than 1000 characters';
    } elseif (strlen($description) < 10) {
        $errors['description'] = 'Description must be at least 10 characters';
    }
    
    if (empty($link)) {
        $errors['link'] = 'Repository link is required';
    } elseif (!filter_var($link, FILTER_VALIDATE_URL)) {
        $errors['link'] = 'Please enter a valid URL';
    }

    // If no errors, insert the repository
    if (empty($errors)) {
        try {
            db()->query(
                'INSERT INTO repos (title, `desc`, link, user_id) VALUES (:title, :desc, :link, :user_id)',
                [
                    ':title' => $title,
                    ':desc' => $description,
                    ':link' => $link,
                    ':user_id' => 1  // Hardcoded user ID for now
                ]
            );

            // Set success message and redirect
            $_SESSION['success'] = 'Repository created successfully';
            header('Location: /repos');
            exit();
            
        } catch (RuntimeException $e) {
            // Log the actual error for debugging
            error_log("Failed to create repository: " . $e->getMessage());
            
            // Show user-friendly error message
            $errors['database'] = 'Could not create repository. Please try again.';
        }
    }
}

require __DIR__ . "/../views/repo-create.view.php";
