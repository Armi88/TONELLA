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
/* All existing CSS styles remain unchanged */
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

.btn-danger {
    background: var(--danger-gradient);
    transition: all 0.3s ease;
}

.btn-dark {
    background: var(--dark-gradient);
    transition: all 0.3s ease;
}

.btn-purple {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    transition: all 0.3s ease;
}

.btn-purple:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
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

.status-pending {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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

/* Filter section */
.filter-section {
    background: rgba(30, 41, 59, 0.5);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Date Picker Styling */
.date-picker-container {
    position: relative;
    display: flex;
    align-items: center;
}

.date-picker-container .fa-calendar {
    position: absolute;
    left: 12px;
    z-index: 10;
    color: #9ca3af;
}

.date-picker-container input[type="date"] {
    padding-left: 40px;
    position: relative;
}

/* Custom date picker styling */
.date-picker-container input[type="date"]::-webkit-calendar-picker-indicator {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    filter: invert(0.7);
}

.date-picker-container input[type="date"]::-webkit-datetime-edit {
    color: #e5e7eb;
}

.date-picker-container input[type="date"]::-webkit-datetime-edit-fields-wrapper {
    color: #e5e7eb;
}

.date-picker-container input[type="date"]::-webkit-datetime-edit-text {
    color: #e5e7eb;
}

.date-picker-container input[type="date"]::-webkit-datetime-edit-month-field {
    color: #e5e7eb;
}

.date-picker-container input[type="date"]::-webkit-datetime-edit-day-field {
    color: #e5e7eb;
}

.date-picker-container input[type="date"]::-webkit-datetime-edit-year-field {
    color: #e5e7eb;
}

/* Quick Range Buttons */
.quick-range-btn {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.3);
    color: #60a5fa;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.quick-range-btn:hover {
    background: rgba(59, 130, 246, 0.2);
    border-color: rgba(59, 130, 246, 0.5);
    transform: translateY(-2px);
}

.quick-range-btn:active {
    transform: translateY(0);
}

/* Search box styling */
.search-container {
    position: relative;
    margin-bottom: 1rem;
}

.search-container .fa-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
}

.search-container input {
    padding-left: 40px;
}

/* Form control styling */
.form-control {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 8px;
    padding: 8px 12px;
    width: 100%;
}

