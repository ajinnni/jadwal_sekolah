<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Siswa
 * Untuk operasi database portal siswa
 */
class Siswa_model extends CI_Model {

    // ========== METHOD UNTUK REGISTRASI & LOGIN ==========
    
    /**
     * Insert siswa baru dari registrasi
     */
    public function insert($data) {
        return $this->db->insert('siswa', $data);
    }

    /**
     * Cek login siswa (untuk Auth)
     */
    public function cek_login($nis, $password) {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.nis', $nis);
        $this->db->where('siswa.status', 'aktif'); // Hanya siswa aktif
        
        $user = $this->db->get()->row();
        
        if ($user) {
            // Verifikasi password yang di-hash
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        
        return false;
    }

    /**
     * Cek NIS sudah terdaftar atau belum
     */
    public function cek_nis_exists($nis) {
        return $this->db->get_where('siswa', ['nis' => $nis])->num_rows() > 0;
    }

    // ========== METHOD UNTUK ADMIN ==========

    /**
     * Get all siswa (untuk admin)
     */
    public function get_all() {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('siswa.nama', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get siswa by ID
     */
    public function get_by_id($id) {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Update data siswa (untuk admin edit)
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('siswa', $data);
    }

    /**
     * Delete siswa (untuk admin)
     */
    public function delete($id) {
        return $this->db->delete('siswa', ['id' => $id]);
    }

    // ========== METHOD UNTUK PORTAL SISWA ==========

    /**
     * Get siswa data with kelas and jurusan details
     */
    public function get_siswa_with_details($siswa_id) {
        $this->db->select('siswa.*, kelas.nama_kelas, kelas.wali_kelas, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.id', $siswa_id);
        
        return $this->db->get()->row();
    }

    /**
     * Get today's schedule
     */
    public function get_jadwal_today($id_kelas, $hari) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->where('jadwal.hari', $hari);
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get all schedule for class
     */
    public function get_jadwal_kelas($id_kelas) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat")');
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Count unique mapel in class schedule
     */
    public function count_mapel_kelas($id_kelas) {
        $this->db->distinct();
        $this->db->select('id_mapel');
        $this->db->from('jadwal');
        $this->db->where('id_kelas', $id_kelas);
        
        return $this->db->count_all_results();
    }

    /**
     * Count unique guru teaching in class
     */
    public function count_guru_kelas($id_kelas) {
        $this->db->distinct();
        $this->db->select('id_guru');
        $this->db->from('jadwal');
        $this->db->where('id_kelas', $id_kelas);
        
        return $this->db->count_all_results();
    }

    /**
     * Count classmates (excluding current student)
     */
    public function count_teman_sekelas($id_kelas, $siswa_id) {
        $this->db->from('siswa');
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id !=', $siswa_id);
        $this->db->where('status', 'aktif');
        
        return $this->db->count_all_results();
    }

    /**
     * Get wali kelas name
     */
    public function get_wali_kelas($id_kelas) {
        $this->db->select('wali_kelas');
        $this->db->from('kelas');
        $this->db->where('id', $id_kelas);
        
        $result = $this->db->get()->row();
        return $result ? $result->wali_kelas : '-';
    }

    /**
     * Update siswa profile (untuk siswa edit profile sendiri)
     */
    public function update_profile($siswa_id, $data) {
        $this->db->where('id', $siswa_id);
        return $this->db->update('siswa', $data);
    }

    /**
     * Get siswa by NIS
     */
    public function get_by_nis($nis) {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.nis', $nis);
        return $this->db->get()->row();
    }

    /**
     * Alias untuk kompatibilitas
     */
    public function get_siswa_by_id($siswa_id) {
        return $this->get_by_id($siswa_id);
    }

    /**
 * Get siswa by kelas (untuk detail kelas)
 */
public function get_siswa_by_kelas($id_kelas)
{
    $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
    $this->db->from('siswa');
    $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
    $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
    $this->db->where('siswa.id_kelas', $id_kelas);
    $this->db->order_by('siswa.nama', 'ASC');
    return $this->db->get()->result();
}
}