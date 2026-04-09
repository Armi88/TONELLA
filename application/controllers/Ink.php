<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ink extends CI_Controller {

    public function __construct(){
        parent::__construct();
        
        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }

        $this->load->model('Ink_model');
        $this->load->model('Printer_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    public function index(){
    // SEBELUM:
    // $data['inks'] = $this->Ink_model->get_all();
    
    // SESUDAH:
    // Ambil data toner dengan info printer untuk tampilan card dan dropdown
    $data['inks'] = $this->Ink_model->get_all_with_printer();
    // Ambil data toner AKTIF untuk dropdown PO (filter by printer_type is_active)
    $data['all_toners'] = $this->Ink_model->get_active_toners_for_po();
    
    $data['title'] = 'Stock Toner';
    $data['current_page'] = 'ink';
    $this->load->view('ink/index', $data);
}

    /* ==================== PURCHASE ORDER METHODS ==================== */
    
    public function update_by_po() {
        if($this->input->post()) {
            // Validation rules dengan custom error messages dalam Bahasa Indonesia
            $this->form_validation->set_rules(
                'date_received', 
                'Tanggal Masuk', 
                'required',
                ['required' => 'Tanggal masuk harus diisi.']
            );
            
            $this->form_validation->set_rules(
                'surat_jalan', 
                'Nomor Surat Jalan', 
                'required|trim',
                ['required' => 'Nomor surat jalan harus diisi.']
            );
            
            $this->form_validation->set_rules(
                'po_cust', 
                'Nomor PO Customer', 
                'required|trim',
                ['required' => 'Nomor PO customer harus diisi.']
            );
            
            $this->form_validation->set_rules(
                'so_number', 
                'Nomor SO', 
                'required|trim',
                ['required' => 'Nomor SO harus diisi.']
            );
            
            // UPDATED: Custom validation message untuk PO number
            $this->form_validation->set_rules(
                'po_number', 
                'Nomor PO', 
                'required|trim|is_unique[purchase_orders.po_number]',
                [
                    'required' => 'Nomor PO harus diisi.',
                    'is_unique' => 'Nomor PO sudah digunakan. Gunakan nomor PO yang berbeda.'
                ]
            );
            
            $items = $this->input->post('items');
            if(empty($items) || !is_array($items)) {
                $this->session->set_flashdata('error', 'Minimal satu item harus ditambahkan');
                redirect('ink');
            }
            
            // Validasi items
            foreach($items as $index => $item) {
                $this->form_validation->set_rules(
                    "items[{$index}][ink_id]", 
                    "Toner Item " . ($index + 1), 
                    'required|integer',
                    ['required' => 'Toner item ' . ($index + 1) . ' harus dipilih.']
                );
                
                $this->form_validation->set_rules(
                    "items[{$index}][quantity]", 
                    "Quantity Item " . ($index + 1), 
                    'required|integer|greater_than[0]',
                    [
                        'required' => 'Quantity item ' . ($index + 1) . ' harus diisi.',
                        'greater_than' => 'Quantity item ' . ($index + 1) . ' harus lebih dari 0.'
                    ]
                );
            }
    
            if ($this->form_validation->run() == FALSE) {
                // GANTI: Gunakan custom function untuk mendapatkan error tanpa tag <p>
                $errors = $this->get_validation_errors();
                $this->session->set_flashdata('error', $errors);
                redirect('ink');
            }
    
            // Convert items - ambil printer_id dari data toner
            $converted_items = [];
            foreach($items as $item) {
                $toner = $this->Ink_model->get_by_id($item['ink_id']);
                
                if($toner) {
                    $converted_items[] = [
                        'printer_id' => $toner->printer_id ?? null,
                        'ink_id' => $item['ink_id'],
                        'quantity' => $item['quantity']
                    ];
                } else {
                    $this->session->set_flashdata('error', 'Data toner tidak valid');
                    redirect('ink');
                }
            }
    
            $po_data = [
                'po_number' => $this->input->post('po_number'),
                'date_received' => $this->input->post('date_received'),
                'surat_jalan' => $this->input->post('surat_jalan'),
                'po_cust' => $this->input->post('po_cust'),
                'so_number' => $this->input->post('so_number'),
                'created_by' => $this->session->userdata('user_id')
            ];
    
            $result = $this->Ink_model->create_po($po_data, $converted_items);
            
            if($result) {
                $this->session->set_flashdata('success', 'Purchase Order berhasil dibuat dan stock toner diperbarui');
            } else {
                $this->session->set_flashdata('error', 'Gagal membuat Purchase Order');
            }
            
            redirect('ink');
        }
    }
    
    // Tambahkan method baru untuk mendapatkan error tanpa tag <p>
    private function get_validation_errors() {
        $errors = $this->form_validation->error_array();
        if (empty($errors)) {
            return '';
        }
        
        $error_list = [];
        foreach ($errors as $error) {
            $error_list[] = $error;
        }
        
        return implode('<br>', $error_list);
    }
    
    // Method untuk AJAX - mendapatkan info toner
    public function get_toner_info($ink_id) {
        if($this->input->is_ajax_request()) {
            $toner = $this->Ink_model->get_toner_by_id($ink_id);
            
            header('Content-Type: application/json');
            if($toner) {
                echo json_encode([
                    'success' => true,
                    'toner' => [
                        'id' => $toner->id,
                        'name' => $toner->name,
                        'stock' => $toner->stock,
                        'min_stock' => $toner->min_stock,
                        'price' => $toner->price,
                        'printer_name' => $toner->printer_name ?? '',
                        'printer_type' => $toner->printer_type ?? ''
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Toner tidak ditemukan'
                ]);
            }
        }
    }
    
    public function po_history() {
        $data['po_list'] = $this->Ink_model->get_all_po();
        $data['title'] = 'Riwayat Purchase Order';
        $data['current_page'] = 'ink';
        $this->load->view('ink/po_history', $data);
    }
    
    public function po_detail($po_id) {
        $po_data = $this->Ink_model->get_po_with_items($po_id);
        
        if(!$po_data) {
            $this->session->set_flashdata('error', 'Purchase Order tidak ditemukan');
            redirect('ink/po_history');
        }
        
        $data['po_data'] = $po_data;
        $data['title'] = 'Detail PO: ' . $po_data['po']->po_number;
        $data['current_page'] = 'ink';
        $this->load->view('ink/po_detail', $data);
    }

    public function add() {
        show_error('Method tidak tersedia. Gunakan Update by PO.');
    }
    
    public function edit() {
        show_error('Method tidak tersedia. Gunakan Update by PO.');
    }
    
    public function delete() {
        show_error('Method tidak tersedia.');
    }
    
    public function update_stock() {
        show_error('Method tidak tersedia. Gunakan Update by PO.');
    }
}