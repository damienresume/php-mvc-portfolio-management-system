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
$router->get('/projects', 'controllers/projects/index.php');
$router->get('/project', 'controllers/projects/show.php');

$router->get('/projects/create', 'controllers/projects/create.php');

$router->post('/projects', 'controllers/projects/store.php');
// Project deletion
$router->delete('/project', 'controllers/projects/destroy.php');
// =====================================================
// FORM SUBMISSIONS (POST ROUTES)
// =====================================================

// Contact form submission
$router->post('/contact', 'controllers/contact.php');


// Future routes for updates (uncomment when implemented)
// $router->put('/project', 'controllers/projects/update.php');
// $router->patch('/project', 'controllers/projects/update.php');

