<?php

// Get errors and old data from session (from PRG pattern)
$errors = $_SESSION['errors'] ?? [];
$sanitizedData = $_SESSION['old'] ?? [];

// Clear session data after retrieving
unset($_SESSION['errors'], $_SESSION['old']);

// Show the login form
view('session/create', [
    'errors'        => $errors,
    'sanitizedData' => $sanitizedData
]);
