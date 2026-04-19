<?php
// $clientId     = "3sm47j89pe79puqwgs3v";
// $secret       = "96bc307838b4456b902ff9168e1d0bd1";
// $endpoint     = "https://openapi-sg.iotbing.com";
class TuyaClient
{

    private $clientId;
    private $secret;
    private $endpoint;
    private $tokenFile;

    function __construct()
    {
        $this->clientId = "3sm47j89pe79puqwgs3v";
        $this->secret = "96bc307838b4456b902ff9168e1d0bd1";
        $this->endpoint = "https://openapi-sg.iotbing.com";
        $this->tokenFile = __DIR__ . "/tuya_token.json";
    }

    public function saveToken($token, $expiresIn)
    {

        $data = [
            "access_token" => $token,
            "expire_at" => time() + $expiresIn - 60 // buffer
        ];

        file_put_contents(__DIR__ . "/tuya_token.json", json_encode($data));
    }

    // public function getToken()
    // {
    //     $file = file_get_contents(__DIR__ . "/tuya_token.json");
    //     if (!file_exists($file)) {
    //         return null;
    //     }

    //     $data = json_decode(file_get_contents($file), true);

    //     if (time() >= $data['expire_at']) {
    //         return null;
    //     }

    //     return $data['access_token'];
    // }

    private function debugOutput($ch, $response)
    {
        // ---- DEBUG OUTPUT ----
        if ($response === false) {
            echo "cURL ERROR:\n";
            echo curl_error($ch);
            echo "\nError Code: " . curl_errno($ch);
        } else {
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            echo "HTTP CODE: $httpCode\n\n";
            echo "RESPONSE IN ECHO MODE:\n$response\n";
        }
        // $res = json_decode($response, true);
        // // $accessToken = $res['result']['access_token'];
        // require_once "config-token.php";
        // $this->saveToken($res["result"]["access_token"], $res["result"]["expire_time"]);
        return $response;
    }

    private function httpReqGET($path, $headers)
    {

        // cURL
        $ch = curl_init($this->endpoint . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            // CURLOPT_CUSTOMREQUEST => $http,
            // CURLOPT_POSTFIELDS => $bodyJSON
        ]);

        $response = curl_exec($ch);
        // echo "http get".$response; exit();

        return $this->debugOutput($ch, $response);

        curl_close($ch);
    }

    private function httpReqPOST($path, $headers, $formatBodyParam)
    {
        $bodyJSON = json_encode(formatPOST($formatBodyParam));
        // $bodyJSON = null;

        // cURL
        $ch = curl_init($this->endpoint . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $bodyJSON
        ]);

        $response = curl_exec($ch);

        return $this->debugOutput($ch, $response);
        curl_close($ch);
    }

    public function request($http, $path, $body, $formatBodyParam = null, $accessToken = null)
    {
        // $token = $this->getAccessToken();
        // Timestamp (ms)
        $t = round(microtime(true) * 1000);

        // SHA256 of body (empty body)
        $bodyHash = hash("sha256", $body);

        // String to sign
        $stringToSign = implode("\n", [
            $http,
            $bodyHash,
            "",
            $path
        ]);

        // Signature
        $signStr = $this->clientId . $accessToken . $t . $stringToSign;
        $sign = strtoupper(hash_hmac("sha256", $signStr, $this->secret));

        // Headers
        $headers = [
            "client_id: {$this->clientId}",
            "access_token: {$accessToken}",
            "sign: {$sign}",
            "t: {$t}",
            "sign_method: HMAC-SHA256",
            "Content-Type: application/json"
        ];

        // print_r($headers); exit();


        if ($http == "GET") {
            // echo "masuk get";
            return $this->httpReqGET($path, $headers); //GET
        } else if ($http == "POST") {
            return $this->httpReqPOST($path, $headers, $formatBodyParam); //POST
        }

        // return $response = $this->httpReq($http, $path, $headers);
        // $res = json_decode($response, true);
        // $this->saveToken($res["result"]["access_token"], $res["result"]["expire_time"]);
    }

    public function refreshToken()
    {
        // // call /v1.0/token
        // // parse response
        // // save token
        // // return token
        // echo "aiyoyo";
        // $location = "smarthome/tuya/get-token.php";
        // // header("Location: $location");
        // echo "php " . $location;
        // require "php " . $location;

        $output = shell_exec("php tuya/get-token.php");
        return $output;
    }

    public function getAccessToken()
    {
        if (file_exists($this->tokenFile)) {
            $data = json_decode(file_get_contents($this->tokenFile), true);
            if (filesize($this->tokenFile) === 0 || time() >= $data['expire_at']) {
                return null;
            } else if (time() < $data['expire_at']) {
                return $data['access_token'];
            }
        }

        // echo "token invalid lah";
        //Renew token
        // return $this->refreshToken();
    }
}
