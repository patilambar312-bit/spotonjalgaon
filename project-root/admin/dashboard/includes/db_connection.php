<?php
// Reuse the central database connection
require_once __DIR__ . '/../../../config/db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>