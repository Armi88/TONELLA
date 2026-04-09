<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title; ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
<style>
body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 100vh;
}

.glass-effect, .glass-card {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.section-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 1rem;
    color: #3b82f6;
}

table {
    width: 100%;
    border-collapse: collapse;
}

table thead {
    background-color: #374151;
}

table th, table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid #374151;
}

.btn-approve {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
}

.signer-card {
    background: linear-gradient(135deg, rgba(103, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border: 1px solid rgba(103, 126, 234, 0.3);
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.signer-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(103, 126, 234, 0.2);
}

.stat-box {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.05) 100%);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
}

.stat-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
}

.stat-value {
    font-size: 2rem;
    font-weight: 800;
    color: #60a5fa;
    line-height: 1;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 0.875rem;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.printer-card {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(37, 99, 235, 0.05) 100%);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-left: 4px solid #3b82f6;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.printer-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
}

.ink-table {
    width: 100%;
    border-collapse: collapse;
}

.ink-table th,
.ink-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.ink-table thead th {
    background: rgba(139, 92, 246, 0.2);
    font-weight: 700;
    color: #a78bfa;
    text-transform: uppercase;
    font-size: 0.875rem;
    letter-spacing: 0.05em;
}

.ink-table tbody tr:last-child {
    border-top: 2px solid rgba(59, 130, 246, 0.4);
    background: rgba(59, 130, 246, 0.08);
}

.ink-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.02);
}

.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
}

.badge-pending {
    background: rgba(245, 158, 11, 0.2);
    color: #f59e0b;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.badge-verified {
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.badge-rejected {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.3);
}
</style>
</head>
<body class="text-gray-100">

<!-- Header -->
<div class="glass-effect p-4 mb-6">
    <div class="container mx-auto flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">
                <i class="fas fa-check-circle mr-2"></i><?= $title; ?>
            </h1>
            <p class="text-gray-400 text-sm">Report #<?= $report->report_number; ?></p>
        </div>
        <a href="<?= base_url('daily-verification'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Back
        </a>
    </div>
</div>

