<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../tuyaClient.php';
require_once __DIR__.'/../method/post.php';

$tuya = new TuyaClient();

// $path = "/v1.0/iot-03/devices/{device_id}/commands";
// a3bad0a948ebbc6ffcyphn
$path = "/v1.0/iot-03/devices/a3bad0a948ebbc6ffcyphn/commands"; //required
$method = "POST"; //required
// $body = "";
$formatBodyParam = null; //also required for condition
$body = json_encode(formatPOST($formatBodyParam));//body param when use POST //required
// $postBody = null;

// echo $postBody; exit();

$tuya->request($method, $path, $body, $formatBodyParam, $tuya->getAccessToken());