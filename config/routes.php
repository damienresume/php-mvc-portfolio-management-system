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
$router->get('/', 'controllers/home.php');
$router->get('/about', 'controllers/about.php');
$router->get('/contact', 'controllers/contact.php');
// Project pages
$router->get('/projects', 'controllers/projects/index.php')->only('auth');
$router->get('/project', 'controllers/projects/show.php');
$router->delete('/project', 'controllers/projects/destroy.php');

$router->get('/project/edit', 'controllers/projects/edit.php');
$router->patch('/project', 'controllers/projects/update.php');

$router->get('/projects/create', 'controllers/projects/create.php');
$router->post('/projects', 'controllers/projects/store.php');


// Contact form submission
$router->post('/contact', 'controllers/contact.php');
// Registration
$router->get('/register', 'controllers/registration/create.php')->only('guest');
$router->post('/register', 'controllers/registration/store.php')->only('guest');

// Login
$router->get('/login', 'controllers/session/create.php')->only('guest');
$router->post('/session', 'controllers/session/store.php')->only('guest');

$router->delete('/session', 'controllers/session/destroy.php')->only('auth');