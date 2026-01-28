<?php
// Part 9: Secure Session Cookie Configuration
session_set_cookie_params([
    'lifetime' => 0,          // Cookie expires when browser closes
    'path'     => '/',          // Available to entire website
    'domain'   => '',           // Current domain
    'secure'   => false,        // Set to true if using HTTPS
    'httponly' => true,         // Prevent JS access (Part 9.2a)
    'samesite' => 'Strict'      // Reduce CSRF risk (Part 9.2b)
]);

session_start();

// Part 7.3: Auth check helper
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>