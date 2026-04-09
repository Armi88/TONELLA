<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MonthlyVerification extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['session']);
        $this->load->helper(['url','form']);
        
        // IMPORTANT: Load both models
        $this->load->model(['Monthly_verification_model', 'Monthly_model', 'Rental_model']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        // Catatan: Pengecekan role dipindahkan ke masing-masing method
        // karena history() bisa diakses admin dan superadmin
    }

    /**
     * Halaman verifikasi monthly report untuk superadmin
     */
    public function index(){
        // Cek role - hanya superadmin yang bisa akses halaman verifikasi
        if (!$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
            return;
        }

        // Ambil filter status dari GET
        $filter_status = $this->input->get('status') ?? 'pending';
        
        // Ambil data report yang perlu diverifikasi
        $reports = $this->Monthly_verification_model->get_reports_for_verification($filter_status);

        $data = [
            'title'          => 'Monthly Report Verification',
            'reports'        => $reports,
            'filter_status'  => $filter_status,
            'pending_count'  => $this->Monthly_verification_model->count_by_status('pending'),
            'verified_count' => $this->Monthly_verification_model->count_by_status('verified'),
            'rejected_count' => $this->Monthly_verification_model->count_by_status('rejected')
        ];

        $this->load->view('verification/monthly_verification', $data);
    }

    /**
     * Combined verification page untuk monthly dan daily reports
     */
    public function combined_verification(){
        // Cek role - hanya superadmin yang bisa akses halaman verifikasi
        if (!$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
            return;
        }

        // Load model untuk daily
        $this->load->model('Daily_verification_model');

        // Ambil filter
        $filter_status = $this->input->get('status') ?? 'pending';
        $report_type = $this->input->get('report_type') ?? 'monthly'; // monthly atau daily

        if ($report_type === 'daily') {
            // Ambil data daily reports
            $reports = $this->Daily_verification_model->get_reports_for_verification($filter_status);
            $pending_count = $this->Daily_verification_model->count_by_status('pending');
            $verified_count = $this->Daily_verification_model->count_by_status('verified');
            $rejected_count = $this->Daily_verification_model->count_by_status('rejected');
        } else {
            // Ambil data monthly reports (default)
            $reports = $this->Monthly_verification_model->get_reports_for_verification($filter_status);
            $pending_count = $this->Monthly_verification_model->count_by_status('pending');
            $verified_count = $this->Monthly_verification_model->count_by_status('verified');
            $rejected_count = $this->Monthly_verification_model->count_by_status('rejected');
        }

        $data = [
            'title' => 'Report Verification',
            'reports' => $reports,
            'filter_status' => $filter_status,
            'report_type' => $report_type,
            'pending_count' => $pending_count,
            'verified_count' => $verified_count,
            'rejected_count' => $rejected_count
        ];

        $this->load->view('verification/combined_verification', $data);
    }

    /**
     * Detail report untuk verifikasi - WITH SIGNERS DISPLAY
     * UPDATED: Added signers parsing untuk monthly report detail
     */
    /**
 * ✅ FIXED: Detail report untuk verifikasi - WITH SIGNERS DISPLAY
 * UPDATED: Added all required variables untuk monthly report detail
 */
