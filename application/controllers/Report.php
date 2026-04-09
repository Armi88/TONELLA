<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library(['session']);
        $this->load->helper(['url', 'form']);
        $this->load->model('Report_model');

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /* ==================== Daily Process Report ==================== */
    public function index() // agar bisa diakses: /processes/report
    {
        $data['title']      = 'Daily Process Report';
        $data['personnels'] = $this->Report_model->get_all_personnel();
        $data['vehicles']   = $this->Report_model->get_all_vehicle();
        $data['reports']    = $this->Report_model->get_all_reports();

        // Ambil process yang status finish hari ini
        $today = date('Y-m-d');
        $data['finished_processes'] = $this->Report_model->get_finished_processes($today);

        // Generated report ID untuk form baru
        $data['generated_report_id'] = 'PRO' . date('YmdHis') . uniqid();

        // Load view di folder processes
        $this->load->view('report/daily', $data);
    }

    /* ==================== Save/Add Daily Report ==================== */
    public function save_daily()
    {
        $post = $this->input->post();

        // Validasi form
        if (
            !$post ||
            !isset($post['processes']) || empty($post['processes']) ||
            !isset($post['vehicle_id'])   || empty($post['vehicle_id'])
        ) {
            $this->session->set_flashdata('error', 'Form tidak valid');
            redirect(site_url('process/report'));
            return;
        }

        $report_id = $post['report_id'] ?? 'PRO' . date('YmdHis') . uniqid();

        $this->db->trans_start();

        // 1️⃣ Insert report
        $this->Report_model->insert_report([
            'report_id'  => $report_id,
            'tanggal'    => $post['tanggal'] ?? date('Y-m-d'),
            'vehicle_id' => $post['vehicle_id'],
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // 2️⃣ Insert processes
        $processes_to_insert = [];
        foreach ($post['processes'] as $pdata) {
            if (isset($pdata['id'])) {
                $processes_to_insert[$pdata['id']] = [
                    'harga'     => (float)($pdata['harga'] ?? 0),
                    'personnel' => $pdata['personnel'] ?? []
                ];
            }
        }
        if (!empty($processes_to_insert)) {
            $this->Report_model->insert_report_process($report_id, $processes_to_insert);
        }

        // 3️⃣ Insert personnels
        foreach ($post['processes'] as $pdata) {
            if (!empty($pdata['personnel'])) {
                $this->Report_model->insert_report_personnel($report_id, $pdata['personnel']);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        $this->session->set_flashdata(
            $status ? 'success' : 'error',
            $status ? 'Report berhasil disimpan' : 'Gagal menyimpan report'
        );

        redirect(site_url('processes/report'));
    }

    /* ==================== Get Report Detail (AJAX) ==================== */
    public function get_report($report_id)
    {
        $report = $this->Report_model->get_report_detail($report_id);
        echo json_encode($report);
    }

    /* ==================== Delete Report ==================== */
    public function delete($report_id)
    {
        $this->Report_model->delete_report($report_id);
        $this->session->set_flashdata('success', 'Report berhasil dihapus');
        redirect(site_url('processes/report'));
    }
}
