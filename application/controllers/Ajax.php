<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends CI_Controller {

    public function __construct(){
        parent::__construct();
        
        if(!$this->session->userdata('logged_in')){
            show_error('Unauthorized access', 401);
        }

        $this->load->model('Ink_model');
        $this->load->model('Printer_model');
    }

    // Method BARU untuk mendapatkan toner berdasarkan tipe printer
    public function get_inks_by_printer_type($printer_type) {
        if(!$this->input->is_ajax_request()) {
            show_error('Bad request', 400);
        }

        // Decode URL parameter
        $printer_type = urldecode($printer_type);
        
        $inks = $this->Ink_model->get_inks_by_printer_type($printer_type);
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'inks' => $inks
        ]);
    }

    // Method untuk mendapatkan semua tipe printer yang unik
    public function get_unique_printers() {
        if(!$this->input->is_ajax_request()) {
            show_error('Bad request', 400);
        }

        $printers = $this->Printer_model->get_unique_printers();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'printers' => $printers
        ]);
    }
}