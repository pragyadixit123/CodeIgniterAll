<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EmailController extends CI_Controller {

    public function send_test_email() {
        // Load the library (reads application/config/email.php automatically)
        $this->load->library('email');

        // Define email parameters
        $this->email->from('your-verified-email@example.com', 'Your Name');
        $this->email->to('recipient@example.com');
        $this->email->subject('Free SMTP Testing on CodeIgniter 3');
        $this->email->message('<h1>Success!</h1><p>Your CodeIgniter 3 app is sending emails via SMTP.</p>');

        // Execute send check
        if ($this->email->send()) {
            echo "Email sent successfully!";
        } else {
            // Echo debugging information if it fails
            show_error($this->email->print_debugger());
        }
    }
}
