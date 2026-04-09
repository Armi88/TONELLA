<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Price extends CI_Controller {

    public function __construct(){
        parent::__construct();

        // Cek login
        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }

        // Load model & library
        $this->load->model('Ink_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    /* ==================== LIST HARGA TONER ==================== */
    public function index(){
        $data['inks'] = $this->Ink_model->get_all_with_price();
        $data['title'] = 'Master Harga Toner';
        $this->load->view('master/price_toner', $data);
    }

    /* ==================== UPDATE HARGA TONER ==================== */
    public function update_price(){
        $ink_id = $this->input->post('ink_id');
        $price = $this->input->post('price');

        // Validasi
        $this->form_validation->set_rules('ink_id', 'Ink ID', 'required|integer');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE){
            $this->session->set_flashdata('error', validation_errors());
            redirect('price');
        }

        // Cek apakah ink exists
        $ink = $this->Ink_model->get_by_id($ink_id, false);
        if(!$ink){
            $this->session->set_flashdata('error', 'Ink not found');
            redirect('price');
        }

        // Update harga
        $update_data = ['price' => (float)$price];
        $this->Ink_model->update($ink_id, $update_data);

        $this->session->set_flashdata('success', 'Price updated successfully');
        redirect('price');
    }

    /* ==================== BULK UPDATE HARGA ==================== */
    public function bulk_update(){
        $prices = $this->input->post('prices');
        
        if(!$prices || !is_array($prices)){
            $this->session->set_flashdata('error', 'No data to update');
            redirect('price');
        }

        $updated_count = 0;
        foreach($prices as $ink_id => $price){
            if(is_numeric($price) && $price >= 0){
                $this->Ink_model->update($ink_id, ['price' => (float)$price]);
                $updated_count++;
            }
        }

        $this->session->set_flashdata('success', "Successfully updated {$updated_count} prices");
        redirect('price');
    }
}