<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Get all kelas dengan join jurusan
    public function get_all_kelas()
    {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'jurusan.id = kelas.id_jurusan', 'left');
        $this->db->order_by('kelas.tingkat', 'ASC');
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        return $this->db->get()->result();
    }

    // Get kelas by ID
    public function get_kelas_by_id($id)
    {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'jurusan.id = kelas.id_jurusan', 'left');
        $this->db->where('kelas.id', $id);
        return $this->db->get()->row();
    }

    // Insert kelas
    public function insert_kelas($data)
    {
        return $this->db->insert('kelas', $data);
    }

    // Update kelas
    public function update_kelas($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('kelas', $data);
    }

    // Delete kelas
    public function delete_kelas($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('kelas');
    }

    // Get kelas by jurusan
    public function get_kelas_by_jurusan($id_jurusan)
    {
        $this->db->where('id_jurusan', $id_jurusan);
        $this->db->order_by('tingkat', 'ASC');
        $this->db->order_by('nama_kelas', 'ASC');
        return $this->db->get('kelas')->result();
    }

    // Get kelas by tingkat
    public function get_kelas_by_tingkat($tingkat)
    {
        $this->db->select('kelas.*, jurusan.nama_jurusan, jurusan.kode_jurusan');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'jurusan.id = kelas.id_jurusan', 'left');
        $this->db->where('kelas.tingkat', $tingkat);
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        return $this->db->get()->result();
    }

    // Count siswa in kelas
    public function count_siswa($id_kelas)
    {
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->count_all_results('siswa');
    }

    // Check if kelas name exists
    public function check_kelas_exists($nama_kelas, $exclude_id = null)
    {
        $this->db->where('nama_kelas', $nama_kelas);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('kelas');
        return $query->num_rows() > 0;
    }
}