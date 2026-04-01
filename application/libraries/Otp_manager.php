<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Otp_manager {

    /**
     * Generate random OTP code
     * @param int $length - length of OTP (default 6)
     * @return string - OTP code
     */
    public function generate_otp($length = 6) {
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= rand(0, 9);
        }
        return $code;
    }

    /**
     * Generate secure random token
     * @param int $length - length of token
     * @return string - random token
     */
    public function generate_token($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

}