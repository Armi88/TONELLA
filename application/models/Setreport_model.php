<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setreport_model extends CI_Model {

    public function __construct(){
        parent::__construct();
    }

    /**
     * Ambil semua data report (Finish only) - 1 BARIS PER HARI/PRINTER dengan TOTAL QTY
     */
    public function get_all(){
        $this->db->select("
            MIN(p.id) as process_id,
            p.date as process_date,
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
        $this->db->where('p.status', 'Finish');
        
        // GROUP BY tanggal + printer untuk gabung semua ink
        $this->db->group_by('p.date, pr.id, p.personel');
        
        $this->db->order_by('p.date', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Ambil data report berdasarkan range tanggal (Finish only) - 1 BARIS PER HARI/PRINTER dengan TOTAL QTY
     */
    public function get_filtered($start_date = null, $end_date = null){
        $this->db->select("
            MIN(p.id) as process_id,
            p.date as process_date,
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
        $this->db->where('p.status', 'Finish');

        // Filter berdasarkan range tanggal
        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(p.date) >=', $start_date);
            $this->db->where('DATE(p.date) <=', $end_date);
        } elseif (!empty($start_date)) {
            // Jika hanya start_date yang diisi
            $this->db->where('DATE(p.date) >=', $start_date);
        } elseif (!empty($end_date)) {
            // Jika hanya end_date yang diisi
            $this->db->where('DATE(p.date) <=', $end_date);
        }

        // GROUP BY tanggal + printer untuk gabung semua ink
        $this->db->group_by('p.date, pr.id, p.personel');
        
        $this->db->order_by('p.date', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Ambil detail report per process ID - UNTUK PDF
     * Menampilkan SEMUA INK yang ada di hari dan printer yang sama
     */
    public function get_by_id($id){
        // Ambil data process untuk mendapatkan date, printer_id
        $this->db->select('p.date, p.printer_id, p.personel');
        $this->db->from('process p');
        $this->db->where('p.id', $id);
        $this->db->where('p.status', 'Finish');
        $process = $this->db->get()->row();
        
        if (!$process) {
            return null;
        }

        // Ambil data printer
        $this->db->select('pr.printer_id, pr.type, pr.location, pr.serial_number, pr.ip_address');
        $this->db->from('printer pr');
        $this->db->where('pr.id', $process->printer_id);
        $printer = $this->db->get()->row();

        if (!$printer) {
            return null;
        }

        // Ambil SEMUA INK di hari dan printer yang sama untuk PDF
        $this->db->select("
            i.name as ink_name,
            p.qty
        ");
        $this->db->from('process p');
        $this->db->join('inks i', 'i.id = p.ink_id', 'left');
        $this->db->where('p.date', $process->date);
        $this->db->where('p.printer_id', $process->printer_id);
        $this->db->where('p.status', 'Finish');
        $this->db->order_by('i.name', 'ASC');
        
        $inks = $this->db->get()->result();

        // Gabungkan data untuk PDF
        $result = (object)[
            'process_id' => $id,
            'process_date' => $process->date,
            'printer_id' => $printer->printer_id,
            'printer_type' => $printer->type,
            'location' => $printer->location,
            'serial_number' => $printer->serial_number,
            'ip_address' => $printer->ip_address,
            'personel' => $process->personel,
            'inks' => $inks // Array berisi semua ink dengan qty masing-masing
        ];

        return $result;
    }
}