public function detail($id){
    // Cek role - hanya superadmin yang bisa akses detail verifikasi
    if (!$this->is_superadmin()) {
        $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
        redirect('dashboard');
        return;
    }

    $report = $this->Monthly_verification_model->get_report_detail($id);
    
    if (!$report) {
        $this->session->set_flashdata('error', 'Report not found');
        redirect('monthly-verification');
        return;
    }

    // Decode rental data dari JSON
    $rental_data = json_decode($report->rental_data, true);
    
    // Ambil data asli untuk perbandingan (dari database master)
    $original_rental = $this->Rental_model->get_rental_summary_for_report();

    // ========== Parse signers dari selected_signers JSON ==========
    $signers_info = [
        'vendor' => null,
        'organik1' => null,
        'organik2' => null
    ];
    
    if (!empty($report->selected_signers)) {
        $this->load->model('Signer_model');
        $selected_signers = json_decode($report->selected_signers, true);
        
        if (is_array($selected_signers)) {
            // Parse vendor signer
            if (!empty($selected_signers['vendor'])) {
                $signers_info['vendor'] = $this->Signer_model->get_signer_by_id($selected_signers['vendor']);
            }
            
            // Parse organik1 signer
            if (!empty($selected_signers['organik1'])) {
                $signers_info['organik1'] = $this->Signer_model->get_signer_by_id($selected_signers['organik1']);
            }
            
            // Parse organik2 signer
            if (!empty($selected_signers['organik2'])) {
                $signers_info['organik2'] = $this->Signer_model->get_signer_by_id($selected_signers['organik2']);
            }
        }
    }

    // ========== ✅ FIX: PREPARE PRINTER DATA & SUMMARY ==========
    // Ini adalah monthly report, jadi is_period_report = TRUE
    $is_period_report = true;
    
    // Prepare printer data dari rental_data JSON
    $printer_data = [];
    $total_printers = 0;
    $total_ink_usage = 0;
    $total_process_records = 0;
    
    // Untuk monthly report, kita perlu mengambil data dari database berdasarkan date range
    if (!empty($report->from_date) && !empty($report->to_date)) {
        // Ambil process data dari database
        $ink_usage = $this->Monthly_model->get_finished_reports($report->from_date, $report->to_date);
        
        // Group by printer untuk aggregation
        $printers_grouped = [];
        foreach ($ink_usage as $process) {
            $printer_id = $process->printer_code ?? ($process->printer_id ?? 'UNKNOWN');
            
            if (!isset($printers_grouped[$printer_id])) {
                $printers_grouped[$printer_id] = [
                    'printer_id' => $printer_id,
                    'printer_type' => $process->type ?? 'N/A',
                    'location' => $process->location ?? 'N/A',
                    'serial_number' => $process->serial_number ?? 'N/A',
                    'ip_address' => $process->ip_address ?? 'N/A',
                    'personel' => $process->personel ?? 'N/A',
                    'service_count' => 0,
                    'service_dates' => [],
                    'inks' => [],
                    'total_qty' => 0
                ];
            }
            
            // Count service
            $printers_grouped[$printer_id]['service_count']++;
            
            // Track service dates
            $service_date = date('Y-m-d', strtotime($process->date));
            if (!in_array($service_date, $printers_grouped[$printer_id]['service_dates'])) {
                $printers_grouped[$printer_id]['service_dates'][] = $service_date;
            }
            
            // Aggregate ink usage
            $ink_name = $process->ink_name ?? 'Unknown';
            $qty = intval($process->qty ?? 1);
            
            if (!isset($printers_grouped[$printer_id]['inks'][$ink_name])) {
                $printers_grouped[$printer_id]['inks'][$ink_name] = 0;
            }
            
            $printers_grouped[$printer_id]['inks'][$ink_name] += $qty;
            $printers_grouped[$printer_id]['total_qty'] += $qty;
            
            // Update totals
            $total_ink_usage += $qty;
            $total_process_records++;
        }
        
        // Convert to indexed array
        $printer_data = array_values($printers_grouped);
        $total_printers = count($printer_data);
    }
    
    // Calculate unique service dates
    $all_service_dates = [];
    foreach ($printer_data as $printer) {
        foreach ($printer['service_dates'] as $date) {
            if (!in_array($date, $all_service_dates)) {
                $all_service_dates[] = $date;
            }
        }
    }
    sort($all_service_dates);
    
    // Prepare summary
    $summary = [
        'total_service_days' => count($all_service_dates),
        'total_printers' => $total_printers,
        'total_ink_usage' => $total_ink_usage,
        'total_process_records' => $total_process_records,
        'date_start' => $report->from_date,
        'date_end' => $report->to_date,
        'dates_with_data' => $all_service_dates
    ];

    // ========== ✅ FIX: Send ALL required variables to view ==========
    $data = [
        'title'           => 'Verify Monthly Report',
        'report'          => $report,
        'rental_data'     => $rental_data,
        'original_rental' => $original_rental,
        'signers_info'    => $signers_info,
        'is_period_report' => $is_period_report,  // ✅ FIXED: Added this
        'printer_data'    => $printer_data,        // ✅ FIXED: Added this
        'summary'         => $summary              // ✅ FIXED: Added this
    ];

    $this->load->view('verification/monthly_verification_detail', $data);
}

    /**
     * Detail report untuk verifikasi (combined)
     */
    public function combined_detail($id, $type){
        // Cek role - hanya superadmin yang bisa akses detail verifikasi
        if (!$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
            return;
        }

        if ($type === 'daily') {
            $this->load->model('Daily_verification_model');
            $report = $this->Daily_verification_model->get_report_detail($id);
            $view = 'verification/daily_verification_detail';
        } else {
            $report = $this->Monthly_verification_model->get_report_detail($id);
            $view = 'verification/monthly_verification_detail';
        }
        
        if (!$report) {
            $this->session->set_flashdata('error', 'Report not found');
            redirect('monthly-verification/combined_verification');
            return;
        }

        $data = [
            'title' => 'Verify Report',
            'report' => $report,
            'report_type' => $type
        ];

        // Untuk monthly, tambahkan data rental
        if ($type === 'monthly') {
            $rental_data = json_decode($report->rental_data, true);
            $original_rental = $this->Rental_model->get_rental_summary_for_report();
            $data['rental_data'] = $rental_data;
            $data['original_rental'] = $original_rental;
        }

        $this->load->view($view, $data);
    }

    /**
     * Approve report
     */
    public function approve(){
        // Cek role - hanya superadmin yang bisa approve
        if (!$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
            return;
        }

        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');

        if (empty($report_id)) {
            $this->session->set_flashdata('error', 'Invalid report');
            redirect('monthly-verification');
            return;
        }

        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');

        $result = $this->Monthly_verification_model->approve_report(
            $report_id, 
            $superadmin_id, 
            $superadmin_name,
            $notes
        );

        if ($result) {
            $this->session->set_flashdata('success', 'Report approved successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve report');
        }

        redirect('monthly-verification');
    }

    /**
     * Reject report
     */
    public function reject(){
        // Cek role - hanya superadmin yang bisa reject
        if (!$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Superadmin only.');
            redirect('dashboard');
            return;
        }

        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');

        if (empty($report_id) || empty($notes)) {
            $this->session->set_flashdata('error', 'Report ID and rejection reason are required');
            redirect('monthly-verification');
            return;
        }

        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');

        $result = $this->Monthly_verification_model->reject_report(
            $report_id, 
            $superadmin_id,
            $superadmin_name, 
            $notes
        );

        if ($result) {
            $this->session->set_flashdata('success', 'Report rejected');
        } else {
            $this->session->set_flashdata('error', 'Failed to reject report');
        }

        redirect('monthly-verification');
    }

    /**
     * History log verifikasi
     * BISA DIAKSES OLEH ADMIN DAN SUPERADMIN
     */
    public function history(){
        // Cek role - admin dan superadmin bisa akses history
        if (!$this->is_admin() && !$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied.');
            redirect('dashboard');
            return;
        }

        // Filter berdasarkan tanggal
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $status = $this->input->get('status');

        $logs = $this->Monthly_verification_model->get_verification_logs($from_date, $to_date, $status);

        $data = [
            'title'     => 'Monthly Verification History',
            'logs'      => $logs,
            'from_date' => $from_date,
            'to_date'   => $to_date,
            'status'    => $status
        ];

        $this->load->view('verification/monthly_verification_history', $data);
    }

    /**
     * API untuk mendapatkan detail report (AJAX)
     */
    public function api_report_detail($id){
        // Cek role - hanya superadmin yang bisa akses API detail
        if (!$this->is_superadmin()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        $report = $this->Monthly_verification_model->get_report_detail($id);
        
        if ($report) {
            $rental_data = json_decode($report->rental_data, true);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'report' => $report,
                'rental_data' => $rental_data
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Report not found'
            ]);
        }
    }

    /**
     * Helper: Check if user is admin (username ends with .cgk)
     */
    private function is_admin(){
        $username = $this->session->userdata('username');
        return substr($username, -4) === '.cgk';
    }

    /**
     * Helper: Check if user is superadmin (username ends with .IT)
     */
    private function is_superadmin(){
        $username = $this->session->userdata('username');
        return substr($username, -3) === '.IT';
    }
     /**
     * ✅ NEW: Approve daily report
     * Method ini dipanggil dari daily_verification_detail.php
     */
    public function approve_daily() {
        // Cek role - hanya superadmin yang bisa approve
        if (!$this->is_superadmin()) {
            echo json_encode([
                'success' => false,
                'message' => 'Access denied. Superadmin only.'
            ]);
            return;
        }

        // Get input
        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');

        if (empty($report_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Report ID required'
            ]);
            return;
        }

        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');

        // Load model
        $this->load->model('Daily_verification_model');

        // Approve report
        $result = $this->Daily_verification_model->approve_report(
            $report_id,
            $superadmin_id,
            $superadmin_name,
            $notes
        );

        if ($result) {
            // Log activity
            log_message('info', "Daily report ID {$report_id} approved by {$superadmin_name}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Daily report berhasil diapprove'
            ]);
        } else {
            log_message('error', "Failed to approve daily report ID {$report_id}");
            
            echo json_encode([
                'success' => false,
                'message' => 'Gagal approve report. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * ✅ NEW: Reject daily report
     * Method ini dipanggil dari daily_verification_detail.php
     */
    public function reject_daily() {
        // Cek role - hanya superadmin yang bisa reject
        if (!$this->is_superadmin()) {
            echo json_encode([
                'success' => false,
                'message' => 'Access denied. Superadmin only.'
            ]);
            return;
        }

        // Get input
        $report_id = $this->input->post('report_id');
        $notes = $this->input->post('notes');

        if (empty($report_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'Report ID required'
            ]);
            return;
        }

        if (empty($notes)) {
            echo json_encode([
                'success' => false,
                'message' => 'Notes required for rejection'
            ]);
            return;
        }

        // Get superadmin info
        $superadmin_id = $this->session->userdata('user_id');
        $superadmin_name = $this->session->userdata('username');

        // Load model
        $this->load->model('Daily_verification_model');

        // Reject report
        $result = $this->Daily_verification_model->reject_report(
            $report_id,
            $superadmin_id,
            $superadmin_name,
            $notes
        );

        if ($result) {
            // Log activity
            log_message('info', "Daily report ID {$report_id} rejected by {$superadmin_name}");
            log_message('debug', "Rejection notes: {$notes}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Daily report berhasil direject'
            ]);
        } else {
            log_message('error', "Failed to reject daily report ID {$report_id}");
            
            echo json_encode([
                'success' => false,
                'message' => 'Gagal reject report. Silakan coba lagi.'
            ]);
        }
    }

    /**
 * ✅ NEW: Combined history for both admin and superadmin
 * Shows both daily and monthly reports
 */
public function combined_history() {
    // Check user role
    $username = $this->session->userdata('username');
    $is_admin = substr($username, -4) === '.cgk';
    $is_superadmin = substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
    
    if (!$is_admin && !$is_superadmin) {
        $this->session->set_flashdata('error', 'Access denied');
        redirect('dashboard');
        return;
    }
    
    // Get filters
    $report_type = $this->input->get('report_type') ?? 'all';
    $status = $this->input->get('status') ?? 'all';
    $date_from = $this->input->get('date_from');
    $date_to = $this->input->get('date_to');
    
    // Load models
    $this->load->model('Monthly_verification_model');
    $this->load->model('Daily_verification_model');
    
    $logs = [];
    
    // Get monthly logs
    if ($report_type === 'all' || $report_type === 'monthly') {
        $monthly_logs = $this->Monthly_verification_model->get_verification_logs([
            'status' => $status,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'admin_id' => $is_admin ? $this->session->userdata('user_id') : null
        ]);
        
        // Add report_type field
        foreach ($monthly_logs as $log) {
            $log->report_type = 'monthly';
        }
        
        $logs = array_merge($logs, $monthly_logs);
    }
    
    // Get daily logs
    if ($report_type === 'all' || $report_type === 'daily') {
        $daily_logs = $this->Daily_verification_model->get_verification_logs([
            'status' => $status,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'admin_id' => $is_admin ? $this->session->userdata('user_id') : null
        ]);
        
        // Add report_type field
        foreach ($daily_logs as $log) {
            $log->report_type = 'daily';
        }
        
        $logs = array_merge($logs, $daily_logs);
    }
    
    // Sort by verified_at DESC
    usort($logs, function($a, $b) {
        return strtotime($b->verified_at) - strtotime($a->verified_at);
    });
    
    $data = [
        'title' => 'Verification History',
        'logs' => $logs,
        'is_admin' => $is_admin,
        'is_superadmin' => $is_superadmin
    ];
    
    $this->load->view('verification/combined_history', $data);
}

/**
 * ✅ NEW: Admin-only history (alternative route)
 */
public function admin_history() {
    // Redirect to combined_history with admin filter
    $report_type = $this->input->get('report_type') ?? 'all';
    redirect('monthly-verification/combined_history?report_type=' . $report_type);
}
}