.form-control:focus {
    outline: none;
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* Button styling */
.btn {
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
}

.btn-primary {
    background: var(--primary-gradient);
    color: white;
}

.btn-secondary {
    background: rgba(75, 85, 99, 0.7);
    color: white;
}

.btn-secondary:hover {
    background: rgba(75, 85, 99, 0.9);
}

/* Verification Status Styles */
.verification-badge {
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.verification-pending {
    background: rgba(245, 158, 11, 0.2);
    border: 1px solid rgba(245, 158, 11, 0.5);
    color: #f59e0b;
}

.verification-verified {
    background: rgba(16, 185, 129, 0.2);
    border: 1px solid rgba(16, 185, 129, 0.5);
    color: #10b981;
}

.verification-rejected {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
}

/* Modal Styles */
.modal-overlay {
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

.modal-content {
    background: rgba(30, 41, 59, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

/* Badge styles for export buttons */
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.badge-pending {
    background: rgba(245, 158, 11, 0.2);
    border: 1px solid rgba(245, 158, 11, 0.5);
    color: #f59e0b;
}

.badge-rejected {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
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
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Daily Report</h1>
                <p class="text-gray-400 mt-2">View and manage printer service reports</p>
            </div>
            
            <!-- Stats -->
            <div class="flex flex-wrap gap-3">
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-file-alt text-blue-400 mr-2"></i>
                    <span class="text-sm">Total Reports: <?= count($reports) ?></span>
                </div>
                <?php if(!empty($start_date) || !empty($end_date)): ?>
                <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                    <i class="fas fa-calendar-week text-green-400 mr-2"></i>
                    <span class="text-sm">
                        <?php if(!empty($start_date) && !empty($end_date)): ?>
                            <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?>
                        <?php elseif(!empty($start_date)): ?>
                            From: <?= date('d/m/Y', strtotime($start_date)) ?>
                        <?php elseif(!empty($end_date)): ?>
                            Until: <?= date('d/m/Y', strtotime($end_date)) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>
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
                        if(!empty($reports)) {
                            foreach($reports as $r) {
                                if(!in_array($r->printer_id, $uniquePrinters)) {
                                    $uniquePrinters[] = $r->printer_id;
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
                    <i class="fas fa-cube text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Qty Used</p>
                    <p class="font-semibold">
                        <?php
                        $totalQty = 0;
                        if(!empty($reports)) {
                            foreach($reports as $r) {
                                $totalQty += (int)$r->total_qty;
                            }
                        }
                        echo number_format($totalQty);
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-users text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Technicians</p>
                    <p class="font-semibold">
                        <?php
                        $uniquePersonnel = [];
                        if(!empty($reports)) {
                            foreach($reports as $r) {
                                if(!empty($r->personel) && !in_array($r->personel, $uniquePersonnel)) {
                                    $uniquePersonnel[] = $r->personel;
                                }
                            }
                        }
                        echo count($uniquePersonnel);
                        ?>
                    </p>
                </div>
            </div>
            
            <div class="glass-card rounded-xl p-4 flex items-center">
                <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-check text-orange-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">This Month</p>
                    <p class="font-semibold">
                        <?php
                        $currentMonth = date('Y-m');
                        $monthCount = 0;
                        if(!empty($reports)) {
                            foreach($reports as $r) {
                                if(date('Y-m', strtotime($r->process_date)) === $currentMonth) {
                                    $monthCount++;
                                }
                            }
                        }
                        echo $monthCount;
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Filter Section - UPDATED dengan Period Buttons -->
        <div class="filter-section rounded-xl p-6 mb-6">
            <div class="flex flex-col gap-4">
                <div>
                    <label class="block mb-3 text-sm font-medium text-gray-300">
                        <i class="fas fa-calendar-alt mr-2"></i>Filter by Date Range
                    </label>
                    
                    <!-- ============================================ -->
                    <!-- UPDATED: Quick Range Buttons dengan Period Shortcuts -->
                    <!-- ============================================ -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <!-- PERIOD SHORTCUTS (11-10) - NEW -->
                        <button type="button" onclick="setCurrentPeriod()" class="quick-range-btn" style="background: rgba(139, 92, 246, 0.2); border-color: rgba(139, 92, 246, 0.5);">
                            <i class="fas fa-calendar-check mr-1"></i> Current Period (11-10)
                        </button>
                        <button type="button" onclick="setPreviousPeriod()" class="quick-range-btn" style="background: rgba(139, 92, 246, 0.15); border-color: rgba(139, 92, 246, 0.4);">
                            <i class="fas fa-history mr-1"></i> Previous Period (11-10)
                        </button>
                        
                        <!-- DIVIDER - NEW -->
                        <div style="width: 2px; background: rgba(255, 255, 255, 0.1); margin: 0 4px;"></div>
                        
                        <!-- STANDARD SHORTCUTS -->
                        <button type="button" onclick="setQuickRange('today')" class="quick-range-btn">
                            <i class="fas fa-calendar-day mr-1"></i> Today
                        </button>
                        <button type="button" onclick="setQuickRange('yesterday')" class="quick-range-btn">
                            <i class="fas fa-calendar-minus mr-1"></i> Yesterday
                        </button>
                        <button type="button" onclick="setQuickRange('thisweek')" class="quick-range-btn">
                            <i class="fas fa-calendar-week mr-1"></i> This Week
                        </button>
                        <button type="button" onclick="setQuickRange('lastweek')" class="quick-range-btn">
                            <i class="fas fa-calendar mr-1"></i> Last Week
                        </button>
                        <button type="button" onclick="setQuickRange('thismonth')" class="quick-range-btn">
                            <i class="fas fa-calendar-alt mr-1"></i> This Month
                        </button>
                        <button type="button" onclick="setQuickRange('lastmonth')" class="quick-range-btn">
                            <i class="fas fa-history mr-1"></i> Last Month
                        </button>
                    </div>

                    <form method="get" id="filterForm" class="flex flex-col lg:flex-row gap-3">
                        <!-- Start Date -->
                        <div class="flex-1">
                            <label class="block mb-2 text-xs text-gray-400">From Date</label>
                            <div class="date-picker-container search-box rounded-lg px-4 py-2 flex items-center">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <input type="date" 
                                       name="start_date" 
                                       id="start_date"
                                       value="<?= isset($start_date) ? htmlspecialchars($start_date) : '' ?>" 
                                       class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400"
                                       placeholder="Start Date">
                            </div>
                        </div>

                        <!-- Separator -->
                        <div class="hidden lg:flex items-end pb-2">
                            <i class="fas fa-arrow-right text-gray-500 text-xl"></i>
                        </div>

                        <!-- End Date -->
                        <div class="flex-1">
                            <label class="block mb-2 text-xs text-gray-400">To Date</label>
                            <div class="date-picker-container search-box rounded-lg px-4 py-2 flex items-center">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <input type="date" 
                                       name="end_date" 
                                       id="end_date"
                                       value="<?= isset($end_date) ? htmlspecialchars($end_date) : '' ?>" 
                                       class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400"
                                       placeholder="End Date">
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-2 lg:items-end">
                            <button type="submit" class="btn-primary px-6 py-2.5 rounded-lg text-white text-sm shadow transition flex items-center whitespace-nowrap">
                                <i class="fas fa-filter mr-2"></i> Apply Filter
                            </button>
                            <a href="<?= site_url('setreport') ?>" class="bg-gray-700 hover:bg-gray-600 px-4 py-2.5 rounded-lg text-white text-sm transition flex items-center whitespace-nowrap">
                                <i class="fas fa-sync mr-2"></i> Reset
                            </a>
                        </div>
                    </form>

                    <!-- Filter Info Display -->
                    <?php if(!empty($start_date) || !empty($end_date)): ?>
                    <div class="mt-3 p-3 bg-blue-900/30 border border-blue-700/50 rounded-lg">
                        <div class="flex items-center text-sm text-blue-200">
                            <i class="fas fa-info-circle mr-2"></i>
                            <span>
                                Showing reports 
                                <?php if(!empty($start_date) && !empty($end_date)): ?>
                                    from <strong><?= date('d M Y', strtotime($start_date)) ?></strong> 
                                    to <strong><?= date('d M Y', strtotime($end_date)) ?></strong>
                                <?php elseif(!empty($start_date)): ?>
                                    from <strong><?= date('d M Y', strtotime($start_date)) ?></strong> onwards
                                <?php elseif(!empty($end_date)): ?>
                                    until <strong><?= date('d M Y', strtotime($end_date)) ?></strong>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Daily Report Signers Verification Section -->
        <?php if ($this->session->userdata('role') === 'admin'): ?>
        <div class="glass-card p-6 rounded-lg mb-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <i class="fas fa-signature mr-2 text-purple-400"></i>
                Verifikasi Penandatangan
            </h2>
            
            <div class="bg-purple-500 bg-opacity-20 border border-purple-500 p-4 rounded-lg mb-4">
                <p class="text-purple-300 text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    Submit penandatangan report harian untuk diverifikasi oleh superadmin. Penandatangan yang dipilih akan muncul di PDF daily report setelah diverifikasi.
                </p>
            </div>
            
            <!-- Button Submit Signers -->
            <button onclick="openDailySignersModal()" 
                    id="submitDailySignersBtn"
                    class="btn btn-purple bg-purple-600 hover:bg-purple-700 text-white py-3 px-6 rounded-lg flex items-center">
                <i class="fas fa-paper-plane mr-2"></i>
                Submit Penandatangan untuk Verifikasi
            </button>
            
            <!-- Verification Status Badge -->
            <div id="dailyVerificationStatus" class="mt-4"></div>
        </div>
        <?php endif; ?>

        <!-- Search Box -->
        <div class="search-container mb-4">
            <div class="search-box rounded-lg px-4 py-2 flex items-center">
                <i class="fas fa-search text-gray-400"></i>
                <input type="text" id="reportSearch" placeholder="Search reports..." 
                       class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400 ml-2">
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-6 p-4 rounded-lg bg-green-900/50 border border-green-700 text-green-200 flex items-center fade-in">
                <i class="fas fa-check-circle mr-3 text-green-400"></i>
                <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-6 p-4 rounded-lg bg-red-900/50 border border-red-700 text-red-200 flex items-center fade-in">
                <i class="fas fa-exclamation-circle mr-3 text-red-400"></i>
                <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- Report Table -->
        <div class="glass-card table-container">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">No.</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Report Details</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Printer Info</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-300">Network</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Usage</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-300">Actions</th>
                    </tr>
                </thead>
                <!-- ============================================ -->
                <!-- UPDATED TABLE BODY - PER DAY EXPORT -->
                <!-- ============================================ -->
                <tbody class="divide-y divide-gray-700" id="reportTableBody">
                    <?php if(!empty($reports)): 
                        $i=1; 
                        foreach($reports as $r): 
                            // CRITICAL: Check verification status untuk TANGGAL INI
                            $report_date = $r->process_date;
                            
                            // Load model jika belum
                            if (!isset($this->Daily_verification_model)) {
                                $this->load->model('Daily_verification_model');
                            }
                            
                            // Check if this DATE is verified
                            $is_verified = $this->Daily_verification_model->is_date_verified($report_date);
                            
                            // Get status details
                            $status_check = $this->Daily_verification_model->get_verification_status($report_date);
                            $verification_status = $status_check ? $status_check['status'] : null;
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
                                <div class="space-y-2">
                                    <div class="date-badge inline-flex items-center">
                                        <i class="fas fa-calendar-day mr-2 text-xs"></i>
                                        <?= date('d M Y', strtotime($r->process_date)) ?>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-user text-gray-400 mr-2 text-sm"></i>
                                        <span class="text-sm text-gray-300"><?= htmlspecialchars($r->personel ?? 'Unknown') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-print text-blue-400 mr-2 text-sm"></i>
                                        <div>
                                            <div class="font-semibold"><?= htmlspecialchars($r->printer_id) ?></div>
                                            <div class="text-xs text-gray-400"><?= htmlspecialchars($r->printer_type) ?></div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt text-green-400 mr-2 text-xs"></i>
                                        <span class="text-xs text-gray-300"><?= htmlspecialchars($r->location) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    <?php if(!empty($r->ip_address)): ?>
                                    <div class="ip-address inline-flex items-center">
                                        <i class="fas fa-network-wired mr-1 text-xs"></i>
                                        <?= htmlspecialchars($r->ip_address) ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="bg-gray-700/50 px-3 py-1 rounded text-xs">
                                        <code class="text-gray-300"><?= htmlspecialchars($r->serial_number) ?></code>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="qty-badge inline-flex items-center">
                                    <i class="fas fa-cube mr-2 text-xs"></i>
                                    <?= (int)$r->total_qty ?> Units
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="status-badge status-completed inline-flex items-center">
                                    <i class="fas fa-check-circle mr-1 text-xs"></i>
                                    <?= htmlspecialchars($r->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <!-- CRITICAL: Per-Day Export Logic -->
                                <div class="flex flex-col gap-2">
                                    <?php if ($is_verified): ?>
                                        <!-- Date is VERIFIED - Show Export Button -->
                                        <a href="<?= site_url('setreport/print/'.$r->process_id) ?>" 
                                           target="_blank"
                                           class="print-btn text-white px-4 py-2 rounded-lg text-sm shadow transition flex items-center justify-center">
                                           <i class="fas fa-file-pdf mr-2"></i>
                                           Export PDF
                                        </a>
                                        <div class="text-xs text-green-400 flex items-center justify-center">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Verified
                                        </div>
                                    <?php elseif ($verification_status === 'pending'): ?>
                                        <!-- Date is PENDING -->
                                        <button disabled 
                                                class="btn bg-yellow-600 text-white cursor-not-allowed px-4 py-2 rounded-lg text-sm opacity-50" 
                                                title="Waiting for superadmin verification">
                                            <i class="fas fa-clock mr-2"></i>
                                            Pending
                                        </button>
                                        <div class="text-xs text-yellow-400 flex items-center justify-center">
                                            <i class="fas fa-clock mr-1"></i>
                                            Awaiting Verification
                                        </div>
                                    <?php elseif ($verification_status === 'rejected'): ?>
                                        <!-- Date is REJECTED -->
                                        <button disabled 
                                                class="btn bg-red-600 text-white cursor-not-allowed px-4 py-2 rounded-lg text-sm opacity-50">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            Rejected
                                        </button>
                                        <div class="text-xs text-red-400 flex items-center justify-center">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Resubmit Required
                                        </div>
                                    <?php else: ?>
                                        <!-- Date NOT SUBMITTED YET -->
                                        <button disabled 
                                                class="btn bg-gray-600 text-gray-400 cursor-not-allowed px-4 py-2 rounded-lg text-sm" 
                                                title="Submit signers for verification first">
                                            <i class="fas fa-lock mr-2"></i>
                                            Not Submitted
                                        </button>
                                        <div class="text-xs text-gray-500 flex items-center justify-center">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            Submit Signers First
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-file-alt text-5xl mb-4 opacity-50"></i>
                                    <?php if(!empty($start_date) || !empty($end_date)): ?>
                                        <h3 class="text-lg font-medium mb-2">No reports found</h3>
                                        <p class="text-sm text-gray-500">
                                            No report data available for the selected date range
                                        </p>
                                    <?php else: ?>
                                        <h3 class="text-lg font-medium mb-2">No report data available</h3>
                                        <p class="text-sm text-gray-500">Use the date range filter above to search for reports</p>
                                    <?php endif; ?>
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

<!-- ============================================ -->
<!-- UPDATED MODAL - Batch Submit untuk Range -->
<!-- ============================================ -->
<div id="dailySignersModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center modal-overlay">
    <div class="bg-gray-800 rounded-lg p-6 w-full max-w-2xl mx-4 modal-content">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-white">
                <i class="fas fa-signature mr-2 text-purple-400"></i>
                Submit Signers for Date Range
            </h3>
            <button onclick="closeDailySignersModal()" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Info Alert -->
        <div class="bg-blue-500 bg-opacity-20 border border-blue-500 p-4 rounded-lg mb-6">
            <p class="text-blue-300 text-sm flex items-start gap-2">
                <i class="fas fa-info-circle mt-1"></i>
                <span>
                    Submit signers untuk RANGE tanggal. System akan create <strong>SEPARATE report untuk SETIAP HARI</strong>. 
                    Superadmin akan verify per-hari, dan Anda bisa export PDF per-hari setelah verified.
                </span>
            </p>
        </div>

        <form id="dailySignersForm">
            <!-- Date Range -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-blue-400"></i>
                        Start Date
                    </label>
                    <input type="date" 
                           id="batch_period_start" 
                           name="period_start"
                           required
                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">
                        <i class="fas fa-calendar-check mr-2 text-green-400"></i>
                        End Date
                    </label>
                    <input type="date" 
                           id="batch_period_end" 
                           name="period_end"
                           required
                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <!-- Days Counter -->
            <div id="daysCounter" class="bg-green-500 bg-opacity-20 border border-green-500 p-3 rounded-lg mb-4 hidden">
                <p class="text-green-300 text-sm font-semibold text-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    Will create reports for <span id="totalDays">0</span> days
                </p>
            </div>

            <!-- Vendor Signer -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    <i class="fas fa-user-tie mr-2 text-purple-400"></i>
                    Vendor
                </label>
                <select id="batch_vendor_signer" 
                        name="vendor_signer" 
                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500">
                    <option value="">-- Pilih Vendor --</option>
                </select>
            </div>

            <!-- Organik 1 Signer -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    <i class="fas fa-user-check mr-2 text-blue-400"></i>
                    Organik 1
                </label>
                <select id="batch_organik1_signer" 
                        name="organik1_signer" 
                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Organik 1 --</option>
                </select>
            </div>

            <!-- Organik 2 Signer -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    <i class="fas fa-user-check mr-2 text-green-400"></i>
                    Organik 2
                </label>
                <select id="batch_organik2_signer" 
                        name="organik2_signer" 
                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-green-500">
                    <option value="">-- Pilih Organik 2 --</option>
                </select>
            </div>

            <!-- Validation Note -->
            <div class="bg-yellow-500 bg-opacity-20 border border-yellow-500 p-3 rounded-lg mb-6">
                <p class="text-yellow-300 text-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Minimal pilih <strong>satu penandatangan</strong> sebelum submit.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button type="button" 
                        onclick="submitBatchDailySigners()" 
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center transition-all">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Submit untuk Verifikasi
                </button>
                <button type="button" 
                        onclick="closeDailySignersModal()" 
                        class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition-all">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ============================================
// UPDATED JAVASCRIPT untuk Periode dengan Batch Processing
// ============================================

// Date range validation
document.addEventListener('DOMContentLoaded', function() {
    initializeDateValidation();
    initializeAnimations();
    initializeSearchFunctionality();
    initializeBatchDateListeners();
});

/**
 * Initialize date validation for filter form
 */
function initializeDateValidation() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    if (startDateInput && endDateInput) {
        // Validate when start date changes
        startDateInput.addEventListener('change', function() {
            if (endDateInput.value && this.value > endDateInput.value) {
                alert('Start date cannot be later than end date!');
                this.value = '';
            }
        });
        
        // Validate when end date changes
        endDateInput.addEventListener('change', function() {
            if (startDateInput.value && this.value < startDateInput.value) {
                alert('End date cannot be earlier than start date!');
                this.value = '';
            }
        });
        
        // Auto-submit on Enter key
        startDateInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('filterForm')?.submit();
            }
        });
        
        endDateInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('filterForm')?.submit();
            }
        });
    }
}

/**
 * Initialize animations
 */
function initializeAnimations() {
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.classList.add('fade-in');
    });
}

/**
 * Initialize search functionality
 */
function initializeSearchFunctionality() {
    const searchInput = document.getElementById('reportSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#reportTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
}

/**
 * Initialize batch date listeners
 */
function initializeBatchDateListeners() {
    const startInput = document.getElementById('batch_period_start');
    const endInput = document.getElementById('batch_period_end');
    
    if (startInput && endInput) {
        startInput.addEventListener('change', calculateTotalDays);
        endInput.addEventListener('change', calculateTotalDays);
    }
}

// ============================================
// NEW: PERIOD SHORTCUTS FUNCTIONS
// ============================================

/**
 * Set Current Period (11-10)
 */
function setCurrentPeriod() {
    const today = new Date();
    const day = today.getDate();
    const month = today.getMonth(); // 0-indexed
    const year = today.getFullYear();
    
    let startDate, endDate;
    
    if (day >= 11) {
        // Current period: 11th this month to 10th next month
        startDate = new Date(year, month, 11);
        
        let nextMonth = month + 1;
        let nextYear = year;
        if (nextMonth > 11) {
            nextMonth = 0;
            nextYear++;
        }
        endDate = new Date(nextYear, nextMonth, 10);
    } else {
        // Previous period: 11th last month to 10th this month
        let prevMonth = month - 1;
        let prevYear = year;
        if (prevMonth < 0) {
            prevMonth = 11;
            prevYear--;
        }
        startDate = new Date(prevYear, prevMonth, 11);
        endDate = new Date(year, month, 10);
    }
    
    // Format and set dates
    document.getElementById('start_date').value = formatDateToInput(startDate);
    document.getElementById('end_date').value = formatDateToInput(endDate);
    
    // Show period info with SweetAlert
    const periodLabel = `${formatDateDisplay(startDate)} - ${formatDateDisplay(endDate)}`;
    Swal.fire({
        icon: 'info',
        title: 'Current Period Selected',
        html: `<p class="text-lg">Filter set to: <strong>${periodLabel}</strong></p>`,
        showCancelButton: true,
        confirmButtonText: 'Apply Filter',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#8b5cf6',
        cancelButtonColor: '#6b7280'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('filterForm')?.submit();
        }
    });
}

/**
 * Set Previous Period (11-10)
 */
function setPreviousPeriod() {
    const today = new Date();
    const day = today.getDate();
    const month = today.getMonth(); // 0-indexed
    const year = today.getFullYear();
    
    let currentPeriodStart;
    
    // Determine current period start
    if (day >= 11) {
        currentPeriodStart = new Date(year, month, 11);
    } else {
        let prevMonth = month - 1;
        let prevYear = year;
        if (prevMonth < 0) {
            prevMonth = 11;
            prevYear--;
        }
        currentPeriodStart = new Date(prevYear, prevMonth, 11);
    }
    
    // Go back 1 month from current period start
    let prevPeriodMonth = currentPeriodStart.getMonth() - 1;
    let prevPeriodYear = currentPeriodStart.getFullYear();
    
    if (prevPeriodMonth < 0) {
        prevPeriodMonth = 11;
        prevPeriodYear--;
    }
    
    const startDate = new Date(prevPeriodYear, prevPeriodMonth, 11);
    
    // End date is 10th of next month
    let endMonth = prevPeriodMonth + 1;
    let endYear = prevPeriodYear;
    if (endMonth > 11) {
        endMonth = 0;
        endYear++;
    }
    const endDate = new Date(endYear, endMonth, 10);
    
    // Format and set dates
    document.getElementById('start_date').value = formatDateToInput(startDate);
    document.getElementById('end_date').value = formatDateToInput(endDate);
    
    // Show period info with SweetAlert
    const periodLabel = `${formatDateDisplay(startDate)} - ${formatDateDisplay(endDate)}`;
    Swal.fire({
        icon: 'info',
        title: 'Previous Period Selected',
        html: `<p class="text-lg">Filter set to: <strong>${periodLabel}</strong></p>`,
        showCancelButton: true,
        confirmButtonText: 'Apply Filter',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#8b5cf6',
        cancelButtonColor: '#6b7280'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('filterForm')?.submit();
        }
    });
}

