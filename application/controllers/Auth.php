<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session','upload']);
        $this->load->helper(['url','form']);
    }

    // &#128272; Login page
    public function index() {
        $this->load->view('auth/login');
    }

    // &#128272; Login process
    public function login() {

        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->login($email, $password);

        if ($user) {
            $this->session->set_userdata([
                'user_id'  => $user->id,
                'username' => $user->name,
                'email'    => $user->email,
                'image'    => $user->profile_image
            ]);
            redirect('tasks');
        } else {
            $this->session->set_flashdata('error','Invalid email or password');
            redirect('auth');
        }
    }

    // &#128221; Register page + process
    public function register() {

        if ($this->input->post()) {

            // &#9989; Duplicate email check
            if ($this->User_model->email_exists($this->input->post('email'))) {
                $this->session->set_flashdata('error','Email already registered');
                redirect('auth/register');
            }

            // &#128248; Upload config
            $config['upload_path']   = './uploads/profiles/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $image = $this->upload->data('file_name');
            } else {
                $image = 'default.png';
            }

            $data = [
                'name'          => $this->input->post('name'),
                'email'         => $this->input->post('email'),
                'password'      => password_hash(
                                    $this->input->post('password'),
                                    PASSWORD_DEFAULT
                                  ),
                'profile_image' => $image
            ];

            $this->User_model->register($data);

            $this->session->set_flashdata('success','Account created. Please login.');
            redirect('auth');
        }

        $this->load->view('auth/register');
    }

    // &#128682; Logout
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}