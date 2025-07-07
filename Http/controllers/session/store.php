<?php

use Http\Forms\LoginForm;

$errors = [];
$sanitizedData = [];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginForm = new LoginForm();
    
    // Process the login form
    if ($loginForm->handle($_POST)) {
        // Login successful - redirect to home page
        header('Location: ' . $loginForm->getRedirectUrl());
        exit;
    }
    
    // Login failed - store errors in session and redirect
    $_SESSION['errors'] = $loginForm->getErrors();
    $_SESSION['old'] = $loginForm->getSanitizedData();
    header('Location: /login');
    exit;
}

// This controller only handles POST requests
// GET requests for login form are handled by session/create.php
