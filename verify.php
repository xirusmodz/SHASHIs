<?php
session_start();
$min_seconds = 10;

function block($msg){
    echo "<body style='background:#000;color:#ff004c;font-family:Orbitron;text-align:center'>
    <h2>ACCESS BLOCKED</h2><p>$msg</p><a href='index.php' style='color:#00f2ff'>GO BACK</a></body>";
    exit;
}

/* 🔒 SECURITY */
if (
 !isset($_SESSION['flow_started']) ||
 !isset($_SESSION['magic_token']) ||
 !isset($_SESSION['start_time'])
) block("Use main page");

if ($_SESSION['secure_ip'] !== $_SERVER['REMOTE_ADDR'])
    block("IP CHANGED");

if ((time() - $_SESSION['start_time']) < $min_seconds)
    block("SHORTLINK BYPASS DETECTED");

if (isset($_SESSION['key_generated']))
    block("KEY ALREADY GENERATED");

$_SESSION['key_generated'] = true;

/* 🔑 GENERATE FREE KEY */
$key = "XIRUS-" . strtoupper(bin2hex(random_bytes(4))) . "-FREE";

/* 💾 SAVE */
$data = json_decode(file_get_contents("keys.json"), true);
$data['keys'][] = [
  "key"=>$key,
  "type"=>"FREE",
  "expire"=>time()+86400,
  "devices"=>1,
  "used_devices"=>[],
  "ip"=>$_SERVER['REMOTE_ADDR'],
  "server"=>$_SESSION['server_id'],
  "created"=>date("Y-m-d")
];
file_put_contents("keys.json", json_encode($data,JSON_PRETTY_PRINT));
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
<title>XIRUS MODZ • KEY</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
<style>
body{background:#000;color:#00ff41;font-family:Orbitron;display:flex;justify-content:center;align-items:center;height:100vh}
.card{background:#0d001a;padding:30px;border-radius:20px;box-shadow:0 0 35px #00ff41;text-align:center}
.key{padding:12px;background:#050008;border-radius:12px;margin:15px;color:#00ff41}
button{padding:10px 15px;background:#00ff41;border:none;font-weight:700;cursor:pointer}
</style>
</head>
<body>
<div class="card">
<h2>KEY GENERATED</h2>
<div class="key" id="key"><?= $key ?></div>
<button onclick="copyKey()">COPY KEY</button>
<p>Server: <?= $_SESSION['server_id'] ?? '' ?></p>
</div>

<script>
function copyKey(){
    navigator.clipboard.writeText(document.getElementById("key").innerText);
    alert("KEY COPIED");
}
</script>
</body>
</html>
