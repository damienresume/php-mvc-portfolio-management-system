<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$heading = 'Repositories';

// Get all repositories for the current user
$repos = db()->query(
    'select * from repos where user_id = ? order by id desc',
    [1] // Hardcoded user ID for now
);

require __DIR__ . "/../views/repos.view.php";
