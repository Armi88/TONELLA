<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unitrent extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['session']);
        $this->load->helper(['url','form']);
        $this->load->model('Unitrent_model');

        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }
    }

    /* ================== INDEX ================== */
    public function index(){
        $data = [
            'title' => 'Unit Rent',
            'units' => $this->Unitrent_model->get_all()
        ];
        // ✅ FIX: arahkan ke views/unitrent/index.php
        $this->load->view('unitrent/index', $data);
    }

    /* ================== ADD ================== */
    public function add(){
        $post = $this->input->post();
        if(!$post) redirect('unitrent');

        $data = [
            'date'          => $post['date'],
            'printer_id'    => $post['printer_id'],
            'type'          => $post['type'],
            'location'      => $post['location'],
            'serial_number' => $post['serial_number'],
            'ip_address'    => $post['ip_address'],
            'price_rent'    => $post['price_rent']
        ];

        $this->Unitrent_model->insert($data);

        $this->session->set_flashdata('success','Unit rent added successfully');
        redirect('unitrent');
    }

    /* ================== UPDATE ================== */
    public function update(){
        $post = $this->input->post();
        if(!$post) redirect('unitrent');

        $id = $post['id'];

        $update = [
            'date'          => $post['date'],
            'printer_id'    => $post['printer_id'],
            'type'          => $post['type'],
            'location'      => $post['location'],
            'serial_number' => $post['serial_number'],
            'ip_address'    => $post['ip_address'],
            'price_rent'    => $post['price_rent']
        ];

        $this->Unitrent_model->update($id, $update);

        $this->session->set_flashdata('success','Unit rent updated successfully');
        redirect('unitrent');
    }

    /* ================== DELETE ================== */
    public function delete($id){
        if (!$id) redirect('unitrent');
        
        $this->Unitrent_model->delete($id);
        $this->session->set_flashdata('success','Unit rent deleted');
        redirect('unitrent');
    }
}
