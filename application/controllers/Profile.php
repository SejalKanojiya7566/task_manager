<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session','upload']);
        $this->load->helper('url');

        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    public function index() {
        $this->load->view('profile/index');
    }

    public function upload() {

        $config['upload_path']   = './uploads/profiles/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['file_name']     = time();

        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {

            $file = $this->upload->data('file_name');

            $this->User_model->update_image(
                $this->session->userdata('user_id'),
                $file
            );

            $this->session->set_userdata('image', $file);
            redirect('tasks');
        }
    }
}