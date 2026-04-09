<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Setreport Controller
 * UPDATED untuk per-day verification system dengan batch submit
 * ADDED: print_by_date() method for verification history PDF export
 * 
 * @author Varian
 * @updated 2025-11-28
 * @version 2.0
 */
class Setreport extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['session']);
        $this->load->helper(['url','form']);
        $this->load->model(['Setreport_model', 'Signer_model']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * Halaman utama laporan
     * UPDATED: Check verification status per-hari
     */
    public function index(){
        // Ambil filter tanggal dari GET
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');

        // Validasi: jika end_date lebih kecil dari start_date, tukar
        if (!empty($start_date) && !empty($end_date)) {
            if (strtotime($end_date) < strtotime($start_date)) {
                $temp = $start_date;
                $start_date = $end_date;
                $end_date = $temp;
            }
        }

        // LANGSUNG TAMPILKAN SEMUA DATA jika tidak ada filter
        if (empty($start_date) && empty($end_date)) {
            $reports = $this->Setreport_model->get_all();
        } else {
            // Filter berdasarkan range tanggal jika ada input
            $reports = $this->Setreport_model->get_filtered($start_date, $end_date);
        }

        // Load Daily_verification_model
        $this->load->model('Daily_verification_model');
        
        // CRITICAL: Add verification status PER-HARI to each report
        foreach ($reports as &$report) {
            $status_check = $this->Daily_verification_model->get_verification_status($report->process_date);
            $report->verification_status = $status_check ? $status_check['status'] : null;
            $report->verification_verified_by = $status_check && isset($status_check['verified_by']) ? $status_check['verified_by'] : null;
        }

        $data = [
            'title'      => 'Set Report',
            'reports'    => $reports,
            'start_date' => $start_date,
            'end_date'   => $end_date
        ];

        $this->load->view('report/setreport', $data);
    }

    /**
     * ============================================
     * PRINT PDF - Export PDF untuk tanggal tertentu
     * ============================================
     * UPDATED: Check if date is verified before allowing export
     */
    public function print($id){
        try {
            // Validate ID
            if (!is_numeric($id) || $id <= 0) {
                log_message('error', "Invalid report ID: {$id}");
                show_error('Invalid report ID. Please provide a valid numeric ID.', 400);
                return;
            }

            // Ambil data report
            $report = $this->Setreport_model->get_by_id($id);

            if (!$report) {
                log_message('error', "Report not found for ID: {$id}");
                show_error('Report not found. The requested report does not exist.', 404);
                return;
            }

            // Validate critical report fields
            if (!isset($report->process_date) && !isset($report->date)) {
                log_message('error', "Report date field missing for ID: {$id}");
                show_error('Report data incomplete. Date field is missing.', 500);
                return;
            }

            // Load models
            $this->load->model('Daily_verification_model');
            
            // CRITICAL: Get report date
            $report_date = isset($report->process_date) ? $report->process_date : $report->date;
            
            log_message('debug', "Checking verification for date: {$report_date}");
            
            // CRITICAL: Check if this DATE is verified
            $is_verified = $this->Daily_verification_model->is_date_verified($report_date);
            
            if (!$is_verified) {
                log_message('warning', "Attempted to export unverified report for date: {$report_date}");
                show_error('This date has not been verified yet. Please wait for superadmin approval.', 403);
                return;
            }
            
            // Get verified signers for this date
            $verified_signers_data = $this->Daily_verification_model->get_verified_signers_for_date($report_date);
            
            // Initialize signers array
            $signers = [];
            
            // CRITICAL: ALWAYS add teknisi from personnel FIRST
            if ($report && !empty($report->personel)) {
                $teknisi = new stdClass();
                $teknisi->id = 0;
                $teknisi->name = $report->personel;
                $teknisi->company = 'PT Samudera Integrasi Gemilang';
                $teknisi->position = 'Teknisi MPS';
                $teknisi->type = 'teknisi';
                $signers[] = $teknisi;
                
                log_message('debug', "Added teknisi from personnel: {$teknisi->name}");
            }
            
            // Add verified signers (vendor, organik1, organik2)
            if ($verified_signers_data && is_array($verified_signers_data)) {
                log_message('info', "Using verified signers for date: {$report_date}");
                
                if (!empty($verified_signers_data['vendor'])) {
                    $vendor = $this->Signer_model->get_signer_by_id($verified_signers_data['vendor']);
                    if ($vendor) {
                        $signers[] = $vendor;
                        log_message('debug', "Added vendor signer: {$vendor->name}");
                    }
                }
                
                if (!empty($verified_signers_data['organik1'])) {
                    $organik1 = $this->Signer_model->get_signer_by_id($verified_signers_data['organik1']);
                    if ($organik1) {
                        $signers[] = $organik1;
                        log_message('debug', "Added organik1 signer: {$organik1->name}");
                    }
                }
                
                if (!empty($verified_signers_data['organik2'])) {
                    $organik2 = $this->Signer_model->get_signer_by_id($verified_signers_data['organik2']);
                    if ($organik2) {
                        $signers[] = $organik2;
                        log_message('debug', "Added organik2 signer: {$organik2->name}");
                    }
                }
            } else {
                log_message('warning', "No verified signers found for date: {$report_date}, using defaults");
                
                // Fallback: Use default signers
                $default_signers = $this->get_default_signers_without_teknisi();
                $signers = array_merge($signers, $default_signers);
            }
            
            // Validate signers
            if (empty($signers)) {
                log_message('error', "No signers available for report ID: {$id}");
                show_error('No signers available for this report. Please configure signers in Signer Management.', 500);
                return;
            }
            
            log_message('info', "Total signers for PDF: " . count($signers));

            // Generate PDF
            $html = $this->load->view('report/pdf_report', [
                'report' => $report, 
                'signers' => $signers
            ], TRUE);

            if (empty($html)) {
                log_message('error', "Failed to load PDF view for report ID: {$id}");
                show_error('Failed to generate PDF view. Please check PDF template.', 500);
                return;
            }

            // Load library Dompdf
            $this->load->library('pdf');
            $this->pdf->loadHtml($html);
            $this->pdf->setPaper('A4', 'portrait');
            $this->pdf->render();

            log_message('info', "Successfully generated PDF for report ID: {$id}");

            // Stream ke browser
            $filename = "daily_report_{$report_date}.pdf";
            $this->pdf->stream($filename, ["Attachment" => 0]);
            
        } catch (Exception $e) {
            log_message('error', "Exception in print method for report ID {$id}: " . $e->getMessage());
            log_message('error', "Stack trace: " . $e->getTraceAsString());
            
            show_error(
                'An error occurred while generating the PDF: ' . $e->getMessage() . 
                '<br><br>Please contact administrator if this problem persists.',
                500
            );
        }
    }

    /**
     * Get default signers WITHOUT teknisi
     */
    private function get_default_signers_without_teknisi(){
        $signers = [];
        
        try {
            // VENDOR
            $vendor = $this->Signer_model->get_active_signers_by_type('vendor', 1);
            if (!empty($vendor)) {
                $signers[] = $vendor[0];
                log_message('debug', "Added default vendor: {$vendor[0]->name}");
            }
            
            // ORGANIK1
            $organik1 = $this->Signer_model->get_active_signers_by_type('organik1', 1);
            if (!empty($organik1)) {
                $signers[] = $organik1[0];
                log_message('debug', "Added default organik1: {$organik1[0]->name}");
            }

            // ORGANIK2
            $organik2 = $this->Signer_model->get_active_signers_by_type('organik2', 1);
            if (!empty($organik2)) {
                $signers[] = $organik2[0];
                log_message('debug', "Added default organik2: {$organik2[0]->name}");
            }
            
        } catch (Exception $e) {
            log_message('error', "Exception in get_default_signers_without_teknisi: " . $e->getMessage());
        }
        
        return $signers;
    }

    /**
     * ============================================
     * PRINT PDF BY DATE - Export PDF untuk tanggal tertentu
     * ============================================
     * NEW METHOD: Export verified daily report by date
     * Used by verification history page for quick PDF export
     * 
     * @access public
     * @return void (streams PDF to browser)
     */
    public function print_by_date(){
        try {
            // Get date parameter from GET request
            $date = $this->input->get('date');
            
            // Validate date parameter
            if (empty($date)) {
                log_message('error', "Print by date - No date provided");
                show_error('Date parameter is required. Please provide a valid date.', 400);
                return;
            }
            
            // Format and validate date
            $report_date = date('Y-m-d', strtotime($date));
            
            if (!$report_date || $report_date === '1970-01-01') {
                log_message('error', "Print by date - Invalid date format: {$date}");
                show_error('Invalid date format. Please use YYYY-MM-DD format.', 400);
                return;
            }
            
            log_message('debug', "Print by date - Processing date: {$report_date}");
            
            // Load required models
            $this->load->model('Daily_verification_model');
            
            // CRITICAL: Check if this DATE is verified
            $is_verified = $this->Daily_verification_model->is_date_verified($report_date);
            
            if (!$is_verified) {
                log_message('warning', "Attempted to export unverified report for date: {$report_date}");
                
                // Check current status
                $status_info = $this->Daily_verification_model->get_verification_status($report_date);
                $current_status = $status_info ? $status_info['status'] : 'not submitted';
                
                log_message('debug', "Current verification status for {$report_date}: {$current_status}");
                
                // User-friendly error message
                $error_message = '<div style="font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 50px auto;">';
                $error_message .= '<h2 style="color: #f59e0b;">🔒 Report Not Yet Verified</h2>';
                $error_message .= '<p><strong>Date:</strong> ' . date('d F Y', strtotime($report_date)) . '</p>';
                $error_message .= '<p><strong>Status:</strong> <span style="color: #ef4444; font-weight: bold;">' . ucfirst($current_status) . '</span></p>';
                $error_message .= '<hr style="border: 1px solid #e5e7eb; margin: 20px 0;">';
                
                if ($current_status === 'pending') {
                    $error_message .= '<h3 style="color: #6366f1;">⏳ Waiting for Superadmin Approval</h3>';
                    $error_message .= '<p>This report has been submitted and is currently pending verification by the superadmin.</p>';
                    $error_message .= '<p><strong>What to do:</strong></p>';
                    $error_message .= '<ul style="line-height: 1.8;">';
                    $error_message .= '<li>Wait for superadmin to verify the report</li>';
                    $error_message .= '<li>Contact superadmin if verification is urgent</li>';
                    $error_message .= '<li>Check back later to export the PDF</li>';
                    $error_message .= '</ul>';
                } elseif ($current_status === 'rejected') {
                    $error_message .= '<h3 style="color: #ef4444;">❌ Report Was Rejected</h3>';
                    $error_message .= '<p>This report has been rejected by the superadmin.</p>';
                    $error_message .= '<p><strong>What to do:</strong></p>';
                    $error_message .= '<ul style="line-height: 1.8;">';
                    $error_message .= '<li>Go to Daily Report page</li>';
                    $error_message .= '<li>Check rejection notes from superadmin</li>';
                    $error_message .= '<li>Resubmit with correct signers</li>';
                    $error_message .= '</ul>';
                } else {
                    $error_message .= '<h3 style="color: #6366f1;">📝 Report Not Submitted</h3>';
                    $error_message .= '<p>This report has not been submitted for verification yet.</p>';
                    $error_message .= '<p><strong>What to do:</strong></p>';
                    $error_message .= '<ul style="line-height: 1.8;">';
                    $error_message .= '<li>Go to <strong>Daily Report</strong> page</li>';
                    $error_message .= '<li>Select signers for this date</li>';
                    $error_message .= '<li>Submit for verification</li>';
                    $error_message .= '<li>Wait for superadmin approval</li>';
                    $error_message .= '</ul>';
                }
                
                $error_message .= '<div style="margin-top: 20px; padding: 15px; background: #dbeafe; border-left: 4px solid #3b82f6; border-radius: 4px;">';
                $error_message .= '<strong>ℹ️ Note:</strong> Only verified reports can be exported to PDF. This ensures all signers have been approved by superadmin.';
                $error_message .= '</div>';
                $error_message .= '<div style="margin-top: 20px; text-align: center;">';
                $error_message .= '<a href="' . base_url('verification/history') . '" style="display: inline-block; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; margin-right: 10px;">← Back to History</a>';
                $error_message .= '<a href="' . base_url('setreport') . '" style="display: inline-block; padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 6px; font-weight: 500;">Go to Daily Report →</a>';
                $error_message .= '</div>';
                $error_message .= '</div>';
                
                show_error($error_message, 403, 'Report Not Verified');
                return;
            }
            
            log_message('info', "Date {$report_date} is verified, proceeding with PDF generation");
            
            // Get verified signers for this date
            $verified_signers_data = $this->Daily_verification_model->get_verified_signers_for_date($report_date);
            
            // Query process data for this specific date
            $this->db->select("
                MIN(p.id) as process_id,
                p.date as process_date,
                pr.id as printer_db_id,
                pr.printer_id,
                pr.type as printer_type,
                pr.location,
                pr.serial_number,
                pr.ip_address,
                p.personel
            ");
            $this->db->from('process p');
            $this->db->join('printer pr', 'pr.id = p.printer_id', 'left');
            $this->db->where('DATE(p.date)', $report_date);
            $this->db->where('p.status', 'Finish');
            $this->db->group_by('DATE(p.date), pr.id, p.personel');
            $this->db->order_by('pr.printer_id', 'ASC');
            $this->db->limit(1); // Get first printer for this date
            
            $report = $this->db->get()->row();
            
            // Validate report data exists
            if (!$report) {
                log_message('error', "No process data found for date: {$report_date}");
                
                // DEBUG: Check if any process exists for this date
                $this->db->select('COUNT(*) as total');
                $this->db->from('process');
                $this->db->where('DATE(date)', $report_date);
                $debug_count = $this->db->get()->row();
                
                $this->db->select('COUNT(*) as finished');
                $this->db->from('process');
                $this->db->where('DATE(date)', $report_date);
                $this->db->where('status', 'Finish');
                $debug_finished = $this->db->get()->row();
                
                log_message('debug', "Total process for date: " . ($debug_count ? $debug_count->total : 0));
                log_message('debug', "Finished process for date: " . ($debug_finished ? $debug_finished->finished : 0));
                
                // User-friendly error message
                $error_message = '<div style="font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 50px auto;">';
                $error_message .= '<h2 style="color: #ef4444;">❌ No Report Data Available</h2>';
                $error_message .= '<p><strong>Date:</strong> ' . date('d F Y', strtotime($report_date)) . '</p>';
                $error_message .= '<hr style="border: 1px solid #e5e7eb; margin: 20px 0;">';
                $error_message .= '<h3 style="color: #6366f1;">Possible Reasons:</h3>';
                $error_message .= '<ul style="line-height: 1.8;">';
                $error_message .= '<li>No printer maintenance was completed on this date</li>';
                $error_message .= '<li>All processes for this date are still in "Progress" status</li>';
                $error_message .= '<li>Data may have been deleted or not yet entered</li>';
                $error_message .= '</ul>';
                $error_message .= '<hr style="border: 1px solid #e5e7eb; margin: 20px 0;">';
                $error_message .= '<h3 style="color: #6366f1;">What to do:</h3>';
                $error_message .= '<ol style="line-height: 1.8;">';
                $error_message .= '<li>Go to <strong>Daily Report</strong> page and check if data exists for this date</li>';
                $error_message .= '<li>Make sure all processes are marked as <strong>"Finish"</strong></li>';
                $error_message .= '<li>Try selecting a different date that has completed processes</li>';
                $error_message .= '</ol>';
                $error_message .= '<div style="margin-top: 20px; padding: 15px; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 4px;">';
                $error_message .= '<strong>💡 Tip:</strong> Check the Verification History page to see which dates have verified data available for export.';
                $error_message .= '</div>';
                $error_message .= '<div style="margin-top: 20px; text-align: center;">';
                $error_message .= '<a href="' . base_url('verification/history') . '" style="display: inline-block; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 6px; font-weight: 500;">← Back to Verification History</a>';
                $error_message .= '</div>';
                $error_message .= '</div>';
                
                show_error($error_message, 404, 'No Report Data Found');
                return;
            }
            
            log_message('debug', "Found process data for printer: {$report->printer_id}");
            
            // Get all ink/toner usage for this date and printer
            $this->db->select("
                i.name as ink_name,
                p.qty
            ");
            $this->db->from('process p');
            $this->db->join('inks i', 'i.id = p.ink_id', 'left');
            $this->db->where('DATE(p.date)', $report_date);
            $this->db->where('p.printer_id', $report->printer_db_id);
            $this->db->where('p.status', 'Finish');
            $this->db->order_by('i.name', 'ASC');
            
            $inks = $this->db->get()->result();
            
            // Attach inks to report object
            $report->inks = $inks;
            
            log_message('debug', "Found " . count($inks) . " ink records for this report");
            
            // Initialize signers array
            $signers = [];
            
            // CRITICAL: ALWAYS add teknisi from personnel FIRST
            if ($report && !empty($report->personel)) {
                $teknisi = new stdClass();
                $teknisi->id = 0;
                $teknisi->name = $report->personel;
                $teknisi->company = 'PT Samudera Integrasi Gemilang';
                $teknisi->position = 'Teknisi MPS';
                $teknisi->type = 'teknisi';
                $signers[] = $teknisi;
                
                log_message('debug', "Added teknisi from personnel: {$teknisi->name}");
            }
            
            // Add verified signers (vendor, organik1, organik2)
            if ($verified_signers_data && is_array($verified_signers_data)) {
                log_message('info', "Using verified signers for date: {$report_date}");
                
                // Add vendor signer
                if (!empty($verified_signers_data['vendor'])) {
                    $vendor = $this->Signer_model->get_signer_by_id($verified_signers_data['vendor']);
                    if ($vendor) {
                        $signers[] = $vendor;
                        log_message('debug', "Added vendor signer: {$vendor->name}");
                    }
                }
                
                // Add organik1 signer
                if (!empty($verified_signers_data['organik1'])) {
                    $organik1 = $this->Signer_model->get_signer_by_id($verified_signers_data['organik1']);
                    if ($organik1) {
                        $signers[] = $organik1;
                        log_message('debug', "Added organik1 signer: {$organik1->name}");
                    }
                }
                
                // Add organik2 signer
                if (!empty($verified_signers_data['organik2'])) {
                    $organik2 = $this->Signer_model->get_signer_by_id($verified_signers_data['organik2']);
                    if ($organik2) {
                        $signers[] = $organik2;
                        log_message('debug', "Added organik2 signer: {$organik2->name}");
                    }
                }
            } else {
                log_message('warning', "No verified signers found for date: {$report_date}, using default signers");
                
                // Fallback: Use default signers (excluding teknisi as it's already added)
                $default_signers = $this->get_default_signers_without_teknisi();
                $signers = array_merge($signers, $default_signers);
            }
            
            // Validate that we have signers
            if (empty($signers)) {
                log_message('error', "No signers available for date: {$report_date}");
                show_error('No signers available for this report. Please configure signers in Signer Management.', 500);
                return;
            }
            
            log_message('info', "Total signers for PDF: " . count($signers));

            // Check if this is a preview request (for Super Admin)
            $is_preview = $this->input->get('preview') == '1';
            
            // Generate PDF from view
            $html = $this->load->view('report/pdf_report', [
                'report' => $report, 
                'signers' => $signers,
                'is_preview' => $is_preview  // Pass preview mode to view
            ], TRUE);

            // Validate HTML generation
            if (empty($html)) {
                log_message('error', "Failed to load PDF view for date: {$report_date}");
                show_error('Failed to generate PDF view. Please check PDF template configuration.', 500);
                return;
            }

            // Load Dompdf library
            $this->load->library('pdf');
            $this->pdf->loadHtml($html);
            $this->pdf->setPaper('A4', 'portrait');
            $this->pdf->render();

            log_message('info', "Successfully generated PDF for date: {$report_date}" . ($is_preview ? ' (PREVIEW MODE)' : ''));

            // Stream PDF to browser
            $filename = "daily_report_{$report_date}" . ($is_preview ? '_preview' : '') . ".pdf";
            $this->pdf->stream($filename, ["Attachment" => 0]);
            
        } catch (Exception $e) {
            log_message('error', "Exception in print_by_date: " . $e->getMessage());
            log_message('error', "Stack trace: " . $e->getTraceAsString());
            
            show_error(
                'An error occurred while generating the PDF: ' . $e->getMessage() . 
                '<br><br>Please contact administrator if this problem persists.',
                500
            );
        }
    }

    /**
     * ============================================
     * BATCH SUBMIT DAILY SIGNERS
     * ============================================
     * Submit signers untuk RANGE tanggal
     * System creates MULTIPLE daily reports (one per day)
     */
    public function submit_batch_daily_signers() {
        // Set response header
        header('Content-Type: application/json');
        
        try {
            // CRITICAL: Check role - hanya admin yang bisa submit
            $username = $this->session->userdata('username');
            $is_admin = substr($username, -4) === '.cgk';
            
            if (!$is_admin) {
                log_message('error', 'Batch daily signers submit - Access denied for user: ' . $username);
                echo json_encode([
                    'success' => false,
                    'message' => 'Access denied. Admin only.'
                ]);
                return;
            }
            
            // Get POST data
            $period_start = $this->input->post('period_start');
            $period_end = $this->input->post('period_end');
            $vendor_signer = $this->input->post('vendor_signer');
            $organik1_signer = $this->input->post('organik1_signer');
            $organik2_signer = $this->input->post('organik2_signer');
            
            // CRITICAL: Log incoming data
            log_message('debug', 'Batch daily signers - Start: ' . $period_start);
            log_message('debug', 'Batch daily signers - End: ' . $period_end);
            log_message('debug', 'Batch daily signers - Vendor: ' . $vendor_signer);
            log_message('debug', 'Batch daily signers - Organik1: ' . $organik1_signer);
            log_message('debug', 'Batch daily signers - Organik2: ' . $organik2_signer);
            
            // Validation
            if (empty($period_start) || empty($period_end)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Please select date range'
                ]);
                return;
            }
            
            // Validate dates
            if (strtotime($period_end) < strtotime($period_start)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'End date must be after start date'
                ]);
                return;
            }
            
            // At least one signer must be selected
            if (empty($vendor_signer) && empty($organik1_signer) && empty($organik2_signer)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Please select at least one signer'
                ]);
                return;
            }
            
            // Load model
            $this->load->model('Daily_verification_model');
            
            // Get admin info
            $admin_id = $this->session->userdata('user_id');
            $admin_name = $this->session->userdata('username');
            
            // Prepare selected signers data
            $selected_signers = [
                'vendor' => $vendor_signer ?: null,
                'organik1' => $organik1_signer ?: null,
                'organik2' => $organik2_signer ?: null
            ];
            
            // Batch submit - create multiple daily reports
            $result = $this->Daily_verification_model->batch_submit_daily_reports(
                $period_start,
                $period_end,
                $admin_id,
                $admin_name,
                $selected_signers
            );
            
            if ($result['success']) {
                log_message('info', "Batch daily signers submitted - Range: {$period_start} to {$period_end}, Admin: {$admin_name}, Total: {$result['total_days']} days");
                
                echo json_encode([
                    'success' => true,
                    'message' => $result['message'],
                    'created_count' => $result['created_count'],
                    'updated_count' => $result['updated_count'],
                    'total_days' => $result['total_days']
                ]);
            } else {
                log_message('error', "Failed to submit batch daily signers - Range: {$period_start} to {$period_end}");
                
                echo json_encode([
                    'success' => false,
                    'message' => $result['message']
                ]);
            }
        } catch (Exception $e) {
            log_message('error', "Exception in submit_batch_daily_signers: " . $e->getMessage());
            log_message('error', "Stack trace: " . $e->getTraceAsString());
            
            echo json_encode([
                'success' => false,
                'message' => 'System error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * ============================================
     * GET SIGNERS FOR DAILY - AJAX
     * ============================================
     */
    public function get_signers_for_daily() {
        // Load model
        $this->load->model('Signer_model');
        
        // Get active signers by type
        $signers = [
            'vendor' => $this->Signer_model->get_active_signers_by_type('vendor'),
            'organik1' => $this->Signer_model->get_active_signers_by_type('organik1'),
            'organik2' => $this->Signer_model->get_active_signers_by_type('organik2')
        ];
        
        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'signers' => $signers
        ]);
    }

    /**
     * ============================================
     * CHECK BATCH VERIFICATION STATUS
     * ============================================
     */
    public function check_batch_verification_status() {
        // Set JSON header
        header('Content-Type: application/json');
        
        // Get POST data
        $period_start = $this->input->post('period_start');
        $period_end = $this->input->post('period_end');
        
        if (empty($period_start) || empty($period_end)) {
            echo json_encode([
                'success' => false,
                'message' => 'Date range required'
            ]);
            return;
        }
        
        // Load model
        $this->load->model('Daily_verification_model');
        
        // Get all reports in range
        $reports = $this->Daily_verification_model->get_reports_by_date_range($period_start, $period_end);
        
        // Count by status
        $total_days = 0;
        $pending_days = 0;
        $verified_days = 0;
        $rejected_days = 0;
        
        // Calculate days in range
        $start = strtotime($period_start);
        $end = strtotime($period_end);
        $total_days = ceil(($end - $start) / 86400) + 1;
        
        // Count status
        foreach ($reports as $report) {
            if ($report->status === 'pending') {
                $pending_days++;
            } elseif ($report->status === 'verified') {
                $verified_days++;
            } elseif ($report->status === 'rejected') {
                $rejected_days++;
            }
        }
        
        // Not submitted yet
        $not_submitted = $total_days - count($reports);
        
        echo json_encode([
            'success' => true,
            'total_days' => $total_days,
            'pending_days' => $pending_days,
            'verified_days' => $verified_days,
            'rejected_days' => $rejected_days,
            'not_submitted' => $not_submitted,
            'can_export_some' => $verified_days > 0
        ]);
    }

    /**
     * ============================================
     * SUBMIT DAILY SIGNERS VERIFICATION (AJAX)
     * ============================================
     * Submit signers untuk tanggal tertentu
     */
    public function submit_daily_signers_verification() {
        // Set response header
        header('Content-Type: application/json');
        
        try {
            // CRITICAL: Check role - hanya admin yang bisa submit
            $username = $this->session->userdata('username');
            $is_admin = substr($username, -4) === '.cgk';
            
            if (!$is_admin) {
                log_message('error', 'Daily signers submit - Access denied for user: ' . $username);
                echo json_encode([
                    'success' => false,
                    'message' => 'Access denied. Admin only.'
                ]);
                return;
            }
            
            // Get POST data
            $report_date = $this->input->post('report_date');
            $vendor_signer = $this->input->post('vendor_signer');
            $organik1_signer = $this->input->post('organik1_signer');
            $organik2_signer = $this->input->post('organik2_signer');
            
            // CRITICAL: Log incoming data for debugging
            log_message('debug', 'Daily signers submit - Date: ' . $report_date);
            log_message('debug', 'Daily signers submit - Vendor: ' . $vendor_signer);
            log_message('debug', 'Daily signers submit - Organik1: ' . $organik1_signer);
            log_message('debug', 'Daily signers submit - Organik2: ' . $organik2_signer);
            
            // Validation
            if (empty($report_date)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Report date is required'
                ]);
                return;
            }
            
            // At least one signer must be selected
            if (empty($vendor_signer) && empty($organik1_signer) && empty($organik2_signer)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Silakan pilih minimal satu penandatangan'
                ]);
                return;
            }
            
            // Load model
            $this->load->model('Daily_verification_model');
            
            // Get admin info
            $admin_id = $this->session->userdata('user_id');
            $admin_name = $this->session->userdata('username');
            
            // Prepare selected signers data
            $selected_signers = [
                'vendor' => $vendor_signer ?: null,
                'organik1' => $organik1_signer ?: null,
                'organik2' => $organik2_signer ?: null
            ];
            
            // Submit untuk verifikasi
            $result = $this->Daily_verification_model->submit_for_verification(
                $report_date,
                $admin_id,
                $admin_name,
                $selected_signers
            );
            
            if ($result) {
                log_message('info', "Daily signers submitted for verification - Date: {$report_date}, Admin: {$admin_name}");
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Penandatangan berhasil disubmit untuk verifikasi. Superadmin akan mereview segera.'
                ]);
            } else {
                log_message('error', "Failed to submit daily signers - Date: {$report_date}");
                
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal submit penandatangan. Silakan coba lagi atau hubungi administrator.'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', "Exception in submit_daily_signers_verification: " . $e->getMessage());
            log_message('error', "Stack trace: " . $e->getTraceAsString());
            
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * ============================================
     * CHECK DAILY VERIFICATION STATUS (AJAX)
     * ============================================
     */
    public function check_daily_verification_status() {
        // Set JSON header
        header('Content-Type: application/json');
        
        // Get POST data
        $report_date = $this->input->post('report_date');
        
        if (empty($report_date)) {
            echo json_encode([
                'success' => false,
                'has_status' => false,
                'message' => 'Report date is required'
            ]);
            return;
        }
        
        // Load model
        $this->load->model('Daily_verification_model');
        
        // Get verification status
        $status_info = $this->Daily_verification_model->get_verification_status($report_date);
        
        if ($status_info) {
            echo json_encode([
                'success' => true,
                'has_status' => true,
                'status' => $status_info['status'],
                'verified_by' => $status_info['verified_by'] ?? null,
                'verified_at' => $status_info['verified_at'] ?? null,
                'notes' => $status_info['verification_notes'] ?? null
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'has_status' => false,
                'message' => 'No verification status found for this date'
            ]);
        }
    }

    /**
     * ============================================
     * GENERATE PDF (Alternative method)
     * ============================================
     */
    public function generate_pdf() {
        $date = $this->input->get('date');
        
        if (!$date) {
            show_error('Date parameter is required', 400);
            return;
        }
        
        // Load models
        $this->load->model('Ink_model');
        $this->load->model('Replacement_model');
        
        // Get report data to check personnel
        $report = $this->get_report_data($date);
        
        // Initialize signers array
        $signers = [];
        
        // CRITICAL: ALWAYS add teknisi from personnel FIRST
        if ($report && !empty($report->personel)) {
            $teknisi = new stdClass();
            $teknisi->id = 0;
            $teknisi->name = $report->personel;
            $teknisi->company = 'PT Samudera Integrasi Gemilang';
            $teknisi->position = 'Teknisi MPS';
            $teknisi->type = 'teknisi';
            $signers[] = $teknisi;
        }
        
        // Get signers - check for verified signers first
        $this->load->model('Daily_verification_model');
        $verified_report = $this->Daily_verification_model->get_verified_report($date);
        
        if ($verified_report && $verified_report->status === 'verified') {
            $selected_signers = json_decode($verified_report->selected_signers, true);
            
            if ($selected_signers) {
                $this->load->model('Signer_model');
                
                if (!empty($selected_signers['vendor'])) {
                    $vendor = $this->Signer_model->get_signer_by_id($selected_signers['vendor']);
                    if ($vendor) {
                        $signers[] = $vendor;
                    }
                }
                
                if (!empty($selected_signers['organik1'])) {
                    $organik1 = $this->Signer_model->get_signer_by_id($selected_signers['organik1']);
                    if ($organik1) {
                        $signers[] = $organik1;
                    }
                }
                
                if (!empty($selected_signers['organik2'])) {
                    $organik2 = $this->Signer_model->get_signer_by_id($selected_signers['organik2']);
                    if ($organik2) {
                        $signers[] = $organik2;
                    }
                }
            }
        } else {
            // Fallback to default signers (without teknisi since already added)
            $default_signers = $this->get_default_signers_without_teknisi();
            $signers = array_merge($signers, $default_signers);
        }
        
        // Get other data
        $ink_usage = $this->Ink_model->get_ink_usage_by_date($date);
        $replacements = $this->Replacement_model->get_replacements_by_date($date);
        
        // Prepare data
        $data = [
            'title' => 'Daily Report',
            'report' => $report,
            'ink_usage' => $ink_usage,
            'replacements' => $replacements,
            'signers' => $signers
        ];
        
        // Generate PDF
        $this->load->library('pdf');
        $html = $this->load->view('report/pdf_report', $data, true);
        
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        $filename = "Daily_Report_" . date('Ymd', strtotime($date)) . ".pdf";
        $this->pdf->stream($filename, array("Attachment" => false));
    }

    /**
     * ============================================
     * HELPER: Check if user is admin
     * ============================================
     */
    private function is_admin() {
        $username = $this->session->userdata('username');
        return substr($username, -4) === '.cgk';
    }
    
    /**
     * ============================================
     * HELPER: Check if user is superadmin
     * ============================================
     */
    private function is_superadmin() {
        $username = $this->session->userdata('username');
        return substr($username, -3) === '.IT' || substr($username, -6) === '.itspr';
    }

    /**
     * ============================================
     * HELPER: Get report data (untuk generate_pdf)
     * ============================================
     */
    private function get_report_data($date) {
        // Implementasi sesuai kebutuhan
        // Contoh: return $this->Setreport_model->get_by_date($date);
        return null;
    }
    
    /**
     * Calculate current period (11-10)
     * Returns array with period_start and period_end
     */
    private function calculate_current_period() {
        $today = date('Y-m-d');
        $day = (int)date('d');
        $month = (int)date('m');
        $year = (int)date('Y');
        
        if ($day >= 11) {
            // Period dimulai tanggal 11 bulan ini
            $period_start = date('Y-m-d', mktime(0, 0, 0, $month, 11, $year));
            
            // Period berakhir tanggal 10 bulan depan
            $next_month = $month + 1;
            $next_year = $year;
            if ($next_month > 12) {
                $next_month = 1;
                $next_year++;
            }
            $period_end = date('Y-m-d', mktime(0, 0, 0, $next_month, 10, $next_year));
        } else {
            // Period dimulai tanggal 11 bulan lalu
            $prev_month = $month - 1;
            $prev_year = $year;
            if ($prev_month < 1) {
                $prev_month = 12;
                $prev_year--;
            }
            $period_start = date('Y-m-d', mktime(0, 0, 0, $prev_month, 11, $prev_year));
            
            // Period berakhir tanggal 10 bulan ini
            $period_end = date('Y-m-d', mktime(0, 0, 0, $month, 10, $year));
        }
        
        return [
            'period_start' => $period_start,
            'period_end' => $period_end,
            'period_label' => date('d M Y', strtotime($period_start)) . ' - ' . date('d M Y', strtotime($period_end))
        ];
    }

    /**
     * Get available periods for selection
     * Returns last 3 periods and current period
     */
    public function get_available_periods() {
        header('Content-Type: application/json');
        
        $periods = [];
        
        // Get current period
        $current = $this->calculate_current_period();
        $periods[] = $current;
        
        // Get previous 2 periods
        for ($i = 1; $i <= 2; $i++) {
            $base_date = date('Y-m-d', strtotime($current['period_start'] . " -$i month"));
            $day = (int)date('d', strtotime($base_date));
            $month = (int)date('m', strtotime($base_date));
            $year = (int)date('Y', strtotime($base_date));
            
            if ($day >= 11) {
                $period_start = date('Y-m-d', mktime(0, 0, 0, $month, 11, $year));
                $next_month = $month + 1;
                $next_year = $year;
                if ($next_month > 12) {
                    $next_month = 1;
                    $next_year++;
                }
                $period_end = date('Y-m-d', mktime(0, 0, 0, $next_month, 10, $next_year));
            } else {
                $prev_month = $month - 1;
                $prev_year = $year;
                if ($prev_month < 1) {
                    $prev_month = 12;
                    $prev_year--;
                }
                $period_start = date('Y-m-d', mktime(0, 0, 0, $prev_month, 11, $prev_year));
                $period_end = date('Y-m-d', mktime(0, 0, 0, $month, 10, $year));
            }
            
            $periods[] = [
                'period_start' => $period_start,
                'period_end' => $period_end,
                'period_label' => date('d M Y', strtotime($period_start)) . ' - ' . date('d M Y', strtotime($period_end))
            ];
        }
        
        echo json_encode([
            'success' => true,
            'periods' => $periods
        ]);
    }

    /**
     * Submit daily signers untuk PERIODE
     * Modified version
     */
    public function submit_daily_signers_verification_period() {
        header('Content-Type: application/json');
        
        try {
            // Check role
            $username = $this->session->userdata('username');
            $is_admin = substr($username, -4) === '.cgk';
            
            if (!$is_admin) {
                log_message('error', 'Daily signers period submit - Access denied for user: ' . $username);
                echo json_encode([
                    'success' => false,
                    'message' => 'Access denied. Admin only.'
                ]);
                return;
            }
            
            // Get POST data
            $period_start = $this->input->post('period_start');
            $period_end = $this->input->post('period_end');
            $vendor_signer = $this->input->post('vendor_signer');
            $organik1_signer = $this->input->post('organik1_signer');
            $organik2_signer = $this->input->post('organik2_signer');
            
            // Log incoming data
            log_message('debug', 'Daily signers period submit - Period: ' . $period_start . ' to ' . $period_end);
            log_message('debug', 'Daily signers period submit - Vendor: ' . $vendor_signer);
            log_message('debug', 'Daily signers period submit - Organik1: ' . $organik1_signer);
            log_message('debug', 'Daily signers period submit - Organik2: ' . $organik2_signer);
            
            // Validation
            if (empty($period_start) || empty($period_end)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Period start and end dates are required'
                ]);
                return;
            }
            
            // At least one signer must be selected
            if (empty($vendor_signer) && empty($organik1_signer) && empty($organik2_signer)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Silakan pilih minimal satu penandatangan'
                ]);
                return;
            }
            
            // Load model
            $this->load->model('Daily_verification_model');
            
            // Get admin info
            $admin_id = $this->session->userdata('user_id');
            $admin_name = $this->session->userdata('username');
            
            // Prepare selected signers data
            $selected_signers = [
                'vendor' => $vendor_signer ?: null,
                'organik1' => $organik1_signer ?: null,
                'organik2' => $organik2_signer ?: null
            ];
            
            // Submit untuk verifikasi PERIODE
            $result = $this->Daily_verification_model->submit_for_verification_period(
                $period_start,
                $period_end,
                $admin_id,
                $admin_name,
                $selected_signers
            );
            
            if ($result) {
                $period_label = date('d M Y', strtotime($period_start)) . ' - ' . date('d M Y', strtotime($period_end));
                log_message('info', "Daily signers submitted for period: {$period_label}, Admin: {$admin_name}");
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Penandatangan untuk periode ' . $period_label . ' berhasil disubmit untuk verifikasi.'
                ]);
            } else {
                log_message('error', "Failed to submit daily signers for period: {$period_start} to {$period_end}");
                
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal submit penandatangan. Silakan coba lagi atau hubungi administrator.'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', "Exception in submit_daily_signers_verification_period: " . $e->getMessage());
            log_message('error', "Stack trace: " . $e->getTraceAsString());
            
            echo json_encode([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Check verification status by period
     */
    public function check_daily_verification_status_period() {
        header('Content-Type: application/json');
        
        $period_start = $this->input->post('period_start');
        $period_end = $this->input->post('period_end');
        
        if (empty($period_start) || empty($period_end)) {
            echo json_encode([
                'success' => false,
                'has_status' => false,
                'message' => 'Period dates are required'
            ]);
            return;
        }
        
        $this->load->model('Daily_verification_model');
        
        $status_info = $this->Daily_verification_model->get_verification_status_by_period($period_start, $period_end);
        
        if ($status_info) {
            echo json_encode([
                'success' => true,
                'has_status' => true,
                'status' => $status_info['status'],
                'verified_by' => $status_info['verified_by'] ?? null,
                'verified_at' => $status_info['verified_at'] ?? null,
                'notes' => $status_info['verification_notes'] ?? null,
                'period_label' => $status_info['period_label'] ?? null
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'has_status' => false,
                'message' => 'No verification status found for this period'
            ]);
        }
    }
}