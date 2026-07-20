<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->model('Payment_model');
    }

    public function index()
    {
        $this->load->view('register');
    }

public function pay()
{
    $name   = $this->input->post('name');
    $email  = $this->input->post('email');
    $mobile = $this->input->post('mobile');
    $amount = $this->input->post('amount');

    // Amount in paise
    $amount = $amount * 100;

    $receipt = "ORD_" . time();

    $postData = array(
        "amount" => $amount,
        "currency" => "INR",
        "receipt" => $receipt
    );

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/orders");
    curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY . ":" . RAZORPAY_SECRET);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Content-Type: application/json"
    ));

    $response = curl_exec($ch);

    if (curl_errno($ch))
    {
        die(curl_error($ch));
    }

    curl_close($ch);

    $result = json_decode($response, true);

    // echo "<pre>";
    // print_r($result);
    $order_id = $result['id'];
    $data = array(
    'name' => $name,
    'email' => $email,
    'mobile' => $mobile,
    'amount' => $amount/100,
    'razorpay_order_id' => $order_id,
    'payment_status' => 'Pending'
);

$this->Payment_model->insert($data);
$data=array(

'key'=>RAZORPAY_KEY,

'amount'=>$amount,

'order_id'=>$order_id,

'name'=>$name,

'email'=>$email,

'mobile'=>$mobile

);

$this->load->view('checkout',$data);
}
public function verify()
{
    $payment_id = $this->input->post('razorpay_payment_id');
    $order_id   = $this->input->post('razorpay_order_id');
    $signature  = $this->input->post('razorpay_signature');

    // Create signature
    $generated_signature = hash_hmac(
        'sha256',
        $order_id . "|" . $payment_id,
        RAZORPAY_SECRET
    );

    if ($generated_signature == $signature)
    {
        // Payment Verified

        $update = array(
            'razorpay_payment_id' => $payment_id,
            'razorpay_signature'  => $signature,
            'payment_status'      => 'Success'
        );

        $this->Payment_model->updatePayment($order_id, $update);

        redirect('register/success');
    }
    else
    {
        $update = array(
            'payment_status' => 'Failed'
        );

        $this->Payment_model->updatePayment($order_id, $update);

        redirect('register/failed');
    }
}
public function success()
{
    $this->load->view('success');
}

public function failed()
{
    $this->load->view('failed');
}
}
?>