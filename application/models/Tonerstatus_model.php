<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tonerstatus_model extends CI_Model {

    private $table = 'toner_status';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all printers
     */
    public function get_all_printers() {
        $this->db->select('*');
        $this->db->from('printer');
        $this->db->order_by('printer_id', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get printer by ID
     */
    public function get_printer_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('printer');
        return $query->row_array();
    }

    /**
     * Save toner status to database
     */
    public function save_toner_status($data) {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Get latest toner status
     */
    public function get_latest_status() {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get all toner status history
     */
    public function get_all_history($limit = null) {
        $this->db->select('ts.*, u.username');
        $this->db->from($this->table . ' ts');
        $this->db->join('users u', 'u.id = ts.user_id', 'left');
        $this->db->order_by('ts.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get toner status by date range
     */
    public function get_status_by_date($start_date, $end_date) {
        $this->db->select('ts.*, u.username');
        $this->db->from($this->table . ' ts');
        $this->db->join('users u', 'u.id = ts.user_id', 'left');
        $this->db->where('DATE(ts.created_at) >=', $start_date);
        $this->db->where('DATE(ts.created_at) <=', $end_date);
        $this->db->order_by('ts.created_at', 'DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get toner status by printer ID
     */
    public function get_status_by_printer($printer_id, $limit = null) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->like('toner_data', '"printer_id":"' . $printer_id . '"');
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Delete toner status
     */
    public function delete_status($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Get statistics
     */
    public function get_statistics() {
        $stats = [
            'total_records' => 0,
            'average_percentage' => 0,
            'low_count' => 0,
            'medium_count' => 0,
            'high_count' => 0
        ];
        
        // Get total records
        $stats['total_records'] = $this->db->count_all($this->table);
        
        // Get latest status for calculations
        $latest = $this->get_latest_status();
        if ($latest && !empty($latest['toner_data'])) {
            $toner_data = json_decode($latest['toner_data'], true);
            
            $total_percentage = 0;
            $count = 0;
            
            foreach ($toner_data as $printer_data) {
                if (is_array($printer_data)) {
                    // Check each color toner percentage
                    $colors = ['black_toner', 'magenta_toner', 'yellow_toner', 'cyan_toner'];
                    foreach ($colors as $color) {
                        if (isset($printer_data[$color]) && !empty($printer_data[$color])) {
                            $perc = intval($printer_data[$color]);
                            $total_percentage += $perc;
                            $count++;
                            
                            if ($perc > 50) {
                                $stats['high_count']++;
                            } elseif ($perc > 20) {
                                $stats['medium_count']++;
                            } else {
                                $stats['low_count']++;
                            }
                        }
                    }
                }
            }
            
            $stats['average_percentage'] = $count > 0 ? round($total_percentage / $count, 2) : 0;
        }
        
        return $stats;
    }

    /**
     * Get printers with low toner
     */
    public function get_low_toner_printers($threshold = 20) {
        $latest = $this->get_latest_status();
        $low_printers = [];
        
        if ($latest && !empty($latest['toner_data'])) {
            $toner_data = json_decode($latest['toner_data'], true);
            $printers = $this->get_all_printers();
            
            foreach ($printers as $printer) {
                $printer_id = $printer['id'];
                if (isset($toner_data[$printer_id]) && is_array($toner_data[$printer_id])) {
                    $printer_data = $toner_data[$printer_id];
                    $colors = ['black_toner', 'magenta_toner', 'yellow_toner', 'cyan_toner'];
                    
                    foreach ($colors as $color) {
                        if (isset($printer_data[$color]) && !empty($printer_data[$color])) {
                            $percentage = intval($printer_data[$color]);
                            if ($percentage <= $threshold) {
                                $low_printers[] = [
                                    'printer' => $printer,
                                    'color' => $color,
                                    'percentage' => $percentage
                                ];
                            }
                        }
                    }
                }
            }
        }
        
        return $low_printers;
    }

    /**
     * Check if database tables exist
     */
    public function check_tables_exist() {
        $tables = ['printer', 'toner_status'];
        $exist = true;
        
        foreach ($tables as $table) {
            if (!$this->db->table_exists($table)) {
                $exist = false;
                break;
            }
        }
        
        return $exist;
    }

    /**
     * Create required tables (if they don't exist)
     * This is optional - for initial setup
     */
    public function create_tables() {
        // Create toner_status table
        $this->db->query("
            CREATE TABLE IF NOT EXISTS toner_status (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                toner_data TEXT,
                created_at DATETIME,
                INDEX idx_user_id (user_id),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        return true;
    }
}