/**
 * Helper: Format Date to YYYY-MM-DD for input
 */
function formatDateToInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Helper: Format Date for Display (DD MMM YYYY)
 */
function formatDateDisplay(date) {
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    return `${day} ${month} ${year}`;
}

// ============================================
// END OF PERIOD SHORTCUTS
// ============================================

// Quick Range Functions
function setQuickRange(range) {
    const today = new Date();
    let startDate, endDate;
    
    switch(range) {
        case 'today':
            startDate = today;
            endDate = today;
            break;
            
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            startDate = yesterday;
            endDate = yesterday;
            break;
            
        case 'thisweek':
            const firstDayOfWeek = new Date(today);
            const dayOfWeek = today.getDay();
            const diff = dayOfWeek === 0 ? -6 : 1 - dayOfWeek; // Adjust for Sunday
            firstDayOfWeek.setDate(today.getDate() + diff);
            startDate = firstDayOfWeek;
            endDate = today;
            break;
            
        case 'lastweek':
            const lastWeekStart = new Date(today);
            const lastWeekEnd = new Date(today);
            const currentDayOfWeek = today.getDay();
            const daysToLastMonday = currentDayOfWeek === 0 ? -6 : 1 - currentDayOfWeek;
            lastWeekStart.setDate(today.getDate() + daysToLastMonday - 7);
            lastWeekEnd.setDate(lastWeekStart.getDate() + 6);
            startDate = lastWeekStart;
            endDate = lastWeekEnd;
            break;
            
        case 'thismonth':
            const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            startDate = firstDayOfMonth;
            endDate = today;
            break;
            
        case 'lastmonth':
            const firstDayOfLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastDayOfLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
            startDate = firstDayOfLastMonth;
            endDate = lastDayOfLastMonth;
            break;
    }
    
    // Format dates to YYYY-MM-DD
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    // Set input values
    document.getElementById('start_date').value = formatDate(startDate);
    document.getElementById('end_date').value = formatDate(endDate);
    
    // Submit form
    document.getElementById('filterForm')?.submit();
}

