<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    public function login_user($identity, $password){
    $this->db->where('email', $identity);
        $this->db->where('password', $password);
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            $user = $query->row();
            // Verify password using native PHP password_verify()
            // if (password_verify($password, $user->password)) {
            //         echo "<pre>";print_r($password);die('yes');
            //     return $user;
            // }
            return $user;
        }
        return FALSE;
    }
}
