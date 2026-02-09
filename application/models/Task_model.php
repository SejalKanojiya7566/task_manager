<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    public function get_tasks($user_id) {
        return $this->db
            ->where('user_id', $user_id)
            ->order_by('id','DESC')
            ->get('tasks')
            ->result();
    }

    public function add_task($data) {
        return $this->db->insert('tasks', $data);
    }

    public function update_status($id, $status) {
        return $this->db
            ->where('id', $id)
            ->update('tasks', ['status' => $status]);
    }

    public function delete_task($id) {
        return $this->db
            ->where('id', $id)
            ->delete('tasks');
    }

    // Dashboard counts
    public function count_completed($user_id) {
        return $this->db
            ->where(['user_id'=>$user_id,'status'=>1])
            ->count_all_results('tasks');
    }

    public function count_pending($user_id) {
        return $this->db
            ->where(['user_id'=>$user_id,'status'=>0])
            ->count_all_results('tasks');
    }

    public function progress($user_id) {

        $total = $this->db
            ->where('user_id',$user_id)
            ->count_all_results('tasks');

        if ($total == 0) return 0;

        $completed = $this->count_completed($user_id);

        return round(($completed / $total) * 100);
    }
}