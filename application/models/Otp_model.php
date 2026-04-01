<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Otp_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Insert OTP code
     */
    public function insert_otp($data) {
        return $this->db->insert('otp_codes', $data);
    }

    /**
     * Get OTP by user ID
     */
    public function get_by_user_id($user_id) {
        return $this->db->where('user_id', $user_id)
                        ->where('used', 0)
                        ->order_by('created_at', 'DESC')
                        ->limit(1)
                        ->get('otp_codes')
                        ->row();
    }

    /**
     * Get OTP by ID
     */
    public function get_by_id($id) {
        return $this->db->where('id', $id)->get('otp_codes')->row();
    }

    /**
     * Update OTP
     */
    public function update_otp($id, $data) {
        return $this->db->where('id', $id)->update('otp_codes', $data);
    }

    /**
     * Update OTP by user_id
     */
    public function update_by_user_id($user_id, $data) {
        return $this->db->where('user_id', $user_id)->update('otp_codes', $data);
    }

    /**
     * Delete expired OTP (cleanup)
     */
    public function delete_expired() {
        return $this->db->where('expired_at <', date('Y-m-d H:i:s'))
                        ->delete('otp_codes');
    }

    /**
     * Check if OTP is valid
     */
    public function is_valid($user_id, $otp_code) {
        $otp = $this->get_by_user_id($user_id);

        if (!$otp) {
            return FALSE;
        }

        // Check if expired
        if (strtotime($otp->expired_at) < time()) {
            return FALSE;
        }

        // Check if code matches
        if ($otp->otp_code !== $otp_code) {
            return FALSE;
        }

        return TRUE;
    }

}