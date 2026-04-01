<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registrasi extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Siswa_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->database();
    }

    // Halaman form registrasi
    public function index() {
        // Ambil data jurusan dan kelas
        $data['jurusan'] = $this->db->get('jurusan')->result();
        $data['kelas'] = $this->db->get('kelas')->result();
        
        // Generate NIS otomatis
        $data['nis_auto'] = $this->_generate_nis();
        
        $this->load->view('register_siswa', $data);
    }

    // Generate NIS otomatis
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

    // Proses registrasi
    public function proses() {
        // ===== DEBUG MODE AKTIF =====
        echo "<h1>DEBUG REGISTRASI</h1>";
        echo "<hr>";
        
        // 1. Tampilkan semua POST data
        echo "<h3>1. POST Data:</h3>";
        echo "<pre>";
        print_r($this->input->post());
        echo "</pre>";
        
        // 2. Cek koneksi database
        echo "<h3>2. Database Connection:</h3>";
        if ($this->db->conn_id) {
            echo "✅ CONNECTED to database: " . $this->db->database . "<br><br>";
        } else {
            echo "❌ NOT CONNECTED<br><br>";
            die("STOP! Fix database connection!");
        }
        
        // 3. Cek struktur tabel siswa
        echo "<h3>3. Struktur Tabel Siswa:</h3>";
        $fields = $this->db->list_fields('siswa');
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
        
        // 4. Generate NIS
        $nis = $this->_generate_nis();
        echo "<h3>4. NIS yang di-generate:</h3>";
        echo "<strong>" . $nis . "</strong><br><br>";
        
        // 5. Prepare data
        $data = array(
            'nis' => $nis,
            'nama' => $this->input->post('nama', true),
            'no_wa' => $this->input->post('no_wa', true),
            'id_jurusan' => $this->input->post('id_jurusan', true),
            'id_kelas' => $this->input->post('id_kelas', true),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'status' => 'aktif'
        );
        
        // Tambahkan alamat kalau ada
        if ($this->input->post('alamat')) {
            $data['alamat'] = $this->input->post('alamat', true);
        }
        
        echo "<h3>5. Data yang akan diinsert:</h3>";
        echo "<pre>";
        print_r($data);
        echo "</pre>";
        
        // 6. Validasi kolom
        echo "<h3>6. Validasi Kolom:</h3>";
        $invalid_columns = [];
        foreach (array_keys($data) as $col) {
            if (!in_array($col, $fields)) {
                $invalid_columns[] = $col;
                echo "❌ Kolom '<strong>$col</strong>' TIDAK ADA di tabel!<br>";
            } else {
                echo "✅ Kolom '<strong>$col</strong>' OK<br>";
            }
        }
        
        if (!empty($invalid_columns)) {
            echo "<br><strong style='color:red;'>ERROR: Ada kolom yang tidak valid!</strong><br>";
            die("STOP! Perbaiki nama kolom.");
        }
        echo "<br>";
        
        // 7. Test INSERT
        echo "<h3>7. Mencoba INSERT ke database...</h3>";
        
        $this->db->trans_start();
        $result = $this->db->insert('siswa', $data);
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            echo "❌ <strong style='color:red;'>INSERT GAGAL!</strong><br>";
            $error = $this->db->error();
            echo "<pre>";
            print_r($error);
            echo "</pre>";
        } else {
            echo "✅ <strong style='color:green;'>INSERT BERHASIL!</strong><br>";
            echo "Affected Rows: " . $this->db->affected_rows() . "<br>";
            echo "Insert ID: " . $this->db->insert_id() . "<br>";
        }
        
        echo "<h3>8. Query Terakhir:</h3>";
        echo "<code style='background:#f4f4f4;padding:10px;display:block;'>";
        echo $this->db->last_query();
        echo "</code><br>";
        
        // 9. Cek data di database
        echo "<h3>9. Verifikasi data di database:</h3>";
        $check = $this->db->get_where('siswa', ['nis' => $nis])->row();
        if ($check) {
            echo "✅ <strong style='color:green;'>DATA DITEMUKAN!</strong><br>";
            echo "<pre>";
            print_r($check);
            echo "</pre>";
        } else {
            echo "❌ <strong style='color:red;'>DATA TIDAK DITEMUKAN!</strong><br>";
        }
        
        die("<br><br><hr><h2>===== DEBUG SELESAI =====</h2>");
    }
}