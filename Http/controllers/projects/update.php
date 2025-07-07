<?php

// For testing - comment this out when you want to test validation
// dd('hitting the update controller');


use Core\Container\ServiceContainer;
use Core\Validation\Validator;

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate project ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    abort(404);
}

// Get database instance from ServiceContainer
$database = ServiceContainer::get('database');

// Get the existing project or fail with 404 if not found
$existingProject = $database->findOrFail(
    'select * from projects where id = :id',
    [':id' => $id]
);

// Authorization check: verify project ownership
authorize($existingProject['user_id'] === CURRENT_USER_ID);

// Validate the form data
$validation = Validator::validateProject([
    'title'       => $_POST['title'] ?? '',
    'description' => $_POST['description'] ?? '',
    'link'        => $_POST['link'] ?? ''
]);
$errors = $validation['errors'];
$sanitizedData = $validation['data'];

// If validation fails, redirect back with errors
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header("Location: /project/edit?id={$id}");
    exit;
}

try {
    // Update the project in the database using sanitized data
    $database->query(
        'UPDATE projects SET title = :title, `desc` = :description, link = :link WHERE id = :id',
        [
            ':title'       => $sanitizedData['title'],
            ':description' => $sanitizedData['description'], 
            ':link'        => $sanitizedData['link'],
            ':id'          => $id
        ]
    );
    
    // Set success message
    $_SESSION['success'] = 'Project updated successfully!';
    
    // Redirect to the project show page
    header("Location: /project?id={$id}");
    exit;
    
} catch (Exception $e) {
    // Log the error (in a real app, use proper logging)
    error_log('Project update failed: ' . $e->getMessage());
    
    // Set error message and redirect back
    $_SESSION['errors'] = ['database' => 'Failed to update project. Please try again.'];
    $_SESSION['old'] = $_POST;
    header("Location: /project/edit?id={$id}");
    exit;
}
