<?php
$harmless_extensions = ['woff2', 'txt', 'css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'ico', 'map'];
$column_names = [
    'REQUEST_URI', 'REQUEST_METHOD', 'REDIRECT_URL', 'REMOTE_ADDR', 'HTTP_HOST', 'REDIRECT_STATUS', 'REQUEST_TIME'
];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$ip = $_SERVER['REMOTE_ADDR'];
if (str_starts_with($ip, '192.168.') || str_starts_with($ip, '127.')) {
    // This is a local request
    header("HTTP/1.1 200 OK");
    echo "I no you block";
    die ();
}

$ext = pathinfo($_SERVER['REQUEST_URI'], PATHINFO_EXTENSION);
if (in_array($ext, $harmless_extensions)) {
    // This is a harmless request
    header("HTTP/1.1 200 OK");
    die ();
}

$ip = filter_var($ip, FILTER_VALIDATE_IP);
if ($ip !== false) {
    $cmd = "sudo firewall-cmd --ipset=blacklist --add-entry=" . escapeshellarg($ip);
    echo "I try block you, great ";
    passthru ($cmd);
    // Optionally execute: shell_exec($cmd);
}

