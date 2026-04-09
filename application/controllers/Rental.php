<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rental extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Rental_model');
        $this->load->library('session');
        $this->load->helper('url');
        
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index() {
        $data['personnel_data'] = $this->Rental_model->get_by_type('personnel');
        $data['vehicle_data'] = $this->Rental_model->get_by_type('vehicle');
        $data['printer_types_data'] = $this->Rental_model->get_printer_types_data();
        $data['toner_info'] = $this->Rental_model->get_toner_by_printer_type();
        $data['statistics'] = $this->Rental_model->get_statistics();
        $data['title'] = 'Rental Data Management';
        
        // Get user data for role checking
        $data['user_data'] = $this->session->userdata('user_data');
        $data['username'] = $this->session->userdata('username');
        
        $this->load->view('rental/index', $data);
    }

    public function edit_personnel($id) {
        $name = $this->input->post('name');
        $phone = $this->input->post('phone');
        $price = $this->input->post('price');

        if ($name && $phone && $price !== null) {
            $data = [
                'name' => $name,
                'phone' => $phone,
                'price' => $price
            ];
            
            $this->Rental_model->update_personnel($id, $data);
            $this->session->set_flashdata('success', 'Personnel updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }

    public function edit_vehicle($id) {
        $name = $this->input->post('name');
        $type = $this->input->post('type');
        $plate_number = $this->input->post('plate_number');
        $price = $this->input->post('price');

        if ($name && $type && $plate_number && $price !== null) {
            $data = [
                'name' => $name,
                'type' => $type,
                'plate_number' => $plate_number,
                'price' => $price
            ];
            
            $this->Rental_model->update_vehicle($id, $data);
            $this->session->set_flashdata('success', 'Vehicle updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }

    public function delete_personnel($id) {
        $this->Rental_model->delete_personnel($id);
        $this->session->set_flashdata('success', 'Personnel deleted successfully');
        redirect('rental');
    }

    public function delete_vehicle($id) {
        $this->Rental_model->delete_vehicle($id);
        $this->session->set_flashdata('success', 'Vehicle deleted successfully');
        redirect('rental');
    }

    // ================================================================
    // METHOD 1: Add Printer Type - UPDATED
    // ================================================================
    public function add_printer_type() {
        $printer_type = $this->input->post('printer_type');
        $description = $this->input->post('description');  // ✅ FIELD BARU
        $price = $this->input->post('price');
        $qty = $this->input->post('qty') ?? 1;
        $is_active = $this->input->post('is_active') ?? 1;

        // ✅ VALIDASI: Pastikan printer_type, description, dan price tidak kosong
        if ($printer_type && $description && $price !== null) {
            $data = [
                'printer_type' => $printer_type,
                'description' => $description,  // ✅ FIELD BARU
                'harga_printer' => $price,
                'printer_count' => $qty,
                'is_active' => $is_active
            ];
            
            // Insert ke database
            $result = $this->Rental_model->insert_printer_type($data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Printer type added successfully with description');
            } else {
                $this->session->set_flashdata('error', 'Failed to add printer type');
            }
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields (Printer Type, Description, and Price)');
        }

        redirect('rental');
    }

    // ================================================================
    // METHOD 2: Update Printer Type - UPDATED
    // ================================================================
    public function update_printer_type() {
        $id = $this->input->post('id');
        $printer_type = $this->input->post('printer_type');
        $description = $this->input->post('description');  // ✅ FIELD BARU
        $price = $this->input->post('price');
        $qty = $this->input->post('qty');
        $is_active = $this->input->post('is_active') ? 1 : 0;

        // ✅ VALIDASI: Pastikan semua field required terisi
        if ($id && $printer_type && $description && $price !== null) {
            $data = [
                'printer_type' => $printer_type,
                'description' => $description,  // ✅ FIELD BARU
                'harga_printer' => $price,
                'printer_count' => $qty,
                'is_active' => $is_active
            ];
            
            // Update database
            $result = $this->Rental_model->update_printer_type($id, $data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Printer type updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to update printer type');
            }
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }

    public function toggle_printer_type($id) {
        $this->Rental_model->toggle_printer_type_visibility($id);
        $this->session->set_flashdata('success', 'Printer type visibility toggled successfully');
        redirect('rental');
    }

    public function delete_printer_type($id) {
        $this->Rental_model->delete_printer_type($id);
        $this->session->set_flashdata('success', 'Printer type deleted successfully');
        redirect('rental');
    }

    public function add_toner() {
        $printer_type = $this->input->post('printer_type');
        $name = $this->input->post('name');
        $serial_number = $this->input->post('serial_number');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock') ?? 0;
        $min_stock = $this->input->post('min_stock') ?? 0;

        if ($printer_type && $name && $price !== null) {
            $data = [
                'printer_type' => $printer_type,
                'name' => $name,
                'serial_number' => $serial_number,
                'price' => $price,
                'stock' => $stock,
                'min_stock' => $min_stock
            ];
            
            $this->Rental_model->insert_toner($data);
            $this->session->set_flashdata('success', 'Toner added successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }

    public function edit_toner($id) {
        $name = $this->input->post('name');
        $serial_number = $this->input->post('serial_number');
        $price = $this->input->post('price');
        $stock = $this->input->post('stock');
        $min_stock = $this->input->post('min_stock');

        if ($name && $price !== null) {
            $data = [
                'name' => $name,
                'serial_number' => $serial_number,
                'price' => $price,
                'stock' => $stock,
                'min_stock' => $min_stock
            ];
            
            $this->Rental_model->update_toner($id, $data);
            $this->session->set_flashdata('success', 'Toner updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }

    public function delete_toner($id) {
        $this->Rental_model->delete_toner($id);
        $this->session->set_flashdata('success', 'Toner deleted successfully');
        redirect('rental');
    }

    public function get_item() {
        $id = $this->input->get('id');
        $type = $this->input->get('type');
        
        $item = $this->Rental_model->get_by_id($id, $type);
        
        if ($item) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'data' => $item
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Item not found'
            ]);
        }
    }

    public function get_printer_type($id) {
        $printer_type = $this->Rental_model->get_printer_type_by_id($id);
        
        if ($printer_type) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'data' => $printer_type
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Printer type not found'
            ]);
        }
    }

    public function get_toner($id) {
        $toner = $this->Rental_model->get_toner_by_id($id);
        
        if ($toner) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'data' => $toner
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Toner not found'
            ]);
        }
    }

    public function get_statistics() {
        $statistics = $this->Rental_model->get_statistics();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $statistics
        ]);
    }

    // ======================================================================
    // METHODS UNTUK MONTHLY VERIFICATION - FILTER ACTIVE ONLY
    // ======================================================================

    /**
     * Get ALL printer types dengan count (termasuk yang inactive) - AJAX
     * ⚠️ TIDAK DIGUNAKAN LAGI - Diganti dengan get_active_printer_types_for_monthly
     */
    public function get_all_printer_types() {
        $all_printer_types = $this->Rental_model->get_all_printer_types_with_count();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $all_printer_types
        ]);
    }

    /**
     * Get ONLY active printer types - AJAX
     * Untuk Edit Data Rental di Monthly Verification
     */
    public function get_active_printer_types() {
        $active_printer_types = $this->Rental_model->get_active_printer_types_with_count();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $active_printer_types
        ]);
    }

    /**
     * ⚠️ PERBAIKAN: Get complete rental data for Edit Data Rental (Monthly Verification)
     * HANYA data yang AKTIF yang dikembalikan
     */
    public function get_rental_data_for_report() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        if (empty($from_date) || empty($to_date)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Date range required'
            ]);
            return;
        }

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        // ⚠️ PERBAIKAN: Ambil HANYA data yang AKTIF
        // Personnel: is_active = 1
        $personnel_data = $this->Rental_model->get_by_type('personnel');
        
        // Vehicle: is_active = 1
        $vehicle_data = $this->Rental_model->get_by_type('vehicle');
        
        // Printer Types: is_active = 1 (BUKAN get_all, tapi get_active)
        $printer_types_data = $this->Rental_model->get_active_printer_types_with_count();

        // Format data untuk report
        $rental_data = [
            'personnel' => $personnel_data,
            'vehicle' => $vehicle_data,
            'printer_types' => $printer_types_data
        ];

        // Hitung summary
        $rental_summary = [
            'personnel_count' => count($personnel_data),
            'vehicle_count' => count($vehicle_data),
            'printer_count' => array_sum(array_column($printer_types_data, 'printer_count'))
        ];

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'rental_data' => $rental_data,
            'rental_summary' => $rental_summary
        ]);
    }

    /**
     * Get rental summary for report - AJAX
     * HANYA hitung yang aktif
     */
    public function get_rental_summary() {
        $personnel_count = $this->Rental_model->count_active_personnel();
        $vehicle_count = $this->Rental_model->count_active_vehicle();
        
        // Gunakan method untuk mendapatkan HANYA active printer types
        $printer_types = $this->Rental_model->get_active_printer_types_with_count();
        $printer_count = array_sum(array_column($printer_types, 'printer_count'));

        $summary = [
            'personnel_count' => $personnel_count,
            'vehicle_count' => $vehicle_count,
            'printer_count' => $printer_count
        ];

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $summary
        ]);
    }

    // ================================================================
    // OPTIONAL: Method untuk auto-generate description berdasarkan printer_type
    // ================================================================
    /**
     * Helper method untuk generate default description
     * Format: "Sewa Printer [Printer Type]"
     */
    private function generate_default_description($printer_type) {
        return 'Sewa Printer ' . $printer_type;
    }

    /**
     * Alternative add_printer_type dengan auto-generate description jika kosong
     * Gunakan ini jika ingin description optional dengan fallback
     */
    public function add_printer_type_with_fallback() {
        $printer_type = $this->input->post('printer_type');
        $description = $this->input->post('description');
        $price = $this->input->post('price');
        $qty = $this->input->post('qty') ?? 1;
        $is_active = $this->input->post('is_active') ?? 1;

        if ($printer_type && $price !== null) {
            // Auto-generate description jika kosong
            if (empty($description)) {
                $description = $this->generate_default_description($printer_type);
            }

            $data = [
                'printer_type' => $printer_type,
                'description' => $description,
                'harga_printer' => $price,
                'printer_count' => $qty,
                'is_active' => $is_active
            ];
            
            $this->Rental_model->insert_printer_type($data);
            $this->session->set_flashdata('success', 'Printer type added successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all required fields');
        }

        redirect('rental');
    }
    /**
     * AJAX endpoint untuk get description berdasarkan printer type
     * Digunakan oleh Add Printer modal untuk auto-fill description
     */
    public function get_printer_type_description() {
        $printer_type = $this->input->get('type');
        
        if (empty($printer_type)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Printer type is required'
            ]);
            return;
        }
        
        // Get description dari printer_types table
        $result = $this->db
            ->select('description')
            ->where('printer_type', $printer_type)
            ->where('is_active', 1)
            ->get('printer_types')
            ->row();
        
        if ($result && !empty($result->description)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'description' => $result->description
            ]);
        } else {
            // Fallback: generate default description
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'description' => 'Sewa Printer ' . $printer_type
            ]);
        }
    }
}