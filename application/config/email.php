<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config = array(
    'protocol'    => 'smtp',
    'smtp_host'   => 'smtp.gmail.com', // Replace with your provider's host
    'smtp_port'   => 465,                    // Use 587 for TLS, or 465 for SSL
    'smtp_crypto' => 'ssl',                  // 'tls' or 'ssl'
    'smtp_user'   => 'pragyad189@gmail.com',   // Your SMTP account username
    'smtp_pass'   => 'taouinapefriirmb',   // Your SMTP account password/API key
    // taou inap efri irmb
    'mailtype'    => 'html',                 // 'text' or 'html'
    'charset'     => 'utf-8',
    'wordwrap'    => TRUE,
    'crlf'        => "\r\n",                 // Required for compliance
    'newline'     => "\r\n"                  // Required to prevent connection timeouts
);