/**
 * Open Daily Signers Modal
 */
function openDailySignersModal() {
    loadDailySigners();
    
    const filterStartDate = document.getElementById('start_date')?.value;
    const filterEndDate = document.getElementById('end_date')?.value;
    
    if (filterStartDate && filterEndDate) {
        setDatesFromFilter(filterStartDate, filterEndDate);
    } else if (filterStartDate || filterEndDate) {
        if (filterStartDate && !filterEndDate) {
            const start = new Date(filterStartDate);
            const end = new Date(start);
            end.setDate(end.getDate() + 30);
            setDatesFromFilter(filterStartDate, formatDateToYMD(end));
        } else if (!filterStartDate && filterEndDate) {
            const end = new Date(filterEndDate);
            const start = new Date(end);
            start.setDate(start.getDate() - 30);
            setDatesFromFilter(formatDateToYMD(start), filterEndDate);
        }
    } else {
        setDefaultDates();
    }
    
    document.getElementById('dailySignersModal').classList.remove('hidden');
}

function setDatesFromFilter(startDate, endDate) {
    document.getElementById('batch_period_start').value = startDate;
    document.getElementById('batch_period_end').value = endDate;
    calculateTotalDays();
}

function formatDateToYMD(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Close Daily Signers Modal
 */
function closeDailySignersModal() {
    document.getElementById('dailySignersModal').classList.add('hidden');
    document.getElementById('dailySignersForm').reset();
    document.getElementById('daysCounter').classList.add('hidden');
}

/**
 * Set default dates (11th to 10th) for batch processing
 */
function setDefaultDates() {
    const today = new Date();
    const day = today.getDate();
    
    let startDate, endDate;
    
    if (day >= 11) {
        // Current period: 11th this month to 10th next month
        startDate = new Date(today.getFullYear(), today.getMonth(), 11);
        endDate = new Date(today.getFullYear(), today.getMonth() + 1, 10);
    } else {
        // Previous period: 11th last month to 10th this month
        startDate = new Date(today.getFullYear(), today.getMonth() - 1, 11);
        endDate = new Date(today.getFullYear(), today.getMonth(), 10);
    }
    
    // Format to YYYY-MM-DD
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    document.getElementById('batch_period_start').value = formatDate(startDate);
    document.getElementById('batch_period_end').value = formatDate(endDate);
    
    // Calculate days
    calculateTotalDays();
}

/**
 * Calculate total days in range for batch processing
 */
function calculateTotalDays() {
    const startDate = document.getElementById('batch_period_start').value;
    const endDate = document.getElementById('batch_period_end').value;
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        // Validate date range
        if (end < start) {
            document.getElementById('daysCounter').classList.add('hidden');
            return;
        }
        
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if (diffDays > 0) {
            document.getElementById('totalDays').textContent = diffDays;
            document.getElementById('daysCounter').classList.remove('hidden');
        } else {
            document.getElementById('daysCounter').classList.add('hidden');
        }
    }
}

