<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Process</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/images/logo pasti.png') ?>" />

    <script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
    <style>
        .selected-row { background-color: rgba(59, 130, 246, 0.3); }
        #deleteModal { display: none; }
        #deleteModal.active { display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daily Process</h1>
        <button onclick="openModal('add')" class="bg-blue-800 hover:bg-blue-900 px-3 py-1 rounded text-white shadow">+ Add Daily Process</button>
    </div>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="mb-4 p-2 rounded bg-green-700 text-white text-sm">
            <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="mb-4 p-2 rounded bg-red-700 text-white text-sm">
            <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Reports Table -->
    <div class="bg-gray-800 rounded-xl shadow-lg overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-700 text-gray-200">
                <tr>
                    <th class="px-4 py-2">Process ID</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Vehicle</th>
                    <th class="px-4 py-2">Personnel</th>
                    <th class="px-4 py-2 text-right">Total Process (Rp)</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($reports)): foreach($reports as $rep): ?>
                    <tr class="border-b border-gray-700 hover:bg-gray-700/40">
                        <td class="px-4 py-2"><?= $rep->report_id ?></td>
                        <td class="px-4 py-2"><?= $rep->tanggal ?? date('Y-m-d') ?></td>
                        <td class="px-4 py-2"><?= ($rep->vehicle_name && $rep->vehicle_plate) ? $rep->vehicle_name.' - '.$rep->vehicle_plate : '-' ?></td>
                        <td class="px-4 py-2"><?= $rep->personnel_names ?? '-' ?></td>
                        <td class="px-4 py-2 text-right"><?= number_format($rep->total_process ?? 0,0,',','.') ?></td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <button onclick="showReportDetail('<?= $rep->report_id ?>')" class="bg-gray-700 hover:bg-gray-600 px-2 py-1 rounded text-sm">Detail</button>
                            <button onclick="confirmDelete('<?= $rep->report_id ?>','<?= htmlspecialchars($rep->vehicle_name.' - '.$rep->vehicle_plate ?? 'Process', ENT_QUOTES, 'UTF-8') ?>')" class="bg-red-500 hover:bg-red-600 px-2 py-1 rounded text-sm">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-400">No process data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add/Edit/Detail -->
<div id="reportModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 overflow-auto">
    <div class="bg-gray-800 text-gray-100 p-6 rounded shadow-lg max-w-5xl w-full max-h-[90vh] overflow-y-auto relative">
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-300 hover:text-white font-bold text-2xl">&times;</button>
        <h2 id="modalTitle" class="text-xl font-bold mb-4">Add Daily Process</h2>

        <form id="reportForm" method="post" action="<?= site_url('process/save_daily') ?>" class="space-y-4">
            <div class="mb-4">
                <label class="block mb-1">Filter Process by Date</label>
                <input type="date" id="filterDate" class="p-2 rounded bg-gray-700 border border-gray-600 text-sm" onchange="filterProcessByDate()">
            </div>

            <div class="overflow-x-auto bg-gray-900 rounded-xl shadow-lg">
                <table class="w-full text-sm table-auto" id="processTable">
                    <thead class="bg-gray-700 text-gray-200">
                        <tr>
                            <th>Select</th>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Printer</th>
                            <th>Toner</th>
                            <th>Qty</th>
                            <th>Price (Rp)</th>
                            <th>Personnel</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <div class="mt-4">
                <h2 class="text-lg font-semibold mb-2">Vehicle</h2>
                <select name="vehicle_id" required class="w-full p-2 rounded bg-gray-700 border border-gray-600 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">-- Select Vehicle --</option>
                    <?php foreach($vehicles as $v): ?>
                        <option value="<?= $v->id ?>"><?= $v->name.' - '.$v->plate_number ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <input type="hidden" name="report_id" id="report_id" value="<?= $generated_report_id ?? '' ?>">

            <div class="flex justify-end mt-4">
                <button type="submit" class="bg-blue-800 hover:bg-blue-900 px-4 py-2 rounded text-white shadow">Save Daily Process</button>
            </div>
        </form>

        <!-- Detail Section -->
        <div id="reportDetail" class="hidden mt-4">
            <h3 class="text-lg font-bold mb-2">Process Details</h3>
            <div id="detailContent" class="overflow-x-auto bg-gray-900 rounded-xl p-2"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
    <div class="bg-gray-800 text-gray-100 p-6 rounded shadow-lg max-w-sm w-full relative">
        <button onclick="closeDeleteModal()" class="absolute top-3 right-3 text-gray-300 hover:text-white font-bold text-2xl">&times;</button>
        <h3 class="text-xl font-bold mb-4">Confirm Delete</h3>
        <p class="mb-4 text-sm">Are you sure want to delete <strong id="deleteItemName"></strong>?</p>
        <div class="flex justify-end space-x-2">
            <button onclick="closeDeleteModal()" class="bg-gray-600 hover:bg-gray-700 px-3 py-1 rounded text-sm">Cancel</button>
            <a id="deleteConfirmBtn" href="#" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm">Delete</a>
        </div>
    </div>
