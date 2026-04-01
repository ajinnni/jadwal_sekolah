<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
        $this->load->model('Admin_model');
        
        // Cek login
        $this->_check_login();
    }

    /**
     * Cek apakah user sudah login sebagai admin
     */
    private function _check_login() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        // Cek role admin
        if ($this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    /**
     * Dashboard utama
     */
    public function index() {
        $this->dashboard();
    }

    /**
     * Halaman Dashboard
     */
    public function dashboard() {
        $data['title'] = 'Dashboard Admin';
        $data['user'] = [
            'nama' => $this->session->userdata('nama'),
            'role' => $this->session->userdata('role')
        ];
        
        $this->load->view('admin/dashboard', $data);
    }

    /**
     * Get statistics untuk dashboard (AJAX)
     * Return data dalam format JSON
     */
     public function get_statistics() {
        // Temporarily comment out AJAX check for debugging
        // if (!$this->input->is_ajax_request()) {
        //     show_404();
        //     return;
        // }

        try {
            $stats = $this->Admin_model->get_dashboard_statistics();
            
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'data' => $stats
                ]));
        } catch (Exception $e) {
            // Log the actual error for debugging
            log_message('error', 'Statistics error: ' . $e->getMessage());
            
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(200) // Change to 200 to avoid 500 error
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Error loading statistics: ' . $e->getMessage()
                ]));
        }
     }

    // ========================================
    // MENU SISWA
    // ========================================

    /**
     * Halaman Data Siswa
     */
    public function siswa() {
        $data['title'] = 'Data Siswa';
        
        // Ambil semua data siswa dengan join kelas dan jurusan
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('siswa.nama', 'ASC');
        $data['siswa'] = $this->db->get()->result();
        
        // Data untuk dropdown
        $data['jurusan'] = $this->Admin_model->get_all_jurusan();
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        
        // Generate NIS baru untuk form tambah
        $data['nis_baru'] = $this->Admin_model->generate_nis();
        
        $this->load->view('admin/siswa/index', $data);
    }

    /**
     * Tambah Siswa (POST)
     */
    public function siswa_add() {
        // Validasi input
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', 'required|trim|numeric');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('id_jurusan', 'Jurusan', 'required|numeric');
        $this->form_validation->set_rules('id_kelas', 'Kelas', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/siswa');
            return;
        }

        // Generate NIS otomatis
        $nis = $this->Admin_model->generate_nis();

        // Cek apakah NIS sudah ada (double check)
        $this->db->where('nis', $nis);
        $cek_nis = $this->db->get('siswa')->row();
        
        if ($cek_nis) {
            $this->session->set_flashdata('error', 'NIS sudah ada, silakan coba lagi');
            redirect('admin/siswa');
            return;
        }

        // Data siswa
        $data = [
            'nis' => $nis,
            'nama' => trim($this->input->post('nama')),
            'no_wa' => trim($this->input->post('no_wa')),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'id_jurusan' => $this->input->post('id_jurusan'),
            'id_kelas' => $this->input->post('id_kelas'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Admin_model->insert_siswa($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Siswa berhasil ditambahkan dengan NIS: ' . $nis);
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan siswa');
        }

        redirect('admin/siswa');
    }

    /**
     * Update Siswa (POST)
     */
    public function siswa_update() {
        $id = $this->input->post('id');

        if (!$id) {
            $this->session->set_flashdata('error', 'ID siswa tidak valid');
            redirect('admin/siswa');
            return;
        }

        // Validasi input
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', 'required|trim|numeric');
        $this->form_validation->set_rules('id_jurusan', 'Jurusan', 'required|numeric');
        $this->form_validation->set_rules('id_kelas', 'Kelas', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/siswa');
            return;
        }

        // Data yang akan diupdate
        $data = [
            'nama' => trim($this->input->post('nama')),
            'no_wa' => trim($this->input->post('no_wa')),
            'id_jurusan' => $this->input->post('id_jurusan'),
            'id_kelas' => $this->input->post('id_kelas'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update password jika diisi
        $password = $this->input->post('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter');
                redirect('admin/siswa');
                return;
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $result = $this->Admin_model->update_siswa($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Data siswa berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate data siswa');
        }

        redirect('admin/siswa');
    }

    /**
     * Delete Siswa
     */
    public function siswa_delete($id) {
        if (!$id) {
            $this->session->set_flashdata('error', 'ID siswa tidak valid');
            redirect('admin/siswa');
            return;
        }

        // Cek apakah siswa ada
        $siswa = $this->Admin_model->get_siswa_by_id($id);
        
        if (!$siswa) {
            $this->session->set_flashdata('error', 'Data siswa tidak ditemukan');
            redirect('admin/siswa');
            return;
        }

        // Cek apakah siswa punya data absensi (jika tabel absensi ada)
        if ($this->db->table_exists('absensi')) {
            $this->db->where('id_siswa', $id);
            $absensi_count = $this->db->count_all_results('absensi');

            if ($absensi_count > 0) {
                $this->session->set_flashdata('error', 'Siswa tidak dapat dihapus karena sudah memiliki data absensi');
                redirect('admin/siswa');
                return;
            }
        }

        // Hapus siswa
        $result = $this->Admin_model->delete_siswa($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Siswa "' . $siswa->nama . '" berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus siswa');
        }

        redirect('admin/siswa');
    }

    /**
     * Halaman detail siswa per kelas
     */
    public function siswa_kelas($id_kelas) {
        $data['title'] = 'Data Siswa Per Kelas';
        
        // Info kelas
        $this->db->select('kelas.*, jurusan.nama_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->where('kelas.id', $id_kelas);
        $data['kelas_info'] = $this->db->get()->row();
        
        if (!$data['kelas_info']) {
            $this->session->set_flashdata('error', 'Data kelas tidak ditemukan');
            redirect('admin/siswa');
            return;
        }
        
        // Siswa di kelas ini
        $this->db->select('siswa.*, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.id_kelas', $id_kelas);
        $this->db->order_by('siswa.nama', 'ASC');
        $data['siswa'] = $this->db->get()->result();
        
        $data['jurusan'] = $this->Admin_model->get_all_jurusan();
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        $data['nis_baru'] = $this->Admin_model->generate_nis();
        
        $this->load->view('admin/siswa/detail', $data);
    }

    /**
     * Tambah siswa ke kelas tertentu (POST)
     */
    public function siswa_add_to_kelas() {
        $id_kelas = $this->input->post('id_kelas');

        if (!$id_kelas) {
            $this->session->set_flashdata('error', 'ID kelas tidak valid');
            redirect('admin/siswa');
            return;
        }

        // Validasi input
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', 'required|trim|numeric');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/siswa_kelas/' . $id_kelas);
            return;
        }

        // Get info kelas untuk id_jurusan
        $this->db->where('id', $id_kelas);
        $kelas = $this->db->get('kelas')->row();

        if (!$kelas) {
            $this->session->set_flashdata('error', 'Data kelas tidak ditemukan');
            redirect('admin/siswa');
            return;
        }

        // Generate NIS
        $nis = $this->Admin_model->generate_nis();

        $data = [
            'nis' => $nis,
            'nama' => trim($this->input->post('nama')),
            'no_wa' => trim($this->input->post('no_wa')),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'id_kelas' => $id_kelas,
            'id_jurusan' => $kelas->id_jurusan,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Admin_model->insert_siswa($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Siswa berhasil ditambahkan dengan NIS: ' . $nis);
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan siswa');
        }

        redirect('admin/siswa_kelas/' . $id_kelas);
    }

    // ========================================
    // MENU GURU
    // ========================================

    /**
     * Halaman Data Guru
     */
    // ========================================
// MENU GURU
// ========================================

/**
 * Halaman Data Guru
 */
public function guru() {
    $data['title'] = 'Data Guru';
    
    // Ambil data guru dengan JOIN ke tabel mapel
    $this->db->select('guru.*, mapel.nama_mapel, mapel.kode_mapel');
    $this->db->from('guru');
    $this->db->join('mapel', 'guru.id_mapel = mapel.id', 'left');
    $this->db->order_by('guru.nama', 'ASC');
    $data['guru'] = $this->db->get()->result();
    
    // Ambil data mapel untuk dropdown
    $data['mapel'] = $this->Admin_model->get_all_mapel();
    
    $this->load->view('admin/guru/index', $data);
}

/**
 * Tambah Guru (POST)
 */
public function guru_add() {
    // Validasi input
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
    
    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('admin/guru');
        return;
    }
    
    $data = [
        'nip'       => $this->Admin_model->generate_nip(),
        'nama'      => trim($this->input->post('nama')),
        'email'     => trim($this->input->post('email')),
        'id_mapel'  => $this->input->post('id_mapel') ? $this->input->post('id_mapel') : null
    ];

    $result = $this->Admin_model->insert_guru($data);
    
    if ($result) {
        $this->session->set_flashdata('success', 'Data guru berhasil ditambahkan dengan NIP: ' . $data['nip']);
    } else {
        $this->session->set_flashdata('error', 'Gagal menambahkan guru');
    }

    redirect('admin/guru');
}

/**
 * Update Guru (POST)
 */
public function guru_update() {
    $id = $this->input->post('id');

    if (!$id) {
        $this->session->set_flashdata('error', 'ID guru tidak valid');
        redirect('admin/guru');
        return;
    }

    // Validasi input
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
    $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('admin/guru');
        return;
    }

    // Data yang akan diupdate
    $data = [
        'nama'      => trim($this->input->post('nama')),
        'email'     => trim($this->input->post('email')),
        'id_mapel'  => $this->input->post('id_mapel') ? $this->input->post('id_mapel') : null
    ];

    // Update ke database
    $result = $this->Admin_model->update_guru($id, $data);

    if ($result) {
        $this->session->set_flashdata('success', 'Data guru berhasil diupdate');
    } else {
        $this->session->set_flashdata('error', 'Gagal mengupdate data guru');
    }

    redirect('admin/guru');
}

/**
 * Delete Guru
 */
public function guru_delete($id) {
    if (!$id) {
        $this->session->set_flashdata('error', 'ID guru tidak valid');
        redirect('admin/guru');
        return;
    }

    // Cek apakah guru ada
    $this->db->where('id', $id);
    $guru = $this->db->get('guru')->row();
    
    if (!$guru) {
        $this->session->set_flashdata('error', 'Data guru tidak ditemukan');
        redirect('admin/guru');
        return;
    }

    // Cek apakah guru masih mengajar (ada di jadwal)
    $this->db->where('id_guru', $id);
    $jadwal_count = $this->db->count_all_results('jadwal');

    if ($jadwal_count > 0) {
        $this->session->set_flashdata('error', 'Guru tidak dapat dihapus karena masih mengajar di ' . $jadwal_count . ' jadwal');
        redirect('admin/guru');
        return;
    }

    // Hapus guru
    $result = $this->Admin_model->delete_guru($id);

    if ($result) {
        $this->session->set_flashdata('success', 'Guru "' . $guru->nama . '" berhasil dihapus');
    } else {
        $this->session->set_flashdata('error', 'Gagal menghapus guru');
    }

    redirect('admin/guru');
}
    // ========================================
    // MENU JURUSAN
    // ========================================

    /**
     * Halaman Data Jurusan
     */
    public function jurusan() {
        $data['title'] = 'Data Jurusan';
        $data['jurusan'] = $this->Admin_model->get_all_jurusan();
        
        $this->load->view('admin/jurusan/index', $data);
    }

    /**
     * Tambah Jurusan (POST)
     */
    public function jurusan_add() {
        // Debug: cek apakah method ini dipanggil
        log_message('debug', 'jurusan_add method called');
        log_message('debug', 'POST data: ' . print_r($this->input->post(), true));

        // Validasi input
        $this->form_validation->set_rules('kode_jurusan', 'Kode Jurusan', 'required|max_length[10]|is_unique[jurusan.kode_jurusan]');
        $this->form_validation->set_rules('nama_jurusan', 'Nama Jurusan', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/jurusan');
            return;
        }

        $data = [
            'kode_jurusan' => strtoupper($this->input->post('kode_jurusan')),
            'nama_jurusan' => $this->input->post('nama_jurusan')
        ];

        log_message('debug', 'Data to insert: ' . print_r($data, true));

        $result = $this->Admin_model->insert_jurusan($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Jurusan berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan jurusan');
        }

        redirect('admin/jurusan');
    }

    /**
     * Update Jurusan (POST)
     */
    public function jurusan_update() {
        $id = $this->input->post('id');

        // Validasi input
        $this->form_validation->set_rules('kode_jurusan', 'Kode Jurusan', 'required|max_length[10]');
        $this->form_validation->set_rules('nama_jurusan', 'Nama Jurusan', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/jurusan');
            return;
        }

        // Cek apakah kode jurusan sudah dipakai oleh jurusan lain
        $kode = strtoupper($this->input->post('kode_jurusan'));
        $this->db->where('kode_jurusan', $kode);
        $this->db->where('id !=', $id);
        $existing = $this->db->get('jurusan')->row();

        if ($existing) {
            $this->session->set_flashdata('error', 'Kode jurusan sudah digunakan');
            redirect('admin/jurusan');
            return;
        }

        $data = [
            'kode_jurusan' => $kode,
            'nama_jurusan' => $this->input->post('nama_jurusan')
        ];

        $result = $this->Admin_model->update_jurusan($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Jurusan berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate jurusan');
        }

        redirect('admin/jurusan');
    }

    /**
     * Delete Jurusan
     */
    public function jurusan_delete($id) {
        // Cek apakah jurusan masih dipakai di kelas
        $this->db->where('id_jurusan', $id);
        $kelas_count = $this->db->count_all_results('kelas');

        if ($kelas_count > 0) {
            $this->session->set_flashdata('error', 'Jurusan tidak dapat dihapus karena masih digunakan di ' . $kelas_count . ' kelas');
            redirect('admin/jurusan');
            return;
        }

        // Cek apakah jurusan masih dipakai di siswa
        $this->db->where('id_jurusan', $id);
        $siswa_count = $this->db->count_all_results('siswa');

        if ($siswa_count > 0) {
            $this->session->set_flashdata('error', 'Jurusan tidak dapat dihapus karena masih ada ' . $siswa_count . ' siswa terdaftar');
            redirect('admin/jurusan');
            return;
        }

        $result = $this->Admin_model->delete_jurusan($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Jurusan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jurusan');
        }

        redirect('admin/jurusan');
    }

    // ========================================
    // MENU KELAS
    // ========================================

    /**
     * Halaman Data Kelas (Card View)
     */
    public function kelas() {
        $data['title'] = 'Data Kelas';
        
        // Ambil data kelas dengan join jurusan
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('kelas.tingkat', 'ASC');
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        $data['kelas'] = $this->db->get()->result();
        
        // Ambil data jurusan untuk dropdown
        $data['jurusan_list'] = $this->Admin_model->get_all_jurusan();
        
        $this->load->view('admin/kelas/index', $data);
    }

    /**
     * Tambah Kelas (POST)
     */
    public function kelas_add() {
        // Validasi input
        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required|max_length[50]');
        $this->form_validation->set_rules('tingkat', 'Tingkat', 'required|in_list[1,2,3]');
        $this->form_validation->set_rules('id_jurusan', 'Jurusan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/kelas');
            return;
        }

        $data = [
            'nama_kelas' => strtoupper($this->input->post('nama_kelas')),
            'tingkat' => $this->input->post('tingkat'),
            'id_jurusan' => $this->input->post('id_jurusan'),
            'ruang_kelas' => $this->input->post('ruang_kelas'),
            'keterangan' => $this->input->post('keterangan')
        ];

        if ($this->db->insert('kelas', $data)) {
            $this->session->set_flashdata('success', 'Data kelas berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data kelas');
        }

        redirect('admin/kelas');
    }

    /**
     * Update Kelas (POST)
     */
    public function kelas_update() {
        $id = $this->input->post('id');

        // Validasi input
        $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required|max_length[50]');
        $this->form_validation->set_rules('tingkat', 'Tingkat', 'required|in_list[1,2,3]');
        $this->form_validation->set_rules('id_jurusan', 'Jurusan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/kelas');
            return;
        }

        $data = [
            'nama_kelas' => strtoupper($this->input->post('nama_kelas')),
            'tingkat' => $this->input->post('tingkat'),
            'id_jurusan' => $this->input->post('id_jurusan'),
            'ruang_kelas' => $this->input->post('ruang_kelas'),
            'keterangan' => $this->input->post('keterangan')
        ];

        $this->db->where('id', $id);
        if ($this->db->update('kelas', $data)) {
            $this->session->set_flashdata('success', 'Data kelas berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate data kelas');
        }

        redirect('admin/kelas');
    }

    /**
     * Delete Kelas
     */
    public function kelas_delete($id) {
        // Cek apakah kelas masih ada siswa
        $this->db->where('id_kelas', $id);
        $siswa_count = $this->db->count_all_results('siswa');

        if ($siswa_count > 0) {
            $this->session->set_flashdata('error', 'Kelas tidak dapat dihapus karena masih ada ' . $siswa_count . ' siswa terdaftar');
            redirect('admin/kelas');
            return;
        }

        // Cek apakah kelas masih ada jadwal
        $this->db->where('id_kelas', $id);
        $jadwal_count = $this->db->count_all_results('jadwal');

        if ($jadwal_count > 0) {
            $this->session->set_flashdata('error', 'Kelas tidak dapat dihapus karena masih ada ' . $jadwal_count . ' jadwal terdaftar');
            redirect('admin/kelas');
            return;
        }

        $this->db->where('id', $id);
        if ($this->db->delete('kelas')) {
            $this->session->set_flashdata('success', 'Data kelas berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data kelas');
        }

        redirect('admin/kelas');
    }

    public function kelas_detail($id = null)
{
    // Cek session login
    if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }

    // Validasi ID
    if ($id == null || !is_numeric($id)) {
        $this->session->set_flashdata('error', 'ID kelas tidak valid');
        redirect('admin/kelas');
    }

    // Load model
    $this->load->model('Kelas_model');
    $this->load->model('Jurusan_model');
    $this->load->model('Siswa_model');
    $this->load->model('Jadwal_model');

    // Ambil data kelas
    $data['kelas'] = $this->Kelas_model->get_kelas_by_id($id);
    
    // Cek apakah data ditemukan
    if (!$data['kelas']) {
        $this->session->set_flashdata('error', 'Data kelas tidak ditemukan');
        redirect('admin/kelas');
    }

    // Ambil data jurusan untuk kelas ini
    $data['jurusan'] = $this->Jurusan_model->get_jurusan_by_id($data['kelas']->id_jurusan);

    // Ambil daftar siswa di kelas ini
    $data['siswa_list'] = $this->Siswa_model->get_siswa_by_kelas($id);
    
    // Ambil jadwal pelajaran kelas ini
    $data['jadwal_list'] = $this->Jadwal_model->get_jadwal_by_kelas($id);

    // Hitung statistik
    $data['total_siswa'] = count($data['siswa_list']);
    $data['total_jadwal'] = count($data['jadwal_list']);

    // Load view
    $this->load->view('admin/kelas_detail', $data);
}


    
    // ========================================
    // MENU MAPEL
    // ========================================

    public function mapel() {
        $data['title'] = 'Data Mapel';
        $data['mapel'] = $this->Admin_model->get_all_mapel();
        
        $this->load->view('admin/mapel/index', $data);
    }

    /**
     * Tambah Mapel (POST)
     */
    public function mapel_add() {
        // Debug: cek apakah method ini dipanggil
        log_message('debug', 'mapel_add method called');
        log_message('debug', 'POST data: ' . print_r($this->input->post(), true));

        // Validasi input
        $this->form_validation->set_rules('kode_mapel', 'Kode Mata Pelajaran', 'required|max_length[10]|is_unique[mapel.kode_mapel]');
        $this->form_validation->set_rules('nama_mapel', 'Nama Mata Pelajaran', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/mapel');
            return;
        }

        $data = [
            'kode_mapel' => strtoupper($this->input->post('kode_mapel')),
            'nama_mapel' => $this->input->post('nama_mapel')
        ];

        log_message('debug', 'Data to insert: ' . print_r($data, true));

        $result = $this->Admin_model->insert_mapel($data);

        if ($result) {
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan mata pelajaran');
        }

        redirect('admin/mapel');
    }

    /**
     * Update Mapel (POST)
     */
    public function mapel_update() {
        $id = $this->input->post('id');

        // Validasi input
        $this->form_validation->set_rules('kode_mapel', 'Kode Mata Pelajaran', 'required|max_length[10]');
        $this->form_validation->set_rules('nama_mapel', 'Nama Mata Pelajaran', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/mapel');
            return;
        }

        // Cek apakah kode mapel sudah dipakai oleh mapel lain
        $kode = strtoupper($this->input->post('kode_mapel'));
        $this->db->where('kode_mapel', $kode);
        $this->db->where('id !=', $id);
        $existing = $this->db->get('mapel')->row();

        if ($existing) {
            $this->session->set_flashdata('error', 'Kode mata pelajaran sudah digunakan');
            redirect('admin/mapel');
            return;
        }

        $data = [
            'kode_mapel' => $kode,
            'nama_mapel' => $this->input->post('nama_mapel')
        ];

        $result = $this->Admin_model->update_mapel($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate mata pelajaran');
        }

        redirect('admin/mapel');
    }

    /**
     * Delete Mapel
     * FIXED: Hanya cek di tabel jadwal, tidak cek jam_pelajaran
     */
    public function mapel_delete($id) {
        // Cek apakah mapel masih dipakai di jadwal
        $this->db->where('id_mapel', $id);
        $jadwal_count = $this->db->count_all_results('jadwal');

        if ($jadwal_count > 0) {
            $this->session->set_flashdata('error', 'Mata Pelajaran tidak dapat dihapus karena masih digunakan di ' . $jadwal_count . ' jadwal');
            redirect('admin/mapel');
            return;
        }

        // KODE LAMA YANG SALAH - DIHAPUS:
        // if ($this->db->table_exists('jam_pelajaran')) {
        //     $this->db->where('id_mapel', $id);
        //     $jam_count = $this->db->count_all_results('jam_pelajaran');
        //     ...
        // }
        
        // Tabel jam_pelajaran tidak punya kolom id_mapel
        // Relasi mapel hanya ada di tabel jadwal

        $result = $this->Admin_model->delete_mapel($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus mata pelajaran');
        }

        redirect('admin/mapel');
    }

    // ========================================
    // MENU JADWAL
    // ========================================

    /**
 * Halaman Jadwal (Card View per Kelas)
 */
