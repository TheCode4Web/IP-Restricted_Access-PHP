<?php
// Allowed IPs — EDIT THESE ANYTIME
$allowed_ips = [
    '123.123.123.123',  // your IP
    '8.8.8.8',          // another IP
];

// Detect visitor IP
$ip = $_SERVER['REMOTE_ADDR'];

// If IP not allowed → block access
if (!in_array($ip, $allowed_ips)) {
    header("HTTP/1.1 403 Forbidden");
    echo "<h1>403 – Access Denied</h1>";
    echo "<p>Your IP ($ip) is not allowed to access this section.</p>";
    exit;
}
