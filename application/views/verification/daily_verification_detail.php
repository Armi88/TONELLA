<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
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
        
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
        }
        
        .btn-secondary {
            background: rgba(100, 116, 139, 0.2);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-secondary:hover {
            background: rgba(100, 116, 139, 0.3);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .badge-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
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
        
        .stat-box {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 8px;
            padding: 16px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #60a5fa;
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #94a3b8;
            text-transform: uppercase;
            margin-top: 4px;
        }
        
        .section-header {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 8px;
        }
        
        .section-title {
            color: #60a5fa;
            font-size: 1.125rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-label {
            width: 35%;
            color: #9ca3af;
            font-size: 0.875rem;
        }
        
        .info-value {
            width: 65%;
            color: #f3f4f6;
            font-weight: 500;
        }
        
        .color-badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .color-black { background: rgba(0, 0, 0, 0.3); color: #f3f4f6; }
        .color-cyan { background: rgba(6, 182, 212, 0.3); color: #06b6d4; }
        .color-yellow { background: rgba(234, 179, 8, 0.3); color: #eab308; }
        .color-magenta { background: rgba(219, 39, 119, 0.3); color: #db2777; }
        .color-ribbon { background: rgba(139, 92, 246, 0.3); color: #8b5cf6; }
        
        .qty-badge {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php $this->load->view('partials/menu'); ?>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2"><?= $page_title ?></h1>
                        <p class="text-gray-400"><?= $page_subtitle ?></p>
                    </div>
                    <a href="<?= base_url('daily-verification'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> Back to List
                    </a>
                </div>
            </div>
            
            <!-- Report Info -->
            <div class="glass-card">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Report Number</div>
                        <div class="text-lg font-bold text-blue-400"><?= isset($report->report_number) ? $report->report_number : 'N/A' ?></div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Report Date</div>
                        <div class="text-lg font-semibold text-white">
                            <?= isset($report->report_date) ? date('d M Y', strtotime($report->report_date)) : 'N/A' ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Admin</div>
                        <div class="text-lg font-semibold text-white"><?= isset($report->admin_name) ? $report->admin_name : 'N/A' ?></div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Status</div>
                        <div>
                            <?php if (isset($report->status)): ?>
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
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Date Description -->
            <div class="glass-card">
                <?php
                if (isset($report->report_date)) {
                    $date = strtotime($report->report_date);
                    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    
                    $day_name = $days[date('w', $date)];
                    $day_num = date('d', $date);
                    $month_name = $months[(int)date('m', $date)];
                    $year = date('Y', $date);
                }
                ?>
                <p class="text-gray-300 leading-relaxed">
                    <?php if (isset($report->report_date)): ?>
                        Pada hari ini <strong class="text-white"><?= $day_name ?></strong> 
                        tanggal <strong class="text-white"><?= $day_num ?></strong> 
                        bulan <strong class="text-white"><?= $month_name ?></strong> 
                        tahun <strong class="text-white"><?= $year ?></strong>, 
                    <?php endif; ?>
                    telah dilakukan penggantian ribbon/toner Printer MPS dengan data sebagai berikut:
                </p>
            </div>

            <!-- Summary Statistics -->
            <div class="glass-card">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-chart-bar"></i>
                        SUMMARY
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="stat-box">
                        <div class="stat-value"><?= isset($summary['total_printers']) ? $summary['total_printers'] : (isset($printer_data) ? count($printer_data) : 0) ?></div>
                        <div class="stat-label">Total Printers</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value"><?= isset($summary['total_ink_usage']) ? $summary['total_ink_usage'] : (isset($total_qty_all) ? $total_qty_all : 0) ?></div>
                        <div class="stat-label">Total Ink/Toner Used</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value"><?= isset($summary['report_count']) ? $summary['report_count'] : '1' ?></div>
                        <div class="stat-label">Service Records</div>
                    </div>
                </div>
            </div>

            <!-- Printer Data & Ink Usage -->
            <div class="glass-card">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-print"></i>
                        PRINTER DATA & INK USAGE
                    </div>
                </div>
                
                <?php if (!empty($printer_data)): ?>
                    <?php foreach ($printer_data as $index => $printer): ?>
                    <div class="printer-card <?= $index > 0 ? 'mt-6' : '' ?>">
                        <!-- Printer Info Section -->
                        <div class="bg-blue-500 bg-opacity-10 rounded-lg p-4 mb-4">
                            <h3 class="text-lg font-bold text-blue-400 mb-4">
                                <i class="fas fa-database mr-2"></i>
                                DATA PRINTER
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">Printer ID:</div>
                                    <div class="flex-1 text-blue-400 font-bold"><?= htmlspecialchars($printer->printer_id ?? $printer['printer_id'] ?? 'N/A') ?></div>
                                </div>
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">Tipe Printer:</div>
                                    <div class="flex-1 text-white"><?= htmlspecialchars($printer->printer_type ?? $printer['printer_type'] ?? 'N/A') ?></div>
                                </div>
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">Lokasi:</div>
                                    <div class="flex-1 text-white"><?= htmlspecialchars($printer->location ?? $printer['location'] ?? 'N/A') ?></div>
                                </div>
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">Serial Number:</div>
                                    <div class="flex-1 text-white font-mono text-sm"><?= htmlspecialchars($printer->serial_number ?? $printer['serial_number'] ?? 'N/A') ?></div>
                                </div>
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">IP Address:</div>
                                    <div class="flex-1 text-white font-mono text-sm"><?= htmlspecialchars($printer->ip_address ?? $printer['ip_address'] ?? 'N/A') ?></div>
                                </div>
                                <div class="flex border-b border-gray-700 pb-2">
                                    <div class="w-40 font-semibold text-gray-300">Teknisi:</div>
                                    <div class="flex-1 text-white"><?= htmlspecialchars($printer->personel ?? $printer['personel'] ?? 'N/A') ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ink Usage Table -->
                        <div class="bg-purple-500 bg-opacity-10 rounded-lg p-4">
                            <h3 class="text-lg font-bold text-purple-400 mb-4">
                                <i class="fas fa-fill-drip mr-2"></i>
                                PENGGANTIAN TONER/RIBBON
                            </h3>
                            
                            <?php if (isset($ink_by_printer[$printer->printer_db_id ?? $printer['printer_db_id'] ?? '']) && !empty($ink_by_printer[$printer->printer_db_id ?? $printer['printer_db_id'] ?? ''])): ?>
                                <table class="ink-table w-full">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Warna</th>
                                            <th class="text-center">JUMLAH</th>
                                            <th class="text-center">SATUAN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ink_by_printer[$printer->printer_db_id ?? $printer['printer_db_id'] ?? ''] as $ink): ?>
                                        <tr>
                                            <td class="text-gray-300"><?= htmlspecialchars($ink->ink_name) ?></td>
                                            <td class="text-center font-bold text-blue-400"><?= (int)$ink->qty ?></td>
                                            <td class="text-center text-gray-400">Unit</td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <tr class="border-t-2 border-blue-500">
                                            <td class="font-bold text-white">TOTAL</td>
                                            <td class="text-center font-bold text-lg text-blue-400"><?= (int)($printer->total_qty ?? $printer['total_qty'] ?? 0) ?></td>
                                            <td class="text-center text-gray-400">Unit</td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php elseif (isset($printer['inks']) && !empty($printer['inks'])): ?>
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
                                        <tr>
                                            <td class="text-gray-300"><?= $color ?></td>
                                            <td class="text-center font-bold text-blue-400"><?= $qty ?></td>
                                            <td class="text-center text-gray-400">Unit</td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <tr class="border-t-2 border-blue-500">
                                            <td class="font-bold text-white">TOTAL</td>
                                            <td class="text-center font-bold text-lg text-blue-400"><?= $printer['total_qty'] ?></td>
                                            <td class="text-center text-gray-400">Unit</td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="text-center text-gray-400 py-4">
                                    <i class="fas fa-inbox text-2xl mb-2 opacity-50"></i>
                                    <p>No ink data found for this printer</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                        <p>No printer data found for this date</p>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Selected Signers -->
            <div class="glass-card">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-pen-fancy"></i>
                        SELECTED SIGNERS
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Vendor -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Vendor Representative</div>
                        <?php if (isset($signers_info['vendor'])): ?>
                            <?php $vendor = $signers_info['vendor']; ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($vendor->name ?? 'V', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= isset($vendor->name) ? htmlspecialchars($vendor->name) : 'N/A' ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($vendor->position) ? htmlspecialchars($vendor->position) : 'No Position' ?></div>
                                    <?php if (isset($vendor->phone) && !empty($vendor->phone)): ?>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($vendor->phone) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Organik 1 -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Organik 1</div>
                        <?php if (isset($signers_info['organik1'])): ?>
                            <?php $organik1 = $signers_info['organik1']; ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($organik1->name ?? 'O', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= isset($organik1->name) ? htmlspecialchars($organik1->name) : 'N/A' ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($organik1->position) ? htmlspecialchars($organik1->position) : 'No Position' ?></div>
                                    <?php if (isset($organik1->phone) && !empty($organik1->phone)): ?>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($organik1->phone) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Organik 2 -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Organik 2</div>
                        <?php if (isset($signers_info['organik2'])): ?>
                            <?php $organik2 = $signers_info['organik2']; ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-500 to-red-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($organik2->name ?? 'O', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= isset($organik2->name) ? htmlspecialchars($organik2->name) : 'N/A' ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($organik2->position) ? htmlspecialchars($organik2->position) : 'No Position' ?></div>
                                    <?php if (isset($organik2->phone) && !empty($organik2->phone)): ?>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($organik2->phone) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Verification Actions -->
            <?php if (isset($report->status) && $report->status === 'pending'): ?>
            <div class="glass-card">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fas fa-clipboard-check"></i>
                        VERIFICATION ACTIONS
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Approve -->
                    <div class="border border-green-500/30 rounded-lg p-6 bg-green-500/5">
                        <h3 class="text-lg font-semibold text-green-400 mb-4">
                            <i class="fas fa-check-circle mr-2"></i> Approve Report
                        </h3>
                        <p class="text-gray-400 mb-4">Confirm that the selected signers and data are correct, then approve this daily report.</p>
                        <textarea id="approve_notes" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white placeholder-gray-500" rows="3" placeholder="Optional notes..."></textarea>
                        <button onclick="approveReport()" class="btn btn-success w-full mt-4">
                            <i class="fas fa-check mr-2"></i> Approve Report
                        </button>
                    </div>
                    
                    <!-- Reject -->
                    <div class="border border-red-500/30 rounded-lg p-6 bg-red-500/5">
                        <h3 class="text-lg font-semibold text-red-400 mb-4">
                            <i class="fas fa-times-circle mr-2"></i> Reject Report
                        </h3>
                        <p class="text-gray-400 mb-4">If there's an issue with the signers or data, reject this report with a clear reason.</p>
                        <textarea id="reject_notes" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white placeholder-gray-500" rows="3" placeholder="Rejection reason (required)..."></textarea>
                        <button onclick="rejectReport()" class="btn btn-danger w-full mt-4">
                            <i class="fas fa-times mr-2"></i> Reject Report
                        </button>
                    </div>
                </div>
            </div>
            <?php elseif (isset($report->status) && $report->status === 'verified'): ?>
            <div class="glass-card bg-green-500/10 border-green-500/30">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-check-circle text-4xl text-green-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-green-400">Report Verified</h3>
                        <p class="text-gray-300">This report has been verified by <strong><?= isset($report->verified_by_name) ? htmlspecialchars($report->verified_by_name) : 'N/A' ?></strong> on <?= isset($report->verified_at) ? date('d M Y H:i', strtotime($report->verified_at)) : 'N/A' ?></p>
                        <?php if (isset($report->verification_notes) && !empty($report->verification_notes)): ?>
                        <p class="text-sm text-gray-400 mt-2"><strong>Notes:</strong> <?= htmlspecialchars($report->verification_notes) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php elseif (isset($report->status) && $report->status === 'rejected'): ?>
            <div class="glass-card bg-red-500/10 border-red-500/30">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-times-circle text-4xl text-red-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-red-400">Report Rejected</h3>
                        <p class="text-gray-300">This report has been rejected by <strong><?= isset($report->verified_by_name) ? htmlspecialchars($report->verified_by_name) : 'N/A' ?></strong> on <?= isset($report->verified_at) ? date('d M Y H:i', strtotime($report->verified_at)) : 'N/A' ?></p>
                        <?php if (isset($report->verification_notes) && !empty($report->verification_notes)): ?>
                        <p class="text-sm text-gray-400 mt-2"><strong>Reason:</strong> <?= htmlspecialchars($report->verification_notes) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function approveReport() {
            const notes = $('#approve_notes').val();
            const reportId = <?= isset($report->id) ? $report->id : 0 ?>;
            
            Swal.fire({
                title: 'Approve Report?',
                text: 'Are you sure you want to approve this daily report?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Approve',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('daily-verification/approve') ?>',
                        type: 'POST',
                        data: {
                            report_id: reportId,
                            notes: notes
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => {
                                    window.location.href = '<?= base_url('daily-verification') ?>';
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonColor: '#ef4444'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to approve report. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        }
        
        function rejectReport() {
            const notes = $('#reject_notes').val();
            const reportId = <?= isset($report->id) ? $report->id : 0 ?>;
            
            if (!notes.trim()) {
                Swal.fire({
                    title: 'Rejection Reason Required',
                    text: 'Please provide a reason for rejecting this report.',
                    icon: 'warning',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }
            
            Swal.fire({
                title: 'Reject Report?',
                text: 'Are you sure you want to reject this daily report?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Reject',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('daily-verification/reject') ?>',
                        type: 'POST',
                        data: {
                            report_id: reportId,
                            notes: notes
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Rejected!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => {
                                    window.location.href = '<?= base_url('daily-verification') ?>';
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonColor: '#ef4444'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to reject report. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>