<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$heading = 'Projects';

// Get all projects for the current user
$projects = db()->query(
    'select * from projects where user_id = ? order by id desc',
    [1] // Hardcoded user ID for now
);

require __DIR__ . "/../../views/projects/index.view.php";
