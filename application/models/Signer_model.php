<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_signers() {
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('signers');
        return $query->result();
    }

    // ========== TAMBAHAN BARU: Filter hanya yang aktif ==========
    // Ambil hanya signers yang aktif (untuk dropdown di report)
    public function get_active_signers() {
        $this->db->where('is_active', 1);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('signers');
        return $query->result();
    }

    public function get_signer_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('signers');
        return $query->row();
    }

    public function add_signer($data) {
        // Pastikan is_active = 1 untuk data baru
        if (!isset($data['is_active'])) {
            $data['is_active'] = 1;
        }
        return $this->db->insert('signers', $data);
    }

    public function update_signer($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('signers', $data);
    }

    // ========== TAMBAHAN BARU: Toggle visibility ==========
    // Toggle status active/inactive signer
    public function toggle_visibility($id) {
        $current = $this->db->select('is_active')->where('id', $id)->get('signers')->row();
        if ($current) {
            $new_status = $current->is_active == 1 ? 0 : 1;
            return $this->db->where('id', $id)->update('signers', ['is_active' => $new_status]);
        }
        return false;
    }

    public function delete_signer($id) {
        $this->db->where('id', $id);
        return $this->db->delete('signers');
    }

    public function signer_exists($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('signers');
        return $query->num_rows() > 0;
    }

    public function get_signers_by_type($type, $limit = null) {
        $this->db->where('type', $type);
        $this->db->order_by('created_at', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        $query = $this->db->get('signers');
        return $query->result();
    }

    // ========== TAMBAHAN BARU: Get signers by type - hanya yang aktif ==========
    public function get_active_signers_by_type($type, $limit = null) {
        $this->db->where('type', $type);
        $this->db->where('is_active', 1);
        $this->db->order_by('created_at', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        $query = $this->db->get('signers');
        return $query->result();
    }
}