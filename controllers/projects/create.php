<?php


$heading = 'Create Project';
$errors = [];
$sanitizedData = [];

view('projects/create', [
    'heading' => $heading,
    'errors' => $errors,
    'sanitizedData' => $sanitizedData
]);
