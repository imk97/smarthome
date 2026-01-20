<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../uyaClient.php';
require_once __DIR__.'/../command/method/post.php';

$tuya = new TuyaClient();

// $path = "/v1.0/iot-03/devices/{device_id}/commands";
// a3bad0a948ebbc6ffcyphn
$path = "/v2.0/cloud/timer/device/a3bad0a948ebbc6ffcyphn"; //required

$method = "POST"; //required
// $body = "";
$formatBodyParam = "schedule"; //also required for condition
$body = json_encode(formatPOST($formatBodyParam));//body param when use POST //required
// $postBody = null;

// echo $postBody; exit();

$tuya->request($method, $path, $body, $formatBodyParam, $tuya->getAccessToken());

