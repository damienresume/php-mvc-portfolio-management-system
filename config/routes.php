<?php
/**
 * Application Routes Configuration
 * 
 * This file defines all routes for the application.
 * Each route maps a URL path to a specific controller file.
 */

return [
    '/'                => 'controllers/home.php',
    '/about'           => 'controllers/about.php',
    '/projects'        => 'controllers/projects/index.php',
    '/project'         => 'controllers/projects/show.php',
    '/projects/create' => 'controllers/projects/create.php',
    '/contact'         => 'controllers/contact.php'
];