// ========================================
// MENU JADWAL
// ========================================

/**
 * Halaman Jadwal - Pilih Kelas
 */
public function jadwal() {
    $data['title'] = 'Jadwal Pelajaran';
    
    $this->load->model('Jadwal_model');
    
    // Ambil semua kelas
    $this->db->select('kelas.*, jurusan.nama_jurusan');
    $this->db->from('kelas');
    $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
    $this->db->order_by('kelas.tingkat', 'ASC');
    $this->db->order_by('kelas.nama_kelas', 'ASC');
    $data['kelas'] = $this->db->get()->result();
    
    // Ambil semua semester
    $data['semester'] = $this->Jadwal_model->get_all_semester();
    
    // Semester aktif sebagai default
    $data['semester_aktif'] = $this->Jadwal_model->get_active_semester();
    
    $this->load->view('admin/jadwal/index', $data);
}

/**
 * Halaman jadwal per kelas & semester (AJAX load view)
 */
public function jadwal_kelas($id_kelas, $id_semester) {
    $this->load->model('Jadwal_model');
    
    $data['title'] = 'Jadwal Pelajaran';
    
    // Data kelas
    $this->db->select('kelas.*, jurusan.nama_jurusan');
    $this->db->from('kelas');
    $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
    $this->db->where('kelas.id', $id_kelas);
    $data['kelas_detail'] = $this->db->get()->row();
    
    // Data semester
    $data['semester_detail'] = $this->Jadwal_model->get_semester_by_id($id_semester);
    $data['semester'] = $this->Jadwal_model->get_all_semester();
    
    // Data guru dan mapel untuk dropdown
    $this->db->select('guru.id, guru.nama, guru.id_mapel, mapel.nama_mapel');
    $this->db->from('guru');
    $this->db->join('mapel', 'guru.id_mapel = mapel.id', 'left');
    $this->db->order_by('guru.nama', 'ASC');
    $data['guru'] = $this->db->get()->result();
    
    $data['mapel'] = $this->Admin_model->get_all_mapel();
    
    // Ambil jadwal
    $jadwal_raw = $this->Jadwal_model->get_jadwal_by_kelas($id_kelas, $id_semester);
    $jadwal_data = [];
    foreach ($jadwal_raw as $j) {
        $jadwal_data[] = $j;
    }
    $data['jadwal_data'] = json_encode($jadwal_data);
    $data['id_kelas'] = $id_kelas;
    $data['id_semester'] = $id_semester;
    
    $this->load->view('admin/jadwal/schedule', $data);
}

