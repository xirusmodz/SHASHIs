<?php
header("Content-Type: application/json");

$key=$_GET['key']??'';
$device=$_GET['device']??'';
$ip=$_SERVER['REMOTE_ADDR'];

$data=json_decode(file_get_contents("keys.json"),true);
$logs=json_decode(file_get_contents("logs.json"),true);

foreach($data['keys'] as &$k){
 if($k['key']===$key){
  if($k['expire']<time()){
   echo json_encode(["status"=>false,"msg"=>"EXPIRED"]);exit;
  }
  if(!in_array($device,$k['used_devices'])){
   if(count($k['used_devices'])>=$k['devices']){
    echo json_encode(["status"=>false,"msg"=>"DEVICE_LIMIT"]);exit;
   }
   $k['used_devices'][]=$device;
   file_put_contents("keys.json",json_encode($data,JSON_PRETTY_PRINT));
  }
  $logs['logs'][]=["event"=>"API_VERIFY","key"=>$key,"ip"=>$ip,"time"=>date("H:i:s")];
  file_put_contents("logs.json",json_encode($logs,JSON_PRETTY_PRINT));
  echo json_encode(["status"=>true,"type"=>$k['type']]);exit;
 }
}
echo json_encode(["status"=>false,"msg"=>"INVALID"]);
