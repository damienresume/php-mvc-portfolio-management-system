<?php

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

view('projects/show', [
    'heading' => 'Project',
    'project' => $project
]);