/**
 * Load Signers Data dari Database
 */
function loadDailySigners() {
    $.ajax({
        url: '<?= base_url('setreport/get_signers_for_daily') ?>',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                // Populate Vendor dropdown
                const vendorSelect = $('#batch_vendor_signer');
                vendorSelect.empty().append('<option value="">-- Pilih Vendor --</option>');
                response.signers.vendor.forEach(signer => {
                    vendorSelect.append(`<option value="${signer.id}">${signer.name} - ${signer.position}</option>`);
                });
                
                // Populate Organik1 dropdown
                const organik1Select = $('#batch_organik1_signer');
                organik1Select.empty().append('<option value="">-- Pilih Organik 1 --</option>');
                response.signers.organik1.forEach(signer => {
                    organik1Select.append(`<option value="${signer.id}">${signer.name} - ${signer.position}</option>`);
                });
                
                // Populate Organik2 dropdown
                const organik2Select = $('#batch_organik2_signer');
                organik2Select.empty().append('<option value="">-- Pilih Organik 2 --</option>');
                response.signers.organik2.forEach(signer => {
                    organik2Select.append(`<option value="${signer.id}">${signer.name} - ${signer.position}</option>`);
                });
            } else {
                console.error('Failed to load signers');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading signers:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal memuat data signers. Silakan coba lagi.',
                confirmButtonColor: '#ef4444'
            });
        }
    });
}

