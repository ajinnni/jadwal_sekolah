<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Siswa
 * Untuk halaman portal siswa
 */
class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load model
        $this->load->model('Siswa_model');
        
        // Check if user is logged in as siswa
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth/login');
        }
    }

    /**
     * Dashboard Siswa
     */
    public function dashboard() {
        $siswa_id = $this->session->userdata('user_id');
        
        // Get siswa data with kelas and jurusan info
        $data['siswa'] = $this->Siswa_model->get_siswa_with_details($siswa_id);
        
        // Get today's schedule
        $hari_ini = $this->get_hari_indonesia();
        $data['jadwal_today'] = $this->Siswa_model->get_jadwal_today($data['siswa']->id_kelas, $hari_ini);
        $data['jadwal_today_count'] = count($data['jadwal_today']);
        
        // Get statistics
        $data['total_mapel'] = $this->Siswa_model->count_mapel_kelas($data['siswa']->id_kelas);
        $data['total_guru'] = $this->Siswa_model->count_guru_kelas($data['siswa']->id_kelas);
        $data['total_teman'] = $this->Siswa_model->count_teman_sekelas($data['siswa']->id_kelas, $siswa_id);
        
        // Get wali kelas
        $data['wali_kelas'] = $this->Siswa_model->get_wali_kelas($data['siswa']->id_kelas);
        
        $data['title'] = 'Dashboard Siswa';
        $this->load->view('siswa/dashboard', $data);
    }

    /**
     * Jadwal Pelajaran
     */
    public function jadwal() {
        $siswa_id = $this->session->userdata('user_id');
        
        // Get siswa data
        $data['siswa'] = $this->Siswa_model->get_siswa_with_details($siswa_id);
        
        // Get all schedule for this class
        $data['jadwal_data'] = $this->Siswa_model->get_jadwal_kelas($data['siswa']->id_kelas);
        
        $data['title'] = 'Jadwal Pelajaran';
        $this->load->view('siswa/jadwal', $data);
    }

    /**
     * Profile Siswa
     */
    public function profile() {
        $siswa_id = $this->session->userdata('user_id');
        
        // Get siswa data
        $data['siswa'] = $this->Siswa_model->get_siswa_with_details($siswa_id);
        
        // Get wali kelas
        $data['wali_kelas'] = $this->Siswa_model->get_wali_kelas($data['siswa']->id_kelas);
        
        $data['title'] = 'Profile Siswa';
        $this->load->view('siswa/profile', $data);
    }

    /**
     * Update Profile
     */
    public function update_profile() {
        $siswa_id = $this->session->userdata('user_id');
        
        // Data yang bisa diupdate oleh siswa
        $data = array(
            'jenis_kelamin' => $this->input->post('jenis_kelamin'),
            'tempat_lahir' => $this->input->post('tempat_lahir'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat' => $this->input->post('alamat'),
            'no_telp' => $this->input->post('no_telp'),
            'email' => $this->input->post('email')
        );
        
        // Update to database
        $update = $this->Siswa_model->update_profile($siswa_id, $data);
        
        if ($update) {
            $this->session->set_flashdata('success', 'Profile berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update profile. Silakan coba lagi.');
        }
        
        redirect('siswa/profile');
    }

    /**
     * Helper: Get Indonesian day name
     */
    private function get_hari_indonesia() {
        $hari = date('l');
        $hari_indonesia = array(
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        );
        return $hari_indonesia[$hari];
    }

    /**
     * Share Jadwal via WhatsApp (Otomatis via Fonnte)
     */
    public function share_jadwal_wa() {
        $this->load->library('otp_lib');
        
        // Ambil data dari session
        $id_siswa = $this->session->userdata('user_id');
        $no_wa = $this->session->userdata('no_wa');
        $nama = $this->session->userdata('nama');
        $id_kelas = $this->session->userdata('id_kelas');
        
        // Validasi
        if (!$no_wa || !$id_kelas) {
            $this->session->set_flashdata('error', 'Data tidak lengkap. Pastikan nomor WhatsApp dan kelas sudah terdaftar.');
            redirect('siswa/jadwal');
            return;
        }
        
        // Load model
        $this->load->model('Jadwal_model');
        $this->load->model('Siswa_model');
        
        // Ambil data siswa dengan detail kelas
        $siswa = $this->Siswa_model->get_siswa_with_details($id_siswa);
        
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan');
            redirect('siswa/jadwal');
            return;
        }
        
        // Ambil jadwal
        $jadwal = $this->Jadwal_model->get_jadwal_by_kelas($id_kelas);
        
        if (empty($jadwal)) {
            $this->session->set_flashdata('error', 'Belum ada jadwal untuk kelas Anda');
            redirect('siswa/jadwal');
            return;
        }
        
        // Format pesan jadwal
        $pesan = $this->_format_jadwal_wa($nama, $siswa, $jadwal);
        
        // Kirim via Fonnte
        $result = $this->otp_lib->send_message($no_wa, $pesan);
        
        if ($result['success']) {
            $this->session->set_flashdata('success', 'Jadwal berhasil dikirim ke WhatsApp Anda! Silakan cek WA di nomor ' . $no_wa);
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim jadwal: ' . $result['message']);
        }
        
        redirect('siswa/jadwal');
    }

    /**
     * Format jadwal untuk WhatsApp
     */
    private function _format_jadwal_wa($nama, $siswa, $jadwal) {
        $pesan = "📚 *JADWAL PELAJARAN* 📚\n\n";
        $pesan .= "Nama: *{$nama}*\n";
        $pesan .= "Kelas: *{$siswa->nama_kelas}*\n";
        
        if (isset($siswa->nama_jurusan)) {
            $pesan .= "Jurusan: *{$siswa->nama_jurusan}*\n";
        }
        
        $pesan .= "================================\n\n";
        
        // Group jadwal by hari
        $jadwal_per_hari = [];
        foreach ($jadwal as $j) {
            $hari = $j->hari;
            if (!isset($jadwal_per_hari[$hari])) {
                $jadwal_per_hari[$hari] = [];
            }
            $jadwal_per_hari[$hari][] = $j;
        }
        
        // Urutan hari
        $urutan_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        foreach ($urutan_hari as $hari) {
            if (isset($jadwal_per_hari[$hari])) {
                $pesan .= "📅 *{$hari}*\n";
                
                foreach ($jadwal_per_hari[$hari] as $j) {
                    $time_start = substr($j->jam_mulai, 0, 5);
                    $time_end = substr($j->jam_selesai, 0, 5);
                    
                    // Cek apakah istirahat
                    if (stripos($j->nama_mapel, 'istirahat') !== false) {
                        $pesan .= "☕ {$time_start} - {$time_end} | *Istirahat*\n";
                    } else {
                        $pesan .= "• {$time_start} - {$time_end}\n";
                        $pesan .= "  📖 {$j->nama_mapel}\n";
                        
                        if (isset($j->nama_guru) && !empty($j->nama_guru)) {
                            $pesan .= "  👨‍🏫 {$j->nama_guru}\n";
                        }

                    }
                }
                $pesan .= "\n";
            }
        }
        
        $pesan .= "================================\n";
        $pesan .= "_Jadwal Sekolah - " . date('d/m/Y') . "_";
        
        return $pesan;
    }

    public function test_send_jadwal() {
    $this->load->library('otp_lib');
    
    $pesan = "📚 *TEST JADWAL*\n\n";
    $pesan .= "Ini adalah test kirim jadwal.\n";
    $pesan .= "Jika terkirim, berarti sistem berfungsi.";
    
    $result = $this->otp_lib->send_message('6283824032436', $pesan);
    
    echo '<pre>';
    echo "Result:\n";
    print_r($result);
    echo '</pre>';
}
}