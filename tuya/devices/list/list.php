<?php

//list of devices
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../tuyaClient.php';

$tuya = new TuyaClient();

// $path         = "/v1.0/devices";
$path = "/v2.0/cloud/thing/device?page_size=20";
$method       = "GET";
$body         = ""; //security purpose only

$tuya->request($method, $path, $body, $tuya->getAccessToken());