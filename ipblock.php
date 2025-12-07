<?php
// Detect real IP (Cloudflare compatible)
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] 
    ?? $_SERVER['HTTP_X_FORWARDED_FOR'] 
    ?? $_SERVER['REMOTE_ADDR'];

// Allowed IPs
$allowed_ips = [
    '0.0.0.0.0',  // your IP
    '127.0.0.1',
    '::1'
];

// If IP is NOT allowed → redirect to homepage
if (!in_array($ip, $allowed_ips)) {
    header("Location: /");
    exit;
}
?>
