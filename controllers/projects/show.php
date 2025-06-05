<?php

$heading = 'Project';

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate project ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    abort(404);
}

// Get the project using named parameter
$project = db()->queryOne(
    'select * from projects where id = :id',
    [':id' => $id]
);

// Check if project exists
if (empty($project)) {
    abort(404);
}

// Authorization check: verify project ownership
authorize($project['user_id'] === CURRENT_USER_ID);

view('projects/show', [
    'heading' => 'Project',
    'project' => $project
]);
