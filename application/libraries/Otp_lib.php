<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Otp_lib {
    
    protected $CI;
    
    private $wa_api_token = '37onAJ26yQSPkXfA6zpX';
    private $wa_api_url = 'https://api.fonnte.com/send';
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
    }
    
    /**
     * Generate OTP 6 digit
     */
    public function generate_otp() {
        return str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Kirim OTP via WhatsApp
     */
    public function send_otp($no_wa, $otp, $nama = '') {
        $message = "🎓 *SISTEM JADWAL SEKOLAH*\n\n";
        $message .= "Halo " . ($nama ? "*{$nama}*" : "Siswa") . "!\n\n";
        $message .= "Kode OTP Anda: *{$otp}*\n\n";
        $message .= "⏰ Berlaku selama 10 menit\n";
        $message .= "⚠️ Jangan bagikan kode ini!\n\n";
        $message .= "_Terimakasih_";
        
        return $this->_send_whatsapp($no_wa, $message);
    }
    
    /**
     * Kirim pesan WhatsApp (General Purpose)
     */
    public function send_message($no_wa, $message) {
        return $this->_send_whatsapp($no_wa, $message);
    }
    
    /**
     * Simpan OTP ke database
     */
    public function save_otp($user_id, $otp_code, $no_wa) {
        $this->CI->db->where('user_id', $user_id);
        $this->CI->db->delete('otp_codes');
        
        $data = [
            'user_id' => $user_id,
            'otp_code' => $otp_code,
            'no_wa' => $no_wa,
            'created_at' => date('Y-m-d H:i:s'),
            'expired_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            'used' => 0
        ];
        
        return $this->CI->db->insert('otp_codes', $data);
    }
    
    /**
     * Verifikasi OTP
     */
    public function verify_otp($user_id, $otp_code) {
        $this->CI->db->where('user_id', $user_id);
        $this->CI->db->where('otp_code', $otp_code);
        $this->CI->db->where('expired_at >', date('Y-m-d H:i:s'));
        $this->CI->db->where('used', 0);
        $result = $this->CI->db->get('otp_codes')->row();
        
        if ($result) {
            $this->CI->db->where('id', $result->id);
            $this->CI->db->update('otp_codes', ['used' => 1]);
            
            return [
                'success' => true,
                'message' => 'Verifikasi berhasil!'
            ];
        } else {
            $check = $this->CI->db->get_where('otp_codes', ['user_id' => $user_id])->row();
            
            if ($check) {
                if ($check->used == 1) {
                    $msg = 'Kode OTP sudah pernah digunakan!';
                } elseif (strtotime($check->expired_at) < time()) {
                    $msg = 'Kode OTP sudah kadaluarsa!';
                } else {
                    $msg = 'Kode OTP salah!';
                }
            } else {
                $msg = 'Kode OTP tidak ditemukan!';
            }
            
            return [
                'success' => false,
                'message' => $msg
            ];
        }
    }
    
    /**
     * Resend OTP
     */
    public function resend_otp($user_id, $no_wa, $nama = '') {
        $new_otp = $this->generate_otp();
        
        $send_result = $this->send_otp($no_wa, $new_otp, $nama);
        
        if ($send_result['success']) {
            $this->save_otp($user_id, $new_otp, $no_wa);
            
            return [
                'success' => true,
                'message' => 'Kode OTP baru telah dikirim ke WhatsApp Anda!',
                'otp' => $new_otp
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Gagal mengirim OTP: ' . $send_result['message']
            ];
        }
    }
    
    /**
     * Send WhatsApp via Fonnte API
     */
    private function _send_whatsapp($no_wa, $message) {
        // Format nomor
        $no_wa = preg_replace('/^0/', '62', $no_wa);
        $no_wa = preg_replace('/\s+/', '', $no_wa); // Hapus spasi
        
        $curl = curl_init();
        
        $payload = [
            'target' => $no_wa,
            'message' => $message,
            'countryCode' => '62'
        ];
        
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->wa_api_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $this->wa_api_token,
                'Content-Type: application/json'
            ),
        ));
        
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        // Log untuk debugging
        log_message('debug', 'Fonnte Request to: ' . $no_wa);
        log_message('debug', 'Fonnte Payload: ' . json_encode($payload));
        log_message('debug', 'Fonnte Response: ' . $response);
        log_message('debug', 'Fonnte HTTP Code: ' . $http_code);
        
        if ($err) {
            log_message('error', 'Fonnte cURL Error: ' . $err);
            return [
                'success' => false,
                'message' => 'cURL Error: ' . $err
            ];
        }
        
        $result = json_decode($response, true);
        
        // Cek response Fonnte
        if (isset($result['status']) && $result['status'] == true) {
            return [
                'success' => true,
                'message' => 'WhatsApp terkirim',
                'response' => $result
            ];
        } else {
            $error_msg = 'Gagal kirim WhatsApp';
            
            if (isset($result['reason'])) {
                $error_msg = $result['reason'];
            } elseif (isset($result['message'])) {
                $error_msg = $result['message'];
            }
            
            return [
                'success' => false,
                'message' => $error_msg,
                'raw_response' => $response,
                'http_code' => $http_code
            ];
        }
    }
    
    /**
     * Test koneksi Fonnte
     */
    public function test_connection() {
        $test_message = "Test koneksi Fonnte API\n" . date('Y-m-d H:i:s');
        return $this->_send_whatsapp('6283824032436', $test_message);
    }
}