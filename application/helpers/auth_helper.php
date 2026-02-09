<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_logged_in() {
    $CI =& get_instance();
    if (!$CI->session->userdata('user_id')) {
        redirect('auth');
    }
}