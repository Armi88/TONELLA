<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title ?? 'Replacement Report', ENT_QUOTES) ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        <h1 class="text-2xl font-bold mb-6">Replacement Report</h1>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-4 p-2 rounded bg-green-700 text-white text-sm">
                <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-4 p-2 rounded bg-red-700 text-white text-sm">
                <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- Filter Tanggal Range -->
        <form method="get" class="mb-4 flex items-center space-x-2">
            <label for="start_date" class="text-sm">From:</label>
            <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date ?? '', ENT_QUOTES) ?>" class="p-1 rounded bg-gray-700 border border-gray-600 text-sm text-gray-100" required>
            
            <label for="end_date" class="text-sm">To:</label>
            <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date ?? '', ENT_QUOTES) ?>" class="p-1 rounded bg-gray-700 border border-gray-600 text-sm text-gray-100" required>
            
            <button type="submit" class="bg-blue-800 hover:bg-blue-900 px-3 py-1 rounded text-white text-sm">Filter</button>
            <a href="<?= site_url('replacements/report') ?>" class="bg-gray-600 hover:bg-gray-700 px-3 py-1 rounded text-sm">Reset</a>

            <!-- PDF Buttons -->
            <?php if(!empty($start_date) && !empty($end_date)): ?>
                <?php if($start_date === $end_date): ?>
                    <a href="<?= site_url('replacements/daily_pdf?date='.$start_date) ?>" target="_blank" class="ml-2 bg-green-700 hover:bg-green-800 px-3 py-1 rounded text-white text-sm">Daily Report PDF</a>
                <?php else: ?>
                    <a href="<?= site_url('replacements/range_pdf?start_date='.$start_date.'&end_date='.$end_date) ?>" target="_blank" class="ml-2 bg-indigo-700 hover:bg-indigo-800 px-3 py-1 rounded text-white text-sm">Range Report PDF</a>
                    <a href="<?= site_url('replacements/table_pdf?start_date='.$start_date.'&end_date='.$end_date) ?>" target="_blank" class="ml-2 bg-purple-700 hover:bg-purple-800 px-3 py-1 rounded text-white text-sm">Table Report</a>
                <?php endif; ?>
            <?php endif; ?>
        </form>

        <!-- Table Replacement Report -->
        <div class="bg-gray-800 rounded-xl shadow-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-700 text-gray-200">
                    <tr>
                        <th class="px-4 py-2">No.</th>
                        <th class="px-4 py-2">Printer</th>
                        <th class="px-4 py-2">Type</th>
                        <th class="px-4 py-2">Location</th>
                        <th class="px-4 py-2">Serial Number</th>
                        <th class="px-4 py-2">IP</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Toner</th>
                        <th class="px-4 py-2">Qty</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2">Personnel</th>
                        <th class="px-4 py-2">Vehicle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($replacements)): ?>
                        <?php $no = ($current_page ?? 1 - 1) * ($per_page ?? 20) + 1; ?>
                        <?php foreach($replacements as $rep): ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700/40">
                            <td class="px-4 py-2"><?= $no++ ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_name ?? $rep->printer_code ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_type ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_location ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_serial_number ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_ip_address ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->date ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->ink_name ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= (int)($rep->qty ?? 0) ?></td>
                            <td class="px-4 py-2"><?= isset($rep->harga) ? 'Rp '.number_format($rep->harga,0,',','.') : '-' ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->personnel_name ?? '-', ENT_QUOTES) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->vehicle_name ?? '-', ENT_QUOTES) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="12" class="text-center py-4 text-gray-400">No finished replacement data available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if(isset($total_pages) && $total_pages > 1): ?>
            <div class="mt-4 flex justify-center space-x-2 text-sm">
                <?php if(($current_page ?? 1) > 1): ?>
                    <a href="<?= site_url('replacements/report?start_date='.$start_date.'&end_date='.$end_date.'&page='.($current_page-1)) ?>" class="px-3 py-1 bg-gray-700 rounded hover:bg-gray-600">Prev</a>
                <?php endif; ?>

                <?php for($i=1; $i<=$total_pages; $i++): ?>
                    <a href="<?= site_url('replacements/report?start_date='.$start_date.'&end_date='.$end_date.'&page='.$i) ?>" class="px-3 py-1 rounded <?= ($current_page ?? 1)==$i?'bg-blue-700':'bg-gray-700 hover:bg-gray-600' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if(($current_page ?? 1) < $total_pages): ?>
                    <a href="<?= site_url('replacements/report?start_date='.$start_date.'&end_date='.$end_date.'&page='.($current_page+1)) ?>" class="px-3 py-1 bg-gray-700 rounded hover:bg-gray-600">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <?php $this->load->view('partials/footer'); ?>
</div>
</body>
</html>
