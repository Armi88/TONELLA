<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Process extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Load libraries
        $this->load->library(['session']);
        $this->load->helper(['url', 'form']);
        
        // Load models
        $this->load->model([
            'Process_model', 
            'Ink_model', 
            'Printer_model', 
            'Personnel_model'
        ]);

        // Cek login - redirect ke auth jika belum login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * =============================================================================
     * INDEX - MAIN PAGE (UPDATED VERSION)
     * =============================================================================
     */
    public function index() {
        // Get period from URL parameter
        $selected_period = $this->input->get('period');
        
        // Calculate Grand Total
        if ($selected_period && strpos($selected_period, ' - ') !== false) {
            list($from_date, $to_date) = explode(' - ', $selected_period);
            
            // Cek method yang tersedia di model
            if (method_exists($this->Process_model, 'calculate_grand_total_by_period_flexible')) {
                $grand_total_data = $this->Process_model->calculate_grand_total_by_period_flexible(
                    $from_date, 
                    $to_date, 
                    'auto'
                );
            } else {
                // Fallback ke method biasa
                $grand_total_data = $this->Process_model->calculate_grand_total_by_period($from_date, $to_date);
            }
        } else {
            // Default: show message to select period
            $grand_total_data = [
                'grand_total' => 0,
                'mode' => 'none',
                'status' => 'no_period_selected',
                'message' => 'Pilih periode untuk melihat Grand Total'
            ];
        }
        
        // Get all available periods for dropdown
        $periods = [];
        if (method_exists($this->Process_model, 'get_all_periods')) {
            $periods = $this->Process_model->get_all_periods();
        } else {
            $periods = $this->_get_all_periods_fallback();
        }
        
        // TAMBAHAN BARU: Informasi user yang login
        $current_user_role = $this->session->userdata('role');
        $current_user_name = $this->session->userdata('name');
        
        $data = [
            'title'         => 'Toner Process',
            'processes'     => $this->Process_model->get_all(),
            'printers'      => $this->Printer_model->get_all(),
            'inks'          => $this->Ink_model->get_real_stock(),
            'personnel'     => $this->Personnel_model->get_active_only(),
            'printer_types' => $this->Ink_model->get_available_printer_types(),
            
            // Data Grand Total (baru)
            'grand_total_data' => $grand_total_data,
            'periods'       => $periods,
            'selected_period' => $selected_period,
            
            // TAMBAHAN BARU: Data user yang login
            'current_user_role' => $current_user_role,
            'current_user_name' => $current_user_name,
            
            // Backward compatibility untuk view yang masih menggunakan variabel lama
            'grand_total'   => isset($grand_total_data['grand_total']) ? $grand_total_data['grand_total'] : 0,
            'months_count'  => isset($grand_total_data['months_count']) ? $grand_total_data['months_count'] : 0,
            'all_periods'   => $periods,
            'period_grand_total' => isset($grand_total_data['grand_total']) ? $grand_total_data['grand_total'] : 0,
            'period_display' => $selected_period
        ];

        // Load view
        $this->load->view('process/index', $data);
    }

    public function get_grand_total_by_period() {
        // Set header JSON
        header('Content-Type: application/json');
        
        // Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid request - AJAX only'
            ]);
            return;
        }

        // Get parameters
        $from_date = $this->input->post('from_date');
        $to_date = $this->input->post('to_date');
        
        // Validasi parameters
        if (empty($from_date) || empty($to_date)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Date range is required'
            ]);
            return;
        }

        // Hitung Grand Total untuk periode ini
        $grand_total = 0;
        
        if (method_exists($this->Process_model, 'calculate_grand_total_by_period')) {
            try {
                $result = $this->Process_model->calculate_grand_total_by_period($from_date, $to_date);
                $grand_total = $result['grand_total'];
            } catch (Exception $e) {
                log_message('error', 'AJAX Grand Total error: ' . $e->getMessage());
                $grand_total = $this->_calculate_period_total_fallback($from_date, $to_date);
            }
        } else {
            $grand_total = $this->_calculate_period_total_fallback($from_date, $to_date);
        }
        
        // Response
        echo json_encode([
            'success' => true,
            'grand_total' => $grand_total,
            'grand_total_formatted' => 'Rp ' . number_format($grand_total, 0, ',', '.'),
            'from_date' => $from_date,
            'to_date' => $to_date
        ]);
    }


    public function get_all_periods() {
        // Set header JSON
        header('Content-Type: application/json');
        
        // Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid request - AJAX only'
            ]);
            return;
        }

        // Ambil semua periode dari monthly reports verified
        $periods = [];
        
        if (method_exists($this->Process_model, 'get_all_monthly_periods_with_total')) {
            try {
                $periods = $this->Process_model->get_all_monthly_periods_with_total();
            } catch (Exception $e) {
                log_message('error', 'Get all periods error: ' . $e->getMessage());
                $periods = $this->_get_all_periods_fallback();
            }
        } else {
            $periods = $this->_get_all_periods_fallback();
        }
        
        // Response
        echo json_encode([
            'success' => true,
            'periods' => $periods,
            'count' => count($periods)
        ]);
    }

    /**
     * =============================================================================
     * ADD PROCESS - EXISTING METHOD (TIDAK BERUBAH)
     * =============================================================================
     */
    public function add() {
        $post = $this->input->post();
        if (!$post) {
            redirect('process');
            return;
        }

        // Loop semua ink yang dipilih
        if (!empty($post['ink_id']) && is_array($post['ink_id'])) {
            foreach ($post['ink_id'] as $i => $ink_id) {
                $qty = isset($post['qty'][$i]) ? (int)$post['qty'][$i] : 1;
                
                // Get ink price
                $ink = $this->Ink_model->get_by_id($ink_id);
                $unit_price = !empty($ink->price) ? $ink->price : 0;

                // Prepare data
                $data = [
                    'date'            => !empty($post['date']) ? $post['date'] : date('Y-m-d'),
                    'printer_id'      => $post['printer_id'],
                    'ink_id'          => $ink_id,
                    'qty'             => $qty,
                    'price'           => $unit_price,
                    'personel'        => !empty($post['personel']) ? $post['personel'] : '',
                    'harga_personel'  => !empty($post['harga_personel']) ? (float)$post['harga_personel'] : 0,
                    'status'          => 'Finish'
                ];

                // Insert ke database
                $this->Process_model->insert($data);
            }
        }

        // Success message
        $this->session->set_flashdata('success', 'Process added successfully');
        redirect('process');
    }

    /**
     * =============================================================================
     * DELETE PROCESS - EXISTING METHOD (TIDAK BERUBAH)
     * =============================================================================
     */
    public function delete($id = null) {
        if (!$id) {
            redirect('process');
            return;
        }
        
        // Delete process
        $this->Process_model->delete($id);
        
        // Success message
        $this->session->set_flashdata('success', 'Process deleted successfully');
        redirect('process');
    }

    /**
     * =============================================================================
     * GET TONER BY PRINTER TYPE - EXISTING AJAX METHOD (TIDAK BERUBAH)
     * =============================================================================
     */
    public function get_toner_by_printer_type() {
        // Set header JSON
        header('Content-Type: application/json');
        
        // Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid request'
            ]);
            return;
        }

        $printer_type = $this->input->post('printer_type');
        
        if (empty($printer_type)) {
            echo json_encode([
                'success' => false, 
                'message' => 'Printer type is required'
            ]);
            return;
        }

        // Ambil data toner berdasarkan printer_type
        $toners = $this->Ink_model->get_inks_by_printer_type($printer_type);
        
        if (empty($toners)) {
            echo json_encode([
                'success' => false, 
                'message' => 'No toner available for this printer type',
                'toners' => []
            ]);
            return;
        }

        // Format data untuk response
        $toner_list = [];
        foreach ($toners as $toner) {
            $toner_list[] = [
                'id' => $toner->id,
                'name' => $toner->name,
                'stock' => $toner->stock,
                'price' => $toner->price,
                'display_text' => $toner->name . ' (Stock: ' . $toner->stock . ')'
            ];
        }

        echo json_encode([
            'success' => true,
            'toners' => $toner_list,
            'message' => 'Toner data retrieved successfully'
        ]);
    }

    /**
     * =============================================================================
     * PRIVATE METHODS - FALLBACK CALCULATIONS
     * =============================================================================
     * Method-method ini digunakan jika method di Model tidak ada
     * Untuk backward compatibility
     */

    /**
     * Fallback: Calculate Grand Total untuk periode tertentu
     */
    private function _calculate_period_total_fallback($from_date, $to_date) {
        try {
            $this->db->select('rental_data');
            $this->db->from('monthly_reports');
            $this->db->where('from_date', $from_date);
            $this->db->where('to_date', $to_date);
            $this->db->where('status', 'verified');
            $this->db->order_by('id', 'DESC');
            $this->db->limit(1);
            
            $query = $this->db->get();
            
            if (!$query || $query->num_rows() == 0) {
                return 0;
            }
            
            $result = $query->row();
            $rental_data = json_decode($result->rental_data, true);
            
            if (!$rental_data) {
                return 0;
            }
            
            $total = 0;
            $total += isset($rental_data['printer_total']) ? (float)$rental_data['printer_total'] : 0;
            $total += isset($rental_data['personnel_total']) ? (float)$rental_data['personnel_total'] : 0;
            $total += isset($rental_data['vehicle_total']) ? (float)$rental_data['vehicle_total'] : 0;
            
            return $total;
            
        } catch (Exception $e) {
            log_message('error', 'Fallback Period Total error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Fallback: Get all periods dengan total
     */
    private function _get_all_periods_fallback() {
        try {
            $this->db->select('from_date, to_date, rental_data, verified_at, verified_by');
            $this->db->from('monthly_reports');
            $this->db->where('status', 'verified');
            $this->db->order_by('from_date', 'ASC');
            $query = $this->db->get();
            
            if (!$query) {
                return [];
            }
            
            $results = $query->result();
            $periods = [];
            
            foreach ($results as $row) {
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
            
        } catch (Exception $e) {
            log_message('error', 'Fallback Get Periods error: ' . $e->getMessage());
            return [];
        }
    }
}