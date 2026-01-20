<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../tuyaClient.php';
// require_once __DIR__.'/method/post.php';

$tuya = new TuyaClient();

// $path = "/v1.0/iot-03/devices/{device_id}/commands";
// sg1768441561358ZqJSs - userid
$path = "/v1.0/users/sg1768441561358ZqJSs/devices";
$method = "GET";
$body = ""; //required
// $body = json_encode(formatPOST()); //body param when use POST //required
// $postBody = null;

// echo $postBody; exit();

$tuya->request($method, $path, $body, $tuya->getAccessToken());