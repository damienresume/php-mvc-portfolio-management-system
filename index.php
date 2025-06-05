<?php

/**
 * Main Application Entry Point
 * 
 * This is the front controller that handles all HTTP requests to the application.
 * It delegates the bootstrap process to the modern bootstrap file.
 * 
 * FRONT CONTROLLER PATTERN:
 * All requests are routed through this single entry point, which:
 * 1. Loads the application bootstrap
 * 2. Initializes the application
 * 3. Dispatches requests to appropriate controllers
 * 
 * This approach provides:
 * - Centralized request handling
 * - Consistent initialization
 * - Security through single entry point
 * - Clean URL routing
 */

require __DIR__ . '/bootstrap.php';

