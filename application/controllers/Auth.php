<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Siswa_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
    }

    /**
     * Halaman Login
     */
    public function login() {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_by_role();
            return;
        }

        if ($this->input->method() === 'post') {
            $this->_process_login();
            return;
        }

        $this->load->view('auth/login');
    }

    /**
     * Process login - SUPPORT SISWA DAN ADMIN
     */
    private function _process_login() {
        $this->form_validation->set_rules('nis', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['error'] = 'Username dan password wajib diisi';
            $this->load->view('auth/login', $data);
            return;
        }

        $username = $this->input->post('nis');
        $password = $this->input->post('password');

        $role = $this->_detect_role($username);

        if ($role === 'siswa') {
            $user = $this->Siswa_model->cek_login($username, $password);
            
            if ($user) {
                $session_data = [
                    'user_id' => $user->id,
                    'username' => $user->nis,
                    'nama' => $user->nama,
                    'nis' => $user->nis,
                    'id_kelas' => $user->id_kelas ?? null,
                    'id_jurusan' => $user->id_jurusan ?? null,
                    'no_wa' => $user->no_wa ?? null,
                    'role' => 'siswa',
                    'logged_in' => TRUE
                ];
                
                $this->session->set_userdata($session_data);
                log_message('info', 'Login success: ' . $username . ' (siswa)');
                
                redirect('siswa/dashboard');
                return;
            } else {
                $data['error'] = 'Username atau Password salah';
                $this->load->view('auth/login', $data);
                return;
            }
            
        } else {
            $user = $this->User_model->get_user_by_username_and_role($username, $role);

            if (!$user) {
                $data['error'] = 'Username tidak ditemukan';
                $this->load->view('auth/login', $data);
                return;
            }

            if (!password_verify($password, $user->password)) {
                $data['error'] = 'Password salah';
                $this->load->view('auth/login', $data);
                return;
            }

            $session_data = [
                'user_id' => $user->id,
                'username' => $username,
                'nama' => $user->nama,
                'role' => $role,
                'logged_in' => TRUE
            ];

            if ($role === 'guru') {
                $session_data['nip'] = $user->nip ?? null;
            }

            $this->session->set_userdata($session_data);

            if (method_exists($this->User_model, 'update_last_login')) {
                $this->User_model->update_last_login($user->id, $role);
            }

            log_message('info', 'Login success: ' . $username . ' (' . $role . ')');

            $this->_redirect_by_role();
        }
    }

    /**
     * Deteksi role berdasarkan format username
     */
    private function _detect_role($username) {
        $username_upper = strtoupper($username);

        if (preg_match('/^S\d+/', $username_upper) || is_numeric($username)) {
            return 'siswa';
        } 
        elseif (preg_match('/^G\d+/', $username_upper)) {
            return 'guru';
        } 
        else {
            return 'admin';
        }
    }

    /**
     * Redirect berdasarkan role
     */
    private function _redirect_by_role() {
        $role = $this->session->userdata('role');

        switch ($role) {
            case 'admin':
                redirect('admin/dashboard');
                break;
            case 'guru':
                redirect('guru/dashboard');
                break;
            case 'siswa':
                redirect('siswa/dashboard');
                break;
            default:
                redirect('auth/login');
        }
    }

    /**
     * Halaman Registrasi Siswa
     */
    public function register_siswa() {
        $data['jurusan'] = $this->db->get('jurusan')->result();
        $data['kelas'] = $this->db->get('kelas')->result();
        $data['nis_auto'] = $this->_generate_nis();
        
        $this->load->view('auth/register_siswa', $data);
    }

    /**
     * Proses Registrasi Siswa
     */
    /**
 * Proses Registrasi Siswa (dipanggil SETELAH verifikasi OTP)
 */
public function proses_register() {
    // Cek apakah OTP sudah diverifikasi
    if (!$this->session->userdata('otp_verified')) {
        $this->session->set_flashdata('error', 'Harap verifikasi OTP terlebih dahulu');
        redirect('auth/register_siswa');
        return;
    }
    
    // Validasi form
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim|min_length[3]');
    $this->form_validation->set_rules('no_wa', 'No WhatsApp', 'required|trim');
    $this->form_validation->set_rules('id_jurusan', 'Jurusan', 'required');
    $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
    $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
    $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');
    
    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('auth/register_siswa');
        return;
    }
    
    // Generate NIS
    $nis = $this->_generate_nis();
    
    // Prepare data siswa
    $data = array(
        'nis' => $nis,
        'nama' => $this->input->post('nama', true),
        'no_wa' => $this->input->post('no_wa', true),
        'id_jurusan' => $this->input->post('id_jurusan', true),
        'id_kelas' => $this->input->post('id_kelas', true),
        'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
        'status' => 'aktif'
    );
    
    if ($this->input->post('alamat')) {
        $data['alamat'] = $this->input->post('alamat', true);
    }
    
    if ($this->input->post('tanggal_lahir')) {
        $data['tanggal_lahir'] = $this->input->post('tanggal_lahir', true);
    }
    
    // Insert siswa ke database
    $insert = $this->Siswa_model->insert($data);
    
    if ($insert) {
        // Hapus session OTP
        $this->session->unset_userdata(['otp_verified', 'temp_otp', 'temp_otp_time', 'temp_no_wa']);
        
        $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login dengan NIS: ' . $nis);
        redirect('auth/login');
    } else {
        $db_error = $this->db->error();
        $this->session->set_flashdata('error', 'Registrasi gagal: ' . $db_error['message']);
        redirect('auth/register_siswa');
    }
}
    /**
     * Generate NIS otomatis
     */
    private function _generate_nis() {
        $this->db->select('nis');
        $this->db->like('nis', 'S', 'after');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('siswa')->row();

        if ($last) {
            $last_number = (int) substr($last->nis, 1);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }

        return 'S' . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        $this->session->set_flashdata('message', 'Anda telah berhasil logout');
        redirect('auth/login');
    }

    /**
     * Halaman Verifikasi OTP
     */
    public function verify_otp() {
        if (!$this->session->userdata('temp_user_id')) {
            $this->session->set_flashdata('error', 'Session expired. Silakan registrasi ulang.');
            redirect('auth/register_siswa');
        }
        
        $data['nis'] = $this->session->userdata('temp_nis');
        $data['nama'] = $this->session->userdata('temp_nama');
        $data['otp_testing'] = $this->session->flashdata('otp_testing');
        
        $this->load->view('auth/verify_otp', $data);
    }

    /**
     * Proses Verifikasi OTP
     */
    public function process_verify_otp() {
        $this->load->library('otp_lib');
        
        $user_id = $this->session->userdata('temp_user_id');
        $nis = $this->session->userdata('temp_nis');
        $otp = $this->input->post('otp', true);
        
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Session expired. Silakan registrasi ulang.');
            redirect('auth/register_siswa');
        }
        
        $result = $this->otp_lib->verify_otp($user_id, $otp);
        
        if ($result['success']) {
            $this->session->unset_userdata(['temp_user_id', 'temp_nis', 'temp_nama', 'temp_no_wa']);
            
            $this->session->set_flashdata('success', 'Verifikasi berhasil! Silakan login dengan NIS: ' . $nis);
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', $result['message']);
            redirect('auth/verify_otp');
        }
    }

    /**
     * Resend OTP (AJAX)
     */
    public function resend_otp() {
        $this->load->library('otp_lib');
        
        $user_id = $this->session->userdata('temp_user_id');
        $no_wa = $this->session->userdata('temp_no_wa');
        $nama = $this->session->userdata('temp_nama');
        
        if (!$user_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Session expired'
            ]);
            return;
        }
        
        $result = $this->otp_lib->resend_otp($user_id, $no_wa, $nama);
        
        if ($result['success']) {
            $this->session->set_flashdata('otp_testing', $result['otp']);
        }
        
        echo json_encode($result);
    }

    /**
     * Send OTP untuk registrasi (AJAX)
     */
    public function send_otp_register() {
        $this->load->library('otp_lib');
        
        if ($this->input->method() !== 'post') {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
            return;
        }
        
        $no_wa = $this->input->post('no_wa', true);
        $nama = $this->input->post('nama', true);
        
        if (!$no_wa || !$nama) {
            echo json_encode([
                'success' => false,
                'message' => 'No WhatsApp dan Nama harus diisi'
            ]);
            return;
        }
        
        $otp = $this->otp_lib->generate_otp();
        
        $result = $this->otp_lib->send_otp($no_wa, $otp, $nama);
        
        if ($result['success']) {
            $this->session->set_userdata([
                'temp_otp' => $otp,
                'temp_otp_time' => time(),
                'temp_no_wa' => $no_wa
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Kode OTP berhasil dikirim ke WhatsApp Anda',
                'otp_testing' => $otp
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }

    /**
     * Verify OTP sebelum submit registrasi (AJAX)
     */
    public function verify_otp_register() {
        if ($this->input->method() !== 'post') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }
        
        $otp_input = $this->input->post('otp', true);
        $temp_otp = $this->session->userdata('temp_otp');
        $temp_time = $this->session->userdata('temp_otp_time');
        
        if (!$temp_otp) {
            echo json_encode([
                'success' => false,
                'message' => 'OTP expired atau belum dikirim'
            ]);
            return;
        }
        
        // Cek expired (5 menit)
        if (time() - $temp_time > 300) {
            $this->session->unset_userdata(['temp_otp', 'temp_otp_time']);
            echo json_encode([
                'success' => false,
                'message' => 'Kode OTP sudah kadaluarsa'
            ]);
            return;
        }
        
        // Verifikasi OTP
        if ($otp_input === $temp_otp) {
            $this->session->set_userdata('otp_verified', true);
            echo json_encode([
                'success' => true,
                'message' => 'Verifikasi OTP berhasil'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Kode OTP salah'
            ]);
        }
    }

    /**
 * Resend OTP untuk registrasi (AJAX)
 */
public function resend_otp_register() {
    $this->load->library('otp_lib');
    
    if ($this->input->method() !== 'post') {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request method'
        ]);
        return;
    }
    
    $no_wa = $this->input->post('no_wa', true);
    $nama = $this->input->post('nama', true);
    
    if (!$no_wa || !$nama) {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak lengkap'
        ]);
        return;
    }
    
    // Generate OTP baru
    $otp = $this->otp_lib->generate_otp();
    
    // Kirim OTP via WhatsApp
    $result = $this->otp_lib->send_otp($no_wa, $otp, $nama);
    
    if ($result['success']) {
        // Update session dengan OTP baru
        $this->session->set_userdata([
            'temp_otp' => $otp,
            'temp_otp_time' => time(),
            'temp_no_wa' => $no_wa
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Kode OTP berhasil dikirim ulang',
            'otp_testing' => $otp
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $result['message']
        ]);
    }
}
}