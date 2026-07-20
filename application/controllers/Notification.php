<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('firebase');
    }

public function test()
{
    $this->load->library('firebase');

    // echo $this->firebase->base64UrlEncode("Hello Firebase");
    //  echo $this->firebase->createHeader();
     echo "<pre>";
    echo $this->firebase->createPayload();
}
}