/**
 * Submit Batch Daily Signers
 */
function submitBatchDailySigners() {
    // Get form data
    const periodStart = $('#batch_period_start').val();
    const periodEnd = $('#batch_period_end').val();
    const vendorSigner = $('#batch_vendor_signer').val();
    const organik1Signer = $('#batch_organik1_signer').val();
    const organik2Signer = $('#batch_organik2_signer').val();
    
    // Validation - date range required
    if (!periodStart || !periodEnd) {
        Swal.fire({
            icon: 'warning',
            title: 'Rentang Tanggal Diperlukan',
            text: 'Silakan pilih tanggal mulai dan tanggal akhir.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Validation - end date must be after start date
    if (new Date(periodEnd) < new Date(periodStart)) {
        Swal.fire({
            icon: 'warning',
            title: 'Rentang Tanggal Tidak Valid',
            text: 'Tanggal akhir harus setelah tanggal mulai.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Validation - minimal satu signer harus dipilih
    if (!vendorSigner && !organik1Signer && !organik2Signer) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Penandatangan',
            text: 'Silakan pilih minimal satu penandatangan.',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    // Calculate days
    const start = new Date(periodStart);
    const end = new Date(periodEnd);
    const diffTime = Math.abs(end - start);
    const totalDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    
    // Confirmation
    Swal.fire({
        title: 'Konfirmasi Pengiriman',
        html: `
            <div class="text-left">
                <p class="mb-2">Anda akan mengirimkan penandatangan untuk:</p>
                <ul class="list-disc list-inside mb-3">
                    <li><strong>Rentang Tanggal:</strong> ${formatDate(periodStart)} - ${formatDate(periodEnd)}</li>
                    <li><strong>Total Hari:</strong> ${totalDays} hari</li>
                </ul>
                <p class="text-sm text-gray-500">Sistem akan membuat ${totalDays} laporan harian terpisah untuk verifikasi superadmin.</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#8b5cf6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                html: `Membuat ${totalDays} laporan harian, harap tunggu...`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // AJAX Submit
            $.ajax({
                url: '<?= base_url('setreport/submit_batch_daily_signers') ?>',
                method: 'POST',
                data: {
                    period_start: periodStart,
                    period_end: periodEnd,
                    vendor_signer: vendorSigner,
                    organik1_signer: organik1Signer,
                    organik2_signer: organik2Signer
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            html: `
                                <p class="mb-3">${response.message}</p>
                                <div class="text-sm text-gray-600">
                                    ${response.created_count > 0 ? `<p>✓ Dibuat: ${response.created_count} laporan</p>` : ''}
                                    ${response.updated_count > 0 ? `<p>✓ Diperbarui: ${response.updated_count} laporan</p>` : ''}
                                </div>
                            `,
                            confirmButtonColor: '#10b981'
                        }).then(() => {
                            closeDailySignersModal();
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.message,
                            confirmButtonColor: '#ef4444'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Submit error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Gagal mengirim. Silakan coba lagi.',
                        confirmButtonColor: '#ef4444'
                    });
                }
            });
        }
    });
}

/**
 * Format Date untuk Display
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}
</script>

</body>
</html>