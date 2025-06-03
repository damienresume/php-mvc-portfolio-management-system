<?php
/**
 * Application Routes Configuration
 * 
 * This file defines all routes for the application.
 * Each route maps a URL path to a specific controller file.
 */

return [
    '/'        => 'controllers/index.php',
    '/about'   => 'controllers/about.php',
    '/repos'   => 'controllers/repos.php',
    '/repo'    => 'controllers/repo.php',
    '/repos/create' => 'controllers/repo-create.php',
    '/contact' => 'controllers/contact.php'
];

