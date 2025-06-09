<?php

use Core\Container\ServiceContainer;

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get database instance from ServiceContainer
$database = ServiceContainer::get('database');
// Alternative: use the helper function for convenience
// $database = service('database');
// Alternative: use the db nickname
// $database = ServiceContainer::get('db');

// Get all projects for the current user
$projects = $database->query(
    'select * from projects where user_id = ? order by id desc',
    [1] // Hardcoded user ID for now
);

view('projects/index', [
    'heading'  => 'Projects',
    'projects' => $projects
]);
