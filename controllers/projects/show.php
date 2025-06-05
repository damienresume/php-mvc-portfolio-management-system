<?php

$heading = 'Project';

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate project ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    http_response_code(404);
    require __DIR__ . "/../../views/404.view.php";
    exit();
}

// Get the project using named parameter
$project = db()->queryOne(
    'select * from projects where id = :id',
    [':id' => $id]
);

// Check if project exists
if (empty($project)) {
    http_response_code(404);
    require __DIR__ . "/../../views/404.view.php";
    exit();
}

// Authorization check: verify project ownership
authorize($project['user_id'] === CURRENT_USER_ID);

require __DIR__ . "/../../views/projects/show.view.php";
