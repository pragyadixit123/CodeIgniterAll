<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insert($data)
    {
        return $this->db->insert('payments', $data);
    }

public function updatePayment($order_id, $data)
{
    $this->db->where('razorpay_order_id', $order_id);
    return $this->db->update('payments', $data);
}

    public function getPayment($order_id)
    {
        return $this->db->where('razorpay_order_id', $order_id)
                        ->get('payments')
                        ->row();
    }
}