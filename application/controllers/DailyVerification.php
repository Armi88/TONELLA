<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ============================================
 * DAILY VERIFICATION CONTROLLER - COMPLETE VERSION
 * ============================================
 * Updated to show FULL DATA like PDF in detail page
 * 
 * @author Varian
 * @updated 2025-11-26
 */
class DailyVerification extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load dependencies
        $this->load->model('Daily_verification_model');
        $this->load->model('Signer_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // CRITICAL: Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // CRITICAL: Check if user is superadmin
        $username = $this->session->userdata('username');
        $is_superadmin = substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
        
        if (!$is_superadmin) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
        }
    }

    /**
     * ============================================
     * INDEX - List Daily Report yang Perlu Diverifikasi
     * ============================================
     */
    public function index() {
        // Get filter parameters
        $status = $this->input->get('status') ?? 'pending';
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        
        // Build filters
        $filters = [
            'status' => $status
        ];
        
        if ($date_from) {
            $filters['date_from'] = $date_from;
        }
        
        if ($date_to) {
            $filters['date_to'] = $date_to;
        }
        
        // Get reports berdasarkan filter
        $data['reports'] = $this->Daily_verification_model->get_all_reports($filters);
        
        // Count by status untuk badge
        $data['pending_count'] = $this->Daily_verification_model->count_by_status('pending');
        $data['verified_count'] = $this->Daily_verification_model->count_by_status('verified');
        $data['rejected_count'] = $this->Daily_verification_model->count_by_status('rejected');
        
        // Pass filters to view
        $data['current_status'] = $status;
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        
        // Page metadata
        $data['title'] = 'Daily Verification - Super Admin';
        $data['page_title'] = 'Daily Report Verification';
        $data['page_subtitle'] = 'Verifikasi penandatangan daily report yang disubmit oleh admin';
        
        // Load view
        $this->load->view('verification/daily_verification', $data);
    }

    /**
     * ============================================
     * DETAIL - Detail Daily Report dengan DATA LENGKAP
     * ============================================
     * Menampilkan data seperti di PDF:
     * - Report info
     * - Selected signers
     * - Printer data
     * - Ink/toner usage
     * - Personnel
     */
    public function detail($report_id) {
        // CRITICAL: Validate report_id
        if (!is_numeric($report_id)) {
            $this->session->set_flashdata('error', 'Invalid report ID');
            redirect('daily-verification');
        }
        
        // Get report detail
        $report = $this->Daily_verification_model->get_report_detail($report_id);
        
        if (!$report) {
            $this->session->set_flashdata('error', 'Report not found');
            redirect('daily-verification');
        }
        
        // Parse selected signers JSON
        $selected_signers = json_decode($report->selected_signers, true);
        
        // Get signer details
        $signers_info = [];
        if ($selected_signers) {
            foreach ($selected_signers as $type => $signer_id) {
                if (!empty($signer_id)) {
                    $signer = $this->Signer_model->get_signer_by_id($signer_id);
                    if ($signer) {
                        $signers_info[$type] = $signer;
                    }
                }
            }
        }
        
        // ============================================
        // FETCH PRINTER & INK DATA (LIKE PDF)
        // ============================================
        
        $report_date = $report->report_date;
        
        // Get printer data untuk tanggal ini
        $this->db->select("
            MIN(p.id) as process_id,
            p.date as process_date,
            pr.id as printer_db_id,
            pr.printer_id,
            pr.type as printer_type,
            pr.location,
            pr.serial_number,
            pr.ip_address,
            SUM(p.qty) as total_qty,
            p.personel,
            p.status
        ");
        $this->db->from('process p');
        $this->db->join('printer pr', 'pr.id = p.printer_id', 'left');
        $this->db->where('DATE(p.date)', $report_date);
        $this->db->where('p.status', 'Finish');
        $this->db->group_by('DATE(p.date), pr.id, p.personel');
        $printer_data = $this->db->get()->result();
        
        // Get ink usage details untuk tanggal ini
        $this->db->select("
            pr.id as printer_db_id,
            pr.printer_id,
            pr.type as printer_type,
            i.name as ink_name,
            p.qty
        ");
        $this->db->from('process p');
        $this->db->join('printer pr', 'pr.id = p.printer_id', 'left');
        $this->db->join('inks i', 'i.id = p.ink_id', 'left');
        $this->db->where('DATE(p.date)', $report_date);
        $this->db->where('p.status', 'Finish');
        $this->db->order_by('pr.printer_id, i.name');
        $ink_usage = $this->db->get()->result();
        
        // Group ink usage by printer
        $ink_by_printer = [];
        foreach ($ink_usage as $ink) {
            $printer_key = $ink->printer_db_id;
            if (!isset($ink_by_printer[$printer_key])) {
                $ink_by_printer[$printer_key] = [];
            }
            $ink_by_printer[$printer_key][] = $ink;
        }
        
        // Calculate color totals (aggregate semua printer)
        $color_totals = [
            'Black' => 0,
            'Cyan' => 0,
            'Yellow' => 0,
            'Magenta' => 0,
            'Ribbon' => 0
        ];
        
        $total_qty_all = 0;
        
        foreach ($ink_usage as $ink) {
            $ink_name_lower = strtolower($ink->ink_name);
            $qty = (int)$ink->qty;
            $total_qty_all += $qty;
            
            // Detect color
            if (strpos($ink_name_lower, 'black') !== false || strpos($ink_name_lower, 'hitam') !== false) {
                $color_totals['Black'] += $qty;
            } elseif (strpos($ink_name_lower, 'cyan') !== false) {
                $color_totals['Cyan'] += $qty;
            } elseif (strpos($ink_name_lower, 'yellow') !== false || strpos($ink_name_lower, 'kuning') !== false) {
                $color_totals['Yellow'] += $qty;
            } elseif (strpos($ink_name_lower, 'magenta') !== false) {
                $color_totals['Magenta'] += $qty;
            } elseif (strpos($ink_name_lower, 'ribbon') !== false) {
                $color_totals['Ribbon'] += $qty;
            } else {
                $color_totals['Black'] += $qty; // Default ke Black
            }
        }
        
        // Prepare data for view
        $data['report'] = $report;
        $data['selected_signers'] = $selected_signers;
        $data['signers_info'] = $signers_info;
        
        // NEW: Printer & Ink data
        $data['printer_data'] = $printer_data;
        $data['ink_usage'] = $ink_usage;
        $data['ink_by_printer'] = $ink_by_printer;
        $data['color_totals'] = $color_totals;
        $data['total_qty_all'] = $total_qty_all;
        
        // Page metadata
        $data['title'] = 'Detail Daily Report - Verification';
        $data['page_title'] = 'Daily Report Detail';
        $data['page_subtitle'] = 'Review dan verifikasi untuk tanggal: ' . date('d M Y', strtotime($report->report_date));
        
        // Load view
        $this->load->view('verification/daily_verification_detail', $data);
    }

    /**
     * ============================================
     * APPROVE - Approve Daily Report Signers
     * ============================================
     */
    public function approve() {
        // Set JSON response header
        header('Content-Type: application/json');
        
        // Get POST data
        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');
        
        // Validate
        if (empty($report_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Report ID is required'
            ]);
            return;
        }
        
        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');
        
        // Approve report
        $result = $this->Daily_verification_model->approve_report($report_id, $superadmin_id, $superadmin_name, $notes);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Daily report berhasil diverifikasi. Admin sekarang bisa export PDF dengan signers yang dipilih.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memverifikasi report. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * ============================================
     * REJECT - Reject Daily Report Signers
     * ============================================
     */
    public function reject() {
        // Set JSON response header
        header('Content-Type: application/json');
        
        // Get POST data
        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');
        
        // Validate
        if (empty($report_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Report ID is required'
            ]);
            return;
        }
        
        if (empty($notes)) {
            echo json_encode([
                'success' => false,
                'message' => 'Notes wajib diisi ketika reject report'
            ]);
            return;
        }
        
        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');
        
        // Reject report
        $result = $this->Daily_verification_model->reject_report($report_id, $superadmin_id, $superadmin_name, $notes);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Daily report ditolak. Admin akan menerima notifikasi untuk memilih ulang signers.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal reject report. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * ============================================
     * BULK APPROVE - Approve Multiple Reports
     * ============================================
     */
    public function bulk_approve() {
        header('Content-Type: application/json');
        
        // Get POST data
        $report_ids_input = $this->input->post('report_ids');
        $notes = $this->input->post('notes');
        
        // Parse report IDs
        if (is_array($report_ids_input)) {
            $report_ids = $report_ids_input;
        } else {
            $report_ids = explode(',', $report_ids_input);
        }
        
        // Clean and validate IDs
        $report_ids = array_map('trim', $report_ids);
        $report_ids = array_filter($report_ids, 'is_numeric');
        
        if (empty($report_ids)) {
            echo json_encode([
                'success' => false,
                'message' => 'No valid report IDs provided'
            ]);
            return;
        }
        
        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');
        
        // Bulk approve
        $result = $this->Daily_verification_model->bulk_approve_reports($report_ids, $superadmin_id, $superadmin_name, $notes);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => "Successfully approved {$result['approved_count']} report(s)",
                'approved_count' => $result['approved_count'],
                'failed_count' => $result['failed_count']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }

    /**
     * ============================================
     * GET BULK APPROVE PREVIEW
     * ============================================
     */
    public function get_bulk_approve_preview() {
        header('Content-Type: application/json');
        
        $report_ids_input = $this->input->post('report_ids');
        
        // Parse IDs
        if (is_array($report_ids_input)) {
            $report_ids = $report_ids_input;
        } else {
            $report_ids = explode(',', $report_ids_input);
        }
        
        $report_ids = array_map('trim', $report_ids);
        $report_ids = array_filter($report_ids, 'is_numeric');
        
        if (empty($report_ids)) {
            echo json_encode([
                'success' => false,
                'message' => 'No valid report IDs'
            ]);
            return;
        }
        
        // Get reports
        $reports = $this->Daily_verification_model->get_multiple_reports($report_ids);
        
        echo json_encode([
            'success' => true,
            'reports' => $reports
        ]);
    }

    /**
     * ============================================
     * GET ALL PENDING IDS
     * ============================================
     */
    public function get_all_pending_ids() {
        header('Content-Type: application/json');
        
        $date_from = $this->input->post('date_from');
        $date_to = $this->input->post('date_to');
        
        $filters = ['status' => 'pending'];
        
        if ($date_from) {
            $filters['date_from'] = $date_from;
        }
        if ($date_to) {
            $filters['date_to'] = $date_to;
        }
        
        $reports = $this->Daily_verification_model->get_all_reports($filters);
        $ids = array_column($reports, 'id');
        
        echo json_encode([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids)
        ]);
    }

    /**
     * ============================================
     * HISTORY - History Verifikasi Daily Report
     * ============================================
     */
    public function history() {
        // Get filter parameters
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $status = $this->input->get('status');
        
        // Build filters
        $filters = [
            'verified_only' => true
        ];
        
        if ($date_from) {
            $filters['date_from'] = $date_from;
        }
        
        if ($date_to) {
            $filters['date_to'] = $date_to;
        }
        
        if ($status && in_array($status, ['verified', 'rejected'])) {
            $filters['status'] = $status;
        }
        
        // Get verification logs
        $data['logs'] = $this->Daily_verification_model->get_verification_logs($filters);
        
        // Pass filters to view
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        $data['current_status'] = $status;
        
        // Page metadata
        $data['title'] = 'Verification History - Daily Report';
        $data['page_title'] = 'Verification History';
        $data['page_subtitle'] = 'Riwayat verifikasi daily report signers';
        
        // Load view
        $this->load->view('verification/daily_verification_history', $data);
    }

    /**
     * ============================================
     * GET PENDING COUNT - untuk badge di menu
     * ============================================
     */
    public function get_pending_count() {
        header('Content-Type: application/json');
        
        $count = $this->Daily_verification_model->count_by_status('pending');
        
        echo json_encode([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * ============================================
     * BULK REJECT - Reject Multiple Reports
     * ============================================
     */
    public function bulk_reject() {
        header('Content-Type: application/json');
        
        // Get POST data
        $report_ids_input = $this->input->post('report_ids');
        $notes = $this->input->post('notes');
        
        // CRITICAL: Notes WAJIB untuk reject
        if (empty($notes) || trim($notes) === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Rejection notes are required. Please provide a reason for rejection.'
            ]);
            return;
        }
        
        // Parse report IDs
        if (is_array($report_ids_input)) {
            $report_ids = $report_ids_input;
        } else {
            $report_ids = explode(',', $report_ids_input);
        }
        
        // Clean and validate IDs
        $report_ids = array_map('trim', $report_ids);
        $report_ids = array_filter($report_ids, 'is_numeric');
        
        if (empty($report_ids)) {
            echo json_encode([
                'success' => false,
                'message' => 'No valid report IDs provided'
            ]);
            return;
        }
        
        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');
        
        // Bulk reject
        $result = $this->Daily_verification_model->bulk_reject_reports($report_ids, $superadmin_id, $superadmin_name, $notes);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => "Successfully rejected {$result['rejected_count']} report(s)",
                'rejected_count' => $result['rejected_count'],
                'failed_count' => $result['failed_count']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }
}