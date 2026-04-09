<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Personnel_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Tampilkan halaman Personnel
    public function personnel() {
        $data['personnel'] = $this->Personnel_model->get_all();
        $this->load->view('personnel/personnel', $data);
    }

    // Tambah Personnel
    public function add_personnel() {
        $name = $this->input->post('name');
        $phone = $this->input->post('phone');

        if($name && $phone) {
            $this->Personnel_model->insert([
                'name'  => $name,
                'phone' => $phone
            ]);
            $this->session->set_flashdata('success', 'Personnel added successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all fields');
        }

        redirect('master/personnel');
    }

    // Edit Personnel
    public function edit_personnel($id) {
        $name = $this->input->post('name');
        $phone = $this->input->post('phone');

        if($name && $phone) {
            $this->Personnel_model->update($id, [
                'name'  => $name,
                'phone' => $phone
            ]);
            $this->session->set_flashdata('success', 'Personnel updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Please fill all fields');
        }

        redirect('master/personnel');
    }

    // Hapus Personnel
    public function delete_personnel($id) {
        $this->Personnel_model->delete($id);
        $this->session->set_flashdata('success', 'Personnel deleted successfully');
        redirect('master/personnel');
    }
}
