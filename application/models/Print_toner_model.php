<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Printer_toner_model extends CI_Model {

    private $table = 'printer_toner_relationship';
    private $inks_table = 'inks';
    private $printer_table = 'printer';

    public function __construct() {
        parent::__construct();
    }

    // Tambahkan method validation manual
    public function validate_relationship($printer_id, $toner_id) {
        // Validasi di application level jika foreign key tidak ada
        $printer_exists = $this->db->where('id', $printer_id)->get($this->printer_table)->num_rows() > 0;
        $toner_exists = $this->db->where('id', $toner_id)->get($this->inks_table)->num_rows() > 0;
        
        return $printer_exists && $toner_exists;
    }

    // Method add_relationship dengan validation
    public function add_relationship($printer_id, $toner_id) {
        // Validasi manual
        if (!$this->validate_relationship($printer_id, $toner_id)) {
            return false;
        }
        
        $data = [
            'printer_id' => $printer_id,
            'toner_id' => $toner_id
        ];
        
        // Check if relationship already exists
        $this->db->where($data);
        $exists = $this->db->get($this->table)->num_rows() > 0;
        
        if (!$exists) {
            return $this->db->insert($this->table, $data);
        }
        
        return false;
    }

    // ... (method lainnya tetap sama seperti sebelumnya)
}