<!-- Container -->
<div class="container mx-auto px-4">
    
    <!-- Report Info - UPDATED untuk support period -->
    <div class="glass-card rounded-lg p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <div class="text-sm text-gray-400 mb-1">Report Number</div>
                <div class="text-lg font-bold text-blue-400"><?= $report->report_number ?></div>
            </div>
            <div>
                <div class="text-sm text-gray-400 mb-1">
                    <?= $is_period_report ? 'Period' : 'Report Date' ?>
                </div>
                <div class="text-lg font-semibold text-white">
                    <?php if ($is_period_report): ?>
                        <?= date('d M Y', strtotime($summary['date_start'])) ?> - 
                        <?= date('d M Y', strtotime($summary['date_end'])) ?>
                    <?php else: ?>
                        <?= date('d M Y', strtotime($report->report_date)) ?>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <div class="text-sm text-gray-400 mb-1">Admin</div>
                <div class="text-lg font-semibold text-white"><?= $report->admin_name ?></div>
            </div>
            <div>
                <div class="text-sm text-gray-400 mb-1">Status</div>
                <div>
                    <?php if ($report->status === 'pending'): ?>
                        <span class="badge badge-pending">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                    <?php elseif ($report->status === 'verified'): ?>
                        <span class="badge badge-verified">
                            <i class="fas fa-check-circle"></i> Verified
                        </span>
                    <?php elseif ($report->status === 'rejected'): ?>
                        <span class="badge badge-rejected">
                            <i class="fas fa-times-circle"></i> Rejected
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Description - UPDATED untuk support period -->
    <div class="glass-card rounded-lg p-6 mb-6">
        <?php if ($is_period_report): ?>
            <!-- Period Report Description -->
            <?php
            $months_id = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            $start_date = strtotime($summary['date_start']);
            $end_date = strtotime($summary['date_end']);
            
            $start_day = date('d', $start_date);
            $start_month = $months_id[(int)date('m', $start_date)];
            $start_year = date('Y', $start_date);
            
            $end_day = date('d', $end_date);
            $end_month = $months_id[(int)date('m', $end_date)];
            $end_year = date('Y', $end_date);
            ?>
            <p class="text-gray-300 leading-relaxed">
                Pada periode tanggal <strong class="text-white"><?= $start_day ?></strong> 
                bulan <strong class="text-white"><?= $start_month ?></strong> 
                tahun <strong class="text-white"><?= $start_year ?></strong>
                sampai dengan tanggal <strong class="text-white"><?= $end_day ?></strong> 
                bulan <strong class="text-white"><?= $end_month ?></strong> 
                tahun <strong class="text-white"><?= $end_year ?></strong>, 
                telah dilakukan penggantian ribbon/toner Printer MPS dengan data sebagai berikut:
            </p>
        <?php else: ?>
            <!-- Single Date Description -->
            <?php
            $date = strtotime($report->report_date);
            $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            $day_name = $days[date('w', $date)];
            $day_num = date('d', $date);
            $month_name = $months[(int)date('m', $date)];
            $year = date('Y', $date);
            ?>
            <p class="text-gray-300 leading-relaxed">
                Pada hari ini <strong class="text-white"><?= $day_name ?></strong> 
                tanggal <strong class="text-white"><?= $day_num ?></strong> 
                bulan <strong class="text-white"><?= $month_name ?></strong> 
                tahun <strong class="text-white"><?= $year ?></strong>, 
                telah dilakukan penggantian ribbon/toner Printer MPS dengan data sebagai berikut:
            </p>
        <?php endif; ?>
    </div>

    <!-- Summary Statistics - UPDATED untuk support period -->
    <div class="glass-card rounded-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-white mb-4">
            <i class="fas fa-chart-bar mr-2 text-blue-400"></i>
            Summary <?= $is_period_report ? 'Periode' : 'Harian' ?>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-<?= $is_period_report ? '4' : '3' ?> gap-4">
            <?php if ($is_period_report): ?>
                <!-- Period-specific stats -->
                <div class="stat-box">
                    <div class="stat-value"><?= $summary['total_service_days'] ?></div>
                    <div class="stat-label">Total Hari Service</div>
                </div>
            <?php endif; ?>
            
            <div class="stat-box">
                <div class="stat-value"><?= $summary['total_printers'] ?></div>
                <div class="stat-label">Total Printers</div>
            </div>
            <div class="stat-box">
                <div class="stat-value"><?= $summary['total_ink_usage'] ?></div>
                <div class="stat-label">Total Ink/Toner Used</div>
            </div>
            <div class="stat-box">
                <div class="stat-value"><?= $summary['total_process_records'] ?></div>
                <div class="stat-label">Service Records</div>
            </div>
        </div>
        
        <?php if ($is_period_report && !empty($summary['dates_with_data'])): ?>
            <!-- Show dates breakdown for period -->
            <div class="mt-4 pt-4 border-t border-gray-700">
                <div class="text-sm text-gray-400 mb-2">Tanggal dengan aktivitas service:</div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($summary['dates_with_data'] as $service_date): ?>
                        <span class="px-3 py-1 bg-blue-500 bg-opacity-20 text-blue-300 rounded-full text-xs">
                            <?= date('d M Y', strtotime($service_date)) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Printer Data & Ink Usage - UPDATED untuk support period -->
    <div class="glass-card rounded-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-white mb-6">
            <i class="fas fa-print mr-2 text-blue-400"></i>
            Printer Data & Ink Usage <?= $is_period_report ? '(Aggregate Periode)' : '' ?>
        </h2>
        
        <?php if (!empty($printer_data)): ?>
            <?php foreach ($printer_data as $index => $printer): ?>
            <div class="printer-card <?= $index > 0 ? 'mt-6' : '' ?>">
                <!-- Printer Info Section -->
                <div class="bg-blue-500 bg-opacity-10 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-blue-400">
                            <i class="fas fa-database mr-2"></i>
                            DATA PRINTER
                        </h3>
                        <?php if ($is_period_report && $printer['service_count'] > 1): ?>
                            <span class="px-3 py-1 bg-purple-500 bg-opacity-20 text-purple-300 rounded-full text-xs">
                                <i class="fas fa-calendar-check mr-1"></i>
                                Service <?= $printer['service_count'] ?>x dalam periode
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">Printer ID:</div>
                            <div class="flex-1 text-blue-400 font-bold"><?= htmlspecialchars($printer['printer_id']) ?></div>
                        </div>
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">Tipe Printer:</div>
                            <div class="flex-1 text-white"><?= htmlspecialchars($printer['printer_type']) ?></div>
                        </div>
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">Lokasi:</div>
                            <div class="flex-1 text-white"><?= htmlspecialchars($printer['location']) ?></div>
                        </div>
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">Serial Number:</div>
                            <div class="flex-1 text-white font-mono text-sm"><?= htmlspecialchars($printer['serial_number']) ?></div>
                        </div>
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">IP Address:</div>
                            <div class="flex-1 text-white font-mono text-sm"><?= htmlspecialchars($printer['ip_address']) ?></div>
                        </div>
                        <div class="flex border-b border-gray-700 pb-2">
                            <div class="w-40 font-semibold text-gray-300">Teknisi:</div>
                            <div class="flex-1 text-white"><?= htmlspecialchars($printer['personel']) ?></div>
                        </div>
                    </div>
                    
                    <?php if ($is_period_report && !empty($printer['service_dates'])): ?>
                        <!-- Show service dates for this printer -->
                        <div class="mt-4 pt-4 border-t border-gray-700">
                            <div class="text-sm text-gray-400 mb-2">Tanggal service:</div>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($printer['service_dates'] as $svc_date): ?>
                                    <span class="px-2 py-1 bg-green-500 bg-opacity-20 text-green-300 rounded text-xs">
                                        <?= date('d M', strtotime($svc_date)) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Ink Usage Table -->
                <div class="bg-purple-500 bg-opacity-10 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-purple-400 mb-4">
                        <i class="fas fa-fill-drip mr-2"></i>
                        PENGGANTIAN TONER/RIBBON <?= $is_period_report ? '(Total Periode)' : '' ?>
                    </h3>
                    <table class="ink-table w-full">
                        <thead>
                            <tr>
                                <th class="text-left">Warna</th>
                                <th class="text-center">JUMLAH</th>
                                <th class="text-center">SATUAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($printer['inks'] as $color => $qty): ?>
                            <?php if ($qty > 0): // Only show colors with usage ?>
                            <tr>
                                <td class="text-gray-300"><?= $color ?></td>
                                <td class="text-center font-bold text-blue-400"><?= $qty ?></td>
                                <td class="text-center text-gray-400">Unit</td>
                            </tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                            <tr class="border-t-2 border-blue-500">
                                <td class="font-bold text-white">TOTAL</td>
                                <td class="text-center font-bold text-lg text-blue-400"><?= $printer['total_qty'] ?></td>
                                <td class="text-center text-gray-400">Unit</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center text-gray-400 py-8">
                <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                <p>No printer data found for this <?= $is_period_report ? 'period' : 'date' ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Selected Signers Section -->
    <div class="glass-card rounded-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-white mb-6">
            <i class="fas fa-pen-fancy mr-2 text-purple-400"></i>
            Selected Signers for <?= $is_period_report ? 'Monthly' : 'Daily' ?> Report
        </h2>
        
        <?php if (!empty($report->selected_signers)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Vendor Signer -->
                <div class="signer-card">
                    <div class="text-sm text-gray-400 mb-3">Vendor Representative</div>
                    <?php if (isset($signers_info['vendor'])): ?>
                        <?php $vendor = $signers_info['vendor']; ?>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                                <?= strtoupper(substr($vendor->name ?? 'V', 0, 1)) ?>
                            </div>
                            <div>
                                <div class="text-white font-semibold"><?= $vendor->name ?? 'N/A' ?></div>
                                <div class="text-sm text-gray-400"><?= $vendor->company ?? 'No Company' ?></div>
                                <div class="text-xs text-gray-500"><?= $vendor->position ?? 'No Position' ?></div>
                                <?php if (isset($vendor->phone) && !empty($vendor->phone)): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-phone mr-1"></i><?= $vendor->phone ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-gray-500 italic">Not selected</div>
                    <?php endif; ?>
                </div>
                
                <!-- Organik 1 Signer -->
                <div class="signer-card">
                    <div class="text-sm text-gray-400 mb-3">Organik 1</div>
                    <?php if (isset($signers_info['organik1'])): ?>
                        <?php $organik1 = $signers_info['organik1']; ?>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold text-lg">
                                <?= strtoupper(substr($organik1->name ?? 'O', 0, 1)) ?>
                            </div>
                            <div>
                                <div class="text-white font-semibold"><?= $organik1->name ?? 'N/A' ?></div>
                                <div class="text-sm text-gray-400"><?= $organik1->company ?? 'No Company' ?></div>
                                <div class="text-xs text-gray-500"><?= $organik1->position ?? 'No Position' ?></div>
                                <?php if (isset($organik1->phone) && !empty($organik1->phone)): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-phone mr-1"></i><?= $organik1->phone ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-gray-500 italic">Not selected</div>
                    <?php endif; ?>
                </div>
                
                <!-- Organik 2 Signer -->
                <div class="signer-card">
                    <div class="text-sm text-gray-400 mb-3">Organik 2</div>
                    <?php if (isset($signers_info['organik2'])): ?>
                        <?php $organik2 = $signers_info['organik2']; ?>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-500 to-red-500 flex items-center justify-center text-white font-bold text-lg">
                                <?= strtoupper(substr($organik2->name ?? 'O', 0, 1)) ?>
                            </div>
                            <div>
                                <div class="text-white font-semibold"><?= $organik2->name ?? 'N/A' ?></div>
                                <div class="text-sm text-gray-400"><?= $organik2->company ?? 'No Company' ?></div>
                                <div class="text-xs text-gray-500"><?= $organik2->position ?? 'No Position' ?></div>
                                <?php if (isset($organik2->phone) && !empty($organik2->phone)): ?>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-phone mr-1"></i><?= $organik2->phone ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-gray-500 italic">Not selected</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-4 p-4 bg-blue-500 bg-opacity-10 border border-blue-500 border-opacity-30 rounded-lg">
                <p class="text-sm text-blue-300">
                    <i class="fas fa-info-circle mr-2"></i>
                    These signers will appear in the <?= $is_period_report ? 'monthly' : 'daily' ?> PDF report after approval. Verify that the selected signers are correct before approving.
                </p>
            </div>
        <?php else: ?>
            <div class="p-6 bg-yellow-500 bg-opacity-10 border border-yellow-500 border-opacity-30 rounded-lg">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-yellow-500 bg-opacity-20 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-2xl text-yellow-400"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-yellow-400 mb-1">No Signers Selected</h4>
                        <p class="text-sm text-gray-400">
                            Admin has not selected any signers for this <?= $is_period_report ? 'monthly' : 'daily' ?> report. Default signers will be used in the PDF.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Action Buttons -->
    <?php if ($report->status === 'pending'): ?>
    <div class="glass-card rounded-lg p-6 mb-6">
        <h2 class="section-title">Verification Action</h2>
        <div class="flex gap-4">
            <button onclick="approveReport()" class="btn-approve flex-1">
                <i class="fas fa-check mr-2"></i>Approve
            </button>
            <button onclick="rejectReport()" class="btn-reject flex-1">
                <i class="fas fa-times mr-2"></i>Reject
            </button>
        </div>
    </div>
    <?php endif; ?>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function approveReport() {
    Swal.fire({
        title: 'Approve Report',
        input: 'textarea',
        inputLabel: 'Notes (Optional)',
        inputPlaceholder: 'Enter any notes...',
        showCancelButton: true,
        confirmButtonText: 'Approve',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#10b981'
    }).then((result) => {
        if (result.isConfirmed) {
            submitApproval(result.value);
        }
    });
}

function rejectReport() {
    Swal.fire({
        title: 'Reject Report',
        input: 'textarea',
        inputLabel: 'Rejection Reason (Required)',
        inputPlaceholder: 'Enter rejection reason...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ef4444',
        inputValidator: (value) => {
            if (!value) {
                return 'Rejection reason is required!'
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            submitRejection(result.value);
        }
    });
}

function submitApproval(notes) {
    const formData = new FormData();
    formData.append('report_id', '<?= $report->id; ?>');
    formData.append('notes', notes || '');

    fetch('<?= base_url('daily-verification/approve'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 2000
            }).then(() => {
                window.location.href = '<?= base_url('daily-verification'); ?>';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to approve report'
        });
    });
}

function submitRejection(notes) {
    const formData = new FormData();
    formData.append('report_id', '<?= $report->id; ?>');
    formData.append('notes', notes);

    fetch('<?= base_url('daily-verification/reject'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 2000
            }).then(() => {
                window.location.href = '<?= base_url('daily-verification'); ?>';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to reject report'
        });
    });
}
</script>

</body>
</html>