</div>

<script>
// Simpan semua finished process di JS
const allProcesses = <?= json_encode($finished_processes); ?>;

function openModal(mode, report_id = null) {
    document.getElementById('reportModal').classList.remove('hidden');
    $('#reportDetail').hide();
    $('#reportForm').show();
    $('#reportForm')[0].reset();
    $('#reportForm').attr('action','<?= site_url("process/save_daily") ?>');
    document.getElementById('modalTitle').innerText = mode==='add' ? 'Add Daily Process' : 'Edit Daily Process';

    // Set default tanggal filter ke hari ini
    const today = new Date().toISOString().split('T')[0];
    $('#filterDate').val(today);

    renderProcessTable(); // tampil semua data
}

// Render table process per tanggal
function renderProcessTable(dateFilter = null){
    let tbody = '';
    allProcesses.forEach(r => {
        const rDateStr = r.date;
        if(!dateFilter || rDateStr === dateFilter){
            tbody += `<tr data-date="${rDateStr}">
                <td><input type="checkbox" name="processes[${r.id}][id]" value="${r.id}"></td>
                <td>${r.id}</td>
                <td>${rDateStr}</td>
                <td>${r.printer_name}</td>
                <td>${r.ink_name}</td>
                <td>${r.qty}</td>
                <td><input type="number" name="processes[${r.id}][harga]" placeholder="Rp" class="w-full p-1 rounded bg-gray-700 border border-gray-600 text-sm"></td>
                <td>
                    <select name="processes[${r.id}][personnel][]" multiple class="w-full p-1 rounded bg-gray-700 border border-gray-600 text-sm">
                        <?php foreach($personnels as $p): ?>
                            <option value="<?= $p->id ?>"><?= $p->name ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-gray-400 text-xs">Hold Ctrl to select multiple</small>
                </td>
            </tr>`;
        }
    });

    $('#processTable tbody').html(tbody);
}

// Filter table berdasarkan tanggal
function filterProcessByDate() {
    const selectedDate = $('#filterDate').val();
    renderProcessTable(selectedDate);
}

function closeModal() { document.getElementById('reportModal').classList.add('hidden'); }

function showReportDetail(report_id) {
    $('#reportForm').hide();
    $('#reportDetail').show();
    $('#modalTitle').text('Process Detail');

    $.getJSON('<?= site_url("process/get_report") ?>/'+report_id, function(data){
        let html = '<table class="w-full text-sm table-auto"><thead><tr><th>ID</th><th>Printer</th><th>Ink</th><th>Qty</th><th>Price</th><th>Personnel</th></tr></thead><tbody>';
        data.processes.forEach(function(r){
            html += `<tr>
                <td>${r.process_id}</td>
                <td>${r.printer_name}</td>
                <td>${r.ink_name}</td>
                <td>${r.qty}</td>
                <td>${Number(r.harga).toLocaleString('id-ID')}</td>
                <td>${r.personnel_names.join(', ')}</td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#detailContent').html(html);
    });
}

function confirmDelete(id, vehicleName) {
    document.getElementById('deleteItemName').innerText = id;
    document.getElementById('deleteConfirmBtn').href = "<?= base_url('process/delete/') ?>" + id;
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('active'); }
</script>

</body>
</html>
