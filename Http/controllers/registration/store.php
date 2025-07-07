<?php

use Http\Forms\RegistrationForm;

$errors = [];
$sanitizedData = [];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registrationForm = new RegistrationForm();
    
    // Process the registration form
    if ($registrationForm->handle($_POST)) {
        // Registration successful - redirect to home page
        header('Location: ' . $registrationForm->getRedirectUrl());
        exit;
    }
    
    // Registration failed - store errors in session and redirect
    $_SESSION['errors'] = $registrationForm->getErrors();
    $_SESSION['old'] = $registrationForm->getSanitizedData();
    header('Location: /register');
    exit;
}

// This controller only handles POST requests
// GET requests for registration form are handled by registration/create.php

