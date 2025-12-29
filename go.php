<?php
session_start();

/* ❌ No server selected */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$server = $_GET['id'];

/* 🔐 SECURITY FLOW */
$_SESSION['flow_started'] = true;
$_SESSION['secure_ip'] = $_SERVER['REMOTE_ADDR'];
$_SESSION['secure_agent'] = $_SERVER['HTTP_USER_AGENT'];
$_SESSION['start_time'] = time();
$_SESSION['magic_token'] = bin2hex(random_bytes(8));
$_SESSION['server_id'] = $server;

/* 🔗 SERVER WISE SHORT LINKS */
$shortlinks = [
    "1" => "https://SERVER1-SHORTLINK-HERE.com",
    "2" => "https://SERVER2-SHORTLINK-HERE.com",
    "3" => "https://SERVER3-SHORTLINK-HERE.com"
];

/* ❌ Invalid server */
if (!array_key_exists($server, $shortlinks)) {
    header("Location: index.php");
    exit;
}

/* ✅ Redirect to selected server shortlink */
header("Location: " . $shortlinks[$server]);
exit;
