<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Process extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library(['session']);
        $this->load->helper(['url', 'form']);
        $this->load->model(['Process_model', 'Ink_model', 'Printer_model', 'Personnel_model']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /* ================== INDEX ================== */
    public function index() {
        $data = [
            'title'         => 'Toner Process',
            'processes'     => $this->Process_model->get_all(),
            'printers'      => $this->Printer_model->get_all(),
            'inks'          => $this->Ink_model->get_real_stock(),
            'personnel'     => $this->Personnel_model->get_all(),
            'printer_types' => $this->Ink_model->get_available_printer_types()
        ];

        $this->load->view('process/index', $data);
    }

    /* ================== ADD PROCESS ================== */
    public function add() {
        $post = $this->input->post();
        if (!$post) redirect('process');

        foreach ($post['ink_id'] as $i => $ink_id) {
            $qty = (int)($post['qty'][$i] ?? 1);
            $ink = $this->Ink_model->get_by_id($ink_id);
            $unit_price = $ink->price ?? 0;

            $data = [
                'date'            => $post['date'] ?? date('Y-m-d'),
                'printer_id'      => $post['printer_id'],
                'ink_id'          => $ink_id,
                'qty'             => $qty,
                'price'           => $unit_price,
                'personel'        => $post['personel'] ?? '',
                'harga_personel'  => (float)($post['harga_personel'] ?? 0),
                'status'          => 'Finish'
            ];

            $this->Process_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Process added successfully');
        redirect('process');
    }

    /* ================== DELETE PROCESS ================== */
    public function delete($id = null) {
        if (!$id) redirect('process');
        $this->Process_model->delete($id);
        $this->session->set_flashdata('success', 'Process deleted successfully');
        redirect('process');
    }

    /* ================== GET TONER BY PRINTER TYPE - AJAX ================== */
    public function get_toner_by_printer_type() {
        // Set header JSON
        header('Content-Type: application/json');
        
        // Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        $printer_type = $this->input->post('printer_type');
        
        if (empty($printer_type)) {
            echo json_encode(['success' => false, 'message' => 'Printer type is required']);
            return;
        }

        // Ambil data toner berdasarkan printer_type
        $toners = $this->Ink_model->get_inks_by_printer_type($printer_type);
        
        if (empty($toners)) {
            echo json_encode([
                'success' => false, 
                'message' => 'No toner available for this printer type',
                'toners' => []
            ]);
            return;
        }

        // Format data untuk response
        $toner_list = [];
        foreach ($toners as $toner) {
            $toner_list[] = [
                'id' => $toner->id,
                'name' => $toner->name,
                'stock' => $toner->stock,
                'price' => $toner->price,
                'display_text' => $toner->name . ' (Stock: ' . $toner->stock . ')'
            ];
        }

        echo json_encode([
            'success' => true,
            'toners' => $toner_list,
            'message' => 'Toner data retrieved successfully'
        ]);
    }
}