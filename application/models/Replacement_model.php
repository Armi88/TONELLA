<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Replacement_model extends CI_Model
{
    protected $table = 'replacement';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ink_model'); // untuk adjust stok
    }

    /* ==================== CRUD ==================== */
    public function get_all($date = null, $limit = null, $offset = null)
    {
        $this->db->select('r.*, 
                           p.printer_id as printer_code,
                           p.type as printer_type, 
                           p.location as printer_location, 
                           p.serial_number as printer_serial_number, 
                           p.ip_address as printer_ip_address,
                           i.name as ink_name,
                           per.name as personnel_name,
                           v.name as vehicle_name');
        $this->db->from($this->table.' r');
        $this->db->join('printer p', 'p.id = r.printer_id', 'left');
        $this->db->join('inks i', 'i.id = r.ink_id', 'left'); 
        $this->db->join('personnel per', 'per.id = r.personnel_id', 'left');
        $this->db->join('vehicle v', 'v.id = r.vehicle_id', 'left');
        if ($date) $this->db->where('r.date', $date);
        $this->db->order_by('r.date', 'DESC');

        if ($limit !== null) $this->db->limit($limit, $offset ?? 0);

        return $this->db->get()->result();
    }

    public function get($id)
    {
        $this->db->select('r.*, 
                           p.printer_id as printer_code,
                           p.type as printer_type,
                           p.location as printer_location,
                           p.serial_number as printer_serial_number,
                           p.ip_address as printer_ip_address,
                           i.name as ink_name,
                           per.name as personnel_name,
                           v.name as vehicle_name');
        $this->db->from($this->table.' r');
        $this->db->join('printer p', 'p.id = r.printer_id', 'left');
        $this->db->join('inks i', 'i.id = r.ink_id', 'left');
        $this->db->join('personnel per', 'per.id = r.personnel_id', 'left');
        $this->db->join('vehicle v', 'v.id = r.vehicle_id', 'left');
        $this->db->where('r.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_id($id)
    {
        return $this->get($id);
    }

    /* ==================== INSERT MULTI ==================== */
    public function insert_multi($replacements = [])
    {
        $insert_ids = [];
        foreach($replacements as $data){
            $this->db->insert($this->table, $data);
            $insert_id = $this->db->insert_id();
            $insert_ids[] = $insert_id;

            if(!empty($data['ink_id']) && !empty($data['qty']) && $data['qty'] > 0){
                $this->Ink_model->decrease_stock($data['ink_id'], (int)$data['qty']);
            }
        }
        return $insert_ids;
    }

    /* ==================== UPDATE ==================== */
    public function update($id, $data)
    {
        // Ambil data lama dulu
        $old = $this->get_by_id($id);

        if($old && isset($data['qty']) && isset($data['ink_id'])){
            $old_qty = (int)$old->qty;
            $new_qty = (int)$data['qty'];

            if($old->ink_id == $data['ink_id']){
                $diff = $new_qty - $old_qty;
                if($diff > 0) $this->Ink_model->decrease_stock($data['ink_id'], $diff);
                if($diff < 0) $this->Ink_model->increase_stock($data['ink_id'], abs($diff));
            } else {
                // rollback stok lama & kurangi stok baru
                if($old_qty > 0) $this->Ink_model->increase_stock($old->ink_id, $old_qty);
                if($new_qty > 0) $this->Ink_model->decrease_stock($data['ink_id'], $new_qty);
            }
        }

        return $this->db->where('id', $id)->update($this->table, $data);
    }

    /* ==================== DELETE ==================== */
    public function delete($id)
    {
        $rep = $this->get_by_id($id);
        if(!$rep) return false;

        if(!empty($rep->ink_id) && !empty($rep->qty) && $rep->qty > 0){
            $this->Ink_model->increase_stock($rep->ink_id, (int)$rep->qty);
        }

        return $this->db->delete($this->table, ['id' => $id]);
    }

    /* ==================== STOK UTILS ==================== */
    public function get_total_used_qty($ink_id)
    {
        $this->db->select_sum('qty');
        $this->db->where('ink_id', $ink_id);
        $res = $this->db->get($this->table)->row();
        return $res ? (int)$res->qty : 0;
    }

    /* ==================== DASHBOARD / COUNTERS ==================== */
    public function count_all($date = null)
    {
        if($date) $this->db->where('date', $date);
        return $this->db->count_all_results($this->table);
    }

    public function count_by_status($status = null)
    {
        if ($status) $this->db->where('status', $status);
        return $this->db->count_all_results($this->table);
    }

    public function count_by_date($date)
    {
        $this->db->where('date', $date);
        return $this->db->count_all_results($this->table);
    }

    public function count_by_date_and_status($date, $status = null)
    {
        $this->db->where('date', $date);
        if ($status) $this->db->where('status', $status);
        return $this->db->count_all_results($this->table);
    }

    /* ==================== REPORT ==================== */
    public function get_finished_between_dates($start_date = null, $end_date = null, $limit = null, $offset = null)
    {
        $this->db->select('r.*, 
                           p.printer_id as printer_code,
                           p.type as printer_type,
                           p.location as printer_location,
                           p.serial_number as printer_serial_number,
                           p.ip_address as printer_ip_address,
                           i.name as ink_name,
                           per.name as personnel_name,
                           v.plate_number as vehicle_name'); 
        $this->db->from($this->table.' r');
        $this->db->join('printer p', 'p.id = r.printer_id', 'left');
        $this->db->join('inks i', 'i.id = r.ink_id', 'left');
        $this->db->join('personnel per', 'per.id = r.personnel_id', 'left');
        $this->db->join('vehicle v', 'v.id = r.vehicle_id', 'left');
        $this->db->where('r.status', 'finish');

        if ($start_date) $this->db->where('r.date >=', $start_date);
        if ($end_date) $this->db->where('r.date <=', $end_date);

        $this->db->order_by('r.date', 'DESC');

        if ($limit !== null) $this->db->limit($limit, $offset ?? 0);

        return $this->db->get()->result();
    }

    public function count_finished_between_dates($start_date = null, $end_date = null)
    {
        $this->db->where('status', 'finish');
        if ($start_date) $this->db->where('date >=', $start_date);
        if ($end_date) $this->db->where('date <=', $end_date);
        return $this->db->count_all_results($this->table);
    }
}
