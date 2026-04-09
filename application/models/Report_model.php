<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    protected $table = 'report';

    public function __construct(){
        parent::__construct();
    }

    /* ==================== REPORT ==================== */

    // Get all reports with vehicle name + plate_number & personnel names
    public function get_all_reports(){
        // Subquery untuk total process
        $sub = $this->db
            ->select('report_id, SUM(harga) as total_process')
            ->from('report_process')
            ->group_by('report_id')
            ->get_compiled_select();

        return $this->db
            ->select('r.report_id, r.tanggal, v.name as vehicle_name, v.plate_number as vehicle_plate,
                     GROUP_CONCAT(DISTINCT p.name SEPARATOR ", ") as personnel_names,
                     tr.total_process')
            ->from('report r')
            ->join('vehicle v','v.id=r.vehicle_id','left')
            ->join("($sub) tr",'tr.report_id=r.report_id','left')
            ->join('report_personnel rp','rp.report_id=r.report_id','left')
            ->join('personnel p','p.id=rp.personnel_id','left')
            ->group_by('r.report_id')
            ->order_by('r.tanggal','DESC')
            ->get()
            ->result();
    }

    // Insert report
    public function insert_report($data){
        $this->db->insert($this->table, $data);
        return $data['report_id'];
    }

    // Insert report processes (tanpa personnel_ids)
    public function insert_report_process($report_id, $processes){
        if(empty($processes)) return;

        $insert = [];
        foreach($processes as $pid => $pdata){
            $insert[] = [
                'report_id'    => $report_id,
                'process_id'   => $pid,
                'harga'        => $pdata['harga'] ?? 0
            ];
        }

        if(!empty($insert)){
            $this->db->insert_batch('report_process', $insert);
        }
    }

    // Insert report personnels
    public function insert_report_personnel($report_id, $personnels){
        if(empty($personnels)) return;

        $insert = [];
        foreach($personnels as $pid){
            $insert[] = ['report_id'=>$report_id, 'personnel_id'=>$pid];
        }
        $this->db->insert_batch('report_personnel', $insert);
    }

    // Get all personnels
    public function get_all_personnel(){
        return $this->db->get('personnel')->result();
    }

    // Get all vehicles
    public function get_all_vehicle(){
        return $this->db->get('vehicle')->result();
    }

    // Get finished processes (status finish), optional filter by date
    public function get_finished_processes($date = null){
        $this->db->where('status','finish');

        if($date){
            $this->db->where('DATE(date)', $date);
        }

        $this->db->order_by('date','DESC');

        return $this->db->get('process')->result();
    }

    // Get single vehicle
    public function get_vehicle($vehicle_id){
        return $this->db->get_where('vehicle',['id'=>$vehicle_id])->row();
    }

    // Get personnel names by ids
    public function get_personnel_names($personnel_ids){
        if(empty($personnel_ids)) return [];

        $this->db->select('name');
        $this->db->where_in('id', $personnel_ids);
        $res = $this->db->get('personnel')->result_array();

        return array_column($res,'name');
    }

    // Get report detail
    public function get_report_detail($report_id){
        // Ambil processes
        $this->db->select('r.report_id, r.tanggal, r.vehicle_id,
                           rp.process_id, rp.harga,
                           f.printer_name, f.ink_name, f.qty, f.date');
        $this->db->from('report r');
        $this->db->join('report_process rp','rp.report_id=r.report_id','left');
        $this->db->join('process f','f.id=rp.process_id','left');
        $this->db->where('r.report_id',$report_id);
        $processes = $this->db->get()->result_array();

        // Ambil personnel per report
        $this->db->select('personnel.id, personnel.name');
        $this->db->from('report_personnel');
        $this->db->join('personnel','personnel.id=report_personnel.personnel_id');
        $this->db->where('report_personnel.report_id', $report_id);
        $personnels = $this->db->get()->result_array();

        $personnel_ids   = array_column($personnels,'id');
        $personnel_names = array_column($personnels,'name');

        foreach($processes as &$p){
            $p['personnel_ids']   = $personnel_ids;
            $p['personnel_names'] = $personnel_names;
        }

        return [
            'report_id'    => $report_id,
            'vehicle_id'   => $processes[0]['vehicle_id'] ?? null,
            'processes'   => $processes
        ];
    }

    // Delete report processes
    public function delete_report_processes($report_id){
        $this->db->delete('report_process',['report_id'=>$report_id]);
    }

    // Delete report personnels
    public function delete_report_personnels($report_id){
        $this->db->delete('report_personnel',['report_id'=>$report_id]);
    }

    // Delete report
    public function delete_report($report_id){
        $this->delete_report_processes($report_id);
        $this->delete_report_personnels($report_id);
        $this->db->delete('report',['report_id'=>$report_id]);
    }
}