/**
 * Get jadwal via AJAX
 */
public function get_jadwal($id_kelas) {
    $this->load->model('Jadwal_model');
    
    $id_semester = $this->input->get('semester');
    $jadwal = $this->Jadwal_model->get_jadwal_by_kelas($id_kelas, $id_semester);
    
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'success' => true,
            'data' => $jadwal
        ]));
}

/**
 * Tambah Jadwal
 */
public function jadwal_add() {
    $this->load->model('Jadwal_model');
    
    $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
    $this->form_validation->set_rules('id_semester', 'Semester', 'required');
    $this->form_validation->set_rules('hari', 'Hari', 'required');
    $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
    $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');
    $this->form_validation->set_rules('id_mapel', 'Mata Pelajaran', 'required');
    $this->form_validation->set_rules('id_guru', 'Guru', 'required');

    $id_kelas = $this->input->post('id_kelas');
    $id_semester = $this->input->post('id_semester');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect("admin/jadwal_kelas/$id_kelas/$id_semester");
        return;
    }

    $data = [
        'id_semester' => $id_semester,
        'id_kelas' => $id_kelas,
        'hari' => $this->input->post('hari'),
        'jam_mulai' => $this->input->post('jam_mulai'),
        'jam_selesai' => $this->input->post('jam_selesai'),
        'id_mapel' => $this->input->post('id_mapel'),
        'id_guru' => $this->input->post('id_guru'),
        'ruang_kelas' => $this->input->post('ruang_kelas'),
    ];

    // Cek bentrok
    $bentrok = $this->Jadwal_model->cek_bentrok(
        $data['id_kelas'],
        $data['hari'],
        $data['jam_mulai'],
        $data['jam_selesai'],
        $data['id_semester']
    );

    if ($bentrok) {
        $this->session->set_flashdata('error', 'Jadwal bentrok! Kelas sudah ada jadwal di waktu yang sama.');
        redirect("admin/jadwal_kelas/$id_kelas/$id_semester");
        return;
    }

    if ($this->Jadwal_model->insert($data)) {
        $this->session->set_flashdata('success', 'Jadwal berhasil ditambahkan');
    } else {
        $this->session->set_flashdata('error', 'Gagal menambahkan jadwal');
    }

    redirect("admin/jadwal_kelas/$id_kelas/$id_semester");
}

