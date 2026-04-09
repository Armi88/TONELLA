<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Report</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
    --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    --report-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 100vh;
}

.glass-effect {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.glass-card {
    background: rgba(30, 41, 59, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    border-color: rgba(255, 255, 255, 0.2);
}

.btn-primary {
    background: var(--primary-gradient);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.btn-success {
    background: var(--success-gradient);
    transition: all 0.3s ease;
}

.btn-warning {
    background: var(--warning-gradient);
    transition: all 0.3s ease;
}

.btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(250, 112, 154, 0.3);
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.btn-danger {
    background: var(--danger-gradient);
    transition: all 0.3s ease;
}

.btn-dark {
    background: var(--dark-gradient);
    transition: all 0.3s ease;
}

.search-box {
    background: rgba(30, 41, 59, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.search-box:focus-within {
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.date-input {
    background: transparent;
    border: none;
    outline: none;
    color: #e5e7eb;
    width: 100%;
    cursor: pointer;
}

.date-input::-webkit-calendar-picker-indicator {
    filter: invert(1);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.5s ease forwards;
}

.stagger-item {
    opacity: 0;
}

.stagger-item:nth-child(1) { animation-delay: 0.1s; }
.stagger-item:nth-child(2) { animation-delay: 0.2s; }
.stagger-item:nth-child(3) { animation-delay: 0.3s; }
.stagger-item:nth-child(4) { animation-delay: 0.4s; }
.stagger-item:nth-child(5) { animation-delay: 0.5s; }
.stagger-item:nth-child(6) { animation-delay: 0.6s; }

.report-card {
    position: relative;
    overflow: hidden;
}

.report-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--report-gradient);
}

.table-container {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.table-header {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
}

.table-row {
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.table-row:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-completed {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    color: white;
}

.qty-badge {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.875rem;
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
}

.ip-address {
    background: rgba(59, 130, 246, 0.2);
    border: 1px solid rgba(59, 130, 246, 0.3);
    color: #3b82f6;
    font-family: 'Courier New', monospace;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.75rem;
}

.date-badge {
    background: rgba(249, 115, 22, 0.2);
    border: 1px solid rgba(249, 115, 22, 0.3);
    color: #f97316;
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.75rem;
}

.ink-badge {
    background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    color: white;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 500;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-container {
        overflow-x: auto;
    }
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: rgba(102, 126, 234, 0.5);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(102, 126, 234, 0.7);
}

/* Print button styling */
.print-btn {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    transition: all 0.3s ease;
}

.print-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
}

/* Page 2 button styling */
.page2-btn {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    transition: all 0.3s ease;
}

.page2-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

/* Filter section */
.filter-section {
    background: rgba(30, 41, 59, 0.5);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Range indicator */
.range-indicator {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 8px 20px;
    border-radius: 12px;
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

/* Verification button styling */
.verify-btn {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    transition: all 0.3s ease;
}

.verify-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
}

/* Verification status badge */
.verification-status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.verification-pending {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
}

.verification-verified {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    color: white;
}

.verification-rejected {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

/* Form controls */
.form-control {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    padding: 8px 12px;
    color: white;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn {
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.75rem;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
}

/* Additional styles for revised buttons */
.btn {
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-warning {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.btn-warning:hover {
    box-shadow: 0 10px 20px rgba(250, 112, 154, 0.3);
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.btn-success:hover {
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.btn-dark {
    background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
}

.btn-dark:hover {
    box-shadow: 0 10px 20px rgba(31, 41, 55, 0.3);
}

/* Modal styles */
.modal-backdrop {
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

.modal-content {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(107, 114, 128, 0.3);
}
</style>
</head>
<body class="text-gray-100 min-h-screen flex">

<!-- Sidebar -->
<?php $this->load->view('partials/menu'); ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <div class="p-6 flex-grow overflow-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Monthly Report</h1>
                <p class="text-gray-400 mt-2">Comprehensive Toner usage and printer service reports</p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-chart-bar text-blue-400 mr-2"></i>
                    <span class="text-sm">Total Records: <?= count($ink_usage) ?></span>
                </div>
                <?php if(!empty($from_date) && !empty($to_date)): ?>
                <div class="range-indicator flex items-center">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span><?= date('d M Y', strtotime($from_date)) ?> - <?= date('d M Y', strtotime($to_date)) ?></span>
                </div>
                <?php endif; ?>
                
                <!-- Verification Status Badge -->
                <div id="verificationStatusBadge" class="hidden">
                    <!-- Will be populated by JavaScript -->
                </div>
                
                <!-- Verification Waiting Message -->
                <div id="verificationWaitingMsg" class="hidden glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-clock text-yellow-400 mr-2"></i>
                    <span class="text-sm">Menunggu Verifikasi</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-print text-blue-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Printers</p>
                    <p class="font-semibold">
                        <?php
                        $uniquePrinters = [];
                        if(!empty($ink_usage)) {
                            foreach($ink_usage as $u) {
                                if(!in_array($u->printer_code, $uniquePrinters)) {
                                    $uniquePrinters[] = $u->printer_code;
                                }
                            }
                        }
                        echo count($uniquePrinters);
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-tint text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Toner Types</p>
                    <p class="font-semibold">
                        <?php
                        $uniqueInks = [];
                        if(!empty($ink_usage)) {
                            foreach($ink_usage as $u) {
                                if(!in_array($u->ink_name, $uniqueInks)) {
                                    $uniqueInks[] = $u->ink_name;
                                }
                            }
                        }
                        echo count($uniqueInks);
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-cube text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Qty</p>
                    <p class="font-semibold">
                        <?php
                        $totalQty = 0;
                        if(!empty($ink_usage)) {
                            foreach($ink_usage as $u) {
                                $totalQty += (int)$u->qty;
                            }
                        }
                        echo number_format($totalQty);
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-users text-orange-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Technicians</p>
                    <p class="font-semibold">
                        <?php
                        $uniquePersonnel = [];
                        if(!empty($ink_usage)) {
                            foreach($ink_usage as $u) {
                                if(!empty($u->personel) && !in_array($u->personel, $uniquePersonnel)) {
                                    $uniquePersonnel[] = $u->personel;
                                }
                            }
                        }
                        echo count($uniquePersonnel);
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- REVISED: Action Buttons Section -->
        <div class="glass-card p-6 rounded-lg mb-6">
            <h2 class="text-xl font-bold mb-4">
                <i class="fas fa-print mr-2"></i>Export Options
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Button: Edit Rental Data & Submit for Verification (Admin Only) -->
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <button onclick="editRentalAndSubmit()" 
                        id="submitVerifyBtn"
                        class="btn btn-warning text-white py-3 px-6 rounded-lg hidden flex items-center justify-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Rental & Submit Verifikasi
                </button>
                <?php endif; ?>
                
                <!-- Waiting Message (Admin Only - When Pending) -->
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <div id="verificationWaitingMsg" class="hidden col-span-2">
                    <div class="bg-yellow-500 bg-opacity-20 border border-yellow-500 p-4 rounded-lg">
                        <p class="text-yellow-300 font-semibold">
                            <i class="fas fa-clock mr-2"></i>
                            Menunggu verifikasi dari superadmin...
                        </p>
                        <p class="text-sm text-gray-400 mt-1">
                            Report Anda sedang dalam proses verifikasi. Anda akan dapat export PDF setelah diverifikasi.
                        </p>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Export PDF Page 1 (Verified Only) -->
                <button onclick="exportVerifiedPdf(1)" 
                        id="exportPdfPage1Btn"
                        class="btn btn-success text-white py-3 px-6 rounded-lg hidden flex items-center justify-center">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Export PDF Page 1 (Verified)
                </button>

                <!-- Export PDF Page 2 (Verified Only) -->
                <button onclick="exportVerifiedPdf(2)" 
                        id="exportPdfPage2Btn"
                        class="btn btn-dark text-white py-3 px-6 rounded-lg hidden flex items-center justify-center">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Export PDF Page 2 (Verified)
                </button>
            </div>
            
            <!-- Info Box -->
            <div class="mt-4 bg-blue-500 bg-opacity-20 border border-blue-500 p-4 rounded-lg">
                <p class="text-blue-300 font-semibold">
                    <i class="fas fa-info-circle mr-2"></i>
                    Alur Verifikasi Monthly Report
                </p>
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <ol class="text-sm text-gray-300 mt-2 space-y-1 list-decimal list-inside">
                    <li>Pilih date range untuk melihat data monthly report</li>
                    <li>Klik Apply Filter kemudian Klik "Edit Rental & Submit Verifikasi" untuk mengedit data</li>
                    <li>Ubah jumlah printer dan data rental sesuai kebutuhan</li>
                    <li>Submit ke super admin untuk verifikasi</li>
                    <li>Tunggu super admin approve data Anda</li>
                    <li>Setelah diverifikasi, tombol Export PDF akan muncul</li>
                </ol>
                <?php else: ?>
                <ol class="text-sm text-gray-300 mt-2 space-y-1 list-decimal list-inside">
                    <li>Pilih date range untuk melihat data monthly report</li>
                    <li>Review data yang ditampilkan</li>
                    <li>Jika sudah sesuai, export PDF langsung tersedia</li>
                </ol>
                <?php endif; ?>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section rounded-xl p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-4 items-start md:items-end justify-between">
                <div class="flex-1">
                    <label class="block mb-3 text-sm font-medium text-gray-300">Filter by Date Range</label>
                    <form method="get" class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                        <div class="flex gap-3 flex-1">
                            <div class="search-box rounded-lg px-4 py-2 flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <input 
                                    type="date" 
                                    name="from_date" 
                                    id="from_date"
                                    class="date-input" 
                                    value="<?= $from_date ?? '' ?>"
                                >
                            </div>
                            <div class="flex items-center text-gray-400">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <div class="search-box rounded-lg px-4 py-2 flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <input 
                                    type="date" 
                                    name="to_date" 
                                    id="to_date"
                                    class="date-input" 
                                    value="<?= $to_date ?? '' ?>"
                                >
                            </div>
                        </div>
                        <div class="flex gap-2 flex-wrap">
                            <button type="submit" class="btn-primary px-6 py-2 rounded-lg text-white text-sm shadow transition flex items-center">
                                <i class="fas fa-filter mr-2"></i> Apply Filter
                            </button>
                            <a href="<?= site_url('monthly') ?>" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-white text-sm transition flex items-center">
                                <i class="fas fa-sync mr-2"></i> Show All
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="glass-card table-container">
            <table class="min-w-full">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">No.</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Date</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Printer</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Location</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Toner</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Qty</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Technician</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php if(!empty($ink_usage)): 
                        $i=1; 
                        foreach($ink_usage as $u): 
                    ?>
                        <tr class="table-row stagger-item fade-in">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center mr-3">
                                        <span class="text-blue-300 text-sm font-medium"><?= $i++ ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="date-badge inline-flex items-center">
                                    <i class="fas fa-calendar-day mr-2 text-xs"></i>
                                    <?= date('d M Y', strtotime($u->date)) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <div class="font-semibold"><?= htmlspecialchars($u->printer_code) ?></div>
                                    <div class="text-xs text-gray-400"><?= htmlspecialchars($u->type) ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-green-400 mr-2 text-xs"></i>
                                    <?= htmlspecialchars($u->location) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="ink-badge inline-flex items-center">
                                    <i class="fas fa-tint mr-1 text-xs"></i>
                                    <?= htmlspecialchars($u->ink_name) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="qty-badge inline-flex items-center justify-center">
                                    <i class="fas fa-cube mr-2 text-xs"></i>
                                    <?= htmlspecialchars($u->qty) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-white text-xs"></i>
                                    </div>
                                    <span class="text-sm font-medium"><?= htmlspecialchars($u->personel ?? 'Unknown') ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-chart-bar text-5xl mb-4 opacity-50"></i>
                                    <?php if(!empty($from_date) && !empty($to_date)): ?>
                                        <h3 class="text-lg font-medium mb-2">No Data Available</h3>
                                        <p class="text-sm text-gray-500">No records found for <span class="text-white font-semibold"><?= date('d M Y', strtotime($from_date)) ?> - <?= date('d M Y', strtotime($to_date)) ?></span></p>
                                    <?php else: ?>
                                        <h3 class="text-lg font-medium mb-2">No Report Data</h3>
                                        <p class="text-sm text-gray-500">Select a date range to view reports</p>
                                    <?php endif; ?>
                                    <div class="mt-4">
                                        <a href="<?= site_url('monthly') ?>" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-white text-sm transition flex items-center">
                                            <i class="fas fa-sync mr-2"></i> Show All Data
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate stagger items
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animationDelay = item.style.animationDelay;
        item.classList.add('fade-in');
    });
});

// Check verification status on date change
$('#from_date, #to_date').on('change', function() {
    const fromDate = $('#from_date').val();
    const toDate = $('#to_date').val();
    
    if (fromDate && toDate) {
        checkVerificationStatus(fromDate, toDate);
    }
});

/**
 * REVISED - MONTHLY REPORT VERIFICATION SYSTEM
 * JavaScript untuk popup edit rental data dengan SEMUA printer types
 * Dan logic button show/hide berdasarkan verification status
 */

// Global variables
let rentalDataGlobal = null;
let allPrinterTypes = []; // Semua tipe printer dari database

// Check verification status on page load
$(document).ready(function() {
    const fromDate = $('#from_date').val();
    const toDate = $('#to_date').val();
    
    if (fromDate && toDate) {
        checkVerificationStatus(fromDate, toDate);
    }
});

/**
 * Check verification status
 */
function checkVerificationStatus(fromDate, toDate) {
    $.ajax({
        url: '<?= base_url('monthly/check_verification_status'); ?>',
        type: 'GET',
        data: {
            from_date: fromDate,
            to_date: toDate
        },
        success: function(response) {
            if (response.success && response.status) {
                updateButtonStatus(response.status.status);
                updateVerificationStatusBadge(response.status.status);
            } else {
                // No verification yet - show submit button for admin
                updateButtonStatus('none');
            }
        },
        error: function() {
            // Default: show submit button for admin
            updateButtonStatus('none');
        }
    });
}

/**
 * Update button status based on verification status
 * REVISED: Export PDF hanya muncul setelah verified
 */
function updateButtonStatus(status) {
    const userRole = '<?= $this->session->userdata('role'); ?>';
    
    // Buttons
    const submitBtn = $('#submitVerifyBtn');
    const waitingMsg = $('#verificationWaitingMsg');
    const exportPage1Btn = $('#exportPdfPage1Btn');
    const exportPage2Btn = $('#exportPdfPage2Btn');
    
    // Hide all first
    submitBtn.hide().addClass('hidden');
    waitingMsg.hide().addClass('hidden');
    exportPage1Btn.hide().addClass('hidden');
    exportPage2Btn.hide().addClass('hidden');
    
    if (userRole === 'admin') {
        if (status === 'verified') {
            // Show export buttons for verified reports
            exportPage1Btn.show().removeClass('hidden');
            exportPage2Btn.show().removeClass('hidden');
        } else if (status === 'pending') {
            // Show waiting message
            waitingMsg.show().removeClass('hidden');
        } else if (status === 'rejected' || status === 'none') {
            // Show submit button for rejected or no verification
            submitBtn.show().removeClass('hidden');
        }
    } else {
        // Super admin can always export
        exportPage1Btn.show().removeClass('hidden');
        exportPage2Btn.show().removeClass('hidden');
    }
}

/**
 * Update verification status badge
 */
function updateVerificationStatusBadge(status) {
    const badge = $('#verificationStatusBadge');
    let badgeClass = '';
    let badgeText = '';
    let icon = '';
    
    switch(status) {
        case 'verified':
            badgeClass = 'verification-status verification-verified';
            badgeText = 'Verified';
            icon = 'fas fa-check-circle';
            break;
        case 'pending':
            badgeClass = 'verification-status verification-pending';
            badgeText = 'Pending';
            icon = 'fas fa-clock';
            break;
        case 'rejected':
            badgeClass = 'verification-status verification-rejected';
            badgeText = 'Rejected';
            icon = 'fas fa-times-circle';
            break;
        default:
            return;
    }
    
    badge.html(`
        <div class="${badgeClass} flex items-center">
            <i class="${icon} mr-2"></i>
            <span>${badgeText}</span>
        </div>
    `).show().removeClass('hidden');
}

/**
 * UPDATED: Edit Rental dan Submit untuk Verifikasi
 * Fungsi ini memanggil API baru yang mengambil data dari Personnel, Vehicle, dan Printer Types
 */
function editRentalAndSubmit() {
    const fromDate = $('#from_date').val();
    const toDate = $('#to_date').val();
    
    if (!fromDate || !toDate) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih date range terlebih dahulu'
        });
        return;
    }
    
    // Show loading
    Swal.fire({
        title: 'Mengambil Data...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Panggil API baru untuk mengambil data lengkap
    $.ajax({
        url: '<?= base_url('monthly/get_rental_data_for_edit_modal'); ?>',
        type: 'GET',
        data: {
            from_date: fromDate,
            to_date: toDate
        },
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                // Simpan data ke variable global untuk digunakan di popup
                rentalDataGlobal = response.rental_data;
                allPrinterTypes = response.all_printer_types;
                
                // Tampilkan popup edit
                displayEditRentalPopup(response.rental_data, response.all_printer_types, response.signers);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Gagal mengambil data'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            console.error('Error:', error);
            console.error('Response:', xhr.responseText);
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat mengambil data. Silakan coba lagi.'
            });
        }
    });
}

/**
 * ✅ UPDATED: Display edit rental popup dengan SIGNERS DROPDOWN
 * Replace function displayEditRentalPopup() di monthly.php (sekitar line 200-400)
 */
function displayEditRentalPopup(rentalData, allPrinterTypes, signers = null) {
    let personnelRows = '';
    let vehicleRows = '';
    let printerTypesRows = '';
    let signersHTML = '';
    
    // Build personnel table
    if (rentalData.personnel && rentalData.personnel.length > 0) {
        rentalData.personnel.forEach((person, index) => {
            personnelRows += `
                <tr class="border-b border-gray-700">
                    <td class="px-4 py-2">${index + 1}</td>
                    <td class="px-4 py-2">
                        <input type="text" class="form-control w-full bg-gray-700 text-white" 
                            value="${person.name || ''}" 
                            onchange="updatePersonnel(${index}, 'name', this.value)">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" class="form-control w-full bg-gray-700 text-white" 
                            value="${person.phone || ''}" 
                            onchange="updatePersonnel(${index}, 'phone', this.value)">
                    </td>
                    <td class="px-4 py-2">
                        <input type="number" class="form-control w-full bg-gray-700 text-white" 
                            value="${person.price || 0}" 
                            onchange="updatePersonnel(${index}, 'price', this.value)">
                    </td>
                    <td class="px-4 py-2 text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removePersonnel(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    
    // Build vehicle table
    if (rentalData.vehicle && rentalData.vehicle.length > 0) {
        rentalData.vehicle.forEach((vehicle, index) => {
            vehicleRows += `
                <tr class="border-b border-gray-700">
                    <td class="px-4 py-2">${index + 1}</td>
                    <td class="px-4 py-2">
                        <input type="text" class="form-control w-full bg-gray-700 text-white" 
                            value="${vehicle.name || ''}" 
                            onchange="updateVehicle(${index}, 'name', this.value)">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" class="form-control w-full bg-gray-700 text-white" 
                            value="${vehicle.type || ''}" 
                            onchange="updateVehicle(${index}, 'type', this.value)">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" class="form-control w-full bg-gray-700 text-white" 
                            value="${vehicle.plate_number || ''}" 
                            onchange="updateVehicle(${index}, 'plate_number', this.value)">
                    </td>
                    <td class="px-4 py-2">
                        <input type="number" class="form-control w-full bg-gray-700 text-white" 
                            value="${vehicle.price || 0}" 
                            onchange="updateVehicle(${index}, 'price', this.value)">
                    </td>
                    <td class="px-4 py-2 text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeVehicle(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    
    // Build printer types table
    if (allPrinterTypes && allPrinterTypes.length > 0) {
        allPrinterTypes.forEach((printer, index) => {
            // Find current qty for this printer from rentalData
            let currentQty = 0;
            if (rentalData.printer_types && rentalData.printer_types.length > 0) {
                const existingPrinter = rentalData.printer_types.find(p => p.id === printer.id);
                if (existingPrinter) {
                    currentQty = existingPrinter.printer_count || 0;
                }
            }
            
            printerTypesRows += `
                <tr class="border-b border-gray-700">
                    <td class="px-4 py-2">${index + 1}</td>
                    <td class="px-4 py-2">${printer.printer_type || ''}</td>
                    <td class="px-4 py-2">
                        <input type="number" 
                            class="form-control w-full bg-gray-700 text-white printer-qty-input" 
                            value="${currentQty}" 
                            min="0"
                            data-index="${index}"
                            onchange="updatePrinterQty(${index}, this.value)">
                    </td>
                    <td class="px-4 py-2">Rp ${formatNumber(printer.harga_printer || 0)}</td>
                    <td class="px-4 py-2 text-right font-semibold">
                        Rp ${formatNumber((currentQty * (printer.harga_printer || 0)))}</td>
                </tr>
            `;
        });
    }
    
    // ✅ NEW: Build signers section
    if (signers) {
        signersHTML = `
            <!-- ========================================== -->
            <!-- ✅ NEW: SIGNERS SELECTION SECTION -->
            <!-- ========================================== -->
            <div class="mb-6">
                <h3 class="text-lg font-bold text-white mb-2 flex items-center">
                    <i class="fas fa-signature mr-2 text-purple-400"></i>
                    Penandatangan Report
                </h3>
                <div class="bg-purple-500 bg-opacity-20 border border-purple-500 p-3 rounded mb-4">
                    <p class="text-purple-300 text-sm">
                        <i class="fas fa-info-circle mr-2"></i>
                        Pilih penandatangan yang akan muncul di PDF report. Minimal pilih 1 penandatangan.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Vendor Signer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-building mr-1 text-blue-400"></i>
                            Vendor
                        </label>
                        <select class="form-control w-full bg-gray-700 text-white border border-gray-600 rounded px-3 py-2" 
                                id="vendor_signer">
                            <option value="">Pilih Vendor</option>
                            ${signers.vendor && signers.vendor.length > 0 ? 
                                signers.vendor.map(signer => 
                                    `<option value="${signer.id}">${signer.name} - ${signer.company}</option>`
                                ).join('') 
                                : '<option value="" disabled>Tidak ada vendor tersedia</option>'
                            }
                        </select>
                    </div>
                    
                    <!-- Organik 1 Signer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-user-tie mr-1 text-green-400"></i>
                            Organik 1
                        </label>
                        <select class="form-control w-full bg-gray-700 text-white border border-gray-600 rounded px-3 py-2" 
                                id="organik1_signer">
                            <option value="">Pilih Organik 1</option>
                            ${signers.organik1 && signers.organik1.length > 0 ? 
                                signers.organik1.map(signer => 
                                    `<option value="${signer.id}">${signer.name} - ${signer.position}</option>`
                                ).join('') 
                                : '<option value="" disabled>Tidak ada organik1 tersedia</option>'
                            }
                        </select>
                    </div>
                    
                    <!-- Organik 2 Signer -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i class="fas fa-user-check mr-1 text-yellow-400"></i>
                            Organik 2
                        </label>
                        <select class="form-control w-full bg-gray-700 text-white border border-gray-600 rounded px-3 py-2" 
                                id="organik2_signer">
                            <option value="">Pilih Organik 2</option>
                            ${signers.organik2 && signers.organik2.length > 0 ? 
                                signers.organik2.map(signer => 
                                    `<option value="${signer.id}">${signer.name} - ${signer.position}</option>`
                                ).join('') 
                                : '<option value="" disabled>Tidak ada organik2 tersedia</option>'
                            }
                        </select>
                    </div>
                </div>
                
                <!-- Signers Validation Warning -->
                <div id="signersWarning" class="hidden mt-3">
                    <div class="bg-red-500 bg-opacity-20 border border-red-500 p-2 rounded">
                        <p class="text-red-300 text-sm">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Silakan pilih minimal satu penandatangan
                        </p>
                    </div>
                </div>
            </div>
            <!-- ========================================== -->
        `;
    }
    
    // Show modal with all data
    const modalContent = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto" 
             id="editRentalModal" 
             onclick="closeModalIfOutside(event)">
            <div class="bg-gray-800 rounded-lg shadow-xl w-full max-w-6xl mx-4 my-8 max-h-[90vh] overflow-y-auto" 
                 onclick="event.stopPropagation()">
                <div class="sticky top-0 bg-gray-800 border-b border-gray-700 p-4 z-10">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-bold text-white">
                            <i class="fas fa-edit mr-2 text-yellow-400"></i>
                            Edit Data Rental untuk Verifikasi
                        </h2>
                        <button onclick="closeEditModal()" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times text-2xl"></i>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <!-- Personnel Section -->
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-white mb-2 flex items-center">
                            <i class="fas fa-users mr-2 text-blue-400"></i>
                            Personel
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="table-auto w-full bg-gray-900 rounded">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">No</th>
                                        <th class="px-4 py-2">Nama</th>
                                        <th class="px-4 py-2">Phone</th>
                                        <th class="px-4 py-2">Price</th>
                                        <th class="px-4 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${personnelRows || '<tr><td colspan="5" class="text-center text-gray-400 py-4">Tidak ada data personnel</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Vehicle Section -->
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-white mb-2 flex items-center">
                            <i class="fas fa-car mr-2 text-green-400"></i>
                            Kendaraan
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="table-auto w-full bg-gray-900 rounded">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">No</th>
                                        <th class="px-4 py-2">Nama</th>
                                        <th class="px-4 py-2">Type</th>
                                        <th class="px-4 py-2">Plat Nomor</th>
                                        <th class="px-4 py-2">Price</th>
                                        <th class="px-4 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${vehicleRows || '<tr><td colspan="6" class="text-center text-gray-400 py-4">Tidak ada data vehicle</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Printer Types Section -->
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-white mb-2 flex items-center">
                            <i class="fas fa-print mr-2 text-yellow-400"></i>
                            Printer Types
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="table-auto w-full bg-gray-900 rounded">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">No</th>
                                        <th class="px-4 py-2">Tipe Printer</th>
                                        <th class="px-4 py-2">Qty</th>
                                        <th class="px-4 py-2">Harga</th>
                                        <th class="px-4 py-2">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${printerTypesRows || '<tr><td colspan="5" class="text-center text-gray-400 py-4">Tidak ada data printer</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    ${signersHTML}
                    
                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-3 mt-6">
                        <button onclick="closeEditModal()" 
                                class="btn btn-secondary px-6 py-2 rounded">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </button>
                        <button onclick="submitVerification()" 
                                class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Submit untuk Verifikasi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Append modal to body
    $('body').append(modalContent);
}

/**
 * ✅ UPDATED: Submit verification dengan SIGNERS DATA
 * Replace function submitVerification() di monthly.php (sekitar line 500-600)
 */
function submitVerification() {
    const fromDate = $('#from_date').val();
    const toDate = $('#to_date').val();
    
    if (!fromDate || !toDate) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Date range tidak valid'
        });
        return;
    }
    
    // ✅ NEW: Get selected signers
    const vendorSigner = $('#vendor_signer').val();
    const organik1Signer = $('#organik1_signer').val();
    const organik2Signer = $('#organik2_signer').val();
    
    // ✅ NEW: Validate signers - at least one must be selected
    if (!vendorSigner && !organik1Signer && !organik2Signer) {
        // Show warning
        $('#signersWarning').removeClass('hidden');
        
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih minimal satu penandatangan'
        });
        return;
    }
    
    // Hide warning if validation passed
    $('#signersWarning').addClass('hidden');
    
    // Prepare edited data
    const editedData = {
        personnel: rentalDataGlobal.personnel,
        vehicle: rentalDataGlobal.vehicle,
        printer_types: allPrinterTypes.map((printer, index) => {
            const qtyInput = $(`.printer-qty-input[data-index="${index}"]`);
            const qty = qtyInput.length > 0 ? parseInt(qtyInput.val()) || 0 : 0;
            
            return {
                id: printer.id,
                printer_type: printer.printer_type,
                description: printer.description || '',
                harga_printer: printer.harga_printer,
                printer_count: qty,
                is_active: printer.is_active
            };
        })
    };
    
    // Close modal
    closeEditModal();
    
    // Show loading
    Swal.fire({
        title: 'Memproses...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // ✅ UPDATED: Submit dengan signers data
    $.ajax({
        url: '<?= base_url('monthly/submit_for_verification'); ?>',
        type: 'POST',
        data: {
            from_date: fromDate,
            to_date: toDate,
            edited_data: JSON.stringify(editedData),
            vendor_signer: vendorSigner,      // ✅ NEW
            organik1_signer: organik1Signer,  // ✅ NEW
            organik2_signer: organik2Signer   // ✅ NEW
        },
        success: function(response) {
            Swal.close();
            
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message || 'Report berhasil disubmit untuk verifikasi',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Refresh page untuk update button status
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Gagal submit report'
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.close();
            console.error('Error:', error);
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan. Silakan coba lagi.'
            });
        }
    });
}

/**
 * Calculate grand total from all printer types
 */
function calculateGrandTotal() {
    let total = 0;
    if (allPrinterTypes && allPrinterTypes.length > 0) {
        allPrinterTypes.forEach(printer => {
            const qty = parseInt(printer.printer_count) || 0;
            const price = parseFloat(printer.harga_printer) || 0;
            total += (qty * price);
        });
    }
    return total;
}

/**
 * Update printer qty and recalculate totals
 */
function updatePrinterQty(index, value) {
    if (allPrinterTypes && allPrinterTypes[index]) {
        const newQty = parseInt(value) || 0;
        allPrinterTypes[index].printer_count = newQty;
        
        // Recalculate total qty
        let totalQty = 0;
        allPrinterTypes.forEach(printer => {
            totalQty += parseInt(printer.printer_count) || 0;
        });
        
        // Update display
        $('#totalPrinterCount').text(totalQty);
        $('#totalQtyCell').text(totalQty);
        $('#grandTotalCell').html('Rp ' + formatNumber(calculateGrandTotal()));
        
        // Update subtotal for this row
        const row = $(`input[data-index="${index}"]`).closest('tr');
        const price = parseFloat(allPrinterTypes[index].harga_printer) || 0;
        const subtotal = newQty * price;
        row.find('td:last').html('Rp ' + formatNumber(subtotal));
    }
}

/**
 * Update personnel data
 */
function updatePersonnel(index, field, value) {
    if (rentalDataGlobal && rentalDataGlobal.personnel && rentalDataGlobal.personnel[index]) {
        rentalDataGlobal.personnel[index][field] = value;
    }
}

/**
 * Update vehicle data
 */
function updateVehicle(index, field, value) {
    if (rentalDataGlobal && rentalDataGlobal.vehicle && rentalDataGlobal.vehicle[index]) {
        rentalDataGlobal.vehicle[index][field] = value;
    }
}

/**
 * Remove personnel
 */
function removePersonnel(index) {
    if (rentalDataGlobal && rentalDataGlobal.personnel) {
        rentalDataGlobal.personnel.splice(index, 1);
        // Refresh popup
        displayEditRentalPopup(rentalDataGlobal, allPrinterTypes);
    }
}

/**
 * Remove vehicle
 */
function removeVehicle(index) {
    if (rentalDataGlobal && rentalDataGlobal.vehicle) {
        rentalDataGlobal.vehicle.splice(index, 1);
        // Refresh popup
        displayEditRentalPopup(rentalDataGlobal, allPrinterTypes);
    }
}

/**
 * =====================================================
 * ADDITIONAL HELPER FUNCTIONS (if not exist)
 * =====================================================
 */

// Close modal function
function closeEditModal() {
    $('#editRentalModal').remove();
}

// Close modal when clicking outside
function closeModalIfOutside(event) {
    if (event.target.id === 'editRentalModal') {
        closeEditModal();
    }
}

/**
 * Export verified PDF
 */
function exportVerifiedPdf(page = 1) {
    const fromDate = $('#from_date').val() || '<?= $from_date; ?>';
    const toDate = $('#to_date').val() || '<?= $to_date; ?>';
    
    if (!fromDate || !toDate) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih date range terlebih dahulu'
        });
        return;
    }
    
    const url = page === 2 
        ? '<?= base_url('monthly/export_verified_pdf_page2?from_date='); ?>' + fromDate + '&to_date=' + toDate
        : '<?= base_url('monthly/export_verified_pdf?from_date='); ?>' + fromDate + '&to_date=' + toDate;
    
    window.location.href = url;
}

/**
 * Format number with thousand separator
 */
function formatNumber(num) {
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>

</body>
</html>