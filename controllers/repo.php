<?php

$heading = 'Repository';

// TODO: This would come from your authentication system
const CURRENT_USER_ID = 1;

// Get and validate repository ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Check if ID exists and is valid
if ($id === null || $id <= 0) {
    http_response_code(404);
    require __DIR__ . "/../views/404.view.php";
    exit();
}

// Get the repository using named parameter
$repo = db()->queryOne(
    'select * from repos where id = :id',
    [':id' => $id]
);

// Check if repo exists
if (empty($repo)) {
    http_response_code(404);
    require __DIR__ . "/../views/404.view.php";
    exit();
}

// Authorization check: verify repository ownership
authorize($repo['user_id'] === CURRENT_USER_ID);

require __DIR__ . "/../views/repo.view.php";
