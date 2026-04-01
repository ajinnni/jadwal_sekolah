<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    /**
     * Get semua semester
     */
    public function get_all_semester() {
        return $this->db->order_by('tahun_ajaran', 'DESC')
                        ->order_by('nama_semester', 'ASC')
                        ->get('semester')->result();
    }

    /**
     * Get semester aktif
     */
    public function get_active_semester() {
        return $this->db->get_where('semester', ['is_active' => 1])->row();
    }

    /**
     * Get semester by id
     */
    public function get_semester_by_id($id) {
        return $this->db->get_where('semester', ['id' => $id])->row();
    }

    /**
     * Get jadwal by kelas dan semester
     */
    public function get_jadwal_by_kelas($id_kelas, $id_semester = null) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru, semester.nama_semester, semester.tahun_ajaran');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->join('semester', 'jadwal.id_semester = semester.id', 'left');
        $this->db->where('jadwal.id_kelas', $id_kelas);
        
        if ($id_semester) {
            $this->db->where('jadwal.id_semester', $id_semester);
        }
        
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")');
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get jadwal by kelas, hari, dan semester
     */
    public function get_jadwal_by_kelas_hari($id_kelas, $hari, $id_semester = null) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->where('jadwal.hari', $hari);
        
        if ($id_semester) {
            $this->db->where('jadwal.id_semester', $id_semester);
        }
        
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get all jadwal
     */
    public function get_all($id_semester = null) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru, kelas.nama_kelas, semester.nama_semester, semester.tahun_ajaran');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->join('kelas', 'jadwal.id_kelas = kelas.id', 'left');
        $this->db->join('semester', 'jadwal.id_semester = semester.id', 'left');
        
        if ($id_semester) {
            $this->db->where('jadwal.id_semester', $id_semester);
        }
        
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")');
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Insert jadwal
     */
    public function insert($data) {
        return $this->db->insert('jadwal', $data);
    }

    /**
     * Update jadwal
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('jadwal', $data);
    }

    /**
     * Delete jadwal
     */
    public function delete($id) {
        return $this->db->delete('jadwal', ['id' => $id]);
    }

    /**
     * Delete jadwal by kelas dan semester
     */
    public function delete_by_kelas_semester($id_kelas, $id_semester) {
        return $this->db->delete('jadwal', [
            'id_kelas' => $id_kelas,
            'id_semester' => $id_semester
        ]);
    }

    /**
     * Get jadwal by id
     */
    public function get_by_id($id) {
        $this->db->select('jadwal.*, mapel.nama_mapel, guru.nama as nama_guru, kelas.nama_kelas, semester.nama_semester');
        $this->db->from('jadwal');
        $this->db->join('mapel', 'jadwal.id_mapel = mapel.id', 'left');
        $this->db->join('guru', 'jadwal.id_guru = guru.id', 'left');
        $this->db->join('kelas', 'jadwal.id_kelas = kelas.id', 'left');
        $this->db->join('semester', 'jadwal.id_semester = semester.id', 'left');
        $this->db->where('jadwal.id', $id);
        
        return $this->db->get()->row();
    }

    /**
     * Cek bentrok jadwal
     */
    public function cek_bentrok($id_kelas, $hari, $jam_mulai, $jam_selesai, $id_semester, $exclude_id = null) {
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('hari', $hari);
        $this->db->where('id_semester', $id_semester);
        $this->db->group_start();
            $this->db->where("(jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')");
        $this->db->group_end();
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->get('jadwal')->num_rows() > 0;
    }

    /**
     * Copy jadwal dari semester ke semester lain
     */
    public function copy_jadwal($id_kelas, $id_semester_asal, $id_semester_tujuan) {
        $jadwal_asal = $this->get_jadwal_by_kelas($id_kelas, $id_semester_asal);
        
        $success = 0;
        foreach ($jadwal_asal as $j) {
            $data = [
                'id_semester' => $id_semester_tujuan,
                'id_kelas' => $j->id_kelas,
                'hari' => $j->hari,
                'jam_mulai' => $j->jam_mulai,
                'jam_selesai' => $j->jam_selesai,
                'id_mapel' => $j->id_mapel,
                'id_guru' => $j->id_guru,
                'ruang_kelas' => $j->ruang_kelas
            ];
            if ($this->db->insert('jadwal', $data)) {
                $success++;
            }
        }
        
        return $success;
    }
}