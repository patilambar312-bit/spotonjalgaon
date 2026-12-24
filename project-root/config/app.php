<?php
// Detect protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') ? "https://" : "http://";

// Get host (localhost or domain)
$host = $_SERVER['HTTP_HOST'];

// Set base URL
if ($host == "localhost" || $host == "127.0.0.1") {
    // Only write your main project folder name here
    $base_url = $protocol . $host . "/SpotOnJalgaon/project-root";
} else {
    // For InfinityFree (live server)
    $base_url = $protocol . $host . "";
}
?>