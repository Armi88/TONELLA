<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ink_model extends CI_Model {

    protected $table = 'inks';

    public function __construct(){
        parent::__construct();
    }

    /* ==================== BASIC METHODS ==================== */
    
    public function get_all() {
        $this->db->order_by('id', 'DESC');
        $result = $this->db->get($this->table)->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    /**
     * METHOD YANG DITAMBAHKAN - get_real_stock()
     * Digunakan untuk mendapatkan stock asli tanpa perhitungan lain
     * âœ… PERBAIKAN: Selalu return array
     */
    public function get_real_stock() {
        $this->db->order_by('name', 'ASC');
        $result = $this->db->get($this->table)->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    // GET semua toner dengan informasi printer type
    public function get_all_with_printer_type(){
        $this->db->select('i.*');
        $this->db->from($this->table.' i');
        $this->db->order_by('i.printer_type, i.name');
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    /**
     * Method untuk mendapatkan semua toner dengan info printer
     * UPDATED: Menggunakan printer_type langsung dari table inks
     * âœ… PERBAIKAN: Selalu return array
     */
    public function get_all_with_printer() {
        $this->db->select('i.*');
        $this->db->from($this->table . ' i');
        $this->db->order_by('i.printer_type', 'ASC');
        $this->db->order_by('i.name', 'ASC');
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }
    
    /**
     * Method untuk mendapatkan toner yang printer type-nya AKTIF (untuk PO)
     * Hanya toner dengan printer_type yang is_active = 1 yang dikembalikan
     * Toner tanpa printer_type (null) juga akan dikembalikan
     * âœ… PERBAIKAN: Selalu return array
     */
    public function get_active_toners_for_po() {
        $this->db->select('i.*');
        $this->db->from($this->table . ' i');
        $this->db->join('printer_types pt', 'i.printer_type = pt.printer_type', 'left');
        
        // Filter: hanya yang printer_type-nya aktif ATAU tidak ada di printer_types
        $this->db->group_start();
        $this->db->where('pt.is_active', 1);
        $this->db->or_where('pt.is_active IS NULL', null, false);
        $this->db->group_end();
        
        $this->db->order_by('i.printer_type', 'ASC');
        $this->db->order_by('i.name', 'ASC');
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    /**
     * Method untuk mendapatkan semua toner dengan harga
     * âœ… PERBAIKAN: Menggunakan get_all() yang sudah diperbaiki
     */
    public function get_all_with_price() {
        return $this->get_all();
    }

    /**
     * Method untuk mendapatkan detail toner
     */
    public function get_toner_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_by_id($id, $as_array = false) {
        $query = $this->db->get_where($this->table, ['id' => $id]);
        
        if($as_array) {
            return $query->row_array();
        } else {
            return $query->row();
        }
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /* ==================== MASTER TONER METHODS ==================== */
    
    public function insert_toner($data) {
        return $this->db->insert($this->table, $data);
    }
    
    public function update_toner($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    public function delete_toner($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * UPDATED: Check duplicate toner dengan printer_type consideration
     */
    public function check_duplicate_toner($name, $printer_type, $exclude_id = null) {
        $this->db->where('name', $name);
        $this->db->where('printer_type', $printer_type);
        if($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    /**
     * NEW: Check duplicate serial number
     */
    public function check_duplicate_serial($serial_number, $exclude_id = null) {
        $this->db->where('serial_number', $serial_number);
        if($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get($this->table)->num_rows() > 0;
    }

    // GET toner berdasarkan printer type
    public function get_inks_by_printer_type($printer_type){
        $this->db->where('printer_type', $printer_type);
        $this->db->where('stock >', 0);
        $this->db->order_by('name');
        $result = $this->db->get($this->table)->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    // GET semua unique printer types yang ada toner-nya
    public function get_available_printer_types() {
        $this->db->select('printer_types.id, printer_types.printer_type, printer_types.harga_printer, printer_types.is_active');
        $this->db->select('COUNT(DISTINCT inks.id) as toner_count', FALSE);
        $this->db->from('printer_types');
        $this->db->join('inks', 'inks.printer_type = printer_types.printer_type', 'left');
        
        // âœ… PENTING: Filter hanya yang active
        $this->db->where('printer_types.is_active', 1);
        
        $this->db->group_by('printer_types.printer_type');
        $this->db->having('toner_count >', 0);
        $this->db->order_by('printer_types.printer_type', 'ASC');
        
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    /* ==================== STOCK MANAGEMENT ==================== */
    
    public function increase_stock($ink_id, $qty) {
        $this->db->set('stock', 'stock + ' . $qty, false);
        $this->db->where('id', $ink_id);
        return $this->db->update($this->table);
    }

    public function decrease_stock($ink_id, $qty) {
        $this->db->set('stock', 'stock - ' . $qty, false);
        $this->db->where('id', $ink_id);
        return $this->db->update($this->table);
    }

    /**
     * Method untuk mendapatkan available stock (stock yang bisa dipakai)
     */
    public function get_available_stock($ink_id) {
        $ink = $this->get_by_id($ink_id);
        return $ink ? $ink->stock : 0;
    }

    /* ==================== STATISTICS ==================== */
    
    /**
     * UPDATED METHOD - get_low_stock()
     * Mendapatkan toner dengan stok rendah
     * âœ… PERBAIKAN: Selalu return array untuk menghindari error count()
     */
    public function get_low_stock() {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('stock <= min_stock');
        $this->db->order_by('stock', 'ASC');
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_low_stock() {
        $this->db->where('stock < min_stock');
        return $this->db->count_all_results($this->table);
    }

    public function get_total_stock_value() {
        $this->db->select('SUM(stock * price) as total_value');
        $result = $this->db->get($this->table)->row();
        return $result->total_value ? $result->total_value : 0;
    }

    public function get_total_stock_quantity() {
        $this->db->select_sum('stock');
        $result = $this->db->get($this->table)->row();
        return $result->stock ? $result->stock : 0;
    }

    /* ==================== SEARCH & FILTER ==================== */
    
    public function search($keyword) {
        $this->db->like('name', $keyword);
        $this->db->or_like('serial_number', $keyword);
        $this->db->order_by('name', 'ASC');
        $result = $this->db->get($this->table)->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }

    /* ==================== PURCHASE ORDER METHODS ==================== */
    
    /**
     * Create Purchase Order dengan items
     * @param array $po_data - Data PO (po_number, date_received, dll)
     * @param array $items - Array of items [{printer_id, ink_id, quantity}]
     * @return int|bool - PO ID jika berhasil, false jika gagal
     */
    public function create_po($po_data, $items) {
        $this->db->trans_start();
        
        // Insert PO
        $this->db->insert('purchase_orders', $po_data);
        $po_id = $this->db->insert_id();
        
        if($po_id) {
            // Insert PO Items dan update stock
            foreach($items as $item) {
                // Insert item
                $po_item = [
                    'po_id' => $po_id,
                    'printer_id' => $item['printer_id'] ?? 0,
                    'ink_id' => $item['ink_id'],
                    'quantity' => $item['quantity']
                ];
                $this->db->insert('po_items', $po_item);
                
                // Update stock toner
                $this->increase_stock($item['ink_id'], $item['quantity']);
            }
        }
        
        $this->db->trans_complete();
        
        return $this->db->trans_status() ? $po_id : false;
    }
    
    /**
     * Get all Purchase Orders dengan informasi pembuat
     * FIXED: Menggunakan 'users' (plural) bukan 'user' (singular)
     * âœ… PERBAIKAN: Selalu return array
     * @return array - List of PO
     */
    public function get_all_po() {
        $this->db->select('po.*, u.name as created_by_name');
        $this->db->from('purchase_orders po');
        $this->db->join('users u', 'po.created_by = u.id', 'left');
        $this->db->order_by('po.created_at', 'DESC');
        $result = $this->db->get()->result();
        // âœ… PERBAIKAN: Pastikan selalu return array
        return is_array($result) ? $result : [];
    }
    
    /**
     * Get Purchase Order dengan items detail
     * FIXED: Menggunakan 'users' (plural) bukan 'user' (singular)
     * âœ… PERBAIKAN: Selalu return array untuk items
     * @param int $po_id
     * @return array|null - ['po' => PO object, 'items' => array of items]
     */
    public function get_po_with_items($po_id) {
        // Get PO data
        $this->db->select('po.*, u.name as created_by_name');
        $this->db->from('purchase_orders po');
        $this->db->join('users u', 'po.created_by = u.id', 'left');
        $this->db->where('po.id', $po_id);
        $po = $this->db->get()->row();
        
        if(!$po) {
            return null;
        }
        
        // Get PO items
        $this->db->select('poi.*, i.name as ink_name, i.printer_type, p.printer_id as printer_code');
        $this->db->from('po_items poi');
        $this->db->join('inks i', 'poi.ink_id = i.id', 'left');
        $this->db->join('printer p', 'poi.printer_id = p.id', 'left');
        $this->db->where('poi.po_id', $po_id);
        $items_result = $this->db->get()->result();
        
        // âœ… PERBAIKAN: Pastikan items selalu array
        $items = is_array($items_result) ? $items_result : [];
        
        return [
            'po' => $po,
            'items' => $items
        ];
    }
    
    /**
     * Get Purchase Order by ID
     * FIXED: Menggunakan 'users' (plural) bukan 'user' (singular)
     * @param int $po_id
     * @return object|null
     */
    public function get_po_by_id($po_id) {
        $this->db->select('po.*, u.name as created_by_name');
        $this->db->from('purchase_orders po');
        $this->db->join('users u', 'po.created_by = u.id', 'left');
        $this->db->where('po.id', $po_id);
        return $this->db->get()->row();
    }
    
    /**
     * Check if PO number already exists
     * @param string $po_number
     * @param int $exclude_id - PO ID to exclude (for update)
     * @return bool
     */
    public function is_po_number_unique($po_number, $exclude_id = null) {
        $this->db->where('po_number', $po_number);
        if($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get('purchase_orders')->num_rows() == 0;
    }
}