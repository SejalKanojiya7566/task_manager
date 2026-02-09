<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Task_model');
        $this->load->library('session');
        $this->load->helper('url');

        // 🔐 SINGLE login protection (ONLY HERE)
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

   public function index() {

    if (!$this->session->userdata('user_id')) {
        redirect('auth');
    }

    $user_id = $this->session->userdata('user_id');

    $data['tasks']     = $this->Task_model->get_tasks($user_id);
    $data['completed'] = $this->Task_model->count_completed($user_id);
    $data['pending']   = $this->Task_model->count_pending($user_id);
    $data['progress']  = $this->Task_model->progress($user_id);

    $quotes = [
        "Success is the sum of small efforts repeated daily.",
        "Focus on being productive, not busy.",
        "Small steps lead to big achievements."
    ];
    $data['quote'] = $quotes[array_rand($quotes)];

    $this->load->view('tasks/index', $data);
}
    public function add() {
        $data = [
            'title'    => $this->input->post('title'),
            'priority' => $this->input->post('priority'),
            'user_id'  => $this->session->userdata('user_id')
        ];
        $this->Task_model->add_task($data);
        redirect('tasks');
    }

    public function complete($id) {
        $this->Task_model->update_status($id, 1);
        redirect('tasks');
    }

    public function delete($id) {
        $this->Task_model->delete_task($id);
        redirect('tasks');
    }
}