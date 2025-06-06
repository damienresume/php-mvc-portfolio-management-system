<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$heading = 'Create Project';
$errors = [];
$sanitizedData = [];

view('projects/create', [
    'heading' => $heading,
    'errors' => $errors,
    'sanitizedData' => $sanitizedData
]);
