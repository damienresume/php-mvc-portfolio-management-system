<?php

$errors = [];
$sanitizedData = [];

// If there are errors or this is a GET request, show the login form
view('session/create', [
    'errors'        => $errors,
    'sanitizedData' => $sanitizedData
]);
