<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Replacement extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['session', 'pdf']);
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }

        $this->load->model(['Replacement_model','Ink_model','Printer_model','Personnel_model','Vehicle_model']);
    }

    // ================= List Replacement =================
    public function index(){
        $filter_date = $this->input->get('date') ?? '';
        $replacements = $this->Replacement_model->get_all($filter_date);

        $data = [
            'replacements' => $replacements,
            'printers'     => $this->Printer_model->get_all(),
            'inks'         => $this->Ink_model->get_real_stock(),
            'personnels'   => $this->Personnel_model->get_all(),
            'vehicles'     => $this->Vehicle_model->get_all(),
            'filter_date'  => $filter_date,
            'title'        => 'Ink Replacement'
        ];
        $this->load->view('replacements/index', $data);
    }

    // ================= Add Replacement =================
    public function add(){
        $post = $this->input->post();
        if(!$post) redirect('replacement');

        $printer   = $this->Printer_model->get_by_id($post['printer_id'] ?? 0);
        $personnel = $this->Personnel_model->get_by_id($post['personnel_id'] ?? 0);
        $vehicle   = $this->Vehicle_model->get_by_id($post['vehicle_id'] ?? 0);

        if(!$printer || !$personnel || !$vehicle){
            $this->session->set_flashdata('error','Data printer/personnel/vehicle tidak valid');
            redirect('replacement');
        }

        // ambil data ink (array atau JSON)
        $inks = [];
        if(!empty($post['ink_id']) && !empty($post['quantity'])){
            foreach($post['ink_id'] as $i => $ink_id){
                $inks[] = [
                    'ink_id' => $ink_id,
                    'qty'    => max(0, (int)($post['quantity'][$i] ?? 0)),
                    'harga'  => (float)($post['harga'][$i] ?? 0)
                ];
            }
        } elseif(!empty($post['inks_json'])){
            $decoded = json_decode($post['inks_json'], true);
            if(is_array($decoded)) $inks = $decoded;
        }

        if(empty($inks)){
            $this->session->set_flashdata('error','Data ink tidak valid');
            redirect('replacement');
        }

        foreach($inks as $inkData){
            $ink = $this->Ink_model->get_by_id($inkData['ink_id'] ?? 0, false);
            $qty = max(0, (int)($inkData['qty'] ?? 0));
            $harga = (float)($inkData['harga'] ?? 0);

            if(!$ink || $qty <= 0) continue;

            $insert = [
                'date'                  => $post['date'] ?? date('Y-m-d'),
                'title'                 => trim($post['title'] ?? ''),
                'printer_id'            => $printer->id,
                'printer_name'          => $printer->printer_id,
                'printer_type'          => $printer->type,
                'printer_location'      => $printer->location,
                'printer_serial_number' => $printer->serial_number,
                'printer_ip_address'    => $printer->ip_address,
                'ink_id'                => $ink->id,
                'ink_name'              => $ink->name,
                'qty'                   => $qty,
                'harga'                 => $harga,
                'status'                => 'pending',
                'personnel_id'          => $personnel->id,
                'personnel_name'        => $personnel->name,
                'vehicle_id'            => $vehicle->id,
                'vehicle_name'          => $vehicle->name,
            ];

            $this->Replacement_model->insert($insert);
        }

        $this->session->set_flashdata('success','Replacement added successfully');
        redirect('replacement');
    }

    // ================= Update Replacement =================
    public function update($id = null){
        if($id === null) $id = $this->input->post('id');
        $r = $this->Replacement_model->get_by_id($id);
        if(!$r){
            $this->session->set_flashdata('error','Data not found');
            redirect('replacement');
        }

        $post = $this->input->post();
        if(!$post) redirect('replacement');

        $printer   = $this->Printer_model->get_by_id($post['printer_id'] ?? 0);
        $personnel = $this->Personnel_model->get_by_id($post['personnel_id'] ?? 0);
        $vehicle   = $this->Vehicle_model->get_by_id($post['vehicle_id'] ?? 0);

        if(!$printer || !$personnel || !$vehicle){
            $this->session->set_flashdata('error','Data printer/personnel/vehicle tidak valid');
            redirect('replacement');
        }

        // ambil data ink
        $inks = [];
        if(!empty($post['ink_id']) && !empty($post['quantity'])){
            foreach($post['ink_id'] as $i => $ink_id){
                $inks[] = [
                    'ink_id' => $ink_id,
                    'qty'    => max(0, (int)($post['quantity'][$i] ?? 0)),
                    'harga'  => (float)($post['harga'][$i] ?? 0)
                ];
            }
        } elseif(!empty($post['inks_json'])){
            $decoded = json_decode($post['inks_json'], true);
            if(is_array($decoded)) $inks = $decoded;
        }

        if(empty($inks)){
            $this->session->set_flashdata('error','Data ink tidak valid');
            redirect('replacement');
        }

        // hapus data lama & insert ulang tiap ink
        $this->Replacement_model->delete($id);

        foreach($inks as $inkData){
            $ink = $this->Ink_model->get_by_id($inkData['ink_id'] ?? 0, false);
            $qty = max(0, (int)($inkData['qty'] ?? 0));
            $harga = (float)($inkData['harga'] ?? 0);

            if(!$ink || $qty <= 0) continue;

            $update = [
                'id'                    => $id,
                'date'                  => $post['date'] ?? $r->date,
                'title'                 => trim($post['title'] ?? $r->title),
                'printer_id'            => $printer->id,
                'printer_name'          => $printer->printer_id,
                'printer_type'          => $printer->type,
                'printer_location'      => $printer->location,
                'printer_serial_number' => $printer->serial_number,
                'printer_ip_address'    => $printer->ip_address,
                'ink_id'                => $ink->id,
                'ink_name'              => $ink->name,
                'qty'                   => $qty,
                'harga'                 => $harga,
                'status'                => $post['status'] ?? $r->status,
                'personnel_id'          => $personnel->id,
                'personnel_name'        => $personnel->name,
                'vehicle_id'            => $vehicle->id,
                'vehicle_name'          => $vehicle->name,
            ];

            $this->Replacement_model->insert($update);
        }

        $this->session->set_flashdata('success','Replacement updated successfully');
        redirect('replacement');
    }

    // ================= Delete Replacement =================
    public function delete($id){
        $r = $this->Replacement_model->get_by_id($id);
        if($r){
            $this->Replacement_model->delete($id);
            $this->session->set_flashdata('success','Replacement deleted');
        } else {
            $this->session->set_flashdata('error','Data not found');
        }
        redirect('replacement');
    }

    // ================= Report View =================
    public function report(){
        $start_date = $this->input->get('start_date') ?? date('Y-m-01');
        $end_date   = $this->input->get('end_date') ?? date('Y-m-d');
        $replacements = $this->Replacement_model->get_finished_between_dates($start_date,$end_date);

        $data = [
            'replacements' => $replacements,
            'start_date'   => $start_date,
            'end_date'     => $end_date,
            'title'        => 'Replacement Report'
        ];

        $this->load->view('replacements/report',$data);
    }

    // ================= PDF Generation =================
    public function daily_pdf(){
        $date = $this->input->get('date') ?? date('Y-m-d');
        $replacements = $this->Replacement_model->get_finished_between_dates($date,$date);
        $this->generate_pdf($replacements,$date,$date);
    }

    public function range_pdf(){
        $start_date = $this->input->get('start_date') ?? date('Y-m-01');
        $end_date   = $this->input->get('end_date') ?? date('Y-m-d');
        $replacements = $this->Replacement_model->get_finished_between_dates($start_date,$end_date);
        $this->generate_pdf($replacements,$start_date,$end_date);
    }

    // ================= PDF Helper =================
    private function generate_pdf($replacements,$start_date,$end_date){
        $printers = [];
        foreach($replacements as $rep){
            $printers[$rep->printer_id] = $rep;
        }

        $html = '<div style="font-family:Arial,sans-serif;font-size:11pt;color:#222;">';
        $html .= '<h2 style="text-align:center;font-size:16pt;font-weight:bold;margin-bottom:0;">Form Penggantian Ribbon/Toner Cartridge Printer MPS</h2>';
        $html .= '<h3 style="text-align:center;font-size:12pt;margin-top:0;margin-bottom:15px;">KC - Bandara International Soekarno-Hatta</h3>';
        $html .= '<p style="margin-bottom:10px;">Tanggal: '.$start_date.' s/d '.$end_date.'</p>';
        $html .= '<p style="margin-bottom:15px;">Telah dilakukan penggantian ribbon/toner printer MPS dengan data sebagai berikut:</p>';

        $html .= '<h4 style="font-weight:bold;margin-bottom:5px;">Daftar Printer</h4>';
        $html .= '<table style="width:100%;border-collapse:collapse;margin-bottom:15px;font-size:10pt;">';
        $html .= '<thead><tr style="background-color:#e2e8f0;color:#111;">';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Printer ID</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Tipe</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Lokasi</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Serial Number</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">IP Address</th></tr></thead><tbody>';
        foreach($printers as $p){
            $html .= '<tr>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$p->printer_name.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$p->printer_type.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$p->printer_location.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$p->printer_serial_number.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$p->printer_ip_address.'</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        $html .= '<h4 style="font-weight:bold;margin-bottom:5px;">Data Penggantian Toner/Ribbon</h4>';
        $html .= '<table style="width:100%;border-collapse:collapse;margin-bottom:20px;font-size:10pt;">';
        $html .= '<thead><tr style="background-color:#e2e8f0;color:#111;">';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Printer</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Ink / Ribbon</th>';
        $html .= '<th style="padding:4px;border:1px solid #ccc;">Qty</th></tr></thead><tbody>';
        foreach($replacements as $rep){
            $html .= '<tr>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$rep->printer_name.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;">'.$rep->ink_name.'</td>';
            $html .= '<td style="padding:3px;border:1px solid #ccc;text-align:center;">'.$rep->qty.'</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        $html .= '</div>';

        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4','portrait');
        $this->pdf->render();
        $file_name = 'replacement_'.$start_date.'_to_'.$end_date.'.pdf';
        $this->pdf->stream($file_name, ["Attachment"=>0]);
    }
}
