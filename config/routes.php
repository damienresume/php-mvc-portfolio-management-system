<?php
/**
 * Application Routes Configuration
 * 
 * This file defines all routes organized by logical sections:
 * 
 * Each route maps a URL path and HTTP method to a specific controller file.
 */

// Ensure router instance is available
if (!isset($router)) {
    throw new RuntimeException('Router instance not available in routes configuration');
}

// Main navigation pages
$router->get('/', 'home.php');
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');
// Contact form
$router->post('/contact', 'contact.php');

// Project pages
$router->get('/projects', 'projects/index.php')->only('auth');
$router->get('/project', 'projects/show.php');
$router->delete('/project', 'projects/destroy.php');
$router->get('/project/edit', 'projects/edit.php');
$router->patch('/project', 'projects/update.php');
$router->get('/projects/create', 'projects/create.php');
$router->post('/projects', 'projects/store.php');



// Registration
$router->get('/register', 'registration/create.php')->only('guest');
$router->post('/register', 'registration/store.php')->only('guest');

// Login
$router->get('/login', 'session/create.php')->only('guest');
$router->post('/session', 'session/store.php')->only('guest');

// Logout
$router->delete('/session', 'session/destroy.php')->only('auth');