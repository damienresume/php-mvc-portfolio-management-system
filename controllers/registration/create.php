<?php

//view('registration/create.view.php');

$heading = 'Register';
$errors = [];
$sanitizedData = [];

view('registration/create', [
    'heading' => $heading,
    'errors' => $errors,
    'sanitizedData' => $sanitizedData
]);