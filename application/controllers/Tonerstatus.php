<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tonerstatus extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load necessary models
        $this->load->model('Tonerstatus_model');
        $this->load->model('Printer_model');
        
        // Load libraries
        $this->load->library('session');
        $this->load->library('pdf');
        $this->load->helper('url');
    }

    /**
     * Display main toner status page with table layout
     */
    public function index() {
        $data['title'] = 'Toner Status Report';
        $data['printers'] = $this->Printer_model->get_all();
        $data['recent_history'] = $this->get_recent_history(5); // Get last 5 records
        
        // Load views
        $this->load->view('tonerstatus/index', $data);
    }

    /**
     * Get recent history data for display below table
     */
    private function get_recent_history($limit = 20) { // Ubah dari 5 menjadi 20
        // Get history from database
        $history = $this->Tonerstatus_model->get_all_history($limit);
        
        $history_data = [];
        foreach($history as $record) {
            $user = $this->db->where('id', $record['user_id'])->get('users')->row();
            $toner_data = json_decode($record['toner_data'], true);
            
            $history_data[] = [
                'id' => $record['id'],
                'username' => $user ? $user->username : 'Unknown',
                'created_at' => date('d M Y H:i', strtotime($record['created_at'])),
                'total_printers' => is_array($toner_data) ? count($toner_data) : 0,
                'toner_data' => $toner_data
            ];
        }
        
        return $history_data;
    }

    /**
     * Save toner data from the form
     */
    public function save_toner_data() {
        if ($_POST) {
            $toner_data = $this->input->post('data');
            
            // Validate that at least one field is filled
            $has_data = false;
            if (is_array($toner_data)) {
                foreach ($toner_data as $printer_id => $colors) {
                    foreach ($colors as $value) {
                        if (!empty($value)) {
                            $has_data = true;
                            break 2;
                        }
                    }
                }
            }
            
            if (!$has_data) {
                $this->session->set_flashdata('error', 'Please enter at least one toner data value!');
                redirect('tonerstatus');
            }
            
            // Get printer names and add to data
            $enriched_data = [];
            foreach($toner_data as $row_id => $row) {
                if(isset($row['printer_id']) && !empty($row['printer_id'])) {
                    $printer = $this->Printer_model->get_by_id($row['printer_id']);
                    if($printer) {
                        $row['printer_name'] = $printer->printer_id;
                        $row['printer_type'] = $printer->type;
                        $row['printer_location'] = $printer->location;
                    }
                }
                $enriched_data[$row_id] = $row;
            }
            
            // Save data to session
            $status_info = array(
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->session->userdata('username') ?? 'User'
            );
            
            $this->session->set_userdata('toner_status_data', $enriched_data);
            $this->session->set_userdata('toner_status_info', $status_info);
            
            // Save to database
            $save_data = [
                'user_id' => $this->session->userdata('user_id'),
                'toner_data' => json_encode($enriched_data),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            if($this->Tonerstatus_model->save_toner_status($save_data)) {
                $this->session->set_flashdata('success', 'Toner status data saved successfully! You can view it in History.');
            } else {
                $this->session->set_flashdata('error', 'Failed to save toner status data to database!');
            }
            
            redirect('tonerstatus');
        }
    }

    /**
     * View history page
     */
    public function history() {
        $data['title'] = 'Toner Status History';
        $data['history'] = $this->Tonerstatus_model->get_all_history();
        
        $this->load->view('tonerstatus/history', $data);
    }

    /**
     * Get detail for AJAX
     */
    public function get_detail($id) {
        $history = $this->db->where('id', $id)->get('toner_status')->row_array();
        
        if($history) {
            // Get username
            $user = $this->db->where('id', $history['user_id'])->get('users')->row();
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'id' => $history['id'],
                'toner_data' => $history['toner_data'],
                'created_at' => date('d F Y H:i:s', strtotime($history['created_at'])),
                'username' => $user ? $user->username : 'Unknown'
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data not found'
            ]);
        }
    }

   /**
     * Load data from history to form - DENGAN SUPPORT EXPORT
     */
    public function load_data($id) {
        $history = $this->db->where('id', $id)->get('toner_status')->row_array();
        
        if($history) {
            $toner_data = json_decode($history['toner_data'], true);
            
            // Format data dengan struktur yang benar
            $formatted_data = [];
            
            foreach($toner_data as $row_id => $printer_data) {
                $formatted_data[$row_id] = [
                    'printer_id' => $printer_data['printer_id'] ?? '',
                    'printer_name' => $printer_data['printer_name'] ?? '',
                    'printer_type' => $printer_data['printer_type'] ?? '',
                    'printer_location' => $printer_data['printer_location'] ?? '',
                    'black_toner' => $printer_data['black_toner'] ?? '',
                    'black_yield' => $printer_data['black_yield'] ?? '',
                    'black_plan' => $printer_data['black_plan'] ?? '',
                    'black_realisasi' => $printer_data['black_realisasi'] ?? '',
                    'magenta_toner' => $printer_data['magenta_toner'] ?? '',
                    'magenta_yield' => $printer_data['magenta_yield'] ?? '',
                    'magenta_plan' => $printer_data['magenta_plan'] ?? '',
                    'magenta_realisasi' => $printer_data['magenta_realisasi'] ?? '',
                    'yellow_toner' => $printer_data['yellow_toner'] ?? '',
                    'yellow_yield' => $printer_data['yellow_yield'] ?? '',
                    'yellow_plan' => $printer_data['yellow_plan'] ?? '',
                    'yellow_realisasi' => $printer_data['yellow_realisasi'] ?? '',
                    'cyan_toner' => $printer_data['cyan_toner'] ?? '',
                    'cyan_yield' => $printer_data['cyan_yield'] ?? '',
                    'cyan_plan' => $printer_data['cyan_plan'] ?? '',
                    'cyan_realisasi' => $printer_data['cyan_realisasi'] ?? ''
                ];
            }
            
            // Save to session
            $this->session->set_userdata('toner_status_data', $formatted_data);
            
            $status_info = array(
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->session->userdata('username') ?? 'User',
                'loaded_from' => 'history_' . $id
            );
            $this->session->set_userdata('toner_status_info', $status_info);
            
            // Check if export parameter is set
            $export = $this->input->get('export');
            if ($export === '1') {
                // Redirect with export parameter
                redirect('tonerstatus?export=1');
            } else {
                $this->session->set_flashdata('success', 'Data loaded successfully from history!');
                redirect('tonerstatus');
            }
        } else {
            $this->session->set_flashdata('error', 'Failed to load data from history!');
            redirect('tonerstatus');
        }
    }

    /**
     * Delete history record
     */
    public function delete_record($id) {
        if($this->db->where('id', $id)->delete('toner_status')) {
            $this->session->set_flashdata('success', 'History record deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete history record!');
        }
        
        redirect('tonerstatus/history');
    }

    /**
     * Export data to PDF - MENGGUNAKAN SISTEM YANG SAMA DENGAN SETREPORT
     */
    public function export_pdf() {
        // Get data from session
        $toner_data = $this->session->userdata('toner_status_data');
        
        if (empty($toner_data)) {
            $this->session->set_flashdata('error', 'No data available to export. Please input toner status first!');
            redirect('tonerstatus');
        }
        
        // Filter hanya data yang memiliki printer_id (data yang valid)
        $valid_data = [];
        foreach($toner_data as $row_id => $data) {
            if(!empty($data['printer_id'])) {
                $valid_data[$row_id] = $data;
            }
        }
        
        if(empty($valid_data)) {
            $this->session->set_flashdata('error', 'No valid printer data found to export!');
            redirect('tonerstatus');
        }
        
        $data['export_date'] = date('d F Y');
        $data['export_time'] = date('H:i:s');
        $data['toner_data'] = $valid_data;
        $data['updated_by'] = $this->session->userdata('username') ?? 'User';
        
        // Generate HTML from view
        $html = $this->load->view('tonerstatus/pdf_report', $data, true);
        
        // Load PDF library (sama seperti Setreport)
        $this->load->library('pdf');
        
        // Set paper dan options
        $this->pdf->setPaper('A4', 'landscape');
        
        $filename = "toner_status_report_" . date('Y-m-d_His') . ".pdf";
        
        // Load HTML dan render
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        
        // Stream ke browser (0 = preview di browser, 1 = force download)
        $this->pdf->stream($filename, array("Attachment" => 0));
    }
    
    /**
     * Preview PDF sebelum download
     */
    public function preview_pdf() {
        // Get data from session
        $toner_data = $this->session->userdata('toner_status_data');
        
        if (empty($toner_data)) {
            $this->session->set_flashdata('error', 'No data available to preview. Please input toner status first!');
            redirect('tonerstatus');
        }
        
        // Filter valid data
        $valid_data = [];
        foreach($toner_data as $row_id => $data) {
            if(!empty($data['printer_id'])) {
                $valid_data[$row_id] = $data;
            }
        }
        
        if(empty($valid_data)) {
            $this->session->set_flashdata('error', 'No valid printer data found to preview!');
            redirect('tonerstatus');
        }
        
        $data['export_date'] = date('d F Y');
        $data['export_time'] = date('H:i:s');
        $data['toner_data'] = $valid_data;
        $data['updated_by'] = $this->session->userdata('username') ?? 'User';
        $data['is_preview'] = true;
        
        // Load preview view
        $this->load->view('tonerstatus/pdf_preview', $data);
    }

    /**
     * Clear all toner status data
     */
    public function clear_data() {
        $this->session->unset_userdata('toner_status_data');
        $this->session->unset_userdata('toner_status_info');
        $this->session->set_flashdata('success', 'Toner status data has been cleared successfully!');
        redirect('tonerstatus');
    }
    
    /**
     * NEW: Get available history for popup
     */
    public function get_history_list() {
        $history = $this->Tonerstatus_model->get_all_history(20); // Get last 20 records
        
        $history_list = [];
        foreach($history as $record) {
            $user = $this->db->where('id', $record['user_id'])->get('users')->row();
            $toner_data = json_decode($record['toner_data'], true);
            
            $history_list[] = [
                'id' => $record['id'],
                'username' => $user ? $user->username : 'Unknown',
                'created_at' => date('d M Y H:i', strtotime($record['created_at'])),
                'total_printers' => is_array($toner_data) ? count($toner_data) : 0
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $history_list
        ]);
    }
    /**
     * Delete history record - untuk handle request dari JavaScript
     */
    public function delete_history($id) {
        if($this->db->where('id', $id)->delete('toner_status')) {
            $this->session->set_flashdata('success', 'History record deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete history record!');
        }
        
        // Redirect kembali ke halaman sebelumnya
        redirect($_SERVER['HTTP_REFERER'] ?: 'tonerstatus');
    } 
    
}