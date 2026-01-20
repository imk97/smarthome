<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../tuyaClient.php';
// // require_once __DIR__.'/method/post.php';

$tuya = new TuyaClient();

// $path = "/v1.0/iot-03/devices/{device_id}/commands";
// a3bad0a948ebbc6ffcyphn
$path = "/v1.0/iot-03/devices/a3bad0a948ebbc6ffcyphn/functions"; //required
$method = "GET"; //required
$body = "";
// // $body = json_encode(formatPOST());//body param when use POST //required
// // $postBody = null;

// // echo $postBody; exit();
// echo "hello"; exit();

$output = json_decode($tuya->request($method, $path, $body, $tuya->getAccessToken()), true);

var_dump($output);
// // print_r($output["result"]["functions"]);

// // foreach ($output["result"]["functions"] as $value) {
// //   echo $value["code"]."\n";
// //   echo $value["values"];
// // }