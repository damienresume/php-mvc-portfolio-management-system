<?php

use Http\Forms\LogoutForm;

$logoutForm = new LogoutForm();

// Only process DELETE requests (for security)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['_method'] ?? '') !== 'DELETE') {
    // Redirect to home if not a proper logout request
    header('Location: /');
    exit;
}

// Check if user is actually logged in
if (!($_SESSION['logged_in'] ?? false)) {
    // Already logged out, redirect to login page
    header('Location: /login');
    exit;
}

// Process logout
if ($logoutForm->logout()) {
    // Logout successful - redirect to home page
    header('Location: ' . $logoutForm->getRedirectUrl(true));
} else {
    // Logout failed - redirect to login
    header('Location: ' . $logoutForm->getRedirectUrl(false));
}
exit;
