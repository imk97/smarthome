<?php
// Get token from Tuya Server
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/tuyaClient.php';

$tuya = new TuyaClient();

$path         = "/v1.0/token?grant_type=1"; //required
$method       = "GET"; //required
$body         = ""; //required

$respToken = $tuya->request($method, $path, $body);

//save token
$res = json_decode($respToken, true);
$tuya->saveToken($res["result"]["access_token"], $res["result"]["expire_time"]);
