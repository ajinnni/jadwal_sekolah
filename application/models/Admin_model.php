<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Admin
 * Handle semua query database untuk admin
 */
class Admin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ========================================
    // DASHBOARD STATISTICS
    // ========================================
    public function get_dashboard_statistics() {
        return [
            'total_siswa'   => $this->db->count_all('siswa'),
            'total_guru'    => $this->db->count_all('guru'),
            'total_jurusan' => $this->db->count_all('jurusan'),
            'total_kelas'   => $this->db->count_all('kelas'),
            'total_mapel'   => $this->db->count_all('mapel'),
            'total_jadwal'  => $this->db->count_all('jadwal'),
        ];
    }

    // ========================================
    // SISWA
    // ========================================
    public function get_all_siswa() {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('siswa.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_siswa_by_id($id) {
        $this->db->select('siswa.*, kelas.nama_kelas, jurusan.nama_jurusan');
        $this->db->from('siswa');
        $this->db->join('kelas', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('jurusan', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->db->where('siswa.id', $id);
        return $this->db->get()->row();
    }

    public function insert_siswa($data) {
        return $this->db->insert('siswa', $data);
    }

    public function update_siswa($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('siswa', $data);
    }

    public function delete_siswa($id) {
        $this->db->where('id', $id);
        return $this->db->delete('siswa');
    }

    /**
     * Generate NIS otomatis untuk siswa
     * Format: S0001, S0002, S0003, dst
     */
    public function generate_nis() {
        $this->db->select('nis');
        $this->db->from('siswa');
        $this->db->order_by('nis', 'DESC');
        $this->db->limit(1);
        $last_siswa = $this->db->get()->row();
        
        if ($last_siswa) {
            // Ambil angka dari NIS terakhir (hilangkan prefix "S")
            $last_number = intval(substr($last_siswa->nis, 1)); // S0001 -> 0001 -> 1
            $new_number = $last_number + 1;
        } else {
            // NIS awal jika belum ada data
            $new_number = 1;
        }
        
        // Return dengan format S + 4 digit (contoh: S0001, S0002, dst)
        return 'S' . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    public function count_siswa_by_kelas($id_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->count_all_results('siswa');
    }

    public function get_siswa_by_kelas($id_kelas) {
        $this->db->where('id_kelas', $id_kelas);
        $this->db->order_by('nama', 'ASC');
        return $this->db->get('siswa')->result();
    }

    // ========================================
    // KELAS
    // ========================================
    
    
    public function get_all_kelas() {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('kelas.tingkat', 'ASC');
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        return $this->db->get()->result();
    }

    
    public function get_kelas_info($id_kelas) {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan, guru.nama as wali_kelas');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->join('guru', 'kelas.id_wali_kelas = guru.id', 'left');
        $this->db->where('kelas.id', $id_kelas);
        return $this->db->get()->row();
    }

    public function get_kelas_grouped() {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->order_by('kelas.tingkat', 'ASC');
        $this->db->order_by('jurusan.nama_jurusan', 'ASC');
        $this->db->order_by('kelas.nama_kelas', 'ASC');

        $kelas = $this->db->get()->result();
        $grouped = [];

        foreach ($kelas as $k) {
            $key = $k->tingkat . ' ' . $k->kode_jurusan;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'tingkat' => $k->tingkat,
                    'jurusan' => $k->nama_jurusan,
                    'kode_jurusan' => $k->kode_jurusan,
                    'kelas' => []
                ];
            }
            $grouped[$key]['kelas'][] = $k;
        }

        return $grouped;
    }

    public function get_kelas_grouped_with_wali() {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan, guru.nama as wali_kelas');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'kelas.id_jurusan = jurusan.id', 'left');
        $this->db->join('guru', 'kelas.id_wali_kelas = guru.id', 'left');
        $this->db->order_by('kelas.tingkat', 'ASC');
        $this->db->order_by('jurusan.nama_jurusan', 'ASC');
        $this->db->order_by('kelas.nama_kelas', 'ASC');

        $kelas = $this->db->get()->result();
        $grouped = [];

        foreach ($kelas as $k) {
            $key = $k->tingkat . ' ' . $k->kode_jurusan;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'tingkat' => $k->tingkat,
                    'jurusan' => $k->nama_jurusan,
                    'kode_jurusan' => $k->kode_jurusan,
                    'kelas' => []
                ];
            }
            $grouped[$key]['kelas'][] = $k;
        }

        return $grouped;
    }

    // ========================================
    // GURU
    // ========================================
    public function get_all_guru() {
        return $this->db->order_by('nama', 'ASC')->get('guru')->result();
    }

    public function get_guru_by_id($id) {
        return $this->db->where('id', $id)->get('guru')->row();
    }

    public function insert_guru($data) {
        return $this->db->insert('guru', $data);
    }

    public function update_guru($id, $data) {
        return $this->db->where('id', $id)->update('guru', $data);
    }

    public function delete_guru($id) {
        return $this->db->where('id', $id)->delete('guru');
    }

    
    

    /**
     * Generate NIP otomatis untuk guru
     * Format: G0001, G0002, G0003, dst
     */
    public function generate_nip() {
        $this->db->select('nip');
        $this->db->from('guru');
        $this->db->order_by('nip', 'DESC');
        $this->db->limit(1);
        $last_guru = $this->db->get()->row();
        
        if ($last_guru) {
            // Ambil angka dari NIP terakhir (misal G0001 -> 0001)
            $last_number = intval(substr($last_guru->nip, 1));
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        // Format: G0001, G0002, dst (4 digit)
        return 'G' . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    // ========================================
    // JURUSAN
    // ========================================
    public function get_all_jurusan() {
        return $this->db->order_by('nama_jurusan', 'ASC')->get('jurusan')->result();
    }

    public function insert_jurusan($data) {
        return $this->db->insert('jurusan', $data);
    }

    public function update_jurusan($id, $data) {
        return $this->db->where('id', $id)->update('jurusan', $data);
    }

    public function delete_jurusan($id) {
        return $this->db->where('id', $id)->delete('jurusan');
    }

    // ========================================
    // MAPEL
    // ========================================
    public function get_all_mapel() {
        return $this->db->order_by('kode_mapel', 'ASC')->get('mapel')->result();
    }

    public function get_mapel_by_id($id) {
        return $this->db->where('id', $id)->get('mapel')->row();
    }

    public function insert_mapel($data) {
        return $this->db->insert('mapel', $data);
    }

    public function update_mapel($id, $data) {
        return $this->db->where('id', $id)->update('mapel', $data);
    }

    public function delete_mapel($id) {
        return $this->db->where('id', $id)->delete('mapel');
    }

    // ========================================
    // JADWAL
    // ========================================
    public function get_jadwal_by_kelas($id_kelas) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru, jadwal.ruang_kelas');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->order_by('jadwal.hari', 'ASC');
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        return $this->db->get()->result();
    }

    public function insert_jadwal($data) {
        return $this->db->insert('jadwal', $data);
    }

    public function update_jadwal($id, $data) {
        return $this->db->where('id', $id)->update('jadwal', $data);
    }

    public function delete_jadwal($id) {
        return $this->db->where('id', $id)->delete('jadwal');
    }

    public function check_jadwal_conflict($id_kelas, $hari, $jam_mulai, $jam_selesai, $id_guru, $exclude_id = null) {
        // Check kelas conflict
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('hari', $hari);
        $this->db->where('jam_mulai <', $jam_selesai);
        $this->db->where('jam_selesai >', $jam_mulai);
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        $kelas_conflict = $this->db->get('jadwal')->num_rows() > 0;

        // Check guru conflict
        $this->db->where('id_guru', $id_guru);
        $this->db->where('hari', $hari);
        $this->db->where('jam_mulai <', $jam_selesai);
        $this->db->where('jam_selesai >', $jam_mulai);
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        $guru_conflict = $this->db->get('jadwal')->num_rows() > 0;

        return [
            'kelas_conflict' => $kelas_conflict,
            'guru_conflict'  => $guru_conflict,
            'has_conflict'   => ($kelas_conflict || $guru_conflict)
        ];
    }
}