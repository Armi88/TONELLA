<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Riwayat PO' ?></title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                Riwayat Purchase Order
            </h1>
            <div class="flex gap-2">
                <a href="<?= base_url('ink') ?>" 
                   class="bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded-lg text-white shadow flex items-center transition-all duration-200 hover:scale-105">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Stock Toner
                </a>
            </div>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-4 p-4 rounded-lg bg-green-700 text-white text-sm shadow-lg">
                ✓ <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-4 p-4 rounded-lg bg-red-700 text-white text-sm shadow-lg">
                ✗ <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">No PO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Surat Jalan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">PO CUST</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">SO</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Dibuat Oleh</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php if(isset($po_list) && !empty($po_list)): ?>
                            <?php $no = 1; foreach($po_list as $po): ?>
                                <tr class="hover:bg-gray-750">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300"><?= $no++ ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                        <?= isset($po->po_number) ? htmlspecialchars($po->po_number) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <?= isset($po->date_received) ? date('d/m/Y', strtotime($po->date_received)) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <?= isset($po->surat_jalan) ? htmlspecialchars($po->surat_jalan) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <?= isset($po->po_cust) ? htmlspecialchars($po->po_cust) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <?= isset($po->so_number) ? htmlspecialchars($po->so_number) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <?= isset($po->created_by_name) ? htmlspecialchars($po->created_by_name) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="<?= base_url('ink/po_detail/'.$po->id) ?>" 
                                           class="text-blue-400 hover:text-blue-300 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center">
                                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-gray-400 text-lg">Belum ada data Purchase Order</p>
                                    <p class="text-gray-500 text-sm mt-2">Purchase Order akan muncul setelah Anda membuat PO melalui halaman Stock Toner</p>
                                    <a href="<?= base_url('ink') ?>" class="mt-4 inline-block bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded-lg text-white">
                                        Buat PO Baru
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php $this->load->view('partials/footer'); ?>
</div>

<script>
// Auto-hide flash messages
setTimeout(() => {
    const flashMessages = document.querySelectorAll('.bg-green-700, .bg-red-700');
    flashMessages.forEach(msg => {
        if(msg) {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.3s';
            setTimeout(() => msg.remove(), 300);
        }
    });
}, 5000);
</script>

</body>
</html>