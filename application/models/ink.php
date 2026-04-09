<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ink extends CI_Controller {

    public function __construct(){
        parent::__construct();

        // Cek login
        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }

        // Load model
        $this->load->model('Ink_model');
        $this->load->model('Replacement_model');

        // Load helper & library
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    /* ==================== LIST ==================== */
    public function index(){
        $data['inks'] = $this->Ink_model->get_all(); // stock_display otomatis dikurangi replacement
        $this->load->view('inks/index', $data);
    }

    /* ==================== ADD ==================== */
    public function add(){
        if($this->input->post()){
            $this->form_validation->set_rules('name', 'Ink Name', 'required|trim');
            $this->form_validation->set_rules('stock', 'Stock', 'required|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('min_stock', 'Minimum Stock', 'required|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('price', 'Price', 'numeric|greater_than_equal_to[0]');

            if ($this->form_validation->run() == FALSE){
                // Check if it's AJAX request
                if($this->input->is_ajax_request()){
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => validation_errors()
                    ]);
                    return;
                } else {
                    $this->session->set_flashdata('error', validation_errors());
                    redirect('ink');
                }
            }

            $data = [
                'name' => $this->input->post('name', true),
                'stock' => (int)$this->input->post('stock', true),
                'min_stock' => (int)$this->input->post('min_stock', true),
                'price' => (float)($this->input->post('price') ?: 0),
            ];
            
            $insert_id = $this->Ink_model->insert($data);
            
            // Check if it's AJAX request
            if($this->input->is_ajax_request()){
                if($insert_id){
                    // Get the inserted ink data
                    $new_ink = $this->Ink_model->get_by_id($insert_id, false);
                    
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true,
                        'message' => 'Ink added successfully',
                        'ink' => [
                            'id' => $new_ink->id,
                            'name' => $new_ink->name,
                            'stock' => $new_ink->stock,
                            'min_stock' => $new_ink->min_stock,
                            'price' => $new_ink->price ?? 0
                        ]
                    ]);
                } else {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to add ink'
                    ]);
                }
                return;
            } else {
                $this->session->set_flashdata('success', 'Ink added successfully');
                redirect('ink');
            }
        }

        // If not POST request and not AJAX, show form
        if(!$this->input->is_ajax_request()){
            $this->load->view('inks/form');
        }
    }

    /* ==================== EDIT ==================== */
    public function edit($id){
        $ink = $this->Ink_model->get_by_id($id, false); // false supaya ambil stok asli
        if(!$ink){
            $this->session->set_flashdata('error', 'Ink not found');
            redirect('ink');
        }

        if($this->input->post()){
            $this->form_validation->set_rules('name', 'Ink Name', 'required|trim');
            $this->form_validation->set_rules('stock', 'Stock', 'required|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('min_stock', 'Minimum Stock', 'required|integer|greater_than_equal_to[0]');
            $this->form_validation->set_rules('price', 'Price', 'numeric|greater_than_equal_to[0]');

            if ($this->form_validation->run() == FALSE){
                $this->session->set_flashdata('error', validation_errors());
                redirect('ink');
            }

            $data = [
                'name' => $this->input->post('name', true),
                'stock' => (int)$this->input->post('stock', true),
                'min_stock' => (int)$this->input->post('min_stock', true),
                'price' => (float)($this->input->post('price') ?: 0),
            ];
            
            $this->Ink_model->update($id, $data);
            $this->session->set_flashdata('success', 'Ink updated successfully');
            redirect('ink');
        }

        $data['ink'] = $ink;
        $this->load->view('inks/form', $data);
    }

    /* ==================== DELETE ==================== */
    public function delete($id){
        $ink = $this->Ink_model->get_by_id($id, false);
        if(!$ink){
            $this->session->set_flashdata('error', 'Ink not found');
        } else {
            $this->Ink_model->delete($id);
            $this->session->set_flashdata('success', 'Ink deleted successfully');
        }
        redirect('ink');
    }

    /* ==================== AJAX METHODS ==================== */
    public function get_ink_price(){
        if($this->input->is_ajax_request()){
            $ink_id = $this->input->post('ink_id');
            $ink = $this->Ink_model->get_by_id($ink_id, false);
            
            header('Content-Type: application/json');
            if($ink){
                echo json_encode([
                    'success' => true,
                    'price' => (float)($ink->price ?? 0),
                    'stock' => (int)$ink->stock
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Ink not found'
                ]);
            }
        }
    }

    public function check_stock(){
        if($this->input->is_ajax_request()){
            $ink_id = $this->input->post('ink_id');
            $quantity = (int)$this->input->post('quantity', 1);
            
            $available_stock = $this->Ink_model->get_available_stock($ink_id);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'available_stock' => $available_stock,
                'sufficient' => $available_stock >= $quantity
            ]);
        }
    }
}
?>