/**
 * Update Jadwal
 */
public function jadwal_update() {
    $this->load->model('Jadwal_model');
    
    $id = $this->input->post('id');
    $id_kelas = $this->input->post('id_kelas');
    $id_semester = $this->input->post('id_semester');

    $data = [
        'id_mapel' => $this->input->post('id_mapel'),
        'id_guru' => $this->input->post('id_guru'),
        'ruang_kelas' => $this->input->post('ruang_kelas')
    ];

    if ($this->Jadwal_model->update($id, $data)) {
        $this->session->set_flashdata('success', 'Jadwal berhasil diupdate');
    } else {
        $this->session->set_flashdata('error', 'Gagal mengupdate jadwal');
    }

    redirect("admin/jadwal_kelas/$id_kelas/$id_semester");
}

/**
 * Delete Jadwal
 */
public function jadwal_delete($id) {
    $this->load->model('Jadwal_model');
    
    $jadwal = $this->Jadwal_model->get_by_id($id);
    
    if (!$jadwal) {
        $this->session->set_flashdata('error', 'Jadwal tidak ditemukan');
        redirect('admin/jadwal');
        return;
    }
    
    $id_kelas = $jadwal->id_kelas;
    $id_semester = $jadwal->id_semester;

    if ($this->Jadwal_model->delete($id)) {
        $this->session->set_flashdata('success', 'Jadwal berhasil dihapus');
    } else {
        $this->session->set_flashdata('error', 'Gagal menghapus jadwal');
    }

    redirect("admin/jadwal_kelas/$id_kelas/$id_semester");
}

/**
 * Copy jadwal dari semester lain
 */
public function jadwal_copy() {
    $this->load->model('Jadwal_model');
    
    $id_kelas = $this->input->post('id_kelas');
    $id_semester_asal = $this->input->post('id_semester_asal');
    $id_semester_tujuan = $this->input->post('id_semester_tujuan');
    
    $count = $this->Jadwal_model->copy_jadwal($id_kelas, $id_semester_asal, $id_semester_tujuan);
    
    if ($count > 0) {
        $this->session->set_flashdata('success', "$count jadwal berhasil disalin!");
    } else {
        $this->session->set_flashdata('error', 'Tidak ada jadwal yang disalin. Cek jadwal semester asal.');
    }
    
    redirect("admin/jadwal_kelas/$id_kelas/$id_semester_tujuan");
}
}