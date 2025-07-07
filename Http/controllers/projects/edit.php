<?php


$heading = 'Edit Project';

// Get errors from session (set by update.php if validation fails)
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// Clear session errors after retrieving them
if (isset($_SESSION['errors'])) {
    unset($_SESSION['errors']);
}
if (isset($_SESSION['old'])) {
    unset($_SESSION['old']);
}

$sanitizedData = [];

use Core\Container\ServiceContainer;

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate project ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    abort(404);
}

// Get database instance from ServiceContainer
$database = ServiceContainer::get('database');

// Get the project or fail with 404 if not found
$project = $database->findOrFail(
    'select * from projects where id = :id',
    [':id' => $id]
);

// Authorization check: verify project ownership
authorize($project['user_id'] === CURRENT_USER_ID);

view('projects/edit', [
    'heading' => $heading,
    'errors'  => $errors,
    'old'     => $old,
    'project' => $project
]);
