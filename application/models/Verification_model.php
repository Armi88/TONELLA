<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ============================================
 * VERIFICATION MODEL
 * ============================================
 * Model untuk mengelola combined verification logs
 * 
 * Features:
 * - Get combined verification logs (daily + monthly)
 * - Get statistics
 * - Filter by report type, status, date range, admin
 * 
 * @author Varian
 * @created 2025-11-17
 */
class Verification_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * ============================================
     * GET COMBINED VERIFICATION LOGS
     * ============================================
     * Menggabungkan logs dari daily dan monthly verification
     * 
     * @param array $filters Filter options
     * @return array Combined logs
     */
    public function get_combined_verification_logs($filters = []) {
        $logs = [];
        
        // ============================================
        // GET MONTHLY VERIFICATION LOGS
        // ============================================
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'monthly') {
            
            $this->db->select('
                mvl.*,
                "monthly" as report_type,
                mr.from_date,
                mr.to_date
            ');
            $this->db->from('monthly_verification_logs mvl');
            $this->db->join('monthly_reports mr', 'mvl.report_id = mr.id', 'left');
            
            // Apply filters
            if (isset($filters['status'])) {
                $this->db->where('mvl.status', $filters['status']);
            }
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(mvl.verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(mvl.verified_at) <=', $filters['date_to']);
            }
            
            // ✅ Filter by admin_id if provided
            if (isset($filters['admin_id'])) {
                $this->db->where('mvl.admin_id', $filters['admin_id']);
            }
            
            $this->db->order_by('mvl.verified_at', 'DESC');
            $monthly_logs = $this->db->get()->result();
            
            foreach ($monthly_logs as $log) {
                $log->report_type = 'monthly';
            }
            
            $logs = array_merge($logs, $monthly_logs);
        }
        
        // ============================================
        // GET DAILY VERIFICATION LOGS
        // ============================================
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'daily') {
            
            $this->db->select('
                dvl.*,
                "daily" as report_type,
                dr.report_date as from_date,
                dr.report_date as to_date
            ');
            $this->db->from('daily_verification_logs dvl');
            $this->db->join('daily_reports dr', 'dvl.report_id = dr.id', 'left');
            
            // Apply filters
            if (isset($filters['status'])) {
                $this->db->where('dvl.status', $filters['status']);
            }
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(dvl.verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(dvl.verified_at) <=', $filters['date_to']);
            }
            
            // ✅ Filter by admin_id if provided
            if (isset($filters['admin_id'])) {
                $this->db->where('dvl.admin_id', $filters['admin_id']);
            }
            
            $this->db->order_by('dvl.verified_at', 'DESC');
            $daily_logs = $this->db->get()->result();
            
            foreach ($daily_logs as $log) {
                $log->report_type = 'daily';
            }
            
            $logs = array_merge($logs, $daily_logs);
        }
        
        // ============================================
        // SORT BY VERIFIED_AT DESC
        // ============================================
        usort($logs, function($a, $b) {
            return strtotime($b->verified_at) - strtotime($a->verified_at);
        });
        
        return $logs;
    }

    /**
     * ============================================
     * GET COMBINED STATISTICS
     * ============================================
     * Menghitung statistik untuk combined logs
     * 
     * @param array $filters Filter options
     * @return array Statistics
     */
    public function get_combined_statistics($filters = []) {
        $stats = [
            'total' => 0,  // ✅ FIX: Changed from 'total_count' to 'total'
            'daily_count' => 0,
            'monthly_count' => 0,
            'verified_count' => 0,
            'rejected_count' => 0
        ];
        
        // ============================================
        // MONTHLY STATS
        // ============================================
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'monthly') {
            
            $this->db->from('monthly_verification_logs mvl');
            
            if (isset($filters['status'])) {
                $this->db->where('mvl.status', $filters['status']);
            }
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(mvl.verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(mvl.verified_at) <=', $filters['date_to']);
            }
            
            // ✅ Filter by admin_id if provided
            if (isset($filters['admin_id'])) {
                $this->db->where('mvl.admin_id', $filters['admin_id']);
            }
            
            $stats['monthly_count'] = $this->db->count_all_results();
        }
        
        // ============================================
        // DAILY STATS
        // ============================================
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'daily') {
            
            $this->db->from('daily_verification_logs dvl');
            
            if (isset($filters['status'])) {
                $this->db->where('dvl.status', $filters['status']);
            }
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(dvl.verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(dvl.verified_at) <=', $filters['date_to']);
            }
            
            // ✅ Filter by admin_id if provided
            if (isset($filters['admin_id'])) {
                $this->db->where('dvl.admin_id', $filters['admin_id']);
            }
            
            $stats['daily_count'] = $this->db->count_all_results();
        }
        
        // ============================================
        // VERIFIED COUNT
        // ============================================
        $verified = 0;
        
        // Monthly verified
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'monthly') {
            
            $this->db->from('monthly_verification_logs');
            $this->db->where('status', 'verified');
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(verified_at) <=', $filters['date_to']);
            }
            
            if (isset($filters['admin_id'])) {
                $this->db->where('admin_id', $filters['admin_id']);
            }
            
            $verified += $this->db->count_all_results();
        }
        
        // Daily verified
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'daily') {
            
            $this->db->from('daily_verification_logs');
            $this->db->where('status', 'verified');
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(verified_at) <=', $filters['date_to']);
            }
            
            if (isset($filters['admin_id'])) {
                $this->db->where('admin_id', $filters['admin_id']);
            }
            
            $verified += $this->db->count_all_results();
        }
        
        $stats['verified_count'] = $verified;
        
        // ============================================
        // REJECTED COUNT
        // ============================================
        $rejected = 0;
        
        // Monthly rejected
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'monthly') {
            
            $this->db->from('monthly_verification_logs');
            $this->db->where('status', 'rejected');
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(verified_at) <=', $filters['date_to']);
            }
            
            if (isset($filters['admin_id'])) {
                $this->db->where('admin_id', $filters['admin_id']);
            }
            
            $rejected += $this->db->count_all_results();
        }
        
        // Daily rejected
        if (!isset($filters['report_type']) || 
            $filters['report_type'] === 'all' || 
            $filters['report_type'] === 'daily') {
            
            $this->db->from('daily_verification_logs');
            $this->db->where('status', 'rejected');
            
            if (isset($filters['date_from'])) {
                $this->db->where('DATE(verified_at) >=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $this->db->where('DATE(verified_at) <=', $filters['date_to']);
            }
            
            if (isset($filters['admin_id'])) {
                $this->db->where('admin_id', $filters['admin_id']);
            }
            
            $rejected += $this->db->count_all_results();
        }
        
        $stats['rejected_count'] = $rejected;
        
        // ============================================
        // TOTAL COUNT
        // ============================================
        $stats['total'] = $stats['daily_count'] + $stats['monthly_count'];  // ✅ FIX: Changed from 'total_count' to 'total'
        
        return $stats;
    }
}