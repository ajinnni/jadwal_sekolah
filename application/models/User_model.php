<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    /**
     * Get user by username and role
     */
    public function get_user_by_username_and_role($username, $role) {
        $this->db->where('nis', $username);  
        $this->db->where('role', $role);
        return $this->db->get('users')->row();
    }

    /**
     * Get user by username (any role)
     */
    public function get_user_by_username($username) {
        $this->db->where('nis', $username); 
        return $this->db->get('users')->row();
    }

    /**
     * Insert new user
     */
    public function insert($data) {
        return $this->db->insert('users', $data);
    }

    /**
     * Update user
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    /**
     * Update last login
     */
    public function update_last_login($id, $role = null) {
        $this->db->where('id', $id);
        return $this->db->update('users', [
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Check if username exists
     */
    public function is_username_exists($username) {
        $this->db->where('nis', $username);  // ← UBAH dari 'username' jadi 'nis'
        return $this->db->count_all_results('users') > 0;
    }
}