<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Monthly_model extends CI_Model {

    /** =========================
     *  Ambil data pemakaian toner/ribbon (process)
     *  ========================= */
    public function get_finished_reports($from = null, $to = null) {
        $this->db->select('
            process.*,
            process.personel,
            process.harga_personel,
            printer.printer_id AS printer_code,
            printer.type,
            printer.location,
            printer.serial_number,
            printer.ip_address,
            printer.deskripsi,
            inks.name AS ink_name,
            inks.price as ink_price
        ');
        $this->db->from('process');
        $this->db->join('printer', 'printer.id = process.printer_id', 'left');
        $this->db->join('inks', 'inks.id = process.ink_id', 'left');

        // pastikan status Finish / Finished (case-insensitive)
        $this->db->group_start();
        $this->db->where_in('LOWER(TRIM(process.status))', ['finish', 'finished']);
        $this->db->group_end();

        // filter tanggal kalau ada input
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(process.date) >=', $from);
            $this->db->where('DATE(process.date) <=', $to);
        }

        $this->db->order_by('process.date', 'ASC');
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data unit sewa printer
     *  ========================= */
    public function get_unit_rent($from = null, $to = null) {
        $this->db->select('*');
        $this->db->from('unit_rent');
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(date) >=', $from);
            $this->db->where('DATE(date) <=', $to);
        }
        $this->db->order_by('date', 'ASC');
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data personel
     *  ========================= */
    public function get_personnel($from = null, $to = null) {
        $this->db->select('*');
        $this->db->from('personnel');
        if (!empty($from) && !empty($to) && $this->db->field_exists('date', 'personnel')) {
            $this->db->where('DATE(date) >=', $from);
            $this->db->where('DATE(date) <=', $to);
        }
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data kendaraan
     *  ========================= */
    public function get_vehicle($from = null, $to = null) {
        $this->db->select('*');
        $this->db->from('vehicle');
        if (!empty($from) && !empty($to) && $this->db->field_exists('date', 'vehicle')) {
            $this->db->where('DATE(date) >=', $from);
            $this->db->where('DATE(date) <=', $to);
        }
        return $this->db->get()->result();
    }

    /** =========================
     *  ✅ UPDATED: Get distinct printer types dengan description
     *  ========================= */
    public function get_distinct_printer_types() {
        $this->db->select('
            printer_types.printer_type as type,
            printer_types.description as deskripsi,
            printer_types.id as printer_id,
            printer_types.harga_printer as price,
            printer_types.printer_count
        ');
        $this->db->from('printer_types');
        $this->db->where('printer_types.is_active', 1);
        $this->db->order_by('printer_types.printer_type', 'ASC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  ✅ UPDATED: Get printers for report dengan description
     *  ========================= */
    public function get_printers_for_report() {
        $this->db->select('
            printer_types.printer_type as type,
            printer_types.description as deskripsi,
            printer_types.id as printer_id,
            printer_types.harga_printer as price,
            printer_types.printer_count
        ');
        $this->db->from('printer_types');
        $this->db->where('printer_types.is_active', 1);
        $this->db->order_by('printer_types.printer_type', 'ASC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  Hitung usage printer berdasarkan process dalam periode tertentu
     *  ========================= */
    public function get_printer_usage_count($from = null, $to = null) {
        $this->db->select('printer.type, COUNT(DISTINCT process.id) as usage_count');
        $this->db->from('process');
        $this->db->join('printer', 'printer.id = process.printer_id', 'left');
        $this->db->where('printer.type IS NOT NULL');
        
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(process.date) >=', $from);
            $this->db->where('DATE(process.date) <=', $to);
        }
        
        $this->db->group_by('printer.type');
        $result = $this->db->get()->result();
        
        // Convert to associative array for easy lookup
        $usage = [];
        foreach ($result as $row) {
            $usage[$row->type] = $row->usage_count;
        }
        
        return $usage;
    }

    /** =========================
     *  ✅ UPDATED: Get monthly summary dengan description
     *  ========================= */
    public function get_monthly_summary($from = null, $to = null) {
        $this->db->select('
            printer_types.printer_type as type,
            printer_types.description as deskripsi,
            printer_types.harga_printer,
            printer_types.printer_count
        ');
        $this->db->from('printer_types');
        $this->db->where('printer_types.is_active', 1);
        $this->db->order_by('printer_types.printer_type', 'ASC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data personel aktif
     *  ========================= */
    public function get_active_personnel() {
        $this->db->select('*');
        $this->db->from('personnel');
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data kendaraan aktif
     *  ========================= */
    public function get_active_vehicle() {
        $this->db->select('*');
        $this->db->from('vehicle');
        return $this->db->get()->result();
    }

    /** =========================
     *  Hitung total harga pemakaian toner
     *  ========================= */
    public function get_total_ink_cost($from = null, $to = null) {
        $this->db->select('SUM(inks.price * process.qty) as total_ink_cost');
        $this->db->from('process');
        $this->db->join('inks', 'inks.id = process.ink_id', 'left');
        
        // Filter status finish
        $this->db->where_in('LOWER(TRIM(process.status))', ['finish', 'finished']);
        
        // Filter tanggal
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(process.date) >=', $from);
            $this->db->where('DATE(process.date) <=', $to);
        }
        
        $result = $this->db->get()->row();
        return $result ? $result->total_ink_cost : 0;
    }

    /** =========================
     *  Hitung total harga personel
     *  ========================= */
    public function get_total_personnel_cost($from = null, $to = null) {
        $this->db->select('SUM(harga_personel) as total_personnel_cost');
        $this->db->from('process');
        
        // Filter status finish
        $this->db->where_in('LOWER(TRIM(process.status))', ['finish', 'finished']);
        
        // Filter tanggal
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(process.date) >=', $from);
            $this->db->where('DATE(process.date) <=', $to);
        }
        
        $result = $this->db->get()->row();
        return $result ? $result->total_personnel_cost : 0;
    }

    /** =========================
     *  Hitung total biaya personel aktif
     *  ========================= */
    public function get_total_active_personnel_cost() {
        $this->db->select('SUM(price) as total_personnel_cost');
        $this->db->from('personnel');
        
        $result = $this->db->get()->row();
        return $result ? $result->total_personnel_cost : 0;
    }

    /** =========================
     *  Hitung total biaya kendaraan aktif
     *  ========================= */
    public function get_total_active_vehicle_cost() {
        $this->db->select('SUM(price) as total_vehicle_cost');
        $this->db->from('vehicle');
        
        $result = $this->db->get()->row();
        return $result ? $result->total_vehicle_cost : 0;
    }

    /** =========================
     *  Ambil statistik penggunaan printer
     *  ========================= */
    public function get_printer_usage_stats($from = null, $to = null) {
        $this->db->select('
            printer.type,
            printer.deskripsi,
            COUNT(DISTINCT process.id) as usage_count,
            SUM(process.qty) as total_qty
        ');
        $this->db->from('process');
        $this->db->join('printer', 'printer.id = process.printer_id', 'left');
        
        // Filter status finish
        $this->db->where_in('LOWER(TRIM(process.status))', ['finish', 'finished']);
        
        // Filter tanggal
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(process.date) >=', $from);
            $this->db->where('DATE(process.date) <=', $to);
        }
        
        $this->db->group_by('printer.type, printer.deskripsi');
        $this->db->order_by('usage_count', 'DESC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  Hitung total biaya untuk periode tertentu
     *  ========================= */
    public function get_total_cost_summary($from = null, $to = null) {
        // Printer cost dari printer_types (is_active = 1)
        $printer_cost = 0;
        $printer_types = $this->db
            ->select('harga_printer, printer_count')
            ->where('is_active', 1)
            ->get('printer_types')
            ->result();
        
        foreach ($printer_types as $pt) {
            $printer_cost += $pt->harga_printer * $pt->printer_count;
        }
        
        // Personnel cost
        $personnel = $this->db->select('SUM(price) as total')->get('personnel')->row();
        $personnel_cost = $personnel->total ?? 0;
        
        // Vehicle cost
        $vehicle = $this->db->select('SUM(price) as total')->get('vehicle')->row();
        $vehicle_cost = $vehicle->total ?? 0;
        
        // Ink/Toner cost dari process yang finished
        $ink_cost = 0;
        $process_personnel_cost = 0;
        
        $ink_usage = $this->get_finished_reports($from, $to);
        if (!empty($ink_usage)) {
            foreach ($ink_usage as $usage) {
                $ink_price = !empty($usage->ink_price) ? floatval($usage->ink_price) : 0;
                $qty = !empty($usage->qty) ? intval($usage->qty) : 1;
                $ink_cost += $ink_price * $qty;
                
                $personnel_price = !empty($usage->harga_personel) ? floatval($usage->harga_personel) : 0;
                $process_personnel_cost += $personnel_price;
            }
        }
        
        return [
            'printer_cost' => $printer_cost,
            'personnel_cost' => $personnel_cost,
            'vehicle_cost' => $vehicle_cost,
            'ink_cost' => $ink_cost,
            'process_personnel_cost' => $process_personnel_cost,
            'section_1_total' => $printer_cost + $personnel_cost + $vehicle_cost,
            'section_2_total' => $ink_cost + $process_personnel_cost,
            'grand_total' => $printer_cost + $personnel_cost + $vehicle_cost + $ink_cost + $process_personnel_cost
        ];
    }

    /** =========================
     *  ✅ UPDATED: Get printer types detailed dengan description
     *  ========================= */
    public function get_printer_types_detailed($from = null, $to = null) {
        $this->db->select('
            printer_types.id,
            printer_types.printer_type,
            printer_types.description,
            printer_types.harga_printer,
            printer_types.printer_count,
            printer_types.is_active,
            printer_types.created_at,
            printer_types.updated_at
        ');
        $this->db->from('printer_types');
        $this->db->where('printer_types.is_active', 1);
        $this->db->order_by('printer_types.printer_type', 'ASC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  Hitung total biaya printer berdasarkan jenis
     *  ========================= */
    public function get_printer_cost_by_type() {
        $this->db->select('
            printer_type,
            harga_printer,
            printer_count,
            (harga_printer * printer_count) as total_cost
        ');
        $this->db->from('printer_types');
        $this->db->where('is_active', 1);
        $this->db->order_by('total_cost', 'DESC');
        
        return $this->db->get()->result();
    }

    /** =========================
     *  Ambil data untuk summary dashboard
     *  ========================= */
    public function get_dashboard_summary($from = null, $to = null) {
        // Total active printers
        $total_printers = $this->db
            ->select('SUM(printer_count) as total')
            ->where('is_active', 1)
            ->get('printer_types')
            ->row()->total ?? 0;
        
        // Total printer types
        $total_printer_types = $this->db
            ->where('is_active', 1)
            ->count_all_results('printer_types');
        
        // Total finished processes
        $this->db->from('process');
        $this->db->where_in('LOWER(TRIM(status))', ['finish', 'finished']);
        if (!empty($from) && !empty($to)) {
            $this->db->where('DATE(date) >=', $from);
            $this->db->where('DATE(date) <=', $to);
        }
        $total_processes = $this->db->count_all_results();
        
        // Total personnel
        $total_personnel = $this->db->count_all('personnel');
        
        // Total vehicles
        $total_vehicles = $this->db->count_all('vehicle');
        
        return [
            'total_printers' => $total_printers,
            'total_printer_types' => $total_printer_types,
            'total_processes' => $total_processes,
            'total_personnel' => $total_personnel,
            'total_vehicles' => $total_vehicles
        ];
    }
}