<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct(){
        parent::__construct();

        // Cek login
        if(!$this->session->userdata('logged_in')){
            redirect('auth');
        }

        // Load model & database
        $this->load->model('Ink_model');
        $this->load->model('Process_model');
        $this->load->helper('url');
    }

    public function index(){
        // --- Data Cards ---
        $data['total_inks'] = $this->Ink_model->count_all();
        
        // PERBAIKAN: Pastikan low_stock_inks selalu array
        $low_stock_result = $this->Ink_model->get_low_stock();
        $data['low_stock_inks'] = is_array($low_stock_result) ? $low_stock_result : [];
        $data['low_stock_count'] = count($data['low_stock_inks']);
    
        // Process counts
        $data['total_processes']   = $this->Process_model->count_all();
        $data['pending_processes'] = $this->Process_model->count_by_status('pending');
        $data['finished_processes'] = $this->Process_model->count_by_status('finish');
    
        // --- Grafik 7 Hari Terakhir Termasuk Hari Ini ---
        $labels = [];
        $dataTotal = [];
        $dataPending = [];
        $dataFinish = [];
    
        for($i = 6; $i >= 0; $i--){
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d M', strtotime($tanggal));
    
            $dataTotal[]   = $this->Process_model->count_by_date($tanggal);
            $dataPending[] = $this->Process_model->count_by_date_and_status($tanggal, 'pending');
            $dataFinish[]  = $this->Process_model->count_by_date_and_status($tanggal, 'finish');
        }
    
        // Kirim ke view (JSON) - PERBAIKAN: Pastikan selalu array
        $data['labels']       = json_encode($labels);
        $data['dataTotal']    = json_encode($dataTotal);
        $data['dataPending']  = json_encode($dataPending);
        $data['dataFinish']   = json_encode($dataFinish);
    
        // --- Data Stock untuk Chart ---
        // PERBAIKAN: Pastikan $inks selalu array
        $inks_result = $this->Ink_model->get_real_stock();
        $inks = is_array($inks_result) ? $inks_result : [];
        
        $stockData = [];
        $stockLabels = [];
        $minStockData = [];
        $stockColors = [];
    
        // PERBAIKAN: Pastikan $inks tidak null dan adalah array
        if(!empty($inks) && is_array($inks)) {
            foreach($inks as $ink){
                $stockLabels[] = $ink->name;
                $stockData[] = (int)$ink->stock;
                $minStockData[] = (int)$ink->min_stock;
                // Tentukan warna: merah jika stok <= min_stock, biru jika normal
                $stockColors[] = ($ink->stock <= $ink->min_stock) ? 'rgba(239, 68, 68, 0.8)' : 'rgba(59, 130, 246, 0.8)';
            }
        }
    
        // PERBAIKAN: Pastikan selalu mengembalikan array JSON valid
        $data['stockLabels'] = json_encode($stockLabels);
        $data['stockData'] = json_encode($stockData);
        $data['minStockData'] = json_encode($minStockData);
        $data['stockColors'] = json_encode($stockColors);
        
        // PERBAIKAN: Kirim juga count untuk view (untuk pagination)
        $data['stockLabelsCount'] = count($stockLabels);
    
        // Data untuk menu aktif
        $data['current_page'] = 'dashboard';
    
        // Load view utama
        $this->load->view('dashboard', $data);
    }

    /**
     * Update Profile (nama & password)
     */
    public function update_profile() {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('auth');
        }

        if ($this->input->method() === 'post') {
            $name     = $this->input->post('name');
            $password = $this->input->post('password');

            $update_data = ['name' => $name];

            if (!empty($password)) {
                $update_data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $this->db->where('id', $user_id)->update('users', $update_data);
            $this->session->set_userdata('name', $name);
            redirect('dashboard');
        } else {
            redirect('dashboard');
        }
    }
}