<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monthly_verification_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Submit report untuk verifikasi
     */
    public function submit_report($data) {
        return $this->db->insert('monthly_reports', $data);
    }

    /**
     * Get reports untuk verifikasi berdasarkan status
     */
    public function get_reports_for_verification($status = 'pending') {
        $this->db->select('*');
        $this->db->from('monthly_reports');
        $this->db->where('status', $status);
        $this->db->order_by('submitted_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get detail report by ID
     */
    public function get_report_detail($id) {
        $this->db->select('*');
        $this->db->from('monthly_reports');
        $this->db->where('id', $id);
        return $this->db->get()->row();
    }

    /**
     * Approve report
     */
    public function approve_report($report_id, $superadmin_id, $superadmin_name, $notes = null) {
        $this->db->trans_start();

        // Update status di monthly_reports
        $update_data = [
            'status'              => 'verified',
            'verified_by'         => $superadmin_id,
            'verified_at'         => date('Y-m-d H:i:s'),
            'verification_notes'  => $notes
        ];
        
        $this->db->where('id', $report_id);
        $this->db->update('monthly_reports', $update_data);

        // Insert ke log history
        $report = $this->get_report_detail($report_id);
        
        if ($report) {
            $log_data = [
                'report_id'           => $report_id,
                'report_number'       => $report->report_number,
                'admin_id'            => $report->admin_id,
                'admin_name'          => $report->admin_name,
                'from_date'           => $report->from_date,
                'to_date'             => $report->to_date,
                'rental_data'         => $report->rental_data,
                'printer_count_used'  => $report->printer_count_used,
                'status'              => 'verified',
                'verified_by'         => $superadmin_id,
                'verified_by_name'    => $superadmin_name,
                'verified_at'         => date('Y-m-d H:i:s'),
                'verification_notes'  => $notes
            ];
            
            $this->db->insert('monthly_verification_logs', $log_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Reject report
     */
    public function reject_report($report_id, $superadmin_id, $superadmin_name, $notes) {
        $this->db->trans_start();

        // Update status di monthly_reports
        $update_data = [
            'status'              => 'rejected',
            'verified_by'         => $superadmin_id,
            'verified_at'         => date('Y-m-d H:i:s'),
            'verification_notes'  => $notes
        ];
        
        $this->db->where('id', $report_id);
        $this->db->update('monthly_reports', $update_data);

        // Insert ke log history
        $report = $this->get_report_detail($report_id);
        
        if ($report) {
            $log_data = [
                'report_id'           => $report_id,
                'report_number'       => $report->report_number,
                'admin_id'            => $report->admin_id,
                'admin_name'          => $report->admin_name,
                'from_date'           => $report->from_date,
                'to_date'             => $report->to_date,
                'rental_data'         => $report->rental_data,
                'printer_count_used'  => $report->printer_count_used,
                'status'              => 'rejected',
                'verified_by'         => $superadmin_id,
                'verified_by_name'    => $superadmin_name,
                'verified_at'         => date('Y-m-d H:i:s'),
                'verification_notes'  => $notes
            ];
            
            $this->db->insert('monthly_verification_logs', $log_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Count reports by status
     */
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('monthly_reports');
    }

    /**
     * Get verification status for date range
     */
    public function get_verification_status($from_date, $to_date) {
        $this->db->select('status, verified_by, verified_at, verification_notes');
        $this->db->from('monthly_reports');
        $this->db->where('from_date', $from_date);
        $this->db->where('to_date', $to_date);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        $result = $this->db->get()->row();
        
        return $result ? (array)$result : null;
    }

    /**
     * Get verified report untuk export PDF
     */
    public function get_verified_report($from_date, $to_date) {
        $this->db->select('*');
        $this->db->from('monthly_reports');
        $this->db->where('from_date', $from_date);
        $this->db->where('to_date', $to_date);
        $this->db->where('status', 'verified');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row();
    }

    /**
     * Update export date
     */
    public function update_export_date($report_id, $user_id) {
        $data = [
            'export_date' => date('Y-m-d H:i:s'),
            'exported_by' => $user_id
        ];
        
        $this->db->where('id', $report_id);
        return $this->db->update('monthly_verification_logs', $data);
    }

    /**
     * Get verification logs (history)
     */
    public function get_verification_logs($from_date = null, $to_date = null, $status = null) {
        $this->db->select('*');
        $this->db->from('monthly_verification_logs');
        
        if (!empty($from_date)) {
            $this->db->where('from_date >=', $from_date);
        }
        
        if (!empty($to_date)) {
            $this->db->where('to_date <=', $to_date);
        }
        
        if (!empty($status)) {
            $this->db->where('status', $status);
        }
        
        $this->db->order_by('verified_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get log detail by ID
     */
    public function get_log_detail($log_id) {
        $this->db->select('*');
        $this->db->from('monthly_verification_logs');
        $this->db->where('id', $log_id);
        return $this->db->get()->row();
    }
}