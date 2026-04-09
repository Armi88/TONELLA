<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Personnel_model extends CI_Model {

    // Nama tabel di database
    protected $table = 'personnel';

    // Ambil semua personnel, terbaru di atas
    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result();
    }

    // ========== TAMBAHAN BARU: Filter hanya yang aktif ==========
    // Ambil hanya personnel yang aktif (untuk dropdown)
    public function get_active() {
        return $this->db
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get($this->table)
            ->result();
    }

    // Ambil personnel berdasarkan ID
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Tambah personnel baru
    public function insert($data) {
        // Pastikan is_active = 1 untuk data baru
        if (!isset($data['is_active'])) {
            $data['is_active'] = 1;
        }
        return $this->db->insert($this->table, $data);
    }

    // Update personnel berdasarkan ID
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    // ========== TAMBAHAN BARU: Toggle visibility ==========
    // Toggle status active/inactive personnel
    public function toggle_visibility($id) {
        $current = $this->db->select('is_active')->where('id', $id)->get($this->table)->row();
        if ($current) {
            $new_status = $current->is_active == 1 ? 0 : 1;
            return $this->db->where('id', $id)->update($this->table, ['is_active' => $new_status]);
        }
        return false;
    }

    // Hapus personnel berdasarkan ID (tetap ada untuk superadmin)
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    /**
     * Get only active personnel (is_active = 1)
     * UNTUK DROPDOWN di Add Process Modal
     */
    public function get_active_only() {
        $this->db->where('is_active', 1);
        $this->db->order_by('name', 'ASC');
        return $this->db->get('personnel')->result();
    }
}