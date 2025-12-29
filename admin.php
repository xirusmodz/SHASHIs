<?php
session_start();

$keysFile="keys.json";
$logFile ="logs.json";

$data = json_decode(file_get_contents($keysFile), true);
$logData = json_decode(file_get_contents($logFile), true);

$data['keys'] = $data['keys'] ?? [];
$logs = $logData['logs'] ?? [];

/* ============ LOGIN ============ */
if(!isset($_SESSION['admin'])){
 if($_SERVER['REQUEST_METHOD']=="POST" && $_POST['pass']=="XIRUSMODZTEAM"){
   $_SESSION['admin']=true; header("Location: admin.php"); exit;
 }
 echo "<style>
 body{background:#000;color:#00ffee;font-family:monospace;text-align:center;padding-top:100px}
 input,button{padding:10px;background:#000;border:1px solid #00ffee;color:#00ffee}
 </style>
 <form method='post'>
 <h2>ADMIN LOGIN</h2>
 <input type='password' name='pass'><br><br>
 <button>LOGIN</button>
 </form>"; exit;
}

/* ============ DELETE ALL KEYS ============ */
if(isset($_GET['delete_all'])){
    $data['keys']=[];
}

/* ============ AUTO DELETE EXPIRED ============ */
$data['keys']=array_values(array_filter($data['keys'],fn($k)=>$k['expire']>time()));

/* ============ CLEANUP ============ */
if(isset($_GET['cleanup'])){
    foreach($data['keys'] as &$k){
        $k['used_devices']=[];
    }
}

/* ============ RANDOM KEY GENERATE ============ */
if(isset($_POST['gen_random'])){
 $key="XIRUS-".strtoupper(bin2hex(random_bytes(4)))."-RANDOM";
 $data['keys'][]=[
   "key"=>$key,
   "type"=>"RANDOM",
   "expire"=>time()+($_POST['days']*86400),
   "devices"=>$_POST['devices'],
   "used_devices"=>[],
   "ip"=>$_SERVER['REMOTE_ADDR'],
   "created"=>date("Y-m-d")
 ];
 $logs[]=["key"=>$key,"action"=>"RANDOM CREATED","time"=>date("Y-m-d H:i:s")];
}

/* ============ VIP KEY GENERATE (CUSTOM) ============ */
if(isset($_POST['gen_vip'])){
 $key=trim($_POST['vip_key']);
 if($key!=""){
  $data['keys'][]=[
    "key"=>$key,
    "type"=>"VIP",
    "expire"=>time()+($_POST['vip_days']*86400),
    "devices"=>1,
    "used_devices"=>[],
    "ip"=>$_SERVER['REMOTE_ADDR'],
    "created"=>date("Y-m-d")
  ];
  $logs[]=["key"=>$key,"action"=>"VIP CREATED","time"=>date("Y-m-d H:i:s")];
 }
}

/* ============ SAVE FILES ============ */
file_put_contents($keysFile,json_encode(["keys"=>$data['keys']],JSON_PRETTY_PRINT));
file_put_contents($logFile,json_encode(["logs"=>$logs],JSON_PRETTY_PRINT));

/* ============ STATS ============ */
$today=date("Y-m-d");
$todayCount=0;
foreach($data['keys'] as $k) if($k['created']==$today) $todayCount++;

$q=$_GET['q']??"";

/* ============ DOWNLOAD ============ */
if(isset($_GET['download'])){
 header("Content-Type:text/plain");
 foreach($data['keys'] as $k) echo $k['key']."\n";
 exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>XIRUS MODZ ADMIN</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#050012;color:#00ffee;font-family:Orbitron}
.container{max-width:1200px;margin:auto;padding:20px}
h2{text-align:center}
.top{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:20px}
.box{border:1px solid #00ffee;padding:10px;border-radius:10px}
input,button{background:#000;border:1px solid #00ffee;color:#00ffee;padding:8px;border-radius:8px}
button:hover{background:#00ffee;color:#000;cursor:pointer}
.section{margin-top:30px}
.key{border:1px solid #00ffee;margin:6px 0;padding:8px;border-radius:8px}
.copy{float:right}
.small{font-size:12px;opacity:.8}
</style>
<script>
function copy(t){navigator.clipboard.writeText(t);alert("COPIED")}
</script>
</head>
<body>
<div class="container">

<h2>XIRUS MODZ ADMIN PANEL</h2>

<div class="top">
<div class="box">TODAY KEYS: <?= $todayCount ?></div>
<div class="box">TOTAL KEYS: <?= count($data['keys']) ?></div>
<a href="?delete_all=1"><button>DELETE ALL</button></a>
<a href="?cleanup=1"><button>CLEANUP</button></a>
<a href="?download=1"><button>DOWNLOAD</button></a>
</div>

<div class="section">
<h3>RANDOM KEYS</h3>
<form method="post">
<input name="days" placeholder="Days" required>
<input name="devices" placeholder="Devices" required>
<button name="gen_random">GENERATE RANDOM</button>
</form>

<?php foreach($data['keys'] as $k):
 if($k['type']!="RANDOM") continue;
 if($q && stripos($k['key'],$q)===false) continue;
?>
<div class="key">
<?= $k['key'] ?>
<button class="copy" onclick="copy('<?= $k['key'] ?>')">COPY</button>
<div class="small">
Devices <?= count($k['used_devices']) ?>/<?= $k['devices'] ?> |
Remaining <?= floor(($k['expire']-time())/3600) ?> hrs
</div>
</div>
<?php endforeach; ?>
</div>

<div class="section">
<h3>VIP KEYS (CUSTOM)</h3>
<form method="post">
<input name="vip_key" placeholder="SHASHI-74364" required>
<input name="vip_days" placeholder="Days" required>
<button name="gen_vip">GENERATE VIP</button>
</form>

<?php foreach($data['keys'] as $k):
 if($k['type']!="VIP") continue;
?>
<div class="key"><?= $k['key'] ?></div>
<?php endforeach; ?>
</div>

<div class="section">
<h3>USAGE LOGS</h3>
<?php foreach(array_reverse($logs) as $l): ?>
<div class="box small">
<?= $l['time'] ?> | <?= $l['action'] ?> | <?= $l['key'] ?>
</div>
<?php endforeach; ?>
</div>

</div>
</body>
</html>
