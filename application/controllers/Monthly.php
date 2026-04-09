<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * FIXED: Monthly Report dengan DATA SNAPSHOT INDEPENDENT
 * 
 * Konsep: Data rental di monthly report TIDAK terikat dengan master data
 * - Admin bisa edit qty printer, personel, kendaraan di popup
 * - Data yang diedit disimpan sebagai JSON di monthly_reports.rental_data
 * - Setelah verifikasi super admin, PDF akan menggunakan data dari JSON (bukan master data)
 * - Master data tetap aman, tidak berubah
 */

class Monthly extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library(['session']);
        $this->load->helper(['url','form']);
        $this->load->model(['Monthly_model', 'Signer_model', 'Rental_model', 'Monthly_verification_model']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    /**
     * Halaman utama Monthly Report dengan filter date range
     */
    public function index(){
        // Ambil filter date range dari GET
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        // Validasi dan set default jika diperlukan
        if (!empty($from_date) && !empty($to_date)) {
            // Pastikan format tanggal valid
            $from_date = date('Y-m-d', strtotime($from_date));
            $to_date = date('Y-m-d', strtotime($to_date));
            
            // Pastikan from_date tidak lebih besar dari to_date
            if (strtotime($from_date) > strtotime($to_date)) {
                $temp = $from_date;
                $from_date = $to_date;
                $to_date = $temp;
            }
        }

        // LANGSUNG TAMPILKAN SEMUA DATA jika tidak ada filter
        if (empty($from_date) || empty($to_date)) {
            $ink_usage = $this->Monthly_model->get_finished_reports();
        } else {
            // Filter berdasarkan date range jika ada input
            $ink_usage = $this->Monthly_model->get_finished_reports($from_date, $to_date);
        }

        // Cek verification status jika ada date range
        $verification_status = null;
        if (!empty($from_date) && !empty($to_date)) {
            $verification_status = $this->Monthly_verification_model->get_verification_status($from_date, $to_date);
        }

        $data = [
            'title'               => 'Monthly Report',
            'ink_usage'           => $ink_usage,
            'from_date'           => $from_date,
            'to_date'             => $to_date,
            'verification_status' => $verification_status
        ];

        $this->load->view('report/monthly', $data);
    }

    /**
     * Generate PDF Monthly Report (Halaman 1 - Landscape)
     */
    public function print_pdf(){
        // Ambil filter date range dari GET
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        // Validasi date range
        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly');
            return;
        }

        // Format tanggal
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        // Ambil data toner usage
        if (method_exists($this->Monthly_model, 'get_finished_reports_with_toner_details')) {
            $ink_usage = $this->Monthly_model->get_finished_reports_with_toner_details($from_date, $to_date);
        } else {
            $ink_usage = $this->Monthly_model->get_finished_reports($from_date, $to_date);
        }
        
        // Ambil data printer
        $printer_types = $this->Monthly_model->get_distinct_printer_types();
        $printer_usage = $this->Monthly_model->get_printer_usage_count($from_date, $to_date);

        // Gunakan Rental_model untuk data gabungan
        $rental_data = $this->Rental_model->get_rental_data_for_report($from_date, $to_date);
        $rental_summary = $this->Rental_model->get_rental_summary_for_report();
        
        // Backward compatibility: tetap kirim personnel dan vehicle terpisah untuk fallback
        $personnel = $this->Monthly_model->get_personnel($from_date, $to_date);
        $vehicle = $this->Monthly_model->get_vehicle($from_date, $to_date);

        // Get signers
        $signers = $this->get_signers_by_order_empty();

        // Hitung total biaya
        $cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);

        $data = [
            'ink_usage'           => $ink_usage,
            'rental_data'         => $rental_data,
            'rental_summary'      => $rental_summary,
            'personnel'           => $personnel,
            'vehicle'             => $vehicle,
            'printer_types'       => $printer_types,
            'printer_usage'       => $printer_usage,
            'from_date'           => $from_date,
            'to_date'             => $to_date,
            'signers'             => $signers,
            'cost_summary'        => $cost_summary,
            'is_verified_export'  => true
        ];

        // Load view HTML jadi string
        $html = $this->load->view('report/monthly_pdf', $data, TRUE);

        // Load library Dompdf
        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->render();

        // Stream ke browser
        $filename = "monthly-report-{$from_date}-to-{$to_date}.pdf";
        $this->pdf->stream($filename, ["Attachment" => 0]);
    }

    /**
     * Generate PDF Monthly Report Page 2 (Halaman 2 - Portrait)
     */
    public function print_pdf_page2(){
        // Ambil filter date range dari GET
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        // Validasi date range
        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly');
            return;
        }

        // Format tanggal
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        // Ambil data toner usage
        if (method_exists($this->Monthly_model, 'get_finished_reports_with_toner_details')) {
            $ink_usage = $this->Monthly_model->get_finished_reports_with_toner_details($from_date, $to_date);
        } else {
            $ink_usage = $this->Monthly_model->get_finished_reports($from_date, $to_date);
        }
        
        // Ambil data printer
        $printer_types = $this->Monthly_model->get_distinct_printer_types();
        $printer_usage = $this->Monthly_model->get_printer_usage_count($from_date, $to_date);

        // Gunakan Rental_model untuk data gabungan
        $rental_data = $this->Rental_model->get_rental_data_for_report($from_date, $to_date);
        $rental_summary = $this->Rental_model->get_rental_summary_for_report();
        
        // Backward compatibility: tetap kirim personnel dan vehicle terpisah untuk fallback
        $personnel = $this->Monthly_model->get_personnel($from_date, $to_date);
        $vehicle = $this->Monthly_model->get_vehicle($from_date, $to_date);

        // Get signers
        $signers = $this->get_signers_by_order_empty();

        // Hitung total biaya
        $cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);

        $data = [
            'ink_usage'           => $ink_usage,
            'rental_data'         => $rental_data,
            'rental_summary'      => $rental_summary,
            'personnel'           => $personnel,
            'vehicle'             => $vehicle,
            'printer_types'       => $printer_types,
            'printer_usage'       => $printer_usage,
            'from_date'           => $from_date,
            'to_date'             => $to_date,
            'signers'             => $signers,
            'cost_summary'        => $cost_summary,
            'is_verified_export'  => true
        ];

        // Load view HTML jadi string
        $html = $this->load->view('report/monthly_pdf_page2', $data, TRUE);

        // Load library Dompdf
        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();

        // Stream ke browser
        $filename = "monthly-report-page2-{$from_date}-to-{$to_date}.pdf";
        $this->pdf->stream($filename, ["Attachment" => 0]);
    }

    /**
     * âœ… UPDATED: Submit data untuk verifikasi dengan SIGNERS (ADMIN ONLY)
     */
    public function submit_for_verification(){
        // Pastikan hanya admin yang bisa submit
        if (!$this->is_admin()) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Access denied. Admin only.'
            ]);
            return;
        }

        // Validasi input
        $from_date = $this->input->post('from_date');
        $to_date = $this->input->post('to_date');
        $edited_data = $this->input->post('edited_data');
        
        // âœ… NEW: Get selected signers
        $vendor_signer = $this->input->post('vendor_signer');
        $organik1_signer = $this->input->post('organik1_signer');
        $organik2_signer = $this->input->post('organik2_signer');

        if (empty($from_date) || empty($to_date) || empty($edited_data)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
            return;
        }

        // âœ… NEW: Validate signers - at least one must be selected
        if (empty($vendor_signer) && empty($organik1_signer) && empty($organik2_signer)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Silakan pilih minimal satu penandatangan'
            ]);
            return;
        }

        // Decode edited data
        $rental_data = json_decode($edited_data, true);
        
        if (!$rental_data) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Format data tidak valid'
            ]);
            return;
        }

        // âœ… NEW: Add signers to rental_data
        $rental_data['signers'] = [
            'vendor' => $vendor_signer ?: '',
            'organik1' => $organik1_signer ?: '',
            'organik2' => $organik2_signer ?: ''
        ];

        // Generate report number
        $report_number = 'MR-' . date('YmdHis');

        // Get admin info
        $admin_id = $this->session->userdata('user_id');
        $admin_name = $this->session->userdata('username');

        // Hitung total printer yang digunakan
        $printer_count = 0;
        if (isset($rental_data['printer_types']) && is_array($rental_data['printer_types'])) {
            foreach ($rental_data['printer_types'] as $printer) {
                if (isset($printer['printer_count'])) {
                    $printer_count += (int)$printer['printer_count'];
                }
            }
        }

        // âœ… NEW: Prepare data with signers
        $data = [
            'report_number'       => $report_number,
            'admin_id'            => $admin_id,
            'admin_name'          => $admin_name,
            'from_date'           => date('Y-m-d', strtotime($from_date)),
            'to_date'             => date('Y-m-d', strtotime($to_date)),
            'rental_data'         => json_encode($rental_data),
            'selected_signers'    => json_encode($rental_data['signers']), // âœ… NEW
            'printer_count_used'  => $printer_count,
            'status'              => 'pending',
            'submitted_at'        => date('Y-m-d H:i:s')
        ];

        $result = $this->Monthly_verification_model->submit_report($data);

        header('Content-Type: application/json');
        if ($result) {
            // Log activity
            log_message('info', "Monthly report submitted: {$report_number} by {$admin_name}");
            log_message('debug', "Selected signers - Vendor: {$vendor_signer}, Organik1: {$organik1_signer}, Organik2: {$organik2_signer}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Report berhasil disubmit untuk verifikasi',
                'report_number' => $report_number
            ]);
        } else {
            log_message('error', "Failed to submit monthly report for {$admin_name}");
            
            echo json_encode([
                'success' => false,
                'message' => 'Gagal submit report. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * Cek status verifikasi report
     */
    public function check_verification_status(){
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

        $status = $this->Monthly_verification_model->get_verification_status($from_date, $to_date);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'status' => $status
        ]);
    }

    /**
     * FIXED: Export PDF dengan DATA SNAPSHOT dari verified rental_data
     * Semua data (Printer, Personnel, Vehicle) diambil dari JSON, BUKAN dari master data
     */
    public function export_verified_pdf(){
        // Pastikan hanya admin atau superadmin yang bisa export
        if (!$this->is_admin() && !$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Admin or Superadmin only.');
            redirect('dashboard');
            return;
        }

        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        // Validasi date range
        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly');
            return;
        }

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        // Cek apakah sudah diverifikasi
        $verified_report = $this->Monthly_verification_model->get_verified_report($from_date, $to_date);

        if (!$verified_report) {
            $this->session->set_flashdata('error', 'Report belum diverifikasi oleh superadmin.');
            redirect('monthly');
            return;
        }

        // ===================================================================
        // PENTING: Ambil SEMUA data dari verified rental_data (JSON)
        // BUKAN dari master data!
        // ===================================================================
        $rental_data_json = json_decode($verified_report->rental_data, true);
        
        // Ambil data toner usage (ini tetap dari database karena bukan bagian dari snapshot)
        if (method_exists($this->Monthly_model, 'get_finished_reports_with_toner_details')) {
            $ink_usage = $this->Monthly_model->get_finished_reports_with_toner_details($from_date, $to_date);
        } else {
            $ink_usage = $this->Monthly_model->get_finished_reports($from_date, $to_date);
        }
        
        // ===================================================================
        // FIXED: Convert rental_data JSON ke format yang dibutuhkan PDF
        // ===================================================================
        
        // 1. PERSONNEL dari JSON (BUKAN dari master data)
        $personnel = [];
        if (isset($rental_data_json['personnel']) && is_array($rental_data_json['personnel'])) {
            foreach ($rental_data_json['personnel'] as $p) {
                $personnel[] = (object)[
                    'id' => $p['id'] ?? null,
                    'name' => $p['name'] ?? '',
                    'phone' => $p['phone'] ?? '',
                    'price' => $p['price'] ?? 0
                ];
            }
        }
        
        // 2. VEHICLE dari JSON (BUKAN dari master data)
        $vehicle = [];
        if (isset($rental_data_json['vehicle']) && is_array($rental_data_json['vehicle'])) {
            foreach ($rental_data_json['vehicle'] as $v) {
                $vehicle[] = (object)[
                    'id' => $v['id'] ?? null,
                    'name' => $v['name'] ?? '',
                    'type' => $v['type'] ?? '',
                    'plate_number' => $v['plate_number'] ?? '',
                    'price' => $v['price'] ?? 0
                ];
            }
        }
        
        // 3. PRINTER TYPES dari JSON (BUKAN dari master data)
        $printer_types = [];
        $total_printer_verified = 0;
        if (isset($rental_data_json['printer_types']) && is_array($rental_data_json['printer_types'])) {
            foreach ($rental_data_json['printer_types'] as $pt) {
                $printer_count = intval($pt['printer_count'] ?? 0);
                $total_printer_verified += $printer_count;
                
                // Convert ke object untuk kompatibilitas dengan view
                $printer_types[] = (object)[
                    'id' => $pt['id'] ?? null,
                    'printer_type' => $pt['printer_type'] ?? '',
                    'type' => $pt['printer_type'] ?? '', // Alias untuk compatibility
                    'deskripsi' => $pt['description'] ?? ('Sewa Printer ' . ($pt['printer_type'] ?? '')),
                    'price' => $pt['harga_printer'] ?? 0,
                    'harga_printer' => $pt['harga_printer'] ?? 0,
                    'printer_count' => $printer_count,
                    'is_active' => $pt['is_active'] ?? '1'
                ];
            }
        }
        
        // ===================================================================
        // Hitung summary dari data snapshot (bukan dari master data)
        // ===================================================================
        $rental_summary = [
            'personnel_count' => count($personnel),
            'vehicle_count' => count($vehicle),
            'printer_count' => $total_printer_verified
        ];

        // Get signers - ambil dari verified report jika ada
        $signers = $this->get_signers_from_verified_report($verified_report);

        // ===================================================================
        // FIXED: Hitung cost dari data snapshot (bukan dari master data)
        // ===================================================================
        
        // 1. Personnel cost dari snapshot
        $personnel_cost = 0;
        foreach ($personnel as $p) {
            $personnel_cost += floatval($p->price ?? 0);
        }
        
        // 2. Vehicle cost dari snapshot
        $vehicle_cost = 0;
        foreach ($vehicle as $v) {
            $vehicle_cost += floatval($v->price ?? 0);
        }
        
        // 3. Printer cost dari snapshot
        $verified_printer_cost = 0;
        foreach ($printer_types as $pt) {
            $price = floatval($pt->price ?? 0);
            $count = intval($pt->printer_count ?? 0);
            $verified_printer_cost += ($price * $count);
        }
        
        // 4. Ink cost dan process personnel tetap dari database (bukan bagian dari snapshot)
        $base_cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);
        
        // 5. Compile final cost summary
        $cost_summary = [
            'printer_cost' => $verified_printer_cost,
            'personnel_cost' => $personnel_cost,
            'vehicle_cost' => $vehicle_cost,
            'ink_cost' => $base_cost_summary['ink_cost'],
            'process_personnel_cost' => $base_cost_summary['process_personnel_cost'],
            'section_1_total' => $verified_printer_cost + $personnel_cost + $vehicle_cost,
            'section_2_total' => $base_cost_summary['ink_cost'] + $base_cost_summary['process_personnel_cost'],
            'grand_total' => $verified_printer_cost + $personnel_cost + $vehicle_cost + $base_cost_summary['ink_cost'] + $base_cost_summary['process_personnel_cost']
        ];

        // ===================================================================
        // Printer usage count (optional, untuk informasi tambahan)
        // ===================================================================
        $printer_usage = $this->Monthly_model->get_printer_usage_count($from_date, $to_date);

        // ===================================================================
        // Prepare data untuk view PDF
        // SEMUA data rental berasal dari snapshot (verified rental_data)
        // ===================================================================
        
        // Check if this is a preview request (for Super Admin)
        $is_preview = $this->input->get('preview') == '1';
        
        $data = [
            'ink_usage'           => $ink_usage,
            'rental_data'         => $rental_data_json,
            'rental_summary'      => $rental_summary,
            'personnel'           => $personnel,        // DARI SNAPSHOT
            'vehicle'             => $vehicle,          // DARI SNAPSHOT
            'printer_types'       => $printer_types,    // DARI SNAPSHOT
            'printer_usage'       => $printer_usage,
            'from_date'           => $from_date,
            'to_date'             => $to_date,
            'signers'             => $signers,
            'cost_summary'        => $cost_summary,     // DIHITUNG DARI SNAPSHOT
            'verified_report'     => $verified_report,
            'is_verified_export'  => true,               // Menandakan ini adalah export verified
            'is_preview'          => $is_preview         // Pass preview mode to view
        ];

        // Load view HTML jadi string
        $html = $this->load->view('report/monthly_pdf', $data, TRUE);

        // Load library Dompdf
        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->render();

        // Update export date
        $this->Monthly_verification_model->update_export_date(
            $verified_report->id, 
            $this->session->userdata('user_id')
        );

        // Stream ke browser
        $filename = "monthly-report-verified-{$from_date}-to-{$to_date}" . ($is_preview ? '_preview' : '') . ".pdf";
        $this->pdf->stream($filename, ["Attachment" => 0]);
    }

    /**
     * FIXED: Export PDF Page 2 dengan DATA SNAPSHOT
     */
    public function export_verified_pdf_page2(){
        // Pastikan hanya admin atau superadmin yang bisa export
        if (!$this->is_admin() && !$this->is_superadmin()) {
            $this->session->set_flashdata('error', 'Access denied. Admin or Superadmin only.');
            redirect('dashboard');
            return;
        }

        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        // Validasi date range
        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly');
            return;
        }

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        // Cek apakah sudah diverifikasi
        $verified_report = $this->Monthly_verification_model->get_verified_report($from_date, $to_date);

        if (!$verified_report) {
            $this->session->set_flashdata('error', 'Report belum diverifikasi oleh superadmin.');
            redirect('monthly');
            return;
        }

        // Ambil data dari verified report
        $rental_data_json = json_decode($verified_report->rental_data, true);

        // Ambil data toner usage dengan details
        if (method_exists($this->Monthly_model, 'get_finished_reports_with_toner_details')) {
            $ink_usage = $this->Monthly_model->get_finished_reports_with_toner_details($from_date, $to_date);
        } else {
            $ink_usage = $this->Monthly_model->get_finished_reports($from_date, $to_date);
        }

        // Convert data dari snapshot
        $personnel = [];
        if (isset($rental_data_json['personnel']) && is_array($rental_data_json['personnel'])) {
            foreach ($rental_data_json['personnel'] as $p) {
                $personnel[] = (object)[
                    'id' => $p['id'] ?? null,
                    'name' => $p['name'] ?? '',
                    'phone' => $p['phone'] ?? '',
                    'price' => $p['price'] ?? 0
                ];
            }
        }

        $vehicle = [];
        if (isset($rental_data_json['vehicle']) && is_array($rental_data_json['vehicle'])) {
            foreach ($rental_data_json['vehicle'] as $v) {
                $vehicle[] = (object)[
                    'id' => $v['id'] ?? null,
                    'name' => $v['name'] ?? '',
                    'type' => $v['type'] ?? '',
                    'plate_number' => $v['plate_number'] ?? '',
                    'price' => $v['price'] ?? 0
                ];
            }
        }

        $printer_types = [];
        $total_printer_verified = 0;
        if (isset($rental_data_json['printer_types']) && is_array($rental_data_json['printer_types'])) {
            foreach ($rental_data_json['printer_types'] as $pt) {
                $printer_count = intval($pt['printer_count'] ?? 0);
                $total_printer_verified += $printer_count;
                
                $printer_types[] = (object)[
                    'id' => $pt['id'] ?? null,
                    'printer_type' => $pt['printer_type'] ?? '',
                    'type' => $pt['printer_type'] ?? '',
                    'deskripsi' => $pt['description'] ?? ('Sewa Printer ' . ($pt['printer_type'] ?? '')),
                    'price' => $pt['harga_printer'] ?? 0,
                    'harga_printer' => $pt['harga_printer'] ?? 0,
                    'printer_count' => $printer_count,
                    'is_active' => $pt['is_active'] ?? '1'
                ];
            }
        }

        // Hitung summary dan cost dari snapshot
        $rental_summary = [
            'personnel_count' => count($personnel),
            'vehicle_count' => count($vehicle),
            'printer_count' => $total_printer_verified
        ];

        $personnel_cost = 0;
        foreach ($personnel as $p) {
            $personnel_cost += floatval($p->price ?? 0);
        }
        
        $vehicle_cost = 0;
        foreach ($vehicle as $v) {
            $vehicle_cost += floatval($v->price ?? 0);
        }
        
        $verified_printer_cost = 0;
        foreach ($printer_types as $pt) {
            $price = floatval($pt->price ?? 0);
            $count = intval($pt->printer_count ?? 0);
            $verified_printer_cost += ($price * $count);
        }

        $base_cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);
        
        $cost_summary = [
            'printer_cost' => $verified_printer_cost,
            'personnel_cost' => $personnel_cost,
            'vehicle_cost' => $vehicle_cost,
            'ink_cost' => $base_cost_summary['ink_cost'],
            'process_personnel_cost' => $base_cost_summary['process_personnel_cost'],
            'section_1_total' => $verified_printer_cost + $personnel_cost + $vehicle_cost,
            'section_2_total' => $base_cost_summary['ink_cost'] + $base_cost_summary['process_personnel_cost'],
            'grand_total' => $verified_printer_cost + $personnel_cost + $vehicle_cost + $base_cost_summary['ink_cost'] + $base_cost_summary['process_personnel_cost']
        ];

        // Get signers - ambil dari verified report jika ada
        $signers = $this->get_signers_from_verified_report($verified_report);
        
        $printer_usage = $this->Monthly_model->get_printer_usage_count($from_date, $to_date);

        // Check if this is a preview request (for Super Admin)
        $is_preview = $this->input->get('preview') == '1';

        $data = [
            'ink_usage'           => $ink_usage,
            'rental_data'         => $rental_data_json,
            'rental_summary'      => $rental_summary,
            'personnel'           => $personnel,
            'vehicle'             => $vehicle,
            'printer_types'       => $printer_types,
            'printer_usage'       => $printer_usage,
            'from_date'           => $from_date,
            'to_date'             => $to_date,
            'signers'             => $signers,
            'cost_summary'        => $cost_summary,
            'verified_report'     => $verified_report,
            'is_verified_export'  => true,
            'is_preview'          => $is_preview  // Pass preview mode to view
        ];

        // Load view untuk page 2
        $html = $this->load->view('report/monthly_pdf_page2', $data, TRUE);

        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->render();

        $filename = "monthly-report-verified-page2-{$from_date}-to-{$to_date}" . ($is_preview ? '_preview' : '') . ".pdf";
        $this->pdf->stream($filename, ["Attachment" => 0]);
    }

    /**
     * Get rental data untuk edit (AJAX)
     */
    public function get_rental_data(){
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

        // Ambil data rental dari Rental_model
        $rental_data = $this->Rental_model->get_rental_data_for_report($from_date, $to_date);
        $rental_summary = $this->Rental_model->get_rental_summary_for_report();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'rental_data' => $rental_data,
            'rental_summary' => $rental_summary
        ]);
    }

    /**
     * Get rental data FULL dengan SEMUA printer types
     */
    public function get_rental_data_full(){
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

        // Ambil data rental dari Rental_model
        $rental_data = $this->Rental_model->get_rental_data_for_report($from_date, $to_date);
        $rental_summary = $this->Rental_model->get_rental_summary_for_report();

        // PENTING: Ambil SEMUA printer types dari database
        $all_printer_types = $this->Rental_model->get_all_printer_types_with_count();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'rental_data' => $rental_data,
            'rental_summary' => $rental_summary,
            'all_printer_types' => $all_printer_types
        ]);
    }

    /**
     * âœ… VERIFIED WORKING: Get rental data untuk edit modal dengan SIGNERS
     */
    public function get_rental_data_for_edit_modal(){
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

        try {
            // ===== DEBUG: Log start =====
            log_message('debug', '=== get_rental_data_for_edit_modal START ===');
            log_message('debug', 'Date range: ' . $from_date . ' to ' . $to_date);
            
            // Ambil data lengkap dari Rental_model
            $rental_data = $this->Rental_model->get_rental_data_for_edit_modal();
            
            // ===== DEBUG: Check what we got from model =====
            log_message('debug', 'rental_data keys: ' . json_encode(array_keys($rental_data)));
            log_message('debug', 'personnel count: ' . (isset($rental_data['personnel']) ? count($rental_data['personnel']) : 'NULL'));
            log_message('debug', 'vehicle count: ' . (isset($rental_data['vehicle']) ? count($rental_data['vehicle']) : 'NULL'));
            log_message('debug', 'printer_types count: ' . (isset($rental_data['printer_types']) ? count($rental_data['printer_types']) : 'NULL'));
            
            // ===== CRITICAL FIX: Ensure arrays are not null =====
            if (!isset($rental_data['personnel']) || !is_array($rental_data['personnel'])) {
                log_message('error', 'Personnel is NULL or not array!');
                $rental_data['personnel'] = [];
            }
            
            if (!isset($rental_data['vehicle']) || !is_array($rental_data['vehicle'])) {
                log_message('error', 'Vehicle is NULL or not array!');
                $rental_data['vehicle'] = [];
            }
            
            if (!isset($rental_data['printer_types']) || !is_array($rental_data['printer_types'])) {
                log_message('error', 'Printer types is NULL or not array!');
                $rental_data['printer_types'] = [];
            }
            
            // ===== DEBUG: Log actual data =====
            log_message('debug', 'Personnel data: ' . json_encode($rental_data['personnel']));
            log_message('debug', 'Vehicle data: ' . json_encode($rental_data['vehicle']));
            
            // Ambil SEMUA printer types untuk modal (termasuk yang inactive untuk info)
            $all_printer_types = $this->Rental_model->get_active_printer_types_for_monthly();
            
            // ===== DEBUG: Log printer types =====
            log_message('debug', 'all_printer_types count: ' . (is_array($all_printer_types) ? count($all_printer_types) : 'NULL'));
            
            // Ambil summary untuk info tambahan
            $rental_summary = $this->Rental_model->get_rental_summary_for_report();
            
            // ===== NEW: Get active signers untuk dropdown =====
            $signers = [
                'vendor' => $this->Signer_model->get_active_signers_by_type('vendor'),
                'organik1' => $this->Signer_model->get_active_signers_by_type('organik1'),
                'organik2' => $this->Signer_model->get_active_signers_by_type('organik2')
            ];
            
            // ===== DEBUG: Log signers data =====
            log_message('debug', 'Vendor signers count: ' . (is_array($signers['vendor']) ? count($signers['vendor']) : 'NULL'));
            log_message('debug', 'Organik1 signers count: ' . (is_array($signers['organik1']) ? count($signers['organik1']) : 'NULL'));
            log_message('debug', 'Organik2 signers count: ' . (is_array($signers['organik2']) ? count($signers['organik2']) : 'NULL'));
            
            // ===== Prepare response =====
            $response = [
                'success' => true,
                'rental_data' => [
                    'personnel' => $rental_data['personnel'],
                    'vehicle' => $rental_data['vehicle'],
                    'printer_types' => $rental_data['printer_types']
                ],
                'all_printer_types' => $all_printer_types,
                'rental_summary' => $rental_summary,
                'signers' => $signers  // Tambahkan ini
            ];
            
            // ===== DEBUG: Log final response =====
            log_message('debug', 'Final response personnel count: ' . count($response['rental_data']['personnel']));
            log_message('debug', 'Final response vehicle count: ' . count($response['rental_data']['vehicle']));
            log_message('debug', 'Final response signers vendor count: ' . count($response['signers']['vendor']));
            log_message('debug', '=== get_rental_data_for_edit_modal END ===');

            header('Content-Type: application/json');
            echo json_encode($response);
            
        } catch (Exception $e) {
            // ===== DEBUG: Log exception =====
            log_message('error', 'Exception in get_rental_data_for_edit_modal: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Failed to fetch data: ' . $e->getMessage(),
                'debug' => [
                    'exception' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            ]);
        }
    }

    /**
     * Halaman rangkuman bulanan (summary)
     */
    public function summary() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        if (!empty($from_date) && !empty($to_date)) {
            $from_date = date('Y-m-d', strtotime($from_date));
            $to_date = date('Y-m-d', strtotime($to_date));
            
            if (strtotime($from_date) > strtotime($to_date)) {
                $temp = $from_date;
                $from_date = $to_date;
                $to_date = $temp;
            }
        } else {
            $from_date = date('Y-m-01');
            $to_date = date('Y-m-t');
        }

        $printer_types = $this->Monthly_model->get_distinct_printer_types();
        $personnel = $this->Monthly_model->get_personnel($from_date, $to_date);
        $vehicle = $this->Monthly_model->get_vehicle($from_date, $to_date);
        $printer_usage_stats = $this->Monthly_model->get_printer_usage_stats($from_date, $to_date);
        $cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);

        $data = [
            'title' => 'Monthly Summary Report',
            'printer_types' => $printer_types,
            'personnel' => $personnel,
            'vehicle' => $vehicle,
            'printer_usage_stats' => $printer_usage_stats,
            'cost_summary' => $cost_summary,
            'from_date' => $from_date,
            'to_date' => $to_date
        ];

        $this->load->view('report/monthly_summary', $data);
    }

    /**
     * Generate PDF Summary Report
     */
    public function print_summary_pdf() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly/summary');
            return;
        }

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        $printer_types = $this->Monthly_model->get_distinct_printer_types();
        $personnel = $this->Monthly_model->get_personnel($from_date, $to_date);
        $vehicle = $this->Monthly_model->get_vehicle($from_date, $to_date);
        $printer_usage_stats = $this->Monthly_model->get_printer_usage_stats($from_date, $to_date);
        $cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);
        $signers = $this->get_signers_by_order_empty();

        $data = [
            'printer_types' => $printer_types,
            'personnel' => $personnel,
            'vehicle' => $vehicle,
            'printer_usage_stats' => $printer_usage_stats,
            'cost_summary' => $cost_summary,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'signers' => $signers
        ];

        $html = $this->load->view('report/monthly_summary_pdf', $data, TRUE);

        $this->load->library('pdf');
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();

        $filename = "monthly-summary-{$from_date}-to-{$to_date}.pdf";
        $this->pdf->stream($filename, ["Attachment" => 0]);
    }

    /**
     * API untuk mendapatkan statistik penggunaan printer (AJAX)
     */
    public function api_printer_stats() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        $stats = $this->Monthly_model->get_printer_usage_stats($from_date, $to_date);
        
        header('Content-Type: application/json');
        echo json_encode($stats);
    }

    /**
     * API untuk mendapatkan total biaya (AJAX)
     */
    public function api_cost_summary() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        $cost_summary = $this->Monthly_model->get_total_cost_summary($from_date, $to_date);
        
        $result = [
            'ink_cost' => $cost_summary['ink_cost'] ?? 0,
            'personnel_cost' => $cost_summary['personnel_cost'] ?? 0,
            'process_personnel_cost' => $cost_summary['process_personnel_cost'] ?? 0,
            'vehicle_cost' => $cost_summary['vehicle_cost'] ?? 0,
            'printer_cost' => $cost_summary['printer_cost'] ?? 0,
            'total_cost' => ($cost_summary['ink_cost'] ?? 0) + 
                           ($cost_summary['personnel_cost'] ?? 0) + 
                           ($cost_summary['vehicle_cost'] ?? 0) + 
                           ($cost_summary['printer_cost'] ?? 0)
        ];
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * API untuk mendapatkan data printer tanpa duplikasi (AJAX)
     */
    public function api_printer_data() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        $printer_types = $this->Monthly_model->get_distinct_printer_types();
        $printer_usage = $this->Monthly_model->get_printer_usage_count($from_date, $to_date);
        
        $result = [
            'printer_types' => $printer_types,
            'printer_usage' => $printer_usage
        ];
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Print kedua PDF sekaligus
     */
    public function print_all_pdf() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');

        if (empty($from_date) || empty($to_date)) {
            $this->session->set_flashdata('error', 'Please select date range first');
            redirect('monthly');
            return;
        }

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));

        $this->session->set_flashdata('success', 'Silakan download kedua PDF (Halaman 1 dan Halaman 2)');
        redirect("monthly?from_date={$from_date}&to_date={$to_date}");
    }

    // ======================================================================
    // HELPER METHODS
    // ======================================================================

    /**
     * Get signers with empty fallback
     * Updated to support organik1 and organik2
     */
    private function get_signers_by_order_empty() {
        $signers = [];
        
        $vendor = $this->Signer_model->get_signers_by_type('vendor', 1);
        if (!empty($vendor)) {
            $signers[] = $vendor[0];
        } else {
            $signers[] = (object)[
                'company' => '',
                'name' => 'Masukkan Data',
                'position' => '',
                'type' => 'vendor'
            ];
        }
        
        // Get organik1 signer
        $organik1 = $this->Signer_model->get_signers_by_type('organik1', 1);
        if (!empty($organik1)) {
            $signers[] = $organik1[0];
        }
        
        // Get organik2 signer
        $organik2 = $this->Signer_model->get_signers_by_type('organik2', 1);
        if (!empty($organik2)) {
            $signers[] = $organik2[0];
        }
        
        while (count($signers) < 3) {
            $signers[] = (object)[
                'company' => '',
                'name' => 'Masukkan Data',
                'position' => '',
                'type' => 'organik'
            ];
        }
        
        return $signers;
    }

    /**
     * âœ… NEW: Get signers from verified report
     */
    private function get_signers_from_verified_report($verified_report) {
        $signers = [];
        
        // Coba ambil dari selected_signers terlebih dahulu
        if (!empty($verified_report->selected_signers)) {
            $selected_signers = json_decode($verified_report->selected_signers, true);
            
            if (isset($selected_signers['vendor']) && !empty($selected_signers['vendor'])) {
                $vendor = $this->Signer_model->get_signer_by_id($selected_signers['vendor']);
                if ($vendor) {
                    $signers[] = $vendor;
                }
            }
            
            if (isset($selected_signers['organik1']) && !empty($selected_signers['organik1'])) {
                $organik1 = $this->Signer_model->get_signer_by_id($selected_signers['organik1']);
                if ($organik1) {
                    $signers[] = $organik1;
                }
            }
            
            if (isset($selected_signers['organik2']) && !empty($selected_signers['organik2'])) {
                $organik2 = $this->Signer_model->get_signer_by_id($selected_signers['organik2']);
                if ($organik2) {
                    $signers[] = $organik2;
                }
            }
        }
        
        // Fallback ke default jika tidak ada signers yang dipilih
        if (empty($signers)) {
            $signers = $this->get_signers_by_order_empty();
        }
        
        return $signers;
    }

    /**
     * Helper: Check if user is admin (username ends with .cgk)
     */
    private function is_admin(){
        $username = $this->session->userdata('username');
        return substr($username, -4) === '.cgk';
    }

    /**
     * Helper: Check if user is superadmin (username ends with .IT)
     */
    private function is_superadmin(){
        $username = $this->session->userdata('username');
        return substr($username, -3) === '.IT';
    }

    public function generate_pdf() {
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        if (!$from_date || !$to_date) {
            show_404();
            return;
        }
        
        // Load model
        $this->load->model('Monthly_verification_model');
        $this->load->model('Rental_model');
        $this->load->model('Signer_model');
        
        // Get verified report
        $report = $this->Monthly_verification_model->get_verified_report($from_date, $to_date);
        
        if (!$report) {
            show_error('Report belum diverifikasi atau tidak ditemukan');
            return;
        }
        
        // Decode rental data yang sudah diverifikasi
        $rental_data = json_decode($report->rental_data, true);
        
        // âœ… NEW: Decode selected signers
        $selected_signers_data = json_decode($report->selected_signers, true);
        
        // âœ… NEW: Get signer details dari database
        $signers = [];
        
        if ($selected_signers_data) {
            // Get vendor signer
            if (!empty($selected_signers_data['vendor'])) {
                $vendor = $this->Signer_model->get_signer_by_id($selected_signers_data['vendor']);
                if ($vendor) {
                    $signers[] = $vendor;
                }
            }
            
            // Get organik1 signer
            if (!empty($selected_signers_data['organik1'])) {
                $organik1 = $this->Signer_model->get_signer_by_id($selected_signers_data['organik1']);
                if ($organik1) {
                    $signers[] = $organik1;
                }
            }
            
            // Get organik2 signer
            if (!empty($selected_signers_data['organik2'])) {
                $organik2 = $this->Signer_model->get_signer_by_id($selected_signers_data['organik2']);
                if ($organik2) {
                    $signers[] = $organik2;
                }
            }
        }
        
        // âœ… FALLBACK: If no signers selected, use default
        if (empty($signers)) {
            // Get default signers (1 vendor, 2 organik)
            $vendor = $this->Signer_model->get_signers_by_type('vendor', 1);
            if (!empty($vendor)) {
                $signers[] = $vendor[0];
            }
            
            $organik1 = $this->Signer_model->get_signers_by_type('organik1', 1);
            if (!empty($organik1)) {
                $signers[] = $organik1[0];
            }
            
            $organik2 = $this->Signer_model->get_signers_by_type('organik2', 1);
            if (!empty($organik2)) {
                $signers[] = $organik2[0];
            }
        }
        
        // Prepare data untuk PDF
        $data = [
            'title' => 'Monthly Report',
            'from_date' => $from_date,
            'to_date' => $to_date,
            'rental_data' => $rental_data,
            'report' => $report,
            'signers' => $signers  // âœ… PASS SIGNERS TO VIEW
        ];
        
        // Generate PDF
        $this->load->library('pdf');
        $html = $this->load->view('report/monthly_pdf', $data, true);
        
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        $filename = "Monthly_Report_" . date('Ymd', strtotime($from_date)) . "_" . date('Ymd', strtotime($to_date)) . ".pdf";
        $this->pdf->stream($filename, array("Attachment" => false));
    }
}