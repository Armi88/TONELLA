<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {

    public function __construct(){
        parent::__construct();
        
        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }
        
        // Load semua model yang diperlukan
        $this->load->model('Personnel_model');
        $this->load->model('Vehicle_model');
        $this->load->model('Printer_model');
        $this->load->model('Signer_model');
        $this->load->model('Ink_model');
        $this->load->model('User_model');
        $this->load->model('Process_model');
        $this->load->model('Rental_model');
        
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('pagination');
    }

    /* ==================== DASHBOARD MASTER ==================== */
    public function index(){
        redirect('master/personnel');
    }

    /* ==================== PERSONNEL ==================== */
    public function personnel(){
        $data['personnels'] = $this->Personnel_model->get_all();
        $data['title'] = 'Master Personnel';
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        $this->load->view('master/personnel', $data);
    }

    public function add_personnel(){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/personnel');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'phone' => $this->input->post('phone', true),
            'price' => (float)$this->input->post('price')
        ];

        if($this->Personnel_model->insert($data)) {
            $this->session->set_flashdata('success', 'Personnel added successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to add personnel');
        }
        redirect('master/personnel');
    }

    public function edit_personnel($id){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/personnel');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'phone' => $this->input->post('phone', true),
            'price' => (float)$this->input->post('price')
        ];

        if($this->Personnel_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Personnel updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update personnel');
        }
        redirect('master/personnel');
    }

    public function delete_personnel($id){
        if($this->Personnel_model->delete($id)) {
            $this->session->set_flashdata('success', 'Personnel deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete personnel');
        }
        redirect('master/personnel');
    }
    // ========== TAMBAHAN BARU: Toggle Personnel Visibility ==========
    public function toggle_personnel($id) {
        if($this->Personnel_model->toggle_visibility($id)) {
            $this->session->set_flashdata('success', 'Personnel visibility toggled successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to toggle personnel visibility');
        }
        redirect('master/personnel');
    }

    /* ==================== VEHICLE ==================== */
    public function vehicle(){
        $data['vehicles'] = $this->Vehicle_model->get_all();
        $data['title'] = 'Master Vehicle';
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        $this->load->view('master/vehicle', $data);
    }

    public function add_vehicle(){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|trim');
        $this->form_validation->set_rules('plate_number', 'Plate Number', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/vehicle');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'type' => $this->input->post('type', true),
            'plate_number' => $this->input->post('plate_number', true),
            'price' => (float)$this->input->post('price')
        ];

        if($this->Vehicle_model->insert($data)) {
            $this->session->set_flashdata('success', 'Vehicle added successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to add vehicle');
        }
        redirect('master/vehicle');
    }

    public function edit_vehicle($id){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|trim');
        $this->form_validation->set_rules('plate_number', 'Plate Number', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/vehicle');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'type' => $this->input->post('type', true),
            'plate_number' => $this->input->post('plate_number', true),
            'price' => (float)$this->input->post('price')
        ];

        if($this->Vehicle_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Vehicle updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update vehicle');
        }
        redirect('master/vehicle');
    }

    public function delete_vehicle($id){
        if($this->Vehicle_model->delete($id)) {
            $this->session->set_flashdata('success', 'Vehicle deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete vehicle');
        }
        redirect('master/vehicle');
    }
    
    // ========== TAMBAHAN BARU: Toggle Vehicle Visibility ==========
    public function toggle_vehicle($id) {
        if($this->Vehicle_model->toggle_visibility($id)) {
            $this->session->set_flashdata('success', 'Vehicle visibility toggled successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to toggle vehicle visibility');
        }
        redirect('master/vehicle');
    }

    /* ==================== PRINTER ==================== */
    public function printer(){
        // Pagination configuration
        $config = [
            'base_url' => base_url('master/printer'),
            'total_rows' => $this->Printer_model->get_total_count(),
            'per_page' => 50,
            'uri_segment' => 3,
            'use_page_numbers' => TRUE,
            'full_tag_open' => '<div class="flex justify-center mt-6"><nav><ul class="pagination flex space-x-2">',
            'full_tag_close' => '</ul></nav></div>',
            'first_link' => 'First',
            'first_tag_open' => '<li class="page-item">',
            'first_tag_close' => '</li>',
            'last_link' => 'Last',
            'last_tag_open' => '<li class="page-item">',
            'last_tag_close' => '</li>',
            'next_link' => '&raquo;',
            'next_tag_open' => '<li class="page-item">',
            'next_tag_close' => '</li>',
            'prev_link' => '&laquo;',
            'prev_tag_open' => '<li class="page-item">',
            'prev_tag_close' => '</li>',
            'cur_tag_open' => '<li class="page-item active"><a class="page-link bg-blue-500 text-white px-3 py-2 rounded-lg" href="#">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="page-item">',
            'num_tag_close' => '</li>',
            'attributes' => array('class' => 'page-link bg-gray-700 text-white px-3 py-2 rounded-lg hover:bg-blue-500 transition-colors')
        ];

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 1;
        $offset = ($page - 1) * $config['per_page'];

        // Get printer data dengan pagination
        try {
            $data['printers'] = $this->Printer_model->get_all_paginated($config['per_page'], $offset);
            
            // PERBAIKAN: Get toner info grouped by printer type - INCLUDE ALL PRINTER TYPES
            $data['toner_info'] = $this->get_toner_info_by_type();
            
            // Get unique printer types for dropdown
            $data['printer_types'] = $this->Printer_model->get_unique_types();
            
        } catch (Exception $e) {
            log_message('error', 'Error in printer method: ' . $e->getMessage());
            $data['printers'] = [];
            $data['toner_info'] = [];
            $data['printer_types'] = [];
        }
        
        $data['title'] = 'Master Printer';
        $data['pagination_links'] = $this->pagination->create_links();
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($config['total_rows'] / $config['per_page']);
        $data['total_records'] = $config['total_rows'];
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        
        $this->load->view('master/printer', $data);
    }

    private function get_toner_info_by_type() {
        // Query yang menggabungkan printer types dari tabel printer dan inks
        // Sehingga custom type yang belum ada tonernya juga akan ditampilkan
        // FIXED: Subquery now includes printer_count properly
        $query = $this->db->query("
            SELECT 
                printer_types.type as printer_type,
                COUNT(i.id) as toner_count,
                COALESCE(SUM(i.price), 0) as total_price,
                GROUP_CONCAT(CONCAT(i.name, ' (', i.serial_number, ')') SEPARATOR ', ') as toner_list,
                printer_types.printer_count
            FROM (
                SELECT 
                    type,
                    COUNT(*) as printer_count
                FROM printer 
                WHERE type IS NOT NULL AND type != ''
                GROUP BY type
            ) as printer_types
            LEFT JOIN inks i ON printer_types.type = i.printer_type
            GROUP BY printer_types.type, printer_types.printer_count
            ORDER BY printer_type ASC
        ");
        
        return $query->result();
    }

    // Method AJAX untuk get printer type info
    public function get_printer_type_info() {
        $type = $this->input->get('type');
        
        if (empty($type)) {
            echo json_encode(['success' => false, 'message' => 'Type required']);
            return;
        }
        
        // Get sample printer with this type
        $printer = $this->Printer_model->get_printer_by_type($type);
        
        // Get toners for this type
        $this->db->where('printer_type', $type);
        $toners = $this->db->get('inks')->result();
        
        if ($printer || !empty($toners)) {
            echo json_encode([
                'success' => true,
                'harga_printer' => $printer ? $printer->harga_printer : 0,
                'toner_count' => count($toners),
                'toners' => $toners
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No data found for this type'
            ]);
        }
    }

    public function add_printer(){
        $this->form_validation->set_rules('printer_id', 'Printer ID', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|trim');
        $this->form_validation->set_rules('location', 'Location', 'required|trim');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required|trim');
        $this->form_validation->set_rules('ip_address', 'IP Address', 'trim');
        $this->form_validation->set_rules('harga_printer', 'Harga Printer', 'numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/printer');
        }

        $data = [
            'printer_id' => $this->input->post('printer_id', true),
            'type' => $this->input->post('type', true),
            'location' => $this->input->post('location', true),
            'serial_number' => $this->input->post('serial_number', true),
            'ip_address' => $this->input->post('ip_address', true),
            'harga_printer' => $this->input->post('harga_printer', true) ?: 0,
            'deskripsi' => $this->input->post('deskripsi', true)
        ];

        // Check for duplicate printer_id or serial_number
        if($this->Printer_model->check_duplicate_printer($data['printer_id'], $data['serial_number'])) {
            $this->session->set_flashdata('error', 'Printer ID atau Serial Number sudah ada dalam database');
            redirect('master/printer');
        }

        if($this->Printer_model->insert($data)) {
            $this->session->set_flashdata('success','Printer added successfully');
        } else {
            $this->session->set_flashdata('error','Failed to add printer');
        }
        redirect('master/printer');
    }

    public function edit_printer($id){
        $this->form_validation->set_rules('printer_id', 'Printer ID', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|trim');
        $this->form_validation->set_rules('location', 'Location', 'required|trim');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required|trim');
        $this->form_validation->set_rules('ip_address', 'IP Address', 'trim');
        $this->form_validation->set_rules('harga_printer', 'Harga Printer', 'numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/printer');
        }

        $data = [
            'printer_id' => $this->input->post('printer_id', true),
            'type' => $this->input->post('type', true),
            'location' => $this->input->post('location', true),
            'serial_number' => $this->input->post('serial_number', true),
            'ip_address' => $this->input->post('ip_address', true),
            'harga_printer' => $this->input->post('harga_printer', true) ?: 0,
            'deskripsi' => $this->input->post('deskripsi', true)
        ];

        // Check for duplicate printer_id or serial_number (exclude current id)
        if($this->Printer_model->check_duplicate_printer($data['printer_id'], $data['serial_number'], $id)) {
            $this->session->set_flashdata('error', 'Printer ID atau Serial Number sudah ada dalam database');
            redirect('master/printer');
        }

        if($this->Printer_model->update($id, $data)) {
            $this->session->set_flashdata('success','Printer updated successfully');
        } else {
            $this->session->set_flashdata('error','Failed to update printer');
        }
        redirect('master/printer');
    }

    // PERBAIKAN: Delete printer dengan warning untuk last printer of type
    public function delete_printer($id){
        // Get printer data before delete
        $printer = $this->Printer_model->get_by_id($id);
        
        if(!$printer) {
            $this->session->set_flashdata('error', 'Printer not found');
            redirect('master/printer');
        }
        
        // Check if this is the last printer of this type
        $this->db->where('type', $printer->type);
        $this->db->where('id !=', $id);
        $other_printers_count = $this->db->count_all_results('printer');
        
        // Check if there are toners for this printer type
        $this->db->where('printer_type', $printer->type);
        $toner_count = $this->db->count_all_results('inks');
        
        // If this is the last printer and there are toners, show warning
        if($other_printers_count == 0 && $toner_count > 0) {
            $this->session->set_flashdata('warning', 
                'Warning: This is the last printer of type "' . $printer->type . '". ' .
                'There are still ' . $toner_count . ' toner(s) for this printer type. ' .
                'The printer type will still appear in Toner Information section. ' .
                'Consider adding another printer of this type or removing the toners first.'
            );
        }
        
        if($this->Printer_model->delete($id)) {
            $this->session->set_flashdata('success','Printer deleted successfully');
        } else {
            $this->session->set_flashdata('error','Failed to delete printer');
        }
        redirect('master/printer');
    }

    /* ==================== PRINTER DETAILS ==================== */
    public function get_printer_details($id) {
        $printer = $this->Printer_model->get_by_id($id);
        
        if($printer) {
            echo json_encode([
                'success' => true,
                'printer' => $printer
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Printer not found'
            ]);
        }
    }

    /* ==================== SIGNERS ==================== */
    public function signer(){
        $data['signers'] = $this->Signer_model->get_all_signers();
        $data['title'] = 'Master Signer';
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        $this->load->view('master/signer', $data);
    }

    public function add_signer(){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('company', 'Company', 'required|trim');
        $this->form_validation->set_rules('position', 'Position', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|in_list[teknisi,vendor,organik1,organik2]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/signer');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'company' => $this->input->post('company', true),
            'position' => $this->input->post('position', true),
            'type' => $this->input->post('type', true)
        ];

        if($this->Signer_model->add_signer($data)) {
            $this->session->set_flashdata('success', 'Signer added successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to add signer');
        }
        redirect('master/signer');
    }

    public function edit_signer($id){
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('company', 'Company', 'required|trim');
        $this->form_validation->set_rules('position', 'Position', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|in_list[teknisi,vendor,organik1,organik2]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/signer');
        }

        $data = [
            'name' => $this->input->post('name', true),
            'company' => $this->input->post('company', true),
            'position' => $this->input->post('position', true),
            'type' => $this->input->post('type', true)
        ];

        if($this->Signer_model->update_signer($id, $data)) {
            $this->session->set_flashdata('success', 'Signer updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update signer');
        }
        redirect('master/signer');
    }

    public function delete_signer($id){
        if($this->Signer_model->delete_signer($id)) {
            $this->session->set_flashdata('success', 'Signer deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete signer');
        }
        redirect('master/signer');
    }
    // ========== TAMBAHAN BARU: Toggle Signer Visibility ==========
    public function toggle_signer($id) {
        if($this->Signer_model->toggle_visibility($id)) {
            $this->session->set_flashdata('success', 'Signer visibility toggled successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to toggle signer visibility');
        }
        redirect('master/signer');
    }

    /* ==================== MASTER TONER ==================== */
    public function toner(){
        $data['toners'] = $this->Ink_model->get_all_with_printer_type();
        
        // PERBAIKAN: Ambil printer types dari table printer_types dengan filter is_active = 1
        // Ini akan memastikan dropdown hanya menampilkan printer type yang active
        $data['printer_types'] = $this->db
            ->select('id, printer_type, harga_printer, printer_count, is_active')
            ->where('is_active', 1)
            ->order_by('printer_type', 'ASC')
            ->get('printer_types')
            ->result();
        
        // Fallback: Jika tidak ada data di printer_types, ambil dari printer table
        if(empty($data['printer_types'])) {
            $printers = $this->Printer_model->get_all();
            $printer_types = [];
            foreach($printers as $printer) {
                if(!empty($printer->type) && !in_array($printer->type, $printer_types)) {
                    $printer_types[] = $printer->type;
                }
            }
            $data['printer_types'] = array_map(function($type) {
                return (object)[
                    'printer_type' => $type,
                    'is_active' => 1  // Anggap active jika dari printer table
                ];
            }, $printer_types);
        }
        
        $data['title'] = 'Master Toner';
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        $this->load->view('master/toner', $data);
    }

    public function add_toner(){
        $this->form_validation->set_rules('name', 'Nama Toner', 'required|trim');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required|trim|is_unique[inks.serial_number]');
        $this->form_validation->set_rules('printer_type', 'Printer Type', 'required|trim');
        $this->form_validation->set_rules('stock', 'Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('min_stock', 'Minimum Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/toner');
        }

        $name = $this->input->post('name', true);
        $serial_number = $this->input->post('serial_number', true);
        $printer_type = $this->input->post('printer_type', true);

        // Check for duplicate toner name for the same printer type
        if($this->Ink_model->check_duplicate_toner($name, $printer_type)) {
            $this->session->set_flashdata('error', 'Toner dengan nama yang sama sudah ada untuk printer type ini');
            redirect('master/toner');
        }

        // Check for duplicate serial number
        if($this->Ink_model->check_duplicate_serial($serial_number)) {
            $this->session->set_flashdata('error', 'Serial number sudah digunakan oleh toner lain');
            redirect('master/toner');
        }

        $data = [
            'name' => $name,
            'serial_number' => $serial_number,
            'printer_type' => $printer_type,
            'stock' => $this->input->post('stock', true),
            'min_stock' => $this->input->post('min_stock', true),
            'price' => $this->input->post('price', true)
        ];

        if($this->Ink_model->insert_toner($data)) {
            $this->session->set_flashdata('success', 'Toner berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan toner');
        }

        redirect('master/toner');
    }

    /* ==================== ADD MULTIPLE TONERS ==================== */
    public function add_multiple_toners(){
        $items = $this->input->post('items');
        
        if(empty($items) || !is_array($items)) {
            $this->session->set_flashdata('error', 'Minimal satu toner harus ditambahkan');
            redirect('master/toner');
        }

        $success_count = 0;
        $error_messages = [];

        $this->db->trans_start();

        foreach($items as $index => $item) {
            // Validasi setiap item
            if(empty($item['name']) || empty($item['serial_number']) || empty($item['printer_type'])) {
                $error_messages[] = "Item #" . ($index + 1) . ": Data tidak lengkap";
                continue;
            }

            // Check duplicate serial number
            if($this->Ink_model->check_duplicate_serial($item['serial_number'])) {
                $error_messages[] = "Item #" . ($index + 1) . ": Serial number sudah ada";
                continue;
            }

            // Check duplicate toner name for the same printer type
            if($this->Ink_model->check_duplicate_toner($item['name'], $item['printer_type'])) {
                $error_messages[] = "Item #" . ($index + 1) . ": Toner dengan nama yang sama sudah ada untuk printer type ini";
                continue;
            }

            $data = [
                'name' => $item['name'],
                'serial_number' => $item['serial_number'],
                'printer_type' => $item['printer_type'],
                'stock' => isset($item['stock']) ? (int)$item['stock'] : 0,
                'min_stock' => isset($item['min_stock']) ? (int)$item['min_stock'] : 0,
                'price' => isset($item['price']) ? (float)$item['price'] : 0
            ];

            if($this->Ink_model->insert_toner($data)) {
                $success_count++;
            } else {
                $error_messages[] = "Item #" . ($index + 1) . ": Gagal menambahkan ke database";
            }
        }

        $this->db->trans_complete();

        if($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan data');
        } else {
            if($success_count > 0) {
                $message = "Berhasil menambahkan {$success_count} toner";
                if(!empty($error_messages)) {
                    $message .= ". Beberapa item gagal: " . implode(", ", $error_messages);
                }
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('error', 'Tidak ada toner yang berhasil ditambahkan. ' . implode(", ", $error_messages));
            }
        }

        redirect('master/toner');
    }

    public function edit_toner($id){
        $this->form_validation->set_rules('name', 'Nama Toner', 'required|trim');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required|trim');
        $this->form_validation->set_rules('printer_type', 'Printer Type', 'required|trim');
        $this->form_validation->set_rules('min_stock', 'Minimum Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/toner');
        }

        $name = $this->input->post('name', true);
        $serial_number = $this->input->post('serial_number', true);
        $printer_type = $this->input->post('printer_type', true);

        // Check for duplicate serial number (exclude current id)
        if($this->Ink_model->check_duplicate_serial($serial_number, $id)) {
            $this->session->set_flashdata('error', 'Serial number sudah digunakan oleh toner lain');
            redirect('master/toner');
        }

        // Check for duplicate toner name for the same printer type (exclude current id)
        if($this->Ink_model->check_duplicate_toner($name, $printer_type, $id)) {
            $this->session->set_flashdata('error', 'Toner dengan nama yang sama sudah ada untuk printer type ini');
            redirect('master/toner');
        }

        $data = [
            'name' => $name,
            'serial_number' => $serial_number,
            'printer_type' => $printer_type,
            'min_stock' => $this->input->post('min_stock', true),
            'price' => $this->input->post('price', true)
        ];

        if($this->Ink_model->update_toner($id, $data)) {
            $this->session->set_flashdata('success', 'Toner berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate toner');
        }

        redirect('master/toner');
    }

    public function delete_toner($id){
        // Check if toner is used in any process
        $used_in_process = $this->Process_model->check_toner_usage($id);
        
        if($used_in_process) {
            $this->session->set_flashdata('error', 'Toner tidak dapat dihapus karena sudah digunakan dalam proses');
            redirect('master/toner');
        }

        if($this->Ink_model->delete_toner($id)) {
            $this->session->set_flashdata('success', 'Toner berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus toner');
        }

        redirect('master/toner');
    }

    public function get_toner_json($id) {
        $toner = $this->Ink_model->get_toner_by_id($id);
        if($toner) {
            echo json_encode([
                'success' => true,
                'toner' => $toner
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Toner tidak ditemukan'
            ]);
        }
    }

    /* ==================== USER MANAGEMENT - SUPER ADMIN ONLY ==================== */
    public function user_management(){
        // Hanya super_admin yang bisa akses
        if($this->session->userdata('role') !== 'super_admin'){
            $this->session->set_flashdata('error', 'Access denied! Only Super Admin can access User Management.');
            redirect('dashboard');
        }
        
        $data['users'] = $this->User_model->get_all_users();
        $data['title'] = 'User Management';
        // ⭐ TAMBAHAN: Pass username ke view
        $data['username'] = $this->session->userdata('username');
        $this->load->view('master/user_management', $data);
    }

    public function add_user(){
        // Hanya super_admin yang bisa akses
        if($this->session->userdata('role') !== 'super_admin'){
            $this->session->set_flashdata('error', 'Access denied!');
            redirect('dashboard');
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,user,super_admin]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/user_management');
        }

        $data = [
            'username' => $this->input->post('username', true),
            'email' => $this->input->post('email', true),
            'password' => md5($this->input->post('password', true)),
            'role' => $this->input->post('role', true)
        ];

        if($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'User berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan user');
        }

        redirect('master/user_management');
    }

    public function edit_user($id){
        // Hanya super_admin yang bisa akses
        if($this->session->userdata('role') !== 'super_admin'){
            $this->session->set_flashdata('error', 'Access denied!');
            redirect('dashboard');
        }
        
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,user,super_admin]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/user_management');
        }

        $data = [
            'username' => $this->input->post('username', true),
            'email' => $this->input->post('email', true),
            'role' => $this->input->post('role', true)
        ];

        // Jika password diisi, update password juga
        if($this->input->post('password')) {
            $data['password'] = md5($this->input->post('password', true));
        }

        if($this->User_model->update_user($id, $data)) {
            $this->session->set_flashdata('success', 'User berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate user');
        }

        redirect('master/user_management');
    }

    public function delete_user($id){
        // Hanya super_admin yang bisa akses
        if($this->session->userdata('role') !== 'super_admin'){
            $this->session->set_flashdata('error', 'Access denied!');
            redirect('dashboard');
        }
        
        // Prevent user from deleting themselves
        if($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri');
            redirect('master/user_management');
        }

        if($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user');
        }

        redirect('master/user_management');
    }
}