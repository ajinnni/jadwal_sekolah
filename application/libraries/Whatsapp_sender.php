<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whatsapp_sender {

    private $account_sid;
    private $auth_token;
    private $twilio_number;
    private $ci;

    public function __construct() {
        $this->ci =& get_instance();

        // Load Twilio config (jika ada)
        $this->account_sid = $this->ci->config->item('twilio_account_sid');
        $this->auth_token = $this->ci->config->item('twilio_auth_token');
        $this->twilio_number = $this->ci->config->item('twilio_from_number');
    }

    /**
     * Send WhatsApp message via Twilio
     * @param string $to_number - Nomor tujuan (format: 62xxxx)
     * @param string $message - Pesan yang akan dikirim
     * @return bool - Success or failed
     */
    public function send_message($to_number, $message) {
        // Check if Twilio credentials are configured
        if (!$this->account_sid || !$this->auth_token || !$this->twilio_number) {
            log_message('error', 'Twilio credentials not configured');
            return FALSE;
        }

        // Format phone number
        $to_number = 'whatsapp:+' . $to_number;

        try {
            // Init Twilio client
            require_once APPPATH . 'third_party/twilio-php/autoload.php';

            $client = new \Twilio\Rest\Client($this->account_sid, $this->auth_token);

            // Send message
            $message = $client->messages->create(
                $to_number,
                array(
                    'from' => $this->twilio_number,
                    'body' => $message
                )
            );

            log_message('info', 'WhatsApp message sent: ' . $message->sid);
            return TRUE;

        } catch (Exception $e) {
            log_message('error', 'WhatsApp send failed: ' . $e->getMessage());
            return FALSE;
        }
    }

    /**
     * Send OTP via WhatsApp
     * @param string $to_number - Nomor tujuan
     * @param string $otp_code - Kode OTP
     * @return bool - Success or failed
     */
    public function send_otp($to_number, $otp_code) {
        $message = "Kode OTP Anda: $otp_code\n\nKode ini berlaku 10 menit.\n\nJangan bagikan kode ini ke siapa pun!";
        return $this->send_message($to_number, $message);
    }

    /**
     * Send jadwal via WhatsApp
     * @param string $to_number - Nomor tujuan
     * @param array $jadwal_data - Data jadwal
     * @return bool - Success or failed
     */
    public function send_jadwal($to_number, $jadwal_data) {
        $message = "📅 JADWAL PELAJARAN\n";
        $message .= "================\n\n";

        foreach ($jadwal_data as $jadwal) {
            $message .= "📌 " . $jadwal['hari'] . "\n";
            $message .= "⏰ " . $jadwal['jam'] . "\n";
            $message .= "📖 " . $jadwal['mapel'] . "\n";
            $message .= "👨‍🏫 " . $jadwal['guru'] . "\n";
            $message .= "🏛️ " . $jadwal['ruang'] . "\n\n";
        }

        return $this->send_message($to_number, $message);
    }

    /**
     * Send custom notification
     * @param string $to_number - Nomor tujuan
     * @param string $title - Judul notifikasi
     * @param string $body - Isi notifikasi
     * @return bool - Success or failed
     */
    public function send_notification($to_number, $title, $body) {
        $message = "📢 $title\n\n$body";
        return $this->send_message($to_number, $message);
    }

}