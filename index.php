<?php
// echo "hello";
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require_once __DIR__ . '/tuya/tuyaClient.php';

$tuya = new TuyaClient();

if ($tuya->getAccessToken() == null) {
//     # code...
    // header("Location: ");
    $tuya->refreshToken();
}


?>