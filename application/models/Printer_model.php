<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Printer_model extends CI_Model {

    protected $table = 'printer';

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        try {
            $this->db->select('*');
            $this->db->from($this->table);
            $this->db->order_by('printer_id', 'ASC');
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return $query->result();
            } else {
                log_message('info', 'No printers found in database');
                return array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_all: ' . $e->getMessage());
            return array();
        }
    }

    public function get_all_paginated($limit, $offset) {
        try {
            $this->db->select('*');
            $this->db->from($this->table);
            $this->db->order_by('printer_id', 'ASC');
            $this->db->limit($limit, $offset);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                return $query->result();
            } else {
                log_message('info', 'No printers found in database for pagination');
                return array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_paginated: ' . $e->getMessage());
            return array();
        }
    }

    public function get_total_count() {
        try {
            return $this->db->count_all($this->table);
        } catch (Exception $e) {
            log_message('error', 'Error in get_total_count: ' . $e->getMessage());
            return 0;
        }
    }

    public function get_by_id($id) {
        try {
            $this->db->where('id', $id);
            $query = $this->db->get($this->table);
            
            if ($query->num_rows() > 0) {
                return $query->row();
            } else {
                log_message('info', 'Printer not found with ID: ' . $id);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_by_id: ' . $e->getMessage());
            return false;
        }
    }

    public function get_distinct_printer_types() {
        try {
            $this->db->select('type');
            $this->db->from($this->table);
            $this->db->group_by('type');
            $this->db->order_by('type', 'ASC');
            $query = $this->db->get();
            return $query->result();
        } catch (Exception $e) {
            log_message('error', 'Error in get_distinct_printer_types: ' . $e->getMessage());
            return array();
        }
    }

    public function get_one_printer_by_type($type) {
        try {
            $this->db->where('type', $type);
            $this->db->limit(1);
            $query = $this->db->get($this->table);
            return $query->row();
        } catch (Exception $e) {
            log_message('error', 'Error in get_one_printer_by_type: ' . $e->getMessage());
            return false;
        }
    }

    public function get_unique_printers() {
        try {
            $this->db->select('p.*');
            $this->db->from($this->table . ' p');
            $this->db->join(
                '(SELECT type, MIN(id) as min_id FROM ' . $this->table . ' GROUP BY type) grouped',
                'p.id = grouped.min_id',
                'inner'
            );
            $this->db->order_by('p.type', 'ASC');
            $query = $this->db->get();
            return $query->result();
        } catch (Exception $e) {
            log_message('error', 'Error in get_unique_printers: ' . $e->getMessage());
            return array();
        }
    }

    public function check_duplicate_printer($printer_id, $serial_number, $exclude_id = null) {
        try {
            $this->db->group_start();
            $this->db->where('printer_id', $printer_id);
            $this->db->or_where('serial_number', $serial_number);
            $this->db->group_end();
            
            if ($exclude_id) {
                $this->db->where('id !=', $exclude_id);
            }
            
            $count = $this->db->get($this->table)->num_rows();
            return $count > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in check_duplicate_printer: ' . $e->getMessage());
            return false;
        }
    }

    public function get_printer_by_type($type) {
        try {
            $this->db->where('type', $type);
            $this->db->limit(1);
            $query = $this->db->get($this->table);
            return $query->row();
        } catch (Exception $e) {
            log_message('error', 'Error in get_printer_by_type: ' . $e->getMessage());
            return false;
        }
    }

    public function insert($data) {
        try {
            $result = $this->db->insert($this->table, $data);
            if ($result) {
                log_message('info', 'Printer inserted successfully: ' . $data['printer_id']);
            } else {
                log_message('error', 'Failed to insert printer: ' . $this->db->error()['message']);
            }
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error in insert: ' . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        try {
            $this->db->where('id', $id);
            $result = $this->db->update($this->table, $data);
            if ($result) {
                log_message('info', 'Printer updated successfully. ID: ' . $id);
            } else {
                log_message('error', 'Failed to update printer. ID: ' . $id);
            }
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error in update: ' . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $this->db->where('id', $id);
            $result = $this->db->delete($this->table);
            if ($result) {
                log_message('info', 'Printer deleted successfully. ID: ' . $id);
            } else {
                log_message('error', 'Failed to delete printer. ID: ' . $id);
            }
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error in delete: ' . $e->getMessage());
            return false;
        }
    }

    public function get_table_structure() {
        return $this->db->query("DESCRIBE " . $this->table)->result();
    }

    public function test_connection() {
        try {
            $this->db->query("SELECT 1");
            return true;
        } catch (Exception $e) {
            log_message('error', 'Database connection test failed: ' . $e->getMessage());
            return false;
        }
    }

    public function get_unique_types() {
        try {
            $this->db->select('type as printer_type');
            $this->db->distinct();
            $this->db->from($this->table);
            $this->db->where('type IS NOT NULL');
            $this->db->where('type !=', '');
            $this->db->order_by('type', 'ASC');
            return $this->db->get()->result();
        } catch (Exception $e) {
            log_message('error', 'Error in get_unique_types: ' . $e->getMessage());
            return array();
        }
    }
}