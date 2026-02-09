<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($email, $password) {
        $user = $this->db->where('email', $email)->get('users')->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function register($data) {
        return $this->db->insert('users', $data);
    }

    public function update_image($user_id, $image) {
        return $this->db
            ->where('id', $user_id)
            ->update('users', ['profile_image' => $image]);
    }
    public function email_exists($email) {
    return $this->db
        ->where('email', $email)
        ->get('users')
        ->num_rows() > 0;
}

    public function get_user($id) {
        return $this->db->where('id', $id)->get('users')->row();
    }
}