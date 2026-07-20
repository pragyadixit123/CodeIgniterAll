<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    // Display Login Page
    public function login() {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('auth/dashboard');
        }

        // Set form validation rules
        $this->form_validation->set_rules('identity', 'Username or Email', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            //  echo "<pre>";print_r($_POST);die('false');
            $this->load->view('login_view');
        } else {
          
            $identity = $this->input->post('identity');
            $password = $this->input->post('password');

            $user = $this->Auth_model->login_user($identity, $password);
            //   echo "<pre>";echo $this->db->last_query(); print_r($user);die('true');
            if ($user) {
                // Set session data
                $user_data = array(
                    'user_id'   => $user->id,
                    // 'username'  => $user->username,
                    'email'     => $user->email,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($user_data);
                redirect('auth/dashboard');
            } else {
                // Set error message flashdata
                $this->session->set_flashdata('error', 'Invalid Username/Email or Password');
                redirect('auth/login');
            }
        }
    }

    // Protected Dashboard Page
    public function dashboard() {
        // Check if user session exists
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Please log in to access this page.');
            redirect('auth/login');
        }

        $this->load->view('dashboard_view');
    }

    // Logout Method
    public function logout() {
        // Destroy session data
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('logged_in');
        $this->session->sess_destroy();
        
        redirect('auth/login');
    }
}
