<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rental_model extends CI_Model {

    // ============================================================
    // PERSONNEL METHODS
    // ============================================================
    
    public function get_all_rental_data() {
        // Personnel - hanya yang aktif
        $personnel = $this->db->select('
            id,
            "personnel" as type,
            name,
            "Teknis Printer" as description,
            1 as qty,
            "Orang" as unit,
            price,
            price as total,
            phone
        ')
        ->where('is_active', 1)
        ->get('personnel')->result();

        // Vehicle - hanya yang aktif
        $vehicle = $this->db->select('
            id,
            "vehicle" as type,
            name,
            type as description,
            1 as qty,
            "Unit" as unit,
            price,
            price as total,
            plate_number as extra_info
        ')
        ->where('is_active', 1)
        ->get('vehicle')->result();

        $rental_data = array_merge($personnel, $vehicle);

        usort($rental_data, function($a, $b) {
            if ($a->type == $b->type) {
                return strcmp($a->name, $b->name);
            }
            return strcmp($a->type, $b->type);
        });

        return $rental_data;
    }

    public function get_by_type($type) {
        if ($type === 'personnel') {
            // Hanya ambil personnel yang AKTIF
            return $this->db->select('
                id,
                "personnel" as type,
                name,
                "Teknis Printer" as description,
                1 as qty,
                "Orang" as unit,
                price,
                price as total,
                phone
            ')
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get('personnel')->result();
        } elseif ($type === 'vehicle') {
            // Hanya ambil vehicle yang AKTIF
            return $this->db->select('
                id,
                "vehicle" as type,
                name,
                type as description,
                1 as qty,
                "Unit" as unit,
                price,
                price as total,
                plate_number as extra_info
            ')
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get('vehicle')->result();
        }
        return [];
    }

    public function get_by_id($id, $type) {
        switch($type) {
            case 'personnel':
                return $this->db->where('id', $id)->get('personnel')->row();
            case 'vehicle':
                return $this->db->where('id', $id)->get('vehicle')->row();
            case 'printer_type':
                return $this->db->where('id', $id)->get('printer_types')->row();
            case 'toner':
                return $this->db->where('id', $id)->get('inks')->row();
            default:
                return null;
        }
    }

    public function insert_personnel($data) {
        return $this->db->insert('personnel', $data);
    }

    public function update_personnel($id, $data) {
        return $this->db->where('id', $id)->update('personnel', $data);
    }

    public function delete_personnel($id) {
        return $this->db->where('id', $id)->delete('personnel');
    }

    // ============================================================
    // VEHICLE METHODS
    // ============================================================

    public function insert_vehicle($data) {
        return $this->db->insert('vehicle', $data);
    }

    public function update_vehicle($id, $data) {
        return $this->db->where('id', $id)->update('vehicle', $data);
    }

    public function delete_vehicle($id) {
        return $this->db->where('id', $id)->delete('vehicle');
    }

    // ============================================================
    // PRINTER TYPES METHODS
    // ============================================================

    /**
     * Get ALL printer types dengan count untuk edit modal
     * Mengambil SEMUA printer types (active dan inactive) dengan jumlahnya
     */
    public function get_all_printer_types_with_count() {
        return $this->db
            ->select('
                id, 
                printer_type, 
                description,
                harga_printer, 
                printer_count, 
                is_active
            ')
            ->order_by('printer_type', 'ASC')
            ->get('printer_types')
            ->result();
    }

    /**
     * Get ONLY active printer types untuk Edit Data Rental Monthly
     */
    public function get_active_printer_types_for_monthly() {
        return $this->db
            ->select('
                id, 
                printer_type, 
                description,
                harga_printer, 
                printer_count, 
                is_active
            ')
            ->where('is_active', 1)  // HANYA yang aktif
            ->order_by('printer_type', 'ASC')
            ->get('printer_types')
            ->result();
    }

    /**
     * Get rental data lengkap untuk edit modal
     * Mengambil data personnel, vehicle, dan printer types
     */
    public function get_rental_data_for_edit_modal() {
        $data = [];
        
        // Get Personnel - hanya yang aktif
        $personnel = $this->db->select('
            id,
            name,
            phone,
            price
        ')
        ->where('is_active', 1)
        ->from('personnel')
        ->order_by('name', 'ASC')
        ->get()
        ->result_array();
        
        // Get Vehicle - hanya yang aktif
        $vehicle = $this->db->select('
            id,
            name,
            type,
            plate_number,
            price
        ')
        ->where('is_active', 1)
        ->from('vehicle')
        ->order_by('name', 'ASC')
        ->get()
        ->result_array();
        
        // ✅ UPDATED: Get Printer Types (hanya yang active) dengan description
        $printer_types = $this->db->select('
            id,
            printer_type,
            description,
            harga_printer,
            printer_count,
            is_active
        ')
        ->from('printer_types')
        ->where('is_active', 1)
        ->order_by('printer_type', 'ASC')
        ->get()
        ->result_array();
        
        return [
            'personnel' => $personnel,
            'vehicle' => $vehicle,
            'printer_types' => $printer_types
        ];
    }

    /**
     * Get printer types untuk tampilan RENTAL (SEMUA termasuk yang hidden)
     * CATATAN PENTING: Di menu rental, printer types yang hidden TETAP DITAMPILKAN
     */
    public function get_printer_types_data() {
        return $this->db
            ->select('
                id, 
                printer_type, 
                description,
                harga_printer as price, 
                printer_count as qty, 
                is_active, 
                created_at, 
                updated_at
            ')
            // TIDAK ADA FILTER is_active di sini - SEMUA printer types ditampilkan
            ->order_by('printer_type', 'ASC')
            ->get('printer_types')
            ->result();
    }

    public function get_active_printer_types() {
        return $this->db->select('
            id,
            printer_type,
            description,
            harga_printer as price,
            printer_count as qty
        ')
        ->where('is_active', 1)
        ->order_by('printer_type', 'ASC')
        ->get('printer_types')
        ->result();
    }

    /**
     * Get active printer types with count (HANYA untuk Edit Data Rental di Monthly Verification)
     * CATATAN PENTING: Method ini HANYA untuk Edit Data Rental Monthly, bukan untuk rental biasa
     */
    public function get_active_printer_types_with_count() {
        return $this->db
            ->select('
                id, 
                printer_type, 
                description,
                harga_printer, 
                printer_count, 
                is_active
            ')
            ->where('is_active', 1)  // Filter HANYA yang aktif untuk Edit Data Rental
            ->order_by('printer_type', 'ASC')
            ->get('printer_types')
            ->result();
    }

    public function get_printer_type_by_id($id) {
        return $this->db->where('id', $id)->get('printer_types')->row();
    }

    public function insert_printer_type($data) {
        return $this->db->insert('printer_types', $data);
    }

    public function update_printer_type($id, $data) {
        return $this->db->where('id', $id)->update('printer_types', $data);
    }

    public function toggle_printer_type_visibility($id) {
        $current = $this->db->select('is_active')->where('id', $id)->get('printer_types')->row();
        if ($current) {
            $new_status = $current->is_active == 1 ? 0 : 1;
            return $this->db->where('id', $id)->update('printer_types', ['is_active' => $new_status]);
        }
        return false;
    }

    public function delete_printer_type($id) {
        return $this->db->where('id', $id)->delete('printer_types');
    }

    // ============================================================
    // TONER METHODS
    // ============================================================

    public function get_toner_by_printer_type() {
        $result = $this->db->select('
            inks.printer_type,
            COUNT(inks.id) as toner_count,
            SUM(inks.price) as total_price,
            GROUP_CONCAT(CONCAT(inks.name, " (Rp ", FORMAT(inks.price, 0), ")") SEPARATOR ", ") as toner_list
        ')
        ->from('inks')
        ->group_by('inks.printer_type')
        ->order_by('inks.printer_type', 'ASC')
        ->get()
        ->result();

        foreach ($result as &$toner) {
            $printer_info = $this->db->select('harga_printer, printer_count, is_active')
                ->from('printer_types')
                ->where('printer_type', $toner->printer_type)
                ->get()
                ->row();
            
            if ($printer_info) {
                $toner->printer_price = $printer_info->harga_printer;
                $toner->printer_count = $printer_info->printer_count;
                $toner->is_active = $printer_info->is_active;
            } else {
                $printer_fallback = $this->db->select('harga_printer, COUNT(id) as printer_count')
                    ->from('printer')
                    ->where('type', $toner->printer_type)
                    ->get()
                    ->row();
                
                if ($printer_fallback) {
                    $toner->printer_price = $printer_fallback->harga_printer;
                    $toner->printer_count = $printer_fallback->printer_count;
                    $toner->is_active = 1;
                }
            }
        }

        return $result;
    }

    public function get_toner_list() {
        return $this->db
            ->order_by('printer_type', 'ASC')
            ->order_by('name', 'ASC')
            ->get('inks')
            ->result();
    }

    public function get_toners_by_type($printer_type) {
        return $this->db->where('printer_type', $printer_type)
            ->order_by('name', 'ASC')
            ->get('inks')
            ->result();
    }

    public function get_toner_by_id($id) {
        return $this->db->where('id', $id)
            ->get('inks')
            ->row();
    }

    public function insert_toner($data) {
        return $this->db->insert('inks', $data);
    }

    public function update_toner($id, $data) {
        return $this->db->where('id', $id)->update('inks', $data);
    }

    public function delete_toner($id) {
        return $this->db->where('id', $id)->delete('inks');
    }

    public function update_printer_type_price($printer_type, $price) {
        $this->db->where('printer_type', $printer_type)
            ->update('printer_types', ['harga_printer' => $price]);
        
        return $this->db->where('type', $printer_type)
            ->update('printer', ['harga_printer' => $price]);
    }

    // ============================================================
    // STATISTICS & COST CALCULATION METHODS
    // ============================================================

    public function get_total_rental_cost() {
        // Personnel total - hanya yang aktif
        $personnel_total = $this->db->select('SUM(price) as total')
            ->where('is_active', 1)
            ->get('personnel')
            ->row()
            ->total ?? 0;
            
        // Vehicle total - hanya yang aktif
        $vehicle_total = $this->db->select('SUM(price) as total')
            ->where('is_active', 1)
            ->get('vehicle')
            ->row()
            ->total ?? 0;
        
        // Printer total - hanya yang aktif
        $printer_total = $this->db->select('SUM(harga_printer * printer_count) as total')
            ->where('is_active', 1)
            ->get('printer_types')
            ->row()
            ->total ?? 0;
            
        return [
            'personnel_total' => $personnel_total,
            'vehicle_total' => $vehicle_total,
            'printer_total' => $printer_total,
            'grand_total' => $personnel_total + $vehicle_total + $printer_total
        ];
    }

    public function get_statistics() {
        $stats = [];
        
        // Total Personnel (hanya yang aktif)
        $stats['personnel_count'] = $this->db
            ->where('is_active', 1)
            ->count_all_results('personnel');
        
        // Total Vehicle (hanya yang aktif)
        $stats['vehicle_count'] = $this->db
            ->where('is_active', 1)
            ->count_all_results('vehicle');
        
        // Total Printer Types (SEMUA - termasuk hidden untuk rental)
        $stats['printer_types_count'] = $this->db
            ->count_all_results('printer_types');
        
        // Total Printers (dari SEMUA printer_types untuk rental)
        $result = $this->db
            ->select('SUM(printer_count) as total')
            ->get('printer_types')
            ->row();
        $stats['printer_count'] = $result ? (int)$result->total : 0;
        
        $stats['toner_count'] = $this->db->count_all('inks');
        
        $costs = $this->get_total_rental_cost();
        
        return [
            'personnel_count' => $stats['personnel_count'],
            'vehicle_count' => $stats['vehicle_count'],
            'printer_count' => $stats['printer_count'],
            'printer_types_count' => $stats['printer_types_count'],
            'toner_count' => $stats['toner_count'],
            'total_items' => $stats['personnel_count'] + $stats['vehicle_count'] + $stats['printer_types_count'],
            'personnel_cost' => $costs['personnel_total'],
            'vehicle_cost' => $costs['vehicle_total'],
            'printer_cost' => $costs['printer_total'],
            'total_cost' => $costs['grand_total']
        ];
    }

    // ============================================================
    // COUNT METHODS
    // ============================================================
    
    public function count_active_personnel() {
        return $this->db->where('is_active', 1)->count_all_results('personnel');
    }
    
    public function count_active_vehicle() {
        return $this->db->where('is_active', 1)->count_all_results('vehicle');
    }

    // ============================================================
    // REPORT METHODS - HANYA AMBIL YANG AKTIF
    // ============================================================

    /**
     * Get rental data untuk monthly report
     * PENTING: 
     * - Personnel: HANYA yang aktif
     * - Vehicle: HANYA yang aktif
     * - Printer Types: HANYA yang aktif (untuk Edit Data Rental Monthly)
     */
    public function get_rental_data_for_report($from_date = null, $to_date = null) {
        $data = [];
        
        // Personnel - hanya yang aktif
        $personnel = $this->db->where('is_active', 1)->get('personnel')->result();
        if (!empty($personnel)) {
            foreach ($personnel as $p) {
                $data[] = [
                    'type' => 'PERSONEL',
                    'description' => 'Teknis Printer - ' . $p->name,
                    'qty' => 1,
                    'unit' => 'Orang',
                    'price' => $p->price,
                    'total' => $p->price,
                    'source' => 'personnel'
                ];
            }
        }
        
        // Vehicle - hanya yang aktif
        $vehicle = $this->db->where('is_active', 1)->get('vehicle')->result();
        if (!empty($vehicle)) {
            foreach ($vehicle as $v) {
                $data[] = [
                    'type' => 'KENDARAAN',
                    'description' => $v->name . ' - ' . $v->plate_number,
                    'qty' => 1,
                    'unit' => 'Unit',
                    'price' => $v->price,
                    'total' => $v->price,
                    'source' => 'vehicle'
                ];
            }
        }

        // ✅ UPDATED: Printer Types - gunakan description dari database
        $printer_types = $this->db->select('
                printer_type, 
                description,
                harga_printer, 
                printer_count
            ')
            ->from('printer_types')
            ->where('is_active', 1)
            ->get()
            ->result();
        
        if (!empty($printer_types)) {
            foreach ($printer_types as $pt) {
                $data[] = [
                    'type' => 'PRINTER',
                    // ✅ GUNAKAN description dari database, bukan hardcoded
                    'description' => !empty($pt->description) 
                        ? $pt->description 
                        : 'Sewa Printer ' . $pt->printer_type,  // fallback jika kosong
                    'qty' => $pt->printer_count,
                    'unit' => 'Unit',
                    'price' => $pt->harga_printer,
                    'total' => $pt->harga_printer * $pt->printer_count,
                    'source' => 'printer'
                ];
            }
        }
        
        return $data;
    }

    public function get_rental_summary_for_report() {
        // Personnel - hanya yang aktif
        $personnel = $this->db->where('is_active', 1)->get('personnel')->result();
        // Vehicle - hanya yang aktif
        $vehicle = $this->db->where('is_active', 1)->get('vehicle')->result();
        // Printer Types - HANYA yang aktif untuk Edit Data Rental Monthly
        $printer_types = $this->db->select('
                printer_type, 
                description,
                harga_printer, 
                printer_count
            ')
            ->from('printer_types')
            ->where('is_active', 1)
            ->get()
            ->result();
        
        $personnel_count = count($personnel);
        $vehicle_count = count($vehicle);
        $printer_count = 0;
        
        $personnel_total = 0;
        foreach ($personnel as $p) {
            $personnel_total += $p->price;
        }
        
        $vehicle_total = 0;
        foreach ($vehicle as $v) {
            $vehicle_total += $v->price;
        }
        
        $printer_total = 0;
        foreach ($printer_types as $pt) {
            $printer_count += $pt->printer_count;
            $printer_total += $pt->harga_printer * $pt->printer_count;
        }
        
        $personnel_avg = $personnel_count > 0 ? $personnel_total / $personnel_count : 0;
        $vehicle_avg = $vehicle_count > 0 ? $vehicle_total / $vehicle_count : 0;
        $printer_avg = $printer_count > 0 ? $printer_total / $printer_count : 0;
        
        return [
            'personnel' => [
                'count' => $personnel_count,
                'total' => $personnel_total,
                'average' => $personnel_avg
            ],
            'vehicle' => [
                'count' => $vehicle_count,
                'total' => $vehicle_total,
                'average' => $vehicle_avg
            ],
            'printer' => [
                'count' => $printer_count,
                'total' => $printer_total,
                'average' => $printer_avg
            ],
            'grand_total' => $personnel_total + $vehicle_total + $printer_total
        ];
    }

    // ============================================================
    // LEGACY METHODS (for compatibility)
    // ============================================================

    public function get_printer_data() {
        return $this->db->select('
            printer.id,
            printer.printer_id as name,
            printer.type as printer_type,
            printer.location,
            printer.harga_printer as price,
            COUNT(DISTINCT printer.id) as qty
        ')
        ->from('printer')
        ->group_by('printer.type')
        ->order_by('printer.type', 'ASC')
        ->get()
        ->result();
    }
}