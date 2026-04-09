<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ============================================
 * VERIFICATION CONTROLLER - COMPLETELY FIXED
 * ============================================
 * Controller untuk mengelola verification history
 * 
 * Features:
 * - Combined history (Daily + Monthly) untuk Admin dan Superadmin
 * - Filter by report type, status, date range
 * - Statistics dashboard
 * 
 * ✅ FIX: 
 * 1. Bisa diakses oleh ADMIN dan SUPERADMIN
 * 2. Mengirim variable is_admin dan is_superadmin ke view
 * 3. Filter data berdasarkan role
 * 
 * @author Varian
 * @updated 2025-11-17
 */
class Verification extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load dependencies
        $this->load->model('Verification_model');
        $this->load->helper('url');
        $this->load->library('session');
        
        // CRITICAL: Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // ✅ FIX: Allow both admin and superadmin to access
        $username = $this->session->userdata('username');
        $is_admin = substr($username, -4) === '.cgk';
        $is_superadmin = substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
        
        if (!$is_admin && !$is_superadmin) {
            $this->session->set_flashdata('error', 'Access denied. Admin or Superadmin only.');
            redirect('dashboard');
        }
    }

    /**
     * ============================================
     * COMBINED HISTORY - Daily + Monthly
     * ✅ Bisa diakses oleh ADMIN dan SUPERADMIN
     * ============================================
     */
    public function history() {
        // ✅ FIX: Get role information
        $username = $this->session->userdata('username');
        $is_admin = substr($username, -4) === '.cgk';
        $is_superadmin = substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
        
        // Get filter parameters
        $report_type = $this->input->get('report_type') ?? 'all'; // all, daily, monthly
        $status = $this->input->get('status'); // verified, rejected
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        
        // Build filters
        $filters = [];
        
        if ($report_type && $report_type !== 'all') {
            $filters['report_type'] = $report_type;
        }
        
        if ($status && in_array($status, ['verified', 'rejected'])) {
            $filters['status'] = $status;
        }
        
        if ($date_from) {
            $filters['date_from'] = $date_from;
        }
        
        if ($date_to) {
            $filters['date_to'] = $date_to;
        }
        
        // ✅ NEW: Jika admin, filter hanya report yang mereka submit
        if ($is_admin && !$is_superadmin) {
            $filters['admin_id'] = $this->session->userdata('user_id');
        }
        
        // Get combined verification logs
        $data['logs'] = $this->Verification_model->get_combined_verification_logs($filters);
        
        // Get statistics
        $data['stats'] = $this->Verification_model->get_combined_statistics($filters);
        
        // Pass filters to view
        $data['current_report_type'] = $report_type;
        $data['current_status'] = $status;
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        
        // ✅ FIX: Pass role information to view (INI YANG KURANG!)
        $data['is_admin'] = $is_admin;
        $data['is_superadmin'] = $is_superadmin;
        
        // Page metadata
        $data['title'] = 'Verification History - Combined';
        $data['page_title'] = 'Verification History';
        $data['page_subtitle'] = 'Riwayat verifikasi Daily dan Monthly reports';
        
        // Load view (dengan path yang benar)
        $this->load->view('verification/combined_verification_history', $data);
    }

    /**
     * ============================================
     * GET STATISTICS - untuk AJAX/API
     * ============================================
     */
    public function get_statistics() {
        header('Content-Type: application/json');
        
        $username = $this->session->userdata('username');
        $is_admin = substr($username, -4) === '.cgk';
        $is_superadmin = substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
        
        $filters = [];
        $report_type = $this->input->get('report_type');
        
        if ($report_type && $report_type !== 'all') {
            $filters['report_type'] = $report_type;
        }
        
        // ✅ NEW: Jika admin, filter hanya report yang mereka submit
        if ($is_admin && !$is_superadmin) {
            $filters['admin_id'] = $this->session->userdata('user_id');
        }
        
        $stats = $this->Verification_model->get_combined_statistics($filters);
        
        echo json_encode([
            'success' => true,
            'statistics' => $stats
        ]);
    }
}