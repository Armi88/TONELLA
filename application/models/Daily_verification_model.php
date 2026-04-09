<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Daily Verification Model
 * Model untuk mengelola verifikasi daily report signers
 * 
 * @package Ink_Monitoring
 * @subpackage Models
 * @category Verification
 * @author Varian
 * @version 2.0
 * @updated 2025-11-26
 */
class Daily_verification_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ============================================
    // BASIC VERIFICATION METHODS
    // ============================================

    /**
     * Submit daily report untuk verifikasi (LEGACY - single date)
     */
    public function submit_report($data) {
        return $this->db->insert('daily_reports', $data);
    }

    /**
     * Submit daily signers untuk verifikasi (LEGACY - single date)
     * 
     * @param string $report_date Tanggal report
     * @param int $admin_id ID admin yang submit
     * @param string $admin_name Nama admin yang submit
     * @param array $selected_signers Array signers yang dipilih
     * @return bool Success status
     */
    public function submit_for_verification($report_date, $admin_id, $admin_name, $selected_signers) {
        if (empty($report_date) || empty($admin_id) || empty($admin_name)) {
            log_message('error', 'submit_for_verification: Missing required parameters');
            return false;
        }
        
        if (empty($selected_signers['vendor']) && 
            empty($selected_signers['organik1']) && 
            empty($selected_signers['organik2'])) {
            log_message('error', 'submit_for_verification: No signers selected');
            return false;
        }
        
        try {
            $this->db->trans_start();
            
            $existing = $this->check_existing_report($admin_id, $report_date);
            
            if ($existing) {
                $update_data = [
                    'selected_signers' => json_encode($selected_signers),
                    'status' => 'pending',
                    'submitted_at' => date('Y-m-d H:i:s'),
                    'verification_notes' => null,
                    'verified_by' => null,
                    'verified_at' => null
                ];
                
                $this->db->where('id', $existing->id);
                $this->db->update('daily_reports', $update_data);
                
                log_message('info', "Updated existing daily report for date: {$report_date}");
            } else {
                $report_number = 'DAILY-' . date('Ymd') . '-' . str_pad($admin_id, 4, '0', STR_PAD_LEFT) . '-' . uniqid();
                
                $insert_data = [
                    'report_number' => $report_number,
                    'report_date' => $report_date,
                    'admin_id' => $admin_id,
                    'admin_name' => $admin_name,
                    'selected_signers' => json_encode($selected_signers),
                    'status' => 'pending',
                    'submitted_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->insert('daily_reports', $insert_data);
                
                log_message('info', "Inserted new daily report: {$report_number} for date: {$report_date}");
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'submit_for_verification: Transaction failed');
                return false;
            }
            
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'submit_for_verification exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all reports dengan filter
     */
    public function get_all_reports($filters = []) {
        $this->db->select('*');
        $this->db->from('daily_reports');
        
        if (isset($filters['status']) && !empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        
        if (isset($filters['date_from']) && !empty($filters['date_from'])) {
            $this->db->where('report_date >=', $filters['date_from']);
        }
        
        if (isset($filters['date_to']) && !empty($filters['date_to'])) {
            $this->db->where('report_date <=', $filters['date_to']);
        }
        
        if (isset($filters['admin_id']) && !empty($filters['admin_id'])) {
            $this->db->where('admin_id', $filters['admin_id']);
        }
        
        $this->db->order_by('submitted_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get detail report by ID
     */
    public function get_report_detail($id) {
        $this->db->select('*');
        $this->db->from('daily_reports');
        $this->db->where('id', $id);
        return $this->db->get()->row();
    }

    /**
     * Approve report
     */
    public function approve_report($report_id, $superadmin_id, $superadmin_name, $notes = null) {
        $this->db->trans_start();

        $update_data = [
            'status' => 'verified',
            'verified_by' => $superadmin_id,
            'verified_at' => date('Y-m-d H:i:s'),
            'verification_notes' => $notes
        ];
        
        $this->db->where('id', $report_id);
        $this->db->update('daily_reports', $update_data);

        $report = $this->get_report_detail($report_id);
        
        if ($report) {
            $log_data = [
                'report_id' => $report_id,
                'report_number' => $report->report_number,
                'admin_id' => $report->admin_id,
                'admin_name' => $report->admin_name,
                'report_date' => $report->report_date,
                'selected_signers' => $report->selected_signers,
                'status' => 'verified',
                'verified_by' => $superadmin_id,
                'verified_by_name' => $superadmin_name,
                'verified_at' => date('Y-m-d H:i:s'),
                'verification_notes' => $notes
            ];
            
            $this->db->insert('daily_verification_logs', $log_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Reject report
     */
    public function reject_report($report_id, $superadmin_id, $superadmin_name, $notes) {
        $this->db->trans_start();

        $update_data = [
            'status' => 'rejected',
            'verified_by' => $superadmin_id,
            'verified_at' => date('Y-m-d H:i:s'),
            'verification_notes' => $notes
        ];
        
        $this->db->where('id', $report_id);
        $this->db->update('daily_reports', $update_data);

        $report = $this->get_report_detail($report_id);
        
        if ($report) {
            $log_data = [
                'report_id' => $report_id,
                'report_number' => $report->report_number,
                'admin_id' => $report->admin_id,
                'admin_name' => $report->admin_name,
                'report_date' => $report->report_date,
                'selected_signers' => $report->selected_signers,
                'status' => 'rejected',
                'verified_by' => $superadmin_id,
                'verified_by_name' => $superadmin_name,
                'verified_at' => date('Y-m-d H:i:s'),
                'verification_notes' => $notes
            ];
            
            $this->db->insert('daily_verification_logs', $log_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Count reports by status
     */
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('daily_reports');
    }

    /**
     * Get verification status for specific date
     */
    public function get_verification_status($report_date) {
        $this->db->select('status, verified_by, verified_at, verification_notes');
        $this->db->from('daily_reports');
        $this->db->where('report_date', $report_date);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get()->row();
        
        return $result ? (array)$result : null;
    }

    /**
     * Get verified report untuk export PDF
     */
    public function get_verified_report($report_date) {
        $this->db->select('*');
        $this->db->from('daily_reports');
        $this->db->where('report_date', $report_date);
        $this->db->where('status', 'verified');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row();
    }

    /**
     * Get verification logs with filters
     */
    public function get_verification_logs($filters = []) {
        $this->db->select('daily_reports.*, users.username as verified_by_name');
        $this->db->from('daily_reports');
        $this->db->join('users', 'users.id = daily_reports.verified_by', 'left');
        $this->db->where_in('daily_reports.status', ['verified', 'rejected']);
        
        if (isset($filters['admin_id']) && $filters['admin_id']) {
            $this->db->where('daily_reports.admin_id', $filters['admin_id']);
        }
        
        if (isset($filters['status']) && $filters['status'] !== 'all' && !empty($filters['status'])) {
            $this->db->where('daily_reports.status', $filters['status']);
        }
        
        if (isset($filters['date_from']) && $filters['date_from']) {
            $this->db->where('daily_reports.report_date >=', $filters['date_from']);
        }
        if (isset($filters['date_to']) && $filters['date_to']) {
            $this->db->where('daily_reports.report_date <=', $filters['date_to']);
        }
        
        $this->db->order_by('daily_reports.verified_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Check if report already exists
     */
    public function check_existing_report($admin_id, $report_date) {
        $this->db->select('*');
        $this->db->from('daily_reports');
        $this->db->where('admin_id', $admin_id);
        $this->db->where('report_date', $report_date);
        $this->db->where_in('status', ['pending', 'verified']);
        
        return $this->db->get()->row();
    }

    /**
     * Get statistics untuk dashboard
     */
    public function get_statistics() {
        $stats = [
            'total' => $this->db->count_all('daily_reports'),
            'pending' => $this->count_by_status('pending'),
            'verified' => $this->count_by_status('verified'),
            'rejected' => $this->count_by_status('rejected')
        ];
        
        return $stats;
    }

    // ============================================
    // BATCH SUBMIT METHODS - PER DAY SYSTEM
    // ============================================

    /**
     * Submit signers untuk MULTIPLE dates sekaligus
     * Create separate daily report untuk setiap tanggal
     * 
     * @param string $period_start Start date
     * @param string $period_end End date
     * @param int $admin_id Admin ID
     * @param string $admin_name Admin username
     * @param array $selected_signers Signers yang dipilih
     * @return array Result dengan success, counts, message
     */
    public function batch_submit_daily_reports($period_start, $period_end, $admin_id, $admin_name, $selected_signers) {
        if (empty($period_start) || empty($period_end) || empty($admin_id) || empty($admin_name)) {
            log_message('error', 'batch_submit_daily_reports: Missing required parameters');
            return [
                'success' => false,
                'message' => 'Missing required parameters',
                'created_count' => 0,
                'updated_count' => 0,
                'failed_count' => 0
            ];
        }
        
        if (empty($selected_signers['vendor']) && 
            empty($selected_signers['organik1']) && 
            empty($selected_signers['organik2'])) {
            log_message('error', 'batch_submit_daily_reports: No signers selected');
            return [
                'success' => false,
                'message' => 'Please select at least one signer',
                'created_count' => 0,
                'updated_count' => 0,
                'failed_count' => 0
            ];
        }
        
        try {
            $this->db->trans_start();
            
            $created_count = 0;
            $updated_count = 0;
            $failed_count = 0;
            
            $current_date = strtotime($period_start);
            $end_date = strtotime($period_end);
            
            while ($current_date <= $end_date) {
                $date_string = date('Y-m-d', $current_date);
                
                $existing = $this->check_existing_report($admin_id, $date_string);
                
                if ($existing) {
                    $update_data = [
                        'selected_signers' => json_encode($selected_signers),
                        'status' => 'pending',
                        'submitted_at' => date('Y-m-d H:i:s'),
                        'verification_notes' => null,
                        'verified_by' => null,
                        'verified_at' => null
                    ];
                    
                    $this->db->where('id', $existing->id);
                    $this->db->update('daily_reports', $update_data);
                    
                    $updated_count++;
                    log_message('info', "Updated daily report for date: {$date_string}");
                } else {
                    $report_number = 'DAILY-' . date('Ymd', $current_date) . '-' . str_pad($admin_id, 4, '0', STR_PAD_LEFT) . '-' . uniqid();
                    
                    $insert_data = [
                        'report_number' => $report_number,
                        'report_date' => $date_string,
                        'admin_id' => $admin_id,
                        'admin_name' => $admin_name,
                        'selected_signers' => json_encode($selected_signers),
                        'status' => 'pending',
                        'submitted_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $this->db->insert('daily_reports', $insert_data);
                    
                    $created_count++;
                    log_message('info', "Created daily report: {$report_number} for date: {$date_string}");
                }
                
                $current_date = strtotime('+1 day', $current_date);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'batch_submit_daily_reports: Transaction failed');
                return [
                    'success' => false,
                    'message' => 'Transaction failed',
                    'created_count' => 0,
                    'updated_count' => 0,
                    'failed_count' => 1
                ];
            }
            
            $total_days = $created_count + $updated_count;
            
            $message = "Successfully submitted signers for {$total_days} day(s)";
            if ($created_count > 0 && $updated_count > 0) {
                $message .= " ({$created_count} new, {$updated_count} updated)";
            } elseif ($created_count > 0) {
                $message .= " ({$created_count} new reports)";
            } elseif ($updated_count > 0) {
                $message .= " ({$updated_count} reports updated)";
            }
            
            return [
                'success' => true,
                'message' => $message,
                'created_count' => $created_count,
                'updated_count' => $updated_count,
                'failed_count' => $failed_count,
                'total_days' => $total_days
            ];
            
        } catch (Exception $e) {
            log_message('error', 'batch_submit_daily_reports exception: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
                'created_count' => 0,
                'updated_count' => 0,
                'failed_count' => 1
            ];
        }
    }

    /**
     * Check if specific date is verified
     * 
     * @param string $report_date Date to check
     * @return bool TRUE if verified, FALSE otherwise
     */
    public function is_date_verified($report_date) {
        $this->db->select('status');
        $this->db->from('daily_reports');
        $this->db->where('report_date', $report_date);
        $this->db->where('status', 'verified');
        $this->db->limit(1);
        
        $result = $this->db->get()->row();
        
        return $result ? true : false;
    }

    /**
     * Get verified signers for specific date
     * 
     * @param string $report_date Date
     * @return array Signers array or NULL
     */
    public function get_verified_signers_for_date($report_date) {
        $this->db->select('selected_signers');
        $this->db->from('daily_reports');
        $this->db->where('report_date', $report_date);
        $this->db->where('status', 'verified');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get()->row();
        
        if ($result && !empty($result->selected_signers)) {
            return json_decode($result->selected_signers, true);
        }
        
        return null;
    }

    /**
     * Count pending reports dalam date range
     * 
     * @param string $date_from Start date
     * @param string $date_to End date
     * @return int Count
     */
    public function count_pending_in_range($date_from, $date_to) {
        $this->db->from('daily_reports');
        $this->db->where('status', 'pending');
        $this->db->where('report_date >=', $date_from);
        $this->db->where('report_date <=', $date_to);
        
        return $this->db->count_all_results();
    }

    /**
     * Get reports grouped by date range
     * 
     * @param string $date_from Start date
     * @param string $date_to End date
     * @param string $status Optional status filter
     * @return array Reports
     */
    public function get_reports_by_date_range($date_from, $date_to, $status = null) {
        $this->db->select('*');
        $this->db->from('daily_reports');
        $this->db->where('report_date >=', $date_from);
        $this->db->where('report_date <=', $date_to);
        
        if ($status) {
            $this->db->where('status', $status);
        }
        
        $this->db->order_by('report_date', 'DESC');
        
        return $this->db->get()->result();
    }

    // ============================================
    // BULK APPROVE METHODS
    // ============================================

    /**
     * Bulk approve multiple reports sekaligus
     * 
     * @param array $report_ids Array of report IDs
     * @param int $superadmin_id Superadmin ID
     * @param string $superadmin_name Superadmin username
     * @param string $notes Optional notes
     * @return array Result dengan counts dan messages
     */
    public function bulk_approve_reports($report_ids, $superadmin_id, $superadmin_name, $notes = null) {
        if (empty($report_ids) || !is_array($report_ids)) {
            log_message('error', 'bulk_approve_reports: Invalid report_ids');
            return [
                'success' => false,
                'message' => 'Invalid report IDs',
                'approved_count' => 0,
                'failed_count' => 0,
                'failed_reports' => []
            ];
        }
        
        try {
            $this->db->trans_start();
            
            $approved_count = 0;
            $failed_count = 0;
            $failed_reports = [];
            
            foreach ($report_ids as $report_id) {
                $report_id = (int)$report_id;
                
                if ($report_id <= 0) {
                    $failed_count++;
                    $failed_reports[] = [
                        'id' => $report_id,
                        'reason' => 'Invalid ID'
                    ];
                    continue;
                }
                
                $report = $this->get_report_detail($report_id);
                
                if (!$report) {
                    $failed_count++;
                    $failed_reports[] = [
                        'id' => $report_id,
                        'reason' => 'Report not found'
                    ];
                    log_message('warning', "Bulk approve: Report ID {$report_id} not found");
                    continue;
                }
                
                if ($report->status !== 'pending') {
                    log_message('info', "Bulk approve: Skipping report ID {$report_id} - status is {$report->status}");
                    continue;
                }
                
                $update_data = [
                    'status' => 'verified',
                    'verified_by' => $superadmin_id,
                    'verified_at' => date('Y-m-d H:i:s'),
                    'verification_notes' => $notes
                ];
                
                $this->db->where('id', $report_id);
                $this->db->update('daily_reports', $update_data);
                
                $log_data = [
                    'report_id' => $report_id,
                    'report_number' => $report->report_number,
                    'admin_id' => $report->admin_id,
                    'admin_name' => $report->admin_name,
                    'report_date' => $report->report_date,
                    'selected_signers' => $report->selected_signers,
                    'status' => 'verified',
                    'verified_by' => $superadmin_id,
                    'verified_by_name' => $superadmin_name,
                    'verified_at' => date('Y-m-d H:i:s'),
                    'verification_notes' => $notes
                ];
                
                $this->db->insert('daily_verification_logs', $log_data);
                
                $approved_count++;
                log_message('info', "Bulk approved report ID: {$report_id}");
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'bulk_approve_reports: Transaction failed');
                return [
                    'success' => false,
                    'message' => 'Transaction failed',
                    'approved_count' => 0,
                    'failed_count' => count($report_ids),
                    'failed_reports' => []
                ];
            }
            
            $message = "Successfully approved {$approved_count} report(s)";
            if ($failed_count > 0) {
                $message .= " ({$failed_count} failed)";
            }
            
            return [
                'success' => true,
                'message' => $message,
                'approved_count' => $approved_count,
                'failed_count' => $failed_count,
                'failed_reports' => $failed_reports
            ];
            
        } catch (Exception $e) {
            log_message('error', 'bulk_approve_reports exception: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
                'approved_count' => 0,
                'failed_count' => count($report_ids),
                'failed_reports' => []
            ];
        }
    }

    /**
     * Get multiple reports by IDs
     * 
     * @param array $report_ids Array of report IDs
     * @return array Reports
     */
    public function get_multiple_reports($report_ids) {
        if (empty($report_ids) || !is_array($report_ids)) {
            return [];
        }
        
        $this->db->select('*');
        $this->db->from('daily_reports');
        $this->db->where_in('id', $report_ids);
        $this->db->where('status', 'pending');
        $this->db->order_by('report_date', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Count pending reports untuk bulk approve
     * 
     * @param array $filters Optional filters
     * @return int Count
     */
    public function count_pending_for_bulk($filters = []) {
        $this->db->from('daily_reports');
        $this->db->where('status', 'pending');
        
        if (isset($filters['date_from']) && $filters['date_from']) {
            $this->db->where('report_date >=', $filters['date_from']);
        }
        
        if (isset($filters['date_to']) && $filters['date_to']) {
            $this->db->where('report_date <=', $filters['date_to']);
        }
        
        if (isset($filters['admin_id']) && $filters['admin_id']) {
            $this->db->where('admin_id', $filters['admin_id']);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Bulk reject multiple reports sekaligus
     * 
     * @param array $report_ids Array of report IDs
     * @param int $superadmin_id Superadmin ID
     * @param string $superadmin_name Superadmin username
     * @param string $notes Rejection notes (REQUIRED)
     * @return array Result dengan counts dan messages
     */
    public function bulk_reject_reports($report_ids, $superadmin_id, $superadmin_name, $notes) {
        if (empty($report_ids) || !is_array($report_ids)) {
            log_message('error', 'bulk_reject_reports: Invalid report_ids');
            return [
                'success' => false,
                'message' => 'Invalid report IDs',
                'rejected_count' => 0,
                'failed_count' => 0,
                'failed_reports' => []
            ];
        }
        
        // CRITICAL: Notes wajib untuk reject
        if (empty($notes) || trim($notes) === '') {
            log_message('error', 'bulk_reject_reports: Notes are required');
            return [
                'success' => false,
                'message' => 'Rejection notes are required',
                'rejected_count' => 0,
                'failed_count' => 0,
                'failed_reports' => []
            ];
        }
        
        try {
            $this->db->trans_start();
            
            $rejected_count = 0;
            $failed_count = 0;
            $failed_reports = [];
            
            foreach ($report_ids as $report_id) {
                $report_id = (int)$report_id;
                
                if ($report_id <= 0) {
                    $failed_count++;
                    $failed_reports[] = [
                        'id' => $report_id,
                        'reason' => 'Invalid ID'
                    ];
                    continue;
                }
                
                // Get report detail
                $report = $this->get_report_detail($report_id);
                
                if (!$report) {
                    $failed_count++;
                    $failed_reports[] = [
                        'id' => $report_id,
                        'reason' => 'Report not found'
                    ];
                    log_message('warning', "Bulk reject: Report ID {$report_id} not found");
                    continue;
                }
                
                // Skip if not pending
                if ($report->status !== 'pending') {
                    log_message('info', "Bulk reject: Skipping report ID {$report_id} - status is {$report->status}");
                    continue;
                }
                
                // Update report to rejected
                $update_data = [
                    'status' => 'rejected',
                    'verified_by' => $superadmin_id,
                    'verified_at' => date('Y-m-d H:i:s'),
                    'verification_notes' => $notes
                ];
                
                $this->db->where('id', $report_id);
                $this->db->update('daily_reports', $update_data);
                
                // Insert log
                $log_data = [
                    'report_id' => $report_id,
                    'report_number' => $report->report_number,
                    'admin_id' => $report->admin_id,
                    'admin_name' => $report->admin_name,
                    'report_date' => $report->report_date,
                    'selected_signers' => $report->selected_signers,
                    'status' => 'rejected',
                    'verified_by' => $superadmin_id,
                    'verified_by_name' => $superadmin_name,
                    'verified_at' => date('Y-m-d H:i:s'),
                    'verification_notes' => $notes
                ];
                
                $this->db->insert('daily_verification_logs', $log_data);
                
                $rejected_count++;
                log_message('info', "Bulk rejected report ID: {$report_id}");
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                log_message('error', 'bulk_reject_reports: Transaction failed');
                return [
                    'success' => false,
                    'message' => 'Transaction failed',
                    'rejected_count' => 0,
                    'failed_count' => count($report_ids),
                    'failed_reports' => []
                ];
            }
            
            $message = "Successfully rejected {$rejected_count} report(s)";
            if ($failed_count > 0) {
                $message .= " ({$failed_count} failed)";
            }
            
            return [
                'success' => true,
                'message' => $message,
                'rejected_count' => $rejected_count,
                'failed_count' => $failed_count,
                'failed_reports' => $failed_reports
            ];
            
        } catch (Exception $e) {
            log_message('error', 'bulk_reject_reports exception: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
                'rejected_count' => 0,
                'failed_count' => count($report_ids),
                'failed_reports' => []
            ];
        }
    }
}