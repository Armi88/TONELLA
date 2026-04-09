<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Process_model extends CI_Model {

    protected $table = 'process';

    public function __construct(){
        parent::__construct();
        // PENTING: Load Ink_model
        $this->load->model('Ink_model');
    }

    /* ================== GET ================== */
    public function get_all(){
        $this->db->select('pr.id, pr.date, pr.ink_id, pr.printer_id, 
                           pr.qty, pr.price, pr.personel, pr.harga_personel, pr.status,
                           p.printer_id as printer_name, 
                           p.type as printer_type,
                           p.location as printer_location,
                           p.serial_number as printer_serial,
                           p.ip_address as printer_ip,
                           i.name as ink_name,
                           i.price as ink_price,
                           per.name as personnel_name');
        $this->db->from($this->table.' pr');
        $this->db->join('printer p','p.id=pr.printer_id','left');
        $this->db->join('inks i','i.id=pr.ink_id','left');
        $this->db->join('personnel per','per.name = pr.personel','left');
        $this->db->order_by('pr.date','DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id){
        $this->db->select('pr.id, pr.date, pr.ink_id, pr.printer_id, 
                           pr.qty, pr.price, pr.personel, pr.harga_personel, pr.status,
                           p.printer_id as printer_name, 
                           p.type as printer_type,
                           p.location as printer_location,
                           p.serial_number as printer_serial,
                           p.ip_address as printer_ip,
                           i.name as ink_name,
                           i.price as ink_price,
                           per.name as personnel_name');
        $this->db->from($this->table.' pr');
        $this->db->join('printer p','p.id=pr.printer_id','left');
        $this->db->join('inks i','i.id=pr.ink_id','left');
        $this->db->join('personnel per','per.name = pr.personel','left');
        $this->db->where('pr.id', $id);
        return $this->db->get()->row();
    }

    private function get_raw($id){
        return $this->db->get_where($this->table, ['id'=>$id])->row();
    }

    public function check_toner_usage($toner_id) {
        $this->db->where('ink_id', $toner_id);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }
    
    /* ================== CRUD ================== */
    public function insert($data){
        if(!isset($data['status'])){
            $data['status'] = 'Pending';
        }

        $this->db->insert($this->table,$data);
        $id = $this->db->insert_id();

        // kurangi stock ink
        if(!empty($data['ink_id']) && !empty($data['qty'])){
            $this->Ink_model->decrease_stock($data['ink_id'],$data['qty']);
        }

        return $id;
    }

    public function update($id,$data){
        $old = $this->get_raw($id);
        if(!$old) return false;

        // rollback stok lama
        if(!empty($old->ink_id) && !empty($old->qty)){
            $this->Ink_model->increase_stock($old->ink_id,$old->qty);
        }

        if(!isset($data['status'])){
            $data['status'] = $old->status ?? 'Pending';
        }

        $this->db->where('id',$id)->update($this->table,$data);

        // kurangi stok baru
        if(!empty($data['ink_id']) && !empty($data['qty'])){
            $this->Ink_model->decrease_stock($data['ink_id'],$data['qty']);
        }

        return true;
    }

    public function delete($id){
        $old = $this->get_raw($id);
        if($old && !empty($old->ink_id) && !empty($old->qty)){
            $this->Ink_model->increase_stock($old->ink_id,$old->qty);
        }

        return $this->db->delete($this->table,['id'=>$id]);
    }

    /* ================== DASHBOARD METHODS ================== */
    public function count_all(){
        return $this->db->count_all($this->table);
    }

    public function count_by_status($status){
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    public function count_by_date($date){
        return $this->db->where('date', $date)->count_all_results($this->table);
    }

    public function count_by_date_and_status($date, $status){
        return $this->db->where('date', $date)
                        ->where('status', $status)
                        ->count_all_results($this->table);
    }

    /* ================== GRAND TOTAL CALCULATION - FLEXIBLE METHODS ================== */
    
    /**
     * Mendapatkan tanggal paling tua dari monthly reports verified
     */
    public function get_oldest_monthly_date() {
        $this->db->select('from_date');
        $this->db->from('monthly_reports');
        $this->db->where('status', 'verified');
        $this->db->order_by('from_date', 'ASC');
        $this->db->limit(1);
        $result = $this->db->get()->row();
        return $result ? $result->from_date : null;
    }

    /**
     * Mendapatkan tanggal paling baru dari monthly reports verified
     */
    public function get_newest_monthly_date() {
        $this->db->select('to_date');
        $this->db->from('monthly_reports');
        $this->db->where('status', 'verified');
        $this->db->order_by('to_date', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row();
        return $result ? $result->to_date : null;
    }

    /**
     * Mendapatkan total dari monthly report yang verified untuk periode tertentu
     */
    public function get_monthly_report_total($from_date, $to_date) {
        $this->db->select('rental_data');
        $this->db->from('monthly_reports');
        $this->db->where('from_date', $from_date);
        $this->db->where('to_date', $to_date);
        $this->db->where('status', 'verified');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get()->row();
        
        if (!$result || empty($result->rental_data)) {
            return 0;
        }
        
        $rental_data = json_decode($result->rental_data, true);
        if (!$rental_data) {
            return 0;
        }
        
        $total = 0;
        $total += isset($rental_data['printer_total']) ? (float)$rental_data['printer_total'] : 0;
        $total += isset($rental_data['personnel_total']) ? (float)$rental_data['personnel_total'] : 0;
        $total += isset($rental_data['vehicle_total']) ? (float)$rental_data['vehicle_total'] : 0;
        
        return $total;
    }

    /**
     * Generate periode bulanan dari tanggal 11 bulan H sampai 10 bulan H+1
     */
    public function generate_monthly_periods($start_date, $end_date) {
        $periods = [];
        
        $current = new DateTime($start_date);
        $end = new DateTime($end_date);
        
        // Mundur ke tanggal 11 bulan sebelumnya jika start date bukan tanggal 11
        if ($current->format('d') != 11) {
            $current->modify('first day of this month');
            $current->setDate($current->format('Y'), $current->format('m'), 11);
            
            // Jika tanggal start sebelum tanggal 11, mundur 1 bulan lagi
            $start_check = new DateTime($start_date);
            if ($start_check->format('d') < 11) {
                $current->modify('-1 month');
            }
        }
        
        while ($current <= $end) {
            $from = clone $current;
            $to = clone $current;
            $to->modify('+1 month')->modify('-1 day');
            
            // Jika to_date melebihi end_date, set ke end_date
            if ($to > $end) {
                $to = clone $end;
            }
            
            $periods[] = [
                'from_date' => $from->format('Y-m-d'),
                'to_date' => $to->format('Y-m-d'),
                'display' => $from->format('F Y')
            ];
            
            $current->modify('+1 month');
        }
        
        return $periods;
    }

    /**
     * Menghitung Grand Total keseluruhan dari Monthly Reports
     * Grand Total HANYA dari Monthly Reports (rental printer, personnel, vehicle)
     */
    public function calculate_grand_total() {
        // Ambil tanggal tertua dan terbaru dari monthly reports verified
        $oldest_date = $this->get_oldest_monthly_date();
        $newest_date = $this->get_newest_monthly_date();
        
        if (!$oldest_date || !$newest_date) {
            return [
                'grand_total' => 0,
                'months_count' => 0,
                'periods' => [],
                'oldest_date' => null,
                'newest_date' => null
            ];
        }
        
        // Generate periode bulanan (11 bulan H - 10 bulan H+1)
        $periods = $this->generate_monthly_periods($oldest_date, $newest_date);
        
        // Hitung total dari semua monthly reports
        $grand_total = 0;
        foreach ($periods as &$period) {
            $period_total = $this->get_monthly_report_total($period['from_date'], $period['to_date']);
            $period['total'] = $period_total;
            $grand_total += $period_total;
        }
        
        return [
            'grand_total' => $grand_total,
            'months_count' => count($periods),
            'periods' => $periods,
            'oldest_date' => $oldest_date,
            'newest_date' => $newest_date
        ];
    }

    /**
     * Menghitung Grand Total untuk periode tertentu
     * Hanya dari Monthly Report untuk periode tersebut
     */
    public function calculate_grand_total_by_period($from_date, $to_date) {
        // Total dari monthly report untuk periode ini saja
        $grand_total = $this->get_monthly_report_total($from_date, $to_date);
        
        return [
            'grand_total' => $grand_total,
            'from_date' => $from_date,
            'to_date' => $to_date
        ];
    }

    /**
     * Get all monthly periods with their totals
     */
    public function get_all_monthly_periods_with_total() {
        $this->db->select('from_date, to_date, rental_data, verified_at, verified_by');
        $this->db->from('monthly_reports');
        $this->db->where('status', 'verified');
        $this->db->order_by('from_date', 'ASC');
        $result = $this->db->get()->result();
        
        $periods = [];
        foreach ($result as $row) {
            $rental_data = json_decode($row->rental_data, true);
            
            $total = 0;
            if ($rental_data) {
                $total += isset($rental_data['printer_total']) ? (float)$rental_data['printer_total'] : 0;
                $total += isset($rental_data['personnel_total']) ? (float)$rental_data['personnel_total'] : 0;
                $total += isset($rental_data['vehicle_total']) ? (float)$rental_data['vehicle_total'] : 0;
            }
            
            $from = new DateTime($row->from_date);
            
            $periods[] = [
                'from_date' => $row->from_date,
                'to_date' => $row->to_date,
                'display' => $from->format('F Y'),
                'total' => $total,
                'verified_at' => $row->verified_at,
                'verified_by' => $row->verified_by
            ];
        }
        
        return $periods;
    }

    /* ================== NEW: FLEXIBLE GRAND TOTAL CALCULATION ================== */
    
    /**
     * Menghitung Grand Total untuk periode tertentu
     * 
     * @param string $from_date Format: YYYY-MM-DD
     * @param string $to_date Format: YYYY-MM-DD
     * @param string $mode Options: 'auto', 'verified', 'live'
     * @return array Grand total data dengan breakdown
     */
    public function calculate_grand_total_by_period_flexible($from_date, $to_date, $mode = 'auto') {
        // Auto detect: cek apakah ada verified report untuk periode ini
        if ($mode === 'auto') {
            $this->db->select('id, status, rental_data');
            $this->db->from('monthly_reports');
            $this->db->where('from_date', $from_date);
            $this->db->where('to_date', $to_date);
            $this->db->where('status', 'verified');
            $verified_report = $this->db->get()->row();
            
            if ($verified_report) {
                $mode = 'verified';
            } else {
                $mode = 'live';
            }
        }
        
        if ($mode === 'verified') {
            // Dari monthly_reports.rental_data (snapshot)
            return $this->calculate_from_verified_report($from_date, $to_date);
        } else {
            // Dari live process data
            return $this->calculate_from_live_data($from_date, $to_date);
        }
    }

    /**
     * Calculate dari verified monthly report snapshot
     * 
     * @param string $from_date
     * @param string $to_date
     * @return array
     */
    private function calculate_from_verified_report($from_date, $to_date) {
        $this->db->select('rental_data');
        $this->db->from('monthly_reports');
        $this->db->where('from_date', $from_date);
        $this->db->where('to_date', $to_date);
        $this->db->where('status', 'verified');
        $report = $this->db->get()->row();
        
        if (!$report) {
            return [
                'grand_total' => 0,
                'mode' => 'verified',
                'status' => 'not_found',
                'from_date' => $from_date,
                'to_date' => $to_date,
                'breakdown' => [],
                'message' => 'No verified report found for this period'
            ];
        }
        
        $rental_data = json_decode($report->rental_data, true);
        
        // Calculate from snapshot - Section I (Rental)
        $printer_total = 0;
        $personnel_total = 0;
        $vehicle_total = 0;
        
        if (isset($rental_data['printer_types'])) {
            foreach ($rental_data['printer_types'] as $pt) {
                $price = isset($pt['harga_printer']) ? (float)$pt['harga_printer'] : 0;
                $qty = isset($pt['printer_count']) ? (int)$pt['printer_count'] : 0;
                $printer_total += ($price * $qty);
            }
        }
        
        if (isset($rental_data['personnel'])) {
            foreach ($rental_data['personnel'] as $p) {
                $personnel_total += isset($p['price']) ? (float)$p['price'] : 0;
            }
        }
        
        if (isset($rental_data['vehicle'])) {
            foreach ($rental_data['vehicle'] as $v) {
                $vehicle_total += isset($v['price']) ? (float)$v['price'] : 0;
            }
        }
        
        $section_1_total = $printer_total + $personnel_total + $vehicle_total;
        
        // Section II - Get ink usage from process table for this period
        // Even verified reports use live process data for ink usage
        $ink_data = $this->get_ink_usage_for_period($from_date, $to_date);
        $section_2_total = $ink_data['total'];
        
        // Grand Total Calculation (matching PDF formula)
        $total_harga = $section_1_total + $section_2_total;
        $dpp_lain = ($total_harga * 11) / 12; // DPP Nilai Lain = 11/12 x Total Harga
        $ppn = $dpp_lain * 0.12; // PPN 12%
        $grand_total = $total_harga + $ppn;
        
        return [
            'grand_total' => $grand_total,
            'mode' => 'verified',
            'status' => 'found',
            'from_date' => $from_date,
            'to_date' => $to_date,
            'breakdown' => [
                'section_1' => [
                    'printer_total' => $printer_total,
                    'personnel_total' => $personnel_total,
                    'vehicle_total' => $vehicle_total,
                    'subtotal' => $section_1_total
                ],
                'section_2' => [
                    'ink_total' => $ink_data['ink_cost'],
                    'process_personnel_total' => $ink_data['personnel_cost'],
                    'subtotal' => $section_2_total
                ],
                'total_harga' => $total_harga,
                'dpp_lain' => $dpp_lain,
                'ppn' => $ppn
            ],
            'message' => 'Data from verified report snapshot'
        ];
    }

    /**
     * Calculate dari live process data (current database state)
     * 
     * @param string $from_date
     * @param string $to_date
     * @return array
     */
    private function calculate_from_live_data($from_date, $to_date) {
        // Load Rental_model for current rental data
        $this->load->model('Rental_model');
        
        // Section I: Get current rental data
        $printer_types = $this->Rental_model->get_printer_types_data();
        $printer_total = 0;
        foreach ($printer_types as $pt) {
            // Safe check untuk is_active property
            $is_active = isset($pt->is_active) ? $pt->is_active : 1;
            if ($is_active == 1) {
                $price = isset($pt->harga_printer) ? (float)$pt->harga_printer : 0;
                $qty = isset($pt->printer_count) ? (int)$pt->printer_count : 0;
                $printer_total += ($price * $qty);
            }
        }
        
        $personnel = $this->Rental_model->get_by_type('personnel');
        $personnel_total = 0;
        foreach ($personnel as $p) {
            // Safe check untuk is_active property
            $is_active = isset($p->is_active) ? $p->is_active : 1;
            if ($is_active == 1) {
                $personnel_total += isset($p->price) ? (float)$p->price : 0;
            }
        }
        
        $vehicle = $this->Rental_model->get_by_type('vehicle');
        $vehicle_total = 0;
        foreach ($vehicle as $v) {
            // Safe check untuk is_active property
            $is_active = isset($v->is_active) ? $v->is_active : 1;
            if ($is_active == 1) {
                $vehicle_total += isset($v->price) ? (float)$v->price : 0;
            }
        }
        
        $section_1_total = $printer_total + $personnel_total + $vehicle_total;
        
        // Section II: Get ink usage for period
        $ink_data = $this->get_ink_usage_for_period($from_date, $to_date);
        $section_2_total = $ink_data['total'];
        
        // Grand Total Calculation (matching PDF formula)
        $total_harga = $section_1_total + $section_2_total;
        $dpp_lain = ($total_harga * 11) / 12;
        $ppn = $dpp_lain * 0.12; // PPN 12%
        $grand_total = $total_harga + $ppn;
        
        return [
            'grand_total' => $grand_total,
            'mode' => 'live',
            'status' => 'calculated',
            'from_date' => $from_date,
            'to_date' => $to_date,
            'breakdown' => [
                'section_1' => [
                    'printer_total' => $printer_total,
                    'personnel_total' => $personnel_total,
                    'vehicle_total' => $vehicle_total,
                    'subtotal' => $section_1_total
                ],
                'section_2' => [
                    'ink_total' => $ink_data['ink_cost'],
                    'process_personnel_total' => $ink_data['personnel_cost'],
                    'subtotal' => $section_2_total
                ],
                'total_harga' => $total_harga,
                'dpp_lain' => $dpp_lain,
                'ppn' => $ppn
            ],
            'message' => 'Live data from current database (not verified)'
        ];
    }

    /**
     * Helper: Get ink usage data for a specific period
     * 
     * @param string $from_date
     * @param string $to_date
     * @return array
     */
    private function get_ink_usage_for_period($from_date, $to_date) {
        $this->db->select('
            p.qty,
            p.price,
            p.harga_personel,
            i.price as ink_price,
            i.name as ink_name
        ');
        $this->db->from('process p');
        $this->db->join('inks i', 'p.ink_id = i.id', 'left');
        $this->db->where('p.date >=', $from_date);
        $this->db->where('p.date <=', $to_date);
        $ink_usage = $this->db->get()->result();
        
        $ink_cost = 0;
        $personnel_cost = 0;
        
        foreach ($ink_usage as $u) {
            $ink_price = isset($u->ink_price) ? (float)$u->ink_price : 0;
            $qty = isset($u->qty) ? (int)$u->qty : 1;
            $harga_personel = isset($u->harga_personel) ? (float)$u->harga_personel : 0;
            
            $ink_cost += ($ink_price * $qty);
            $personnel_cost += $harga_personel;
        }
        
        return [
            'ink_cost' => $ink_cost,
            'personnel_cost' => $personnel_cost,
            'total' => $ink_cost + $personnel_cost,
            'count' => count($ink_usage)
        ];
    }

    /**
     * Get all available periods from monthly_reports
     * Used for period selector in UI
     * 
     * @return array
     */
    public function get_all_periods() {
        $this->db->select('from_date, to_date, status');
        $this->db->from('monthly_reports');
        $this->db->order_by('from_date', 'DESC');
        $results = $this->db->get()->result();
        
        $periods = [];
        foreach ($results as $row) {
            $from = new DateTime($row->from_date);
            $to = new DateTime($row->to_date);
            
            $periods[] = [
                'from_date' => $row->from_date,
                'to_date' => $row->to_date,
                'display' => $from->format('d M Y') . ' - ' . $to->format('d M Y'),
                'month_year' => $from->format('F Y'),
                'status' => $row->status,
                'is_verified' => ($row->status === 'verified')
            ];
        }
        
        return $periods;
    }
}