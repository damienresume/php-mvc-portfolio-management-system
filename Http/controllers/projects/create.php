<?php

$heading = 'Create Project';

// Get errors and old data from session (from PRG pattern)
$errors = $_SESSION['errors'] ?? [];
$sanitizedData = $_SESSION['old'] ?? [];

// Clear session data after retrieving
unset($_SESSION['errors'], $_SESSION['old']);

view('projects/create', [
    'heading' => $heading,
    'errors' => $errors,
    'sanitizedData' => $sanitizedData
]);
