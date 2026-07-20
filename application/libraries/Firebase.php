<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firebase
{
    private $serviceAccount;

    public function __construct()
    {
        $files = glob(APPPATH.'config/firebase/*.json');

        if(empty($files))
        {
            die("Firebase JSON not found.");
        }

        $this->serviceAccount = $files[0];
    }

    public function getServiceAccount()
    {
        return json_decode(file_get_contents($this->serviceAccount),true);
    }

    // Base64 URL Encode
    public function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    public function createHeader()
{
    $header = array(
        "alg" => "RS256",
        "typ" => "JWT"
    );

    return $this->base64UrlEncode(json_encode($header));
}
public function createPayload()
{
    $service = $this->getServiceAccount();

    $time = time();

    $payload = array(

        "iss"   => $service['client_email'],

        "scope" => "https://www.googleapis.com/auth/firebase.messaging",

        "aud"   => "https://oauth2.googleapis.com/token",

        "iat"   => $time,

        "exp"   => $time + 3600

    );

    return $this->base64UrlEncode(json_encode($payload));
}
}