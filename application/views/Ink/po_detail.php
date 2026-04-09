<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Detail PO' ?></title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
            
            .no-print { display: none !important; }
            
            body { 
                background: white !important; 
                color: black !important;
                font-size: 9pt !important;
                line-height: 1.2 !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .print-container {
                max-width: 100% !important;
                padding: 0 !important;
            }
            
            .print-break-before { page-break-before: always; }
            .print-break-after { page-break-after: always; }
            .print-break-inside-avoid { page-break-inside: avoid !important; }
            
            .print-header {
                margin-bottom: 8px !important;
                padding: 8px !important;
                border: 1px solid #ddd !important;
                background: white !important;
            }
            
            .print-header h2 {
                font-size: 14pt !important;
                margin: 0 0 6px 0 !important;
                color: black !important;
                font-weight: bold !important;
            }
            
            .print-info-grid {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 6px !important;
                margin-bottom: 8px !important;
            }
            
            .print-info-item {
                padding: 4px 6px !important;
                border: 1px solid #ddd !important;
                background: white !important;
            }
            
            .print-info-label {
                font-size: 7pt !important;
                color: #666 !important;
                margin-bottom: 2px !important;
            }
            
            .print-info-value {
                font-size: 9pt !important;
                color: black !important;
                font-weight: 600 !important;
            }
            
            .print-table-section {
                margin-top: 8px !important;
                border: 1px solid #ddd !important;
                background: white !important;
            }
            
            .print-table-header-title {
                padding: 6px 8px !important;
                border-bottom: 1px solid #ddd !important;
                background: #f3f4f6 !important;
            }
            
            .print-table-header-title h2 {
                font-size: 12pt !important;
                margin: 0 !important;
                color: black !important;
                font-weight: bold !important;
            }
            
            table { 
                border-collapse: collapse !important;
                width: 100% !important;
                font-size: 8pt !important;
            }
            
            thead {
                display: table-header-group !important;
                background: #f3f4f6 !important;
            }
            
            th {
                padding: 4px 6px !important;
                border: 1px solid #ddd !important;
                background: #f3f4f6 !important;
                color: black !important;
                font-weight: bold !important;
                font-size: 8pt !important;
                text-align: left !important;
            }
            
            td {
                padding: 3px 6px !important;
                border: 1px solid #ddd !important;
                color: black !important;
                font-size: 8pt !important;
                line-height: 1.2 !important;
            }
            
            tbody tr {
                page-break-inside: avoid !important;
            }
            
            .print-total-row {
                background: #f9fafb !important;
                font-weight: bold !important;
            }
            
            .print-text-right {
                text-align: right !important;
            }
            
            /* Compact spacing */
            * {
                box-sizing: border-box !important;
            }
            
            .bg-gray-800,
            .bg-gray-700,
            .bg-gray-750 {
                background: white !important;
            }
            
            .text-white,
            .text-gray-300,
            .text-gray-400,
            .text-green-400 {
                color: black !important;
            }
            
            .shadow-lg,
            .shadow {
                box-shadow: none !important;
            }
            
            .rounded-xl,
            .rounded-lg {
                border-radius: 0 !important;
            }
        }
        
        @media screen {
            .print-container {
                max-width: 1200px;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<div class="no-print">
    <?php $this->load->view('partials/menu'); ?>
</div>

<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        <!-- Header dengan tombol -->
        <div class="flex justify-between items-center mb-6 no-print">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                Detail Purchase Order
            </h1>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-purple-700 hover:bg-purple-800 px-4 py-2 rounded-lg text-white shadow flex items-center transition-all duration-200 hover:scale-105">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print
                </button>
                <a href="<?= base_url('ink/po_history') ?>" 
                   class="bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded-lg text-white shadow flex items-center transition-all duration-200 hover:scale-105">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-4 p-4 rounded-lg bg-green-700 text-white text-sm shadow-lg no-print">
                ✓ <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-4 p-4 rounded-lg bg-red-700 text-white text-sm shadow-lg no-print">
                ✗ <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if(isset($po_data) && isset($po_data['po'])): ?>
            <!-- Informasi PO -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-6 print-header print-break-inside-avoid">
                <h2 class="text-2xl font-bold mb-4 text-white">Informasi Purchase Order</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 print-info-grid">
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Nomor PO</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->po_number) ? htmlspecialchars($po_data['po']->po_number) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Tanggal Masuk</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->date_received) ? date('d/m/Y', strtotime($po_data['po']->date_received)) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Nomor Surat Jalan</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->surat_jalan) ? htmlspecialchars($po_data['po']->surat_jalan) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Nomor PO Customer</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->po_cust) ? htmlspecialchars($po_data['po']->po_cust) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Nomor SO</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->so_number) ? htmlspecialchars($po_data['po']->so_number) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Dibuat Oleh</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->created_by_name) ? htmlspecialchars($po_data['po']->created_by_name) : '-' ?>
                        </p>
                    </div>
                    <div class="bg-gray-700 rounded-lg p-4 print-info-item">
                        <label class="text-sm text-gray-400 print-info-label">Tanggal Dibuat</label>
                        <p class="text-lg font-semibold text-white print-info-value">
                            <?= isset($po_data['po']->created_at) ? date('d/m/Y H:i', strtotime($po_data['po']->created_at)) : '-' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Detail Items -->
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden print-table-section print-break-inside-avoid">
                <div class="p-6 border-b border-gray-700 print-table-header-title">
                    <h2 class="text-2xl font-bold text-white">Detail Items</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nama Toner</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tipe Printer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Quantity</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php if(isset($po_data['items']) && !empty($po_data['items'])): ?>
                                <?php 
                                $no = 1;
                                $total_qty = 0;
                                foreach($po_data['items'] as $item): 
                                    $total_qty += $item->quantity;
                                ?>
                                    <tr class="hover:bg-gray-750">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300"><?= $no++ ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                            <?= isset($item->ink_name) ? htmlspecialchars($item->ink_name) : '-' ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                            <?= isset($item->printer_type) ? htmlspecialchars($item->printer_type) : '-' ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-400">
                                            <?= isset($item->quantity) ? htmlspecialchars($item->quantity) : '0' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="bg-gray-700 print-total-row">
                                    <td colspan="3" class="px-6 py-4 text-right font-bold text-white print-text-right">Total Quantity:</td>
                                    <td class="px-6 py-4 font-bold text-green-400"><?= $total_qty ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-400">
                                        <svg class="w-16 h-16 text-gray-600 mx-auto mb-4 no-print" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                        </svg>
                                        Tidak ada item dalam PO ini
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php else: ?>
            <div class="bg-gray-800 rounded-xl p-8 text-center">
                <svg class="w-16 h-16 text-gray-600 mx-auto mb-4 no-print" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-400 text-lg">Data Purchase Order tidak ditemukan</p>
                <a href="<?= base_url('ink/po_history') ?>" class="mt-4 inline-block bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded-lg text-white no-print">
                    Kembali ke Riwayat PO
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="no-print">
        <?php $this->load->view('partials/footer'); ?>
    </div>
</div>

<script>
// Auto-hide flash messages
setTimeout(() => {
    const flashMessages = document.querySelectorAll('.bg-green-700, .bg-red-700');
    flashMessages.forEach(msg => {
        if(msg && msg.classList.contains('no-print')) {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.3s';
            setTimeout(() => msg.remove(), 300);
        }
    });
}, 5000);

// Print optimization
window.onbeforeprint = function() {
    document.body.style.zoom = '1.0';
};

window.onafterprint = function() {
    // Restore normal view
};
</script>

